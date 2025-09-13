<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificate;
use App\Models\Event;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show certificates overview for organizers
     */
    public function organizerIndex(Request $request)
    {
        $user = auth()->user();

        // Get events organized by this user
        $query = Event::with(['organizer', 'certificates', 'attendance'])
            ->withCount(['certificates', 'attendance']);

        // If not admin, only show user's events
        if (!$user->isAdmin()) {
            $query->where('organizer_id', $user->id);
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $events = $query->orderBy('event_date', 'desc')->paginate(15);

        // Calculate statistics
        $stats = [
            'total_events' => $user->isAdmin() ? Event::count() : Event::where('organizer_id', $user->id)->count(),
            'events_with_certificates' => $user->isAdmin() ?
                Event::whereHas('certificates')->count() :
                Event::where('organizer_id', $user->id)->whereHas('certificates')->count(),
            'total_certificates' => $user->isAdmin() ?
                Certificate::count() :
                Certificate::whereHas('event', function($q) use ($user) {
                    $q->where('organizer_id', $user->id);
                })->count(),
            'issued_certificates' => $user->isAdmin() ?
                Certificate::whereNotNull('issued_at')->count() :
                Certificate::whereHas('event', function($q) use ($user) {
                    $q->where('organizer_id', $user->id);
                })->whereNotNull('issued_at')->count(),
        ];

        return view('certificates.organizer-index', compact('events', 'stats'));
    }

    /**
     * Display certificates for an event (organizer/admin view)
     */
    public function index(Event $event)
    {
        $this->authorize('manageRegistrations', $event);

        $certificates = $event->certificates()
            ->with(['user', 'issuedBy'])
            ->orderBy('issued_date', 'desc')
            ->paginate(20);

        // Get eligible participants (those who attended)
        $eligibleParticipants = $event->attendance()
            ->with('user')
            ->where('attended', true)
            ->get();

        // Get participants who already have certificates
        $certificatedUserIds = $certificates->pluck('user_id')->toArray();

        // Filter out participants who already have certificates
        $availableParticipants = $eligibleParticipants->filter(function($attendance) use ($certificatedUserIds) {
            return !in_array($attendance->user_id, $certificatedUserIds);
        });

        $stats = [
            'total_participants' => $eligibleParticipants->count(),
            'issued' => $event->certificates()->where('status', 'issued')->count(),
            'pending' => $event->certificates()->where('status', 'pending')->count(),
            'available_for_certificate' => $availableParticipants->count(),
        ];

        return view('certificates.index', compact('event', 'certificates', 'stats', 'eligibleParticipants', 'availableParticipants'));
    }

    /**
     * Generate certificates for all attendees
     */
    public function generateAll(Event $event)
    {
        $this->authorize('manageRegistrations', $event);

        $attendees = $event->attendance()
            ->with('user')
            ->where('attended', true)
            ->get();

        $generated = 0;
        foreach ($attendees as $attendance) {
            // Check if certificate already exists
            $existingCertificate = Certificate::where('user_id', $attendance->user_id)
                ->where('event_id', $event->id)
                ->first();

            if (!$existingCertificate) {
                $this->generateCertificate($event, $attendance->user);
                $generated++;
            }
        }

        return redirect()->back()->with('success', "Generated {$generated} certificates successfully.");
    }

    /**
     * Generate certificate for specific user
     */
    public function generate(Event $event, User $user)
    {
        $this->authorize('manageRegistrations', $event);

        // Check if user attended the event
        $attendance = $event->attendance()
            ->where('user_id', $user->id)
            ->where('attended', true)
            ->first();

        if (!$attendance) {
            return redirect()->back()->with('error', 'User did not attend this event.');
        }

        // Check if certificate already exists
        $existingCertificate = Certificate::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->first();

        if ($existingCertificate) {
            return redirect()->back()->with('error', 'Certificate already exists for this user.');
        }

        $certificate = $this->generateCertificate($event, $user);

        return redirect()->back()->with('success', 'Certificate generated successfully.');
    }

    /**
     * Show certificate customization form
     */
    public function customize(Event $event)
    {
        $this->authorize('manageRegistrations', $event);

        // Get available participants for certificate generation
        $eligibleParticipants = $event->attendance()
            ->with('user')
            ->where('attended', true)
            ->get();

        // Get participants who already have certificates
        $certificatedUserIds = $event->certificates()->pluck('user_id')->toArray();

        // Filter out participants who already have certificates
        $availableParticipants = $eligibleParticipants->filter(function($attendance) use ($certificatedUserIds) {
            return !in_array($attendance->user_id, $certificatedUserIds);
        });

        return view('certificates.customize', compact('event', 'availableParticipants'));
    }

    /**
     * Generate certificates with custom template
     */
    public function generateCustom(Request $request, Event $event)
    {
        $this->authorize('manageRegistrations', $event);

        $request->validate([
            'participants' => 'required|array|min:1',
            'participants.*' => 'exists:users,id',
            'template_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'certificate_title' => 'required|string|max:255',
            'certificate_text' => 'required|string',
            'signature_name' => 'required|string|max:255',
            'signature_title' => 'required|string|max:255',
        ]);

        $logoPath = null;
        if ($request->hasFile('template_logo')) {
            $logoPath = $request->file('template_logo')->store('certificates/logos', 'public');
        }

        $generated = 0;
        foreach ($request->participants as $userId) {
            $user = User::find($userId);

            // Check if certificate already exists
            $existingCertificate = Certificate::where('user_id', $userId)
                ->where('event_id', $event->id)
                ->first();

            if (!$existingCertificate) {
                $this->generateCustomCertificate($event, $user, [
                    'logo_path' => $logoPath,
                    'title' => $request->certificate_title,
                    'text' => $request->certificate_text,
                    'signature_name' => $request->signature_name,
                    'signature_title' => $request->signature_title,
                ]);
                $generated++;
            }
        }

        return redirect()->route('events.certificates.index', $event)
            ->with('success', "Generated {$generated} custom certificates successfully.");
    }

    /**
     * Download certificate
     */
    public function download(Certificate $certificate)
    {
        // Check if user can download this certificate
        if (auth()->id() !== $certificate->user_id &&
            !auth()->user()->canOrganizeEvents() &&
            $certificate->event->organizer_id !== auth()->id()) {
            abort(403);
        }

        if (!$certificate->certificate_path || !Storage::disk('public')->exists($certificate->certificate_path)) {
            return redirect()->back()->with('error', 'Certificate file not found.');
        }

        return Storage::disk('public')->download(
            $certificate->certificate_path,
            "Certificate_{$certificate->certificate_number}.pdf"
        );
    }

    /**
     * Verify certificate
     */
    public function verify($verificationCode)
    {
        $certificate = Certificate::where('verification_code', $verificationCode)
            ->with(['user', 'event'])
            ->first();

        if (!$certificate) {
            return view('certificates.verify', ['certificate' => null]);
        }

        return view('certificates.verify', compact('certificate'));
    }

    /**
     * Show user's certificates
     */
    public function myCertificates()
    {
        $certificates = auth()->user()->certificates()
            ->with('event')
            ->whereNotNull('issued_at')
            ->orderBy('issued_at', 'desc')
            ->paginate(10);

        return view('certificates.my-certificates', compact('certificates'));
    }

    /**
     * Delete certificate
     */
    public function destroy(Certificate $certificate)
    {
        $this->authorize('manageRegistrations', $certificate->event);

        // Delete file
        if ($certificate->certificate_path) {
            Storage::disk('public')->delete($certificate->certificate_path);
        }

        $certificate->delete();

        return redirect()->back()->with('success', 'Certificate deleted successfully.');
    }

    /**
     * Generate certificate PDF
     */
    private function generateCertificate(Event $event, User $user)
    {
        $certificateNumber = 'CERT-' . strtoupper(Str::random(8));
        $verificationCode = Str::random(32);

        // Create certificate record
        $certificate = Certificate::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'certificate_number' => $certificateNumber,
            'issued_date' => now(),
            'template_used' => 'default',
            'status' => 'issued',
            'issued_by' => auth()->id(),
            'verification_code' => $verificationCode,
        ]);

        // Generate PDF
        $data = [
            'certificate' => $certificate,
            'user' => $user,
            'event' => $event,
            'issued_date' => now()->format('F d, Y'),
            'verification_url' => route('certificates.verify', $verificationCode),
        ];

        $pdf = Pdf::loadView('certificates.template', $data);
        $pdf->setPaper('A4', 'landscape');

        // Save PDF
        $filename = "certificates/certificate_{$certificateNumber}.pdf";
        Storage::disk('public')->put($filename, $pdf->output());

        // Update certificate with file path
        $certificate->update(['certificate_path' => $filename]);

        return $certificate;
    }

    /**
     * Generate custom certificate PDF
     */
    private function generateCustomCertificate(Event $event, User $user, array $customData)
    {
        $certificateNumber = 'CERT-' . strtoupper(Str::random(8));
        $verificationCode = Str::random(32);

        // Create certificate record
        $certificate = Certificate::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'certificate_number' => $certificateNumber,
            'issued_date' => now(),
            'template_used' => 'custom',
            'status' => 'issued',
            'issued_by' => auth()->id(),
            'verification_code' => $verificationCode,
            'custom_data' => json_encode($customData),
        ]);

        // Generate PDF with custom template
        $data = [
            'certificate' => $certificate,
            'user' => $user,
            'event' => $event,
            'issued_date' => now()->format('F d, Y'),
            'verification_url' => route('certificates.verify', $verificationCode),
            'custom' => $customData,
        ];

        $pdf = Pdf::loadView('certificates.custom-template', $data);
        $pdf->setPaper('A4', 'landscape');

        // Save PDF
        $filename = "certificates/certificate_{$certificateNumber}.pdf";
        Storage::disk('public')->put($filename, $pdf->output());

        // Update certificate with file path
        $certificate->update(['certificate_path' => $filename]);

        // Send email notification to participant
        // Mail::to($user->email)->send(new CertificateIssued($certificate));

        return $certificate;
    }
}
