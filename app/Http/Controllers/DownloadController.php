<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificate;
use App\Models\Event;
use App\Models\DownloadHistory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DownloadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show download history for the authenticated user
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Get download history with filters
        $query = DownloadHistory::with(['event', 'certificate'])
            ->where('user_id', $user->id);

        // Apply filters
        if ($request->filled('year')) {
            $query->whereYear('downloaded_at', $request->year);
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('type')) {
            $query->where('file_type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('event', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        $downloads = $query->orderBy('downloaded_at', 'desc')->paginate(15);

        // Get filter options
        $years = DownloadHistory::where('user_id', $user->id)
            ->selectRaw('YEAR(downloaded_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        $events = Event::whereHas('downloadHistory', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->select('id', 'title')->get();

        $fileTypes = DownloadHistory::where('user_id', $user->id)
            ->select('file_type')
            ->distinct()
            ->pluck('file_type');

        // Statistics
        $stats = [
            'total_downloads' => DownloadHistory::where('user_id', $user->id)->count(),
            'certificates_downloaded' => DownloadHistory::where('user_id', $user->id)->where('file_type', 'certificate')->count(),
            'invoices_downloaded' => DownloadHistory::where('user_id', $user->id)->where('file_type', 'invoice')->count(),
            'reports_downloaded' => DownloadHistory::where('user_id', $user->id)->where('file_type', 'report')->count(),
            'this_month' => DownloadHistory::where('user_id', $user->id)
                ->whereMonth('downloaded_at', now()->month)
                ->whereYear('downloaded_at', now()->year)
                ->count(),
        ];

        return view('downloads.index', compact('downloads', 'years', 'events', 'fileTypes', 'stats'));
    }

    /**
     * Download a certificate with history tracking
     */
    public function certificate(Certificate $certificate)
    {
        // Check if user can download this certificate
        if (auth()->id() !== $certificate->user_id &&
            !auth()->user()->isAdmin() &&
            !auth()->user()->canOrganizeEvents()) {
            abort(403, 'You are not authorized to download this certificate.');
        }

        if (!$certificate->certificate_path || !Storage::disk('public')->exists($certificate->certificate_path)) {
            return redirect()->back()->with('error', 'Certificate file not found.');
        }

        // Log the download
        $this->logDownload($certificate->event_id, 'certificate', $certificate->certificate_path, $certificate->id);

        return Storage::disk('public')->download(
            $certificate->certificate_path,
            "Certificate_{$certificate->certificate_number}.pdf"
        );
    }

    /**
     * Generate and download event report
     */
    public function eventReport(Event $event, Request $request)
    {
        // Check if user can access this event report
        if (!auth()->user()->isAdmin() &&
            $event->organizer_id !== auth()->id() &&
            !$event->registrations()->where('user_id', auth()->id())->exists()) {
            abort(403, 'You are not authorized to download this report.');
        }

        $format = $request->get('format', 'pdf'); // pdf or excel

        try {
            if ($format === 'excel') {
                $filePath = $this->generateExcelReport($event);
                $fileName = "Event_Report_{$event->slug}_{now()->format('Y-m-d')}.xlsx";
            } else {
                $filePath = $this->generatePdfReport($event);
                $fileName = "Event_Report_{$event->slug}_{now()->format('Y-m-d')}.pdf";
            }

            // Log the download
            $this->logDownload($event->id, 'report', $filePath);

            return Storage::disk('public')->download($filePath, $fileName);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to generate report: ' . $e->getMessage());
        }
    }

    /**
     * Generate and download invoice (for paid events)
     */
    public function invoice(Event $event)
    {
        $registration = $event->registrations()->where('user_id', auth()->id())->first();

        if (!$registration) {
            abort(404, 'Registration not found.');
        }

        if ($event->registration_fee <= 0) {
            return redirect()->back()->with('error', 'This event is free. No invoice available.');
        }

        try {
            $filePath = $this->generateInvoice($event, $registration);
            $fileName = "Invoice_{$event->slug}_{$registration->id}.pdf";

            // Log the download
            $this->logDownload($event->id, 'invoice', $filePath, null, $registration->id);

            return Storage::disk('public')->download($filePath, $fileName);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to generate invoice: ' . $e->getMessage());
        }
    }

    /**
     * Re-download a file from history
     */
    public function redownload(DownloadHistory $download)
    {
        // Check if user owns this download history
        if ($download->user_id !== auth()->id()) {
            abort(403, 'You are not authorized to access this download.');
        }

        // Check if file still exists
        if (!Storage::disk('public')->exists($download->file_path)) {
            return redirect()->back()->with('error', 'File no longer exists. Please generate a new one.');
        }

        // Create new download history entry
        $this->logDownload(
            $download->event_id,
            $download->file_type,
            $download->file_path,
            $download->certificate_id,
            $download->registration_id
        );

        $fileName = basename($download->file_path);
        return Storage::disk('public')->download($download->file_path, $fileName);
    }

    /**
     * Log download activity
     */
    private function logDownload($eventId, $fileType, $filePath, $certificateId = null, $registrationId = null)
    {
        DownloadHistory::create([
            'user_id' => auth()->id(),
            'event_id' => $eventId,
            'file_type' => $fileType,
            'file_path' => $filePath,
            'certificate_id' => $certificateId,
            'registration_id' => $registrationId,
            'downloaded_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Generate PDF report for event
     */
    private function generatePdfReport(Event $event)
    {
        // This would use a PDF library like DomPDF
        $data = [
            'event' => $event,
            'registrations' => $event->registrations()->with('user')->get(),
            'attendance' => $event->attendance()->with('user')->get(),
            'feedback' => $event->feedback()->with('user')->where('status', 'approved')->get(),
            'generated_at' => now(),
        ];

        // Generate PDF (placeholder - implement with actual PDF library)
        $filePath = "reports/event_report_{$event->id}_" . now()->timestamp . ".pdf";

        // For now, create a simple text file as placeholder
        $content = "Event Report: {$event->title}\nGenerated: " . now()->format('Y-m-d H:i:s');
        Storage::disk('public')->put($filePath, $content);

        return $filePath;
    }

    /**
     * Generate Excel report for event
     */
    private function generateExcelReport(Event $event)
    {
        // This would use a library like PhpSpreadsheet
        $filePath = "reports/event_report_{$event->id}_" . now()->timestamp . ".xlsx";

        // For now, create a simple CSV file as placeholder
        $content = "Event Report: {$event->title}\nGenerated: " . now()->format('Y-m-d H:i:s');
        Storage::disk('public')->put($filePath, $content);

        return $filePath;
    }

    /**
     * Generate invoice PDF
     */
    private function generateInvoice(Event $event, $registration)
    {
        $filePath = "invoices/invoice_{$registration->id}_" . now()->timestamp . ".pdf";

        // For now, create a simple text file as placeholder
        $content = "Invoice for: {$event->title}\nAmount: {$event->registration_fee}\nGenerated: " . now()->format('Y-m-d H:i:s');
        Storage::disk('public')->put($filePath, $content);

        return $filePath;
    }

    /**
     * Clean up old download files (can be called via scheduled job)
     */
    public function cleanup()
    {
        // Delete download history older than 1 year
        $oldDownloads = DownloadHistory::where('downloaded_at', '<', now()->subYear())->get();

        foreach ($oldDownloads as $download) {
            // Delete file if it exists
            if (Storage::disk('public')->exists($download->file_path)) {
                Storage::disk('public')->delete($download->file_path);
            }

            // Delete history record
            $download->delete();
        }

        return response()->json(['message' => 'Cleanup completed']);
    }
}
