<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Feedback;
use App\Models\Registration;

class FeedbackController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show feedback overview for organizers
     */
    public function organizerIndex(Request $request)
    {
        $user = auth()->user();

        // Get events organized by this user
        $query = Event::with(['organizer', 'feedback'])
            ->withCount(['feedback', 'feedback as approved_feedback_count' => function($q) {
                $q->where('is_approved', true);
            }, 'feedback as pending_feedback_count' => function($q) {
                $q->where('is_approved', false)->whereNull('approved_at');
            }]);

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
            'events_with_feedback' => $user->isAdmin() ?
                Event::whereHas('feedback')->count() :
                Event::where('organizer_id', $user->id)->whereHas('feedback')->count(),
            'total_feedback' => $user->isAdmin() ?
                Feedback::count() :
                Feedback::whereHas('event', function($q) use ($user) {
                    $q->where('organizer_id', $user->id);
                })->count(),
            'pending_feedback' => $user->isAdmin() ?
                Feedback::pending()->count() :
                Feedback::whereHas('event', function($q) use ($user) {
                    $q->where('organizer_id', $user->id);
                })->pending()->count(),
        ];

        return view('feedback.organizer-index', compact('events', 'stats'));
    }

    /**
     * Display feedback for an event
     */
    public function index(Event $event, Request $request)
    {
        $query = $event->feedback()->with(['user', 'moderatedBy'])->approved();

        // Filter by rating
        if ($request->filled('rating')) {
            $query->byRating($request->rating);
        }

        // Filter by comments only
        if ($request->filled('with_comments')) {
            $query->withComment();
        }

        $feedback = $query->orderBy('created_at', 'desc')->paginate(10);

        $stats = [
            'total' => $event->feedback()->approved()->count(),
            'average_rating' => round($event->feedback()->approved()->avg('rating'), 1),
            'rating_distribution' => [
                5 => $event->feedback()->approved()->byRating(5)->count(),
                4 => $event->feedback()->approved()->byRating(4)->count(),
                3 => $event->feedback()->approved()->byRating(3)->count(),
                2 => $event->feedback()->approved()->byRating(2)->count(),
                1 => $event->feedback()->approved()->byRating(1)->count(),
            ]
        ];

        // Check if current user can leave feedback
        $canLeaveFeedback = false;
        $existingFeedback = null;

        if (auth()->check()) {
            // Check if user attended the event
            $attended = $event->attendance()
                ->where('user_id', auth()->id())
                ->where('status', 'present')
                ->exists();

            if ($attended) {
                $existingFeedback = $event->feedback()
                    ->where('user_id', auth()->id())
                    ->first();

                $canLeaveFeedback = !$existingFeedback;
            }
        }

        return view('feedback.index', compact('event', 'feedback', 'stats', 'canLeaveFeedback', 'existingFeedback'));
    }

    /**
     * Show feedback form
     */
    public function create(Event $event)
    {
        // Check if event has ended
        if ($event->event_date->isFuture() || ($event->end_time && now()->lt($event->event_date->format('Y-m-d') . ' ' . $event->end_time))) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Feedback is only available after the event has ended.');
        }

        // Check if user attended the event
        $attended = $event->attendance()
            ->where('user_id', auth()->id())
            ->where('status', 'present')
            ->exists();

        if (!$attended) {
            return redirect()->route('events.show', $event)
                ->with('error', 'You can only provide feedback for events you attended.');
        }

        // Check if user already provided feedback
        $existingFeedback = $event->feedback()
            ->where('user_id', auth()->id())
            ->first();

        if ($existingFeedback) {
            return redirect()->route('events.feedback.index', $event)
                ->with('info', 'You have already provided feedback for this event.')
                ->with('existing_feedback', $existingFeedback);
        }

        return view('feedback.create', compact('event'));
    }

    /**
     * Store feedback
     */
    public function store(Request $request, Event $event)
    {
        // Check if user attended the event
        $attended = $event->attendance()
            ->where('user_id', auth()->id())
            ->where('status', 'present')
            ->exists();

        if (!$attended) {
            return redirect()->route('events.show', $event)
                ->with('error', 'You can only provide feedback for events you attended.');
        }

        // Check if user already provided feedback
        $existingFeedback = $event->feedback()
            ->where('user_id', auth()->id())
            ->first();

        if ($existingFeedback) {
            return redirect()->route('feedback.index', $event)
                ->with('error', 'You have already provided feedback for this event.');
        }

        $request->validate([
            'overall_rating' => 'required|integer|min:1|max:5',
            'content_rating' => 'required|integer|min:1|max:5',
            'organization_rating' => 'required|integer|min:1|max:5',
            'venue_rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'suggestions' => 'nullable|string|max:500',
            'is_anonymous' => 'boolean',
            'recommend_event' => 'required|boolean',
        ]);

        // Calculate average rating
        $averageRating = ($request->overall_rating + $request->content_rating +
                         $request->organization_rating + $request->venue_rating) / 4;

        Feedback::create([
            'user_id' => auth()->id(),
            'event_id' => $event->id,
            'rating' => $request->overall_rating,
            'comments' => $request->comment,
            'ratings_breakdown' => [
                'overall' => $request->overall_rating,
                'content' => $request->content_rating,
                'organization' => $request->organization_rating,
                'venue' => $request->venue_rating,
            ],
            'is_anonymous' => $request->boolean('is_anonymous'),
            'is_approved' => false, // Pending moderation
        ]);

        return redirect()->route('events.feedback.index', $event)
            ->with('success', 'Thank you for your detailed feedback! It will be reviewed before being published.');
    }

    /**
     * Show feedback management for organizers/admins
     */
    public function manage(Event $event, Request $request)
    {
        $this->authorize('manageRegistrations', $event);

        $query = $event->feedback()->with(['user', 'moderatedBy']);

        // Filter by status
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'approved':
                    $query->approved();
                    break;
                case 'pending':
                    $query->pending();
                    break;
                case 'rejected':
                    $query->rejected();
                    break;
            }
        }

        $feedback = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'total' => $event->feedback()->count(),
            'approved' => $event->feedback()->approved()->count(),
            'pending' => $event->feedback()->pending()->count(),
            'rejected' => $event->feedback()->rejected()->count(),
            'average_rating' => round($event->feedback()->approved()->avg('rating'), 1),
        ];

        return view('feedback.manage', compact('event', 'feedback', 'stats'));
    }

    /**
     * Approve feedback
     */
    public function approve(Event $event, Feedback $feedback)
    {
        $this->authorize('manageRegistrations', $event);

        if ($feedback->event_id !== $event->id) {
            abort(404);
        }

        $feedback->update([
            'is_approved' => true,
            'moderated_by' => auth()->id(),
            'moderated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Feedback approved successfully.');
    }

    /**
     * Reject feedback
     */
    public function reject(Event $event, Feedback $feedback)
    {
        $this->authorize('manageRegistrations', $event);

        if ($feedback->event_id !== $event->id) {
            abort(404);
        }

        $feedback->update([
            'is_approved' => false,
            'moderated_by' => auth()->id(),
            'moderated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Feedback rejected successfully.');
    }

    /**
     * Delete feedback
     */
    public function destroy(Event $event, Feedback $feedback)
    {
        $this->authorize('manageRegistrations', $event);

        if ($feedback->event_id !== $event->id) {
            abort(404);
        }

        $feedback->delete();

        return redirect()->back()->with('success', 'Feedback deleted successfully.');
    }

    /**
     * Bulk moderate feedback
     */
    public function bulkModerate(Request $request, Event $event)
    {
        $this->authorize('manageRegistrations', $event);

        $request->validate([
            'action' => 'required|in:approve,reject,delete',
            'feedback_ids' => 'required|array',
            'feedback_ids.*' => 'exists:feedback,id',
        ]);

        $feedbackItems = Feedback::whereIn('id', $request->feedback_ids)
            ->where('event_id', $event->id)
            ->get();

        $count = 0;
        foreach ($feedbackItems as $feedback) {
            switch ($request->action) {
                case 'approve':
                    $feedback->update([
                        'is_approved' => true,
                        'moderated_by' => auth()->id(),
                        'moderated_at' => now(),
                    ]);
                    $count++;
                    break;
                case 'reject':
                    $feedback->update([
                        'is_approved' => false,
                        'moderated_by' => auth()->id(),
                        'moderated_at' => now(),
                    ]);
                    $count++;
                    break;
                case 'delete':
                    $feedback->delete();
                    $count++;
                    break;
            }
        }

        $actionText = [
            'approve' => 'approved',
            'reject' => 'rejected',
            'delete' => 'deleted',
        ];

        return redirect()->back()->with('success', "Successfully {$actionText[$request->action]} {$count} feedback items.");
    }

    /**
     * Show participant feedback page
     */
    public function participantIndex()
    {
        $user = auth()->user();

        // Get events the user has registered for
        $registeredEvents = Event::whereHas('registrations', function($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->where('status', 'confirmed');
        })->with(['feedback' => function($query) use ($user) {
            $query->where('user_id', $user->id);
        }])->orderBy('event_date', 'desc')->get();

        // Get user's feedback
        $userFeedback = Feedback::where('user_id', $user->id)
            ->with('event')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('feedback.participant-index', compact('registeredEvents', 'userFeedback'));
    }

    /**
     * Submit participant feedback
     */
    public function participantSubmit(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $user = auth()->user();
        $event = Event::findOrFail($request->event_id);

        // Check if user is registered for this event
        $registration = Registration::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->where('status', 'confirmed')
            ->first();

        if (!$registration) {
            return redirect()->back()->with('error', 'You must be registered for this event to leave feedback.');
        }

        // Check if user already left feedback
        $existingFeedback = Feedback::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->first();

        if ($existingFeedback) {
            return redirect()->back()->with('error', 'You have already submitted feedback for this event.');
        }

        Feedback::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'rating' => $request->rating,
            'comments' => $request->comment,
            'is_approved' => false, // Pending moderation
        ]);

        return redirect()->back()->with('success', 'Thank you for your feedback! It will be reviewed before being published.');
    }

    /**
     * Edit participant feedback
     */
    public function participantEdit(Feedback $feedback)
    {
        if ($feedback->user_id !== auth()->id()) {
            abort(403);
        }

        return view('feedback.participant-edit', compact('feedback'));
    }

    /**
     * Delete participant feedback
     */
    public function participantDelete(Feedback $feedback)
    {
        if ($feedback->user_id !== auth()->id()) {
            abort(403);
        }

        $feedback->delete();
        return redirect()->route('participant.feedback')->with('success', 'Feedback deleted successfully.');
    }

    /**
     * Public feedback page - show approved feedback for all events
     */
    public function publicIndex(Request $request)
    {
        $query = Feedback::with(['event', 'user'])
            ->where('is_approved', true)
            ->whereNotNull('approved_at');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('comment', 'like', "%{$search}%")
                  ->orWhereHas('event', function($eventQuery) use ($search) {
                      $eventQuery->where('title', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        // Filter by event category
        if ($request->filled('category')) {
            $query->whereHas('event', function($eventQuery) use ($request) {
                $eventQuery->where('category', $request->category);
            });
        }

        $feedback = $query->orderBy('approved_at', 'desc')->paginate(12);

        $categories = Event::select('category')->distinct()->pluck('category');

        $stats = [
            'total_feedback' => Feedback::where('is_approved', true)->count(),
            'average_rating' => round(Feedback::where('is_approved', true)->avg('rating'), 1),
            'five_star_count' => Feedback::where('is_approved', true)->where('rating', 5)->count(),
            'recent_count' => Feedback::where('is_approved', true)
                ->where('approved_at', '>=', now()->subDays(30))->count(),
        ];

        return view('feedback.public', compact('feedback', 'categories', 'stats'));
    }
}
