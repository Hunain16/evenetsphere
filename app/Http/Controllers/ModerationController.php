<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MediaGallery;
use App\Models\Feedback;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ModerationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Show moderation dashboard
     */
    public function index(Request $request)
    {
        // Get pending items counts
        $stats = [
            'pending_media' => MediaGallery::where('status', 'pending')->count(),
            'pending_feedback' => Feedback::pending()->count(),
            'reported_content' => 0, // Placeholder for future reporting system
            'total_moderated_today' => $this->getTodayModerationCount(),
        ];

        // Get recent moderation activities
        $recentActivities = collect()
            ->merge(
                MediaGallery::with(['event', 'moderatedBy'])
                    ->whereIn('status', ['approved', 'rejected'])
                    ->whereNotNull('moderated_at')
                    ->orderBy('moderated_at', 'desc')
                    ->limit(5)
                    ->get()
                    ->map(function($item) {
                        return [
                            'type' => 'media',
                            'action' => $item->status,
                            'content' => $item->file_name,
                            'event' => $item->event->title,
                            'moderator' => $item->moderatedBy->name ?? 'System',
                            'timestamp' => $item->moderated_at,
                        ];
                    })
            )
            ->merge(
                Feedback::with(['event', 'approvedBy'])
                    ->where(function($query) {
                        $query->where('is_approved', true)->orWhere('is_approved', false);
                    })
                    ->whereNotNull('approved_at')
                    ->orderBy('approved_at', 'desc')
                    ->limit(5)
                    ->get()
                    ->map(function($item) {
                        return [
                            'type' => 'feedback',
                            'action' => $item->is_approved ? 'approved' : 'rejected',
                            'content' => substr($item->comments ?? '', 0, 50) . '...',
                            'event' => $item->event->title,
                            'moderator' => $item->approvedBy->name ?? 'System',
                            'timestamp' => $item->approved_at,
                        ];
                    })
            )
            ->sortByDesc('timestamp')
            ->take(10);

        return view('moderation.index', compact('stats', 'recentActivities'));
    }

    /**
     * Show media moderation queue
     */
    public function mediaQueue(Request $request)
    {
        $query = MediaGallery::with(['event', 'uploadedBy', 'moderatedBy'])
            ->where('status', 'pending');

        // Apply filters
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('file_type')) {
            $query->where('file_type', $request->file_type);
        }

        $pendingMedia = $query->orderBy('created_at', 'asc')->paginate(20);

        // Get filter options
        $events = Event::whereHas('mediaGallery', function($q) {
            $q->where('status', 'pending');
        })->select('id', 'title')->get();

        return view('moderation.media-queue', compact('pendingMedia', 'events'));
    }

    /**
     * Show feedback moderation queue
     */
    public function feedbackQueue(Request $request)
    {
        $query = Feedback::with(['event', 'user', 'approvedBy'])
            ->pending();

        // Apply filters
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('rating')) {
            $query->where('overall_rating', $request->rating);
        }

        $pendingFeedback = $query->orderBy('created_at', 'asc')->paginate(20);

        // Get filter options
        $events = Event::whereHas('feedback', function($q) {
            $q->pending();
        })->select('id', 'title')->get();

        return view('moderation.feedback-queue', compact('pendingFeedback', 'events'));
    }

    /**
     * Approve media
     */
    public function approveMedia(MediaGallery $media)
    {
        $media->update([
            'status' => 'approved',
            'moderated_by' => auth()->id(),
            'moderated_at' => now(),
            'rejection_reason' => null,
        ]);

        return redirect()->back()->with('success', 'Media approved successfully.');
    }

    /**
     * Reject media
     */
    public function rejectMedia(Request $request, MediaGallery $media)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $media->update([
            'status' => 'rejected',
            'moderated_by' => auth()->id(),
            'moderated_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->back()->with('success', 'Media rejected with reason provided.');
    }

    /**
     * Approve feedback
     */
    public function approveFeedback(Feedback $feedback)
    {
        $feedback->update([
            'status' => 'approved',
            'moderated_by' => auth()->id(),
            'moderated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Feedback approved successfully.');
    }

    /**
     * Reject feedback
     */
    public function rejectFeedback(Request $request, Feedback $feedback)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $feedback->update([
            'status' => 'rejected',
            'moderated_by' => auth()->id(),
            'moderated_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->back()->with('success', 'Feedback rejected with reason provided.');
    }

    /**
     * Bulk approve media
     */
    public function bulkApproveMedia(Request $request)
    {
        $request->validate([
            'media_ids' => 'required|array',
            'media_ids.*' => 'exists:media_gallery,id',
        ]);

        MediaGallery::whereIn('id', $request->media_ids)
            ->update([
                'status' => 'approved',
                'moderated_by' => auth()->id(),
                'moderated_at' => now(),
                'rejection_reason' => null,
            ]);

        $count = count($request->media_ids);
        return redirect()->back()->with('success', "Approved {$count} media items successfully.");
    }

    /**
     * Bulk reject media
     */
    public function bulkRejectMedia(Request $request)
    {
        $request->validate([
            'media_ids' => 'required|array',
            'media_ids.*' => 'exists:media_gallery,id',
            'rejection_reason' => 'required|string|max:500',
        ]);

        MediaGallery::whereIn('id', $request->media_ids)
            ->update([
                'status' => 'rejected',
                'moderated_by' => auth()->id(),
                'moderated_at' => now(),
                'rejection_reason' => $request->rejection_reason,
            ]);

        $count = count($request->media_ids);
        return redirect()->back()->with('success', "Rejected {$count} media items with reason provided.");
    }

    /**
     * Get today's moderation count
     */
    private function getTodayModerationCount()
    {
        $today = now()->startOfDay();

        $mediaCount = MediaGallery::whereIn('status', ['approved', 'rejected'])
            ->where('moderated_at', '>=', $today)
            ->count();

        $feedbackCount = Feedback::where(function($query) {
                $query->where('is_approved', true)->orWhere('is_approved', false);
            })
            ->whereNotNull('approved_at')
            ->where('approved_at', '>=', $today)
            ->count();

        return $mediaCount + $feedbackCount;
    }

    /**
     * Show moderation history
     */
    public function history(Request $request)
    {
        $query = collect();

        // Get media moderation history
        $mediaHistory = MediaGallery::with(['event', 'moderatedBy'])
            ->whereIn('status', ['approved', 'rejected'])
            ->whereNotNull('moderated_at');

        // Get feedback moderation history
        $feedbackHistory = Feedback::with(['event', 'moderatedBy'])
            ->whereIn('status', ['approved', 'rejected'])
            ->whereNotNull('moderated_at');

        // Apply date filter
        if ($request->filled('date_from')) {
            $mediaHistory->where('moderated_at', '>=', $request->date_from);
            $feedbackHistory->where('moderated_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $mediaHistory->where('moderated_at', '<=', $request->date_to . ' 23:59:59');
            $feedbackHistory->where('moderated_at', '<=', $request->date_to . ' 23:59:59');
        }

        // Apply moderator filter
        if ($request->filled('moderator_id')) {
            $mediaHistory->where('moderated_by', $request->moderator_id);
            $feedbackHistory->where('moderated_by', $request->moderator_id);
        }

        // Combine and paginate results
        $history = collect()
            ->merge($mediaHistory->get()->map(function($item) {
                return [
                    'id' => $item->id,
                    'type' => 'media',
                    'content' => $item->file_name,
                    'event' => $item->event->title,
                    'status' => $item->status,
                    'moderator' => $item->moderatedBy->name ?? 'System',
                    'moderated_at' => $item->moderated_at,
                    'rejection_reason' => $item->rejection_reason,
                ];
            }))
            ->merge($feedbackHistory->get()->map(function($item) {
                return [
                    'id' => $item->id,
                    'type' => 'feedback',
                    'content' => substr($item->comment, 0, 100) . '...',
                    'event' => $item->event->title,
                    'status' => $item->status,
                    'moderator' => $item->moderatedBy->name ?? 'System',
                    'moderated_at' => $item->moderated_at,
                    'rejection_reason' => $item->rejection_reason,
                ];
            }))
            ->sortByDesc('moderated_at');

        // Get moderators for filter
        $moderators = User::whereHas('moderatedMedia')
            ->orWhereHas('moderatedFeedback')
            ->select('id', 'name')
            ->distinct()
            ->get();

        return view('moderation.history', compact('history', 'moderators'));
    }
}
