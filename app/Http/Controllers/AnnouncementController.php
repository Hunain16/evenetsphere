<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\Event;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AnnouncementNotification;
use App\Models\User;

class AnnouncementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
        // Remove role middleware from controller since routes handle it
    }

    /**
     * Display announcements for organizers
     */
    public function organizerIndex(Request $request)
    {
        $user = auth()->user();

        // Get announcements for organizer's events
        $query = Announcement::with(['event', 'createdBy'])
            ->whereHas('event', function ($q) use ($user) {
                $q->where('organizer_id', $user->id);
            })
            ->orWhere('created_by', $user->id)
            ->orderBy('created_at', 'desc');

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $announcements = $query->paginate(15);

        $stats = [
            'total' => Announcement::where('created_by', $user->id)->count(),
            'active' => Announcement::where('created_by', $user->id)->where('is_active', true)->count(),
            'scheduled' => Announcement::where('created_by', $user->id)->where('published_at', '>', now())->count(),
            'expired' => Announcement::where('created_by', $user->id)->where('expires_at', '<', now())->count(),
        ];

        return view('organizer.announcements.index', compact('announcements', 'stats'));
    }

    /**
     * Display announcements
     */
    public function index(Request $request)
    {
        $query = Announcement::with(['event', 'createdBy'])
            ->active()
            ->published()
            ->orderBy('priority', 'desc')
            ->orderBy('published_at', 'desc');

        // Filter by type
        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->byPriority($request->priority);
        }

        // Filter by audience
        if (auth()->check()) {
            $userRole = auth()->user()->role;
            $query->forAudience($userRole);
        } else {
            $query->forAudience('visitor');
        }

        $announcements = $query->paginate(10);

        return view('announcements.index', compact('announcements'));
    }

    /**
     * Show announcement details
     */
    public function show(Announcement $announcement)
    {
        if (!$announcement->isActive() || !$announcement->isPublished()) {
            abort(404);
        }

        return view('announcements.show', compact('announcement'));
    }

    /**
     * Show admin announcements management
     */
    public function manage(Request $request)
    {
        $query = Announcement::with(['event', 'createdBy'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'active':
                    $query->active()->published();
                    break;
                case 'scheduled':
                    $query->where('published_at', '>', now());
                    break;
                case 'expired':
                    $query->where('expires_at', '<', now());
                    break;
                case 'inactive':
                    $query->where('is_active', false);
                    break;
            }
        }

        $announcements = $query->paginate(15);
        $stats = [
            'total' => Announcement::count(),
            'active' => Announcement::active()->published()->count(),
            'scheduled' => Announcement::where('published_at', '>', now())->count(),
            'expired' => Announcement::where('expires_at', '<', now())->count(),
        ];

        return view('announcements.manage', compact('announcements', 'stats'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $events = Event::where('status', 'published')
            ->orderBy('start_date', 'desc')
            ->get();

        return view('announcements.create', compact('events'));
    }

    /**
     * Store new announcement
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:general,event,system,emergency',
            'priority' => 'required|in:low,normal,high,urgent',
            'target_audience' => 'required|array',
            'target_audience.*' => 'in:all,admin,organizer,participant,visitor',
            'event_id' => 'nullable|exists:events,id',
            'published_at' => 'nullable|date|after_or_equal:now',
            'expires_at' => 'nullable|date|after:published_at',
            'send_notification' => 'boolean',
        ]);

        $announcement = Announcement::create([
            'title' => $request->title,
            'content' => $request->content,
            'type' => $request->type,
            'priority' => $request->priority,
            'target_audience' => $request->target_audience,
            'event_id' => $request->event_id,
            'created_by' => auth()->id(),
            'published_at' => $request->published_at ?? now(),
            'expires_at' => $request->expires_at,
            'is_active' => true,
        ]);

        // Send notifications if requested
        if ($request->send_notification) {
            $this->sendAnnouncementNotifications($announcement);
        }

        return redirect()->route('announcements.manage')
            ->with('success', 'Announcement created successfully.');
    }

    /**
     * Show edit form
     */
    public function edit(Announcement $announcement)
    {
        $events = Event::where('status', 'published')
            ->orderBy('start_date', 'desc')
            ->get();

        return view('announcements.edit', compact('announcement', 'events'));
    }

    /**
     * Update announcement
     */
    public function update(Request $request, Announcement $announcement)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:general,event,system,emergency',
            'priority' => 'required|in:low,normal,high,urgent',
            'target_audience' => 'required|array',
            'target_audience.*' => 'in:all,admin,organizer,participant,visitor',
            'event_id' => 'nullable|exists:events,id',
            'published_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:published_at',
            'is_active' => 'boolean',
        ]);

        $announcement->update($request->only([
            'title', 'content', 'type', 'priority', 'target_audience',
            'event_id', 'published_at', 'expires_at', 'is_active'
        ]));

        return redirect()->route('announcements.manage')
            ->with('success', 'Announcement updated successfully.');
    }

    /**
     * Delete announcement
     */
    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('announcements.manage')
            ->with('success', 'Announcement deleted successfully.');
    }

    /**
     * Toggle announcement status
     */
    public function toggleStatus(Announcement $announcement)
    {
        $announcement->update(['is_active' => !$announcement->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $announcement->is_active,
            'message' => $announcement->is_active ? 'Announcement activated' : 'Announcement deactivated'
        ]);
    }

    /**
     * Send announcement notifications
     */
    private function sendAnnouncementNotifications(Announcement $announcement)
    {
        $targetAudiences = $announcement->target_audience;

        if (in_array('all', $targetAudiences)) {
            $users = User::where('is_active', true)->get();
        } else {
            $users = User::where('is_active', true)
                ->whereIn('role', $targetAudiences)
                ->get();
        }

        foreach ($users as $user) {
            $user->notify(new AnnouncementNotification($announcement));
        }
    }
}
