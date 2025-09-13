<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Waitlist;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display organizer's registrations
     */
    public function organizerIndex(Request $request)
    {
        $user = auth()->user();

        // Get registrations for organizer's events
        $query = Registration::with(['user', 'event'])
            ->whereHas('event', function ($q) use ($user) {
                $q->where('organizer_id', $user->id);
            });

        // Apply filters
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $registrations = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get organizer's events for filter dropdown
        $events = Event::where('organizer_id', $user->id)
            ->orderBy('title')
            ->get(['id', 'title']);

        $stats = [
            'total' => Registration::whereHas('event', function ($q) use ($user) {
                $q->where('organizer_id', $user->id);
            })->count(),
            'pending' => Registration::whereHas('event', function ($q) use ($user) {
                $q->where('organizer_id', $user->id);
            })->where('status', 'pending')->count(),
            'approved' => Registration::whereHas('event', function ($q) use ($user) {
                $q->where('organizer_id', $user->id);
            })->where('status', 'approved')->count(),
            'rejected' => Registration::whereHas('event', function ($q) use ($user) {
                $q->where('organizer_id', $user->id);
            })->where('status', 'rejected')->count(),
        ];

        return view('organizer.registrations.index', compact('registrations', 'events', 'stats'));
    }

    /**
     * Display a listing of registrations (for admins/organizers)
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Build query based on user role
        $query = Registration::with(['user', 'event']);

        // If organizer, only show registrations for their events
        if ($user->canOrganizeEvents() && !$user->isAdmin()) {
            $query->whereHas('event', function ($q) use ($user) {
                $q->where('organizer_id', $user->id);
            });
        }

        // Apply filters
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Search by user name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $registrations = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get events for filter dropdown
        $events = Event::select('id', 'title')->orderBy('title')->get();

        return view('registrations.list', compact('registrations', 'events'));
    }

    /**
     * Register for an event
     */
    public function register(Request $request, Event $event)
    {
        $user = auth()->user();

        // Check if user can register for events
        if (!$user->canRegisterForEvents()) {
            return redirect()->back()->with('error', 'You are not authorized to register for events.');
        }

        // Check if already registered
        if ($event->registrations()->where('user_id', $user->id)->exists()) {
            return redirect()->back()->with('error', 'You are already registered for this event.');
        }

        // Check if registration is open
        if (!$event->isRegistrationOpen()) {
            return redirect()->back()->with('error', 'Registration is closed for this event.');
        }

        // Check if event has available slots
        if (!$event->hasAvailableSlots()) {
            // Add to waitlist if enabled
            $waitlist = Waitlist::create([
                'user_id' => $user->id,
                'event_id' => $event->id,
                'status' => 'waiting',
            ]);

            return redirect()->back()->with('success', 'Event is full. You have been added to the waitlist.');
        }

        // Create registration
        $registration = Registration::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'registration_date' => now(),
            'payment_status' => $event->registration_fee > 0 ? 'pending' : 'paid',
            'amount_paid' => $event->registration_fee,
            'status' => 'registered',
        ]);

        // Generate QR code for the registration
        $this->generateQrCode($registration);

        // Update event registered count
        $event->increment('registered_count');

        if ($event->registration_fee > 0) {
            return redirect()->route('registrations.payment', $registration)
                ->with('success', 'Registration initiated. Please complete payment to confirm.');
        }

        return redirect()->back()->with('success', 'Successfully registered for the event!');
    }

    /**
     * Cancel registration
     */
    public function cancel(Request $request, Event $event)
    {
        $user = auth()->user();

        $registration = $event->registrations()
            ->where('user_id', $user->id)
            ->first();

        if (!$registration) {
            return redirect()->back()->with('error', 'You are not registered for this event.');
        }

        // Check if cancellation is allowed (e.g., not too close to event date)
        if ($event->event_date <= now()->addDays(1)) {
            return redirect()->back()->with('error', 'Cannot cancel registration within 24 hours of the event.');
        }

        // Update registration status
        $registration->update(['status' => 'cancelled']);

        // Decrease event registered count
        $event->decrement('registered_count');

        // Process refund if payment was made
        if ($registration->isPaid() && $event->registration_fee > 0) {
            // TODO: Implement refund logic
            $registration->update(['payment_status' => 'refunded']);
        }

        // Check waitlist and promote next person
        $this->promoteFromWaitlist($event);

        return redirect()->back()->with('success', 'Registration cancelled successfully.');
    }

    /**
     * Show payment page
     */
    public function showPayment(Registration $registration)
    {
        if ($registration->user_id !== auth()->id()) {
            abort(403);
        }

        if ($registration->isPaid()) {
            return redirect()->route('events.show', $registration->event)
                ->with('success', 'Payment already completed.');
        }

        return view('registrations.payment', compact('registration'));
    }

    /**
     * Process payment
     */
    public function processPayment(Request $request, Registration $registration)
    {
        if ($registration->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'payment_method' => 'required|in:card,upi,netbanking',
            'transaction_id' => 'required|string',
        ]);

        // TODO: Integrate with actual payment gateway
        // For now, we'll simulate successful payment

        $registration->update([
            'payment_status' => 'paid',
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'status' => 'confirmed',
        ]);

        return redirect()->route('events.show', $registration->event)
            ->with('success', 'Payment successful! Your registration is confirmed.');
    }

    /**
     * Show user's registrations
     */
    public function myRegistrations()
    {
        $user = auth()->user();
        $registrations = $user->registrations()
            ->with('event')
            ->orderBy('registration_date', 'desc')
            ->paginate(10);

        return view('registrations.my-registrations', compact('registrations'));
    }

    /**
     * Display the specified registration (for admins/organizers)
     */
    public function show(Registration $registration)
    {
        $user = auth()->user();

        // Check if user can view this registration
        if (!$user->isAdmin() && $registration->event->organizer_id !== $user->id) {
            abort(403);
        }

        $registration->load(['user', 'event', 'event.organizer', 'attendance']);

        // Get attendance record if it exists
        $attendance = $registration->attendance;

        return view('registrations.show', compact('registration', 'attendance'));
    }

    /**
     * Confirm a registration (for admins/organizers)
     */
    public function confirm(Registration $registration)
    {
        $user = auth()->user();

        // Check if user can confirm this registration
        if (!$user->isAdmin() && $registration->event->organizer_id !== $user->id) {
            abort(403);
        }

        $registration->update([
            'status' => 'registered',
            'payment_status' => 'paid'
        ]);

        return back()->with('success', 'Registration confirmed successfully.');
    }

    /**
     * Cancel a registration (admin action)
     */
    public function adminCancel(Registration $registration)
    {
        $user = auth()->user();

        // Check if user can cancel this registration
        if (!$user->isAdmin() && $registration->event->organizer_id !== $user->id) {
            abort(403);
        }

        $registration->update(['status' => 'cancelled']);

        return back()->with('success', 'Registration cancelled successfully.');
    }

    /**
     * Handle bulk actions on registrations
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:confirm,cancel,delete',
            'registrations' => 'required|array',
            'registrations.*' => 'exists:registrations,id'
        ]);

        $user = auth()->user();
        $registrations = Registration::whereIn('id', $request->registrations);

        // If organizer, only allow actions on their events
        if (!$user->isAdmin()) {
            $registrations->whereHas('event', function ($q) use ($user) {
                $q->where('organizer_id', $user->id);
            });
        }

        $count = $registrations->count();

        switch ($request->action) {
            case 'confirm':
                $registrations->update([
                    'status' => 'registered',
                    'payment_status' => 'paid'
                ]);
                $message = "{$count} registrations confirmed successfully.";
                break;

            case 'cancel':
                $registrations->update(['status' => 'cancelled']);
                $message = "{$count} registrations cancelled successfully.";
                break;

            case 'delete':
                $registrations->delete();
                $message = "{$count} registrations deleted successfully.";
                break;
        }

        return back()->with('success', $message);
    }

    /**
     * Export registrations
     */
    public function export($format = 'csv')
    {
        $user = auth()->user();
        $query = Registration::with(['user', 'event']);

        // If organizer, only export registrations for their events
        if (!$user->isAdmin()) {
            $query->whereHas('event', function ($q) use ($user) {
                $q->where('organizer_id', $user->id);
            });
        }

        $registrations = $query->get();

        if ($format === 'csv') {
            $filename = 'registrations_' . now()->format('Y-m-d_H-i-s') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function() use ($registrations) {
                $file = fopen('php://output', 'w');

                // CSV headers
                fputcsv($file, [
                    'ID', 'User Name', 'User Email', 'Event Title', 'Registration Date',
                    'Status', 'Payment Status', 'Amount Paid'
                ]);

                // CSV data
                foreach ($registrations as $registration) {
                    fputcsv($file, [
                        $registration->id,
                        $registration->user->name,
                        $registration->user->email,
                        $registration->event->title,
                        $registration->registration_date->format('Y-m-d H:i:s'),
                        $registration->status,
                        $registration->payment_status,
                        $registration->amount_paid
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        abort(400, 'Unsupported export format');
    }

    /**
     * Download QR code
     */
    public function downloadQrCode(Registration $registration)
    {
        if ($registration->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$registration->qr_code || !Storage::disk('public')->exists($registration->qr_code)) {
            $this->generateQrCode($registration);
            $registration->refresh(); // Reload the model to get updated qr_code
        }

        // Check if QR code was successfully generated
        if (!$registration->qr_code) {
            // If QR code generation failed, return a text-based response
            $verificationCode = $registration->verification_code ?? 'REG-' . strtoupper(Str::random(8));
            if (!$registration->verification_code) {
                $registration->update(['verification_code' => $verificationCode]);
            }

            return response()->json([
                'error' => 'QR code generation not available',
                'verification_code' => $verificationCode,
                'message' => 'Please use this verification code: ' . $verificationCode
            ], 422);
        }

        return Storage::disk('public')->download($registration->qr_code);
    }

    /**
     * Generate QR code for registration
     */
    private function generateQrCode(Registration $registration)
    {
        try {
            $qrData = json_encode([
                'registration_id' => $registration->id,
                'user_id' => $registration->user_id,
                'event_id' => $registration->event_id,
                'verification_code' => Str::random(32),
            ]);

            // Check if GD extension is available
            if (!extension_loaded('gd')) {
                // Fallback: Generate a simple text-based verification code instead
                $verificationCode = 'REG-' . strtoupper(Str::random(8));
                $registration->update(['verification_code' => $verificationCode]);
                return;
            }

            $qrCode = new QrCode($qrData);
            $writer = new PngWriter();
            $result = $writer->write($qrCode);

            $filename = 'qr_codes/registration_' . $registration->id . '.png';
            Storage::disk('public')->put($filename, $result->getString());

            $registration->update(['qr_code' => $filename]);
        } catch (\Exception $e) {
            // Fallback: Generate a simple text-based verification code
            $verificationCode = 'REG-' . strtoupper(Str::random(8));
            $registration->update(['verification_code' => $verificationCode]);

            // Log the error for debugging
            \Log::warning('QR Code generation failed: ' . $e->getMessage());
        }
    }

    /**
     * Promote user from waitlist
     */
    private function promoteFromWaitlist(Event $event)
    {
        $waitlistEntry = $event->waitlist()
            ->where('status', 'waiting')
            ->orderBy('created_at')
            ->first();

        if ($waitlistEntry && $event->hasAvailableSlots()) {
            // Create registration for waitlisted user
            $registration = Registration::create([
                'user_id' => $waitlistEntry->user_id,
                'event_id' => $event->id,
                'registration_date' => now(),
                'payment_status' => $event->registration_fee > 0 ? 'pending' : 'paid',
                'amount_paid' => $event->registration_fee,
                'status' => 'registered',
            ]);

            // Generate QR code
            $this->generateQrCode($registration);

            // Update waitlist status
            $waitlistEntry->update(['status' => 'promoted']);

            // Update event registered count
            $event->increment('registered_count');

            // TODO: Send notification to user about promotion from waitlist
        }
    }

    /**
     * Admin view of all registrations
     */
    public function adminIndex()
    {
        $registrations = Registration::with(['user', 'event'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total' => Registration::count(),
            'confirmed' => Registration::where('status', 'registered')->count(),
            'pending' => Registration::where('status', 'pending')->count(),
            'cancelled' => Registration::where('status', 'cancelled')->count(),
        ];

        return view('admin.registrations.index', compact('registrations', 'stats'));
    }

    /**
     * Admin view of specific registration
     */
    public function adminShow(Registration $registration)
    {
        $registration->load(['user', 'event', 'attendance']);
        return view('admin.registrations.show', compact('registration'));
    }
}
