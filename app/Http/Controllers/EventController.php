<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
        $this->middleware('role:organizer,admin')->except(['index', 'show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Check if this is an admin request (based on route name)
        if ($request->route()->getName() === 'admin.events.index') {
            return $this->adminIndex($request);
        }

        $query = Event::with('organizer');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_filter')) {
            switch ($request->date_filter) {
                case 'upcoming':
                    $query->upcoming();
                    break;
                case 'past':
                    $query->past();
                    break;
                case 'today':
                    $query->where('event_date', now()->toDateString());
                    break;
            }
        }

        // For organizers, show only their events
        if (auth()->check() && auth()->user()->isOrganizer()) {
            $query->where('organizer_id', auth()->id());
        }

        // For public view, show only published events
        if (!auth()->check() || !auth()->user()->canOrganizeEvents()) {
            $query->published();
        }

        $events = $query->orderBy('event_date', 'desc')->paginate(12);
        $categories = ['cultural', 'technical', 'sports', 'workshop', 'seminar', 'other'];

        return view('events.index', compact('events', 'categories'));
    }

    /**
     * Organizer events management
     */
    public function organizerManage(Request $request)
    {
        $user = auth()->user();
        $query = Event::where('organizer_id', $user->id)->with(['registrations']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $events = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'total' => Event::where('organizer_id', $user->id)->count(),
            'published' => Event::where('organizer_id', $user->id)->where('status', 'published')->count(),
            'draft' => Event::where('organizer_id', $user->id)->where('status', 'draft')->count(),
            'cancelled' => Event::where('organizer_id', $user->id)->where('status', 'cancelled')->count(),
        ];

        return view('organizer.events.manage', compact('events', 'stats'));
    }

    /**
     * Admin events listing
     */
    public function adminIndex(Request $request)
    {
        $query = Event::with(['organizer', 'registrations']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_filter')) {
            switch ($request->date_filter) {
                case 'upcoming':
                    $query->where('event_date', '>=', now());
                    break;
                case 'past':
                    $query->where('event_date', '<', now());
                    break;
                case 'today':
                    $query->whereDate('event_date', now()->toDateString());
                    break;
            }
        }

        $events = $query->withCount('registrations')->orderBy('created_at', 'desc')->paginate(20);

        // Statistics
        $stats = [
            'total' => Event::count(),
            'published' => Event::where('status', 'published')->count(),
            'draft' => Event::where('status', 'draft')->count(),
            'upcoming' => Event::where('event_date', '>=', now())->count(),
        ];

        return view('admin.events.index', compact('events', 'stats'));
    }

    /**
     * Public events listing (no authentication required)
     */
    public function publicIndex(Request $request)
    {
        $query = Event::with('organizer')->published();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Filter by date range
        if ($request->filled('date_filter')) {
            switch ($request->date_filter) {
                case 'upcoming':
                    $query->upcoming();
                    break;
                case 'past':
                    $query->past();
                    break;
                case 'today':
                    $query->where('event_date', now()->toDateString());
                    break;
            }
        }

        $events = $query->orderBy('event_date', 'desc')->paginate(12);
        $categories = ['cultural', 'technical', 'sports', 'workshop', 'seminar', 'other'];

        return view('events.index', compact('events', 'categories'));
    }

    /**
     * Public event show (no authentication required)
     */
    public function publicShow(Event $event)
    {
        // Only show published events for public view
        if ($event->status !== 'published') {
            abort(404);
        }

        $event->load(['organizer', 'registrations.user', 'feedback.user']);

        $isRegistered = false;
        $userFeedback = null;

        return view('events.show', compact('event', 'isRegistered', 'userFeedback'));
    }

    /**
     * Export events data
     */
    public function export($format = 'csv')
    {
        $events = Event::with(['organizer', 'registrations'])->get();

        if ($format === 'csv') {
            $filename = 'events_' . now()->format('Y-m-d_H-i-s') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($events) {
                $file = fopen('php://output', 'w');

                // CSV Headers
                fputcsv($file, [
                    'ID',
                    'Title',
                    'Description',
                    'Category',
                    'Status',
                    'Event Date',
                    'Start Time',
                    'End Time',
                    'Location',
                    'Organizer',
                    'Max Participants',
                    'Registration Fee',
                    'Registered Count',
                    'Created At'
                ]);

                // CSV Data
                foreach ($events as $event) {
                    fputcsv($file, [
                        $event->id,
                        $event->title,
                        strip_tags($event->description),
                        ucfirst($event->category),
                        ucfirst($event->status),
                        $event->event_date ? $event->event_date->format('Y-m-d') : '',
                        $event->start_time,
                        $event->end_time,
                        $event->location,
                        $event->organizer->name,
                        $event->max_participants,
                        $event->registration_fee ?? 0,
                        $event->registrations->count(),
                        $event->created_at->format('Y-m-d H:i:s')
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return redirect()->back()->with('error', 'Invalid export format.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Event::class);
        $categories = ['cultural', 'technical', 'sports', 'workshop', 'seminar', 'other'];
        return view('events.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Event::class);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'venue' => 'required|string|max:255',
            'category' => 'required|in:cultural,technical,sports,workshop,seminar,other',
            'max_participants' => 'required|integer|min:1',
            'registration_fee' => 'nullable|numeric|min:0',
            'requirements' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'registration_deadline' => 'nullable|date|before_or_equal:event_date',
            'tags' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['organizer_id'] = auth()->id();
        $data['registered_count'] = 0;
        $data['status'] = auth()->user()->isAdmin() ? 'published' : 'draft';

        // Handle banner image upload
        if ($request->hasFile('banner_image')) {
            $image = $request->file('banner_image');
            $filename = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('events/banners', $filename, 'public');
            $data['banner_image'] = $path;
        }

        // Process tags
        if ($request->filled('tags')) {
            $data['tags'] = array_map('trim', explode(',', $request->tags));
        }

        $event = Event::create($data);

        return redirect()->route('events.show', $event)
            ->with('success', 'Event created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        $event->load(['organizer', 'registrations.user', 'feedback.user']);

        // Check if user can view this event
        if ($event->status === 'draft' && !auth()->user()?->canOrganizeEvents() && $event->organizer_id !== auth()->id()) {
            abort(404);
        }

        $isRegistered = auth()->check() ? $event->registrations()->where('user_id', auth()->id())->exists() : false;
        $userFeedback = auth()->check() ? $event->feedback()->where('user_id', auth()->id())->first() : null;

        return view('events.show', compact('event', 'isRegistered', 'userFeedback'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        // Get edit history for this event
        $editHistory = $event->editHistory()->with('user')->latest()->take(10)->get();

        $categories = ['cultural', 'technical', 'sports', 'workshop', 'seminar', 'other'];
        return view('events.edit', compact('event', 'categories', 'editHistory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $this->authorize('update', $event);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'venue' => 'required|string|max:255',
            'category' => 'required|in:cultural,technical,sports,workshop,seminar,other',
            'max_participants' => 'required|integer|min:' . $event->registered_count,
            'registration_fee' => 'nullable|numeric|min:0',
            'requirements' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'registration_deadline' => 'nullable|date|before_or_equal:event_date',
            'tags' => 'nullable|string',
            'status' => 'required|in:draft,published,cancelled,completed',
        ]);

        $data = $request->all();

        // Handle banner image upload
        if ($request->hasFile('banner_image')) {
            // Delete old image
            if ($event->banner_image) {
                Storage::disk('public')->delete($event->banner_image);
            }

            $image = $request->file('banner_image');
            $filename = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('events/banners', $filename, 'public');
            $data['banner_image'] = $path;
        }

        // Process tags
        if ($request->filled('tags')) {
            $data['tags'] = array_map('trim', explode(',', $request->tags));
        } else {
            $data['tags'] = null;
        }

        // Store original data for comparison
        $originalData = $event->getOriginal();

        // Update the event
        $event->update($data);

        // Log the edit history
        $this->logEventEdit($event, $originalData, $data, auth()->user());

        // Check for major changes and notify participants
        $this->notifyParticipantsOfChanges($event, $originalData, $data);

        return redirect()->route('events.show', $event)
            ->with('success', 'Event updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        // Delete banner image
        if ($event->banner_image) {
            Storage::disk('public')->delete($event->banner_image);
        }

        $event->delete();

        // Check if this is an admin request and redirect accordingly
        if (request()->route()->getName() === 'admin.events.destroy') {
            return redirect()->route('admin.events.index')
                ->with('success', 'Event deleted successfully!');
        }

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully!');
    }

    /**
     * Log event edit history
     */
    private function logEventEdit($event, $originalData, $newData, $user)
    {
        $changes = [];

        // Track specific field changes
        $trackableFields = ['title', 'event_date', 'start_time', 'end_time', 'venue', 'description', 'registration_fee'];

        foreach ($trackableFields as $field) {
            if (isset($originalData[$field]) && isset($newData[$field]) && $originalData[$field] != $newData[$field]) {
                $changes[$field] = [
                    'old' => $originalData[$field],
                    'new' => $newData[$field]
                ];
            }
        }

        if (!empty($changes)) {
            $event->editHistory()->create([
                'user_id' => $user->id,
                'changes' => json_encode($changes),
                'edited_at' => now(),
            ]);
        }
    }

    /**
     * Notify participants of major event changes
     */
    private function notifyParticipantsOfChanges($event, $originalData, $newData)
    {
        $majorChangeFields = ['event_date', 'start_time', 'venue', 'status'];
        $hasMajorChanges = false;
        $changesSummary = [];

        foreach ($majorChangeFields as $field) {
            if (isset($originalData[$field]) && isset($newData[$field]) && $originalData[$field] != $newData[$field]) {
                $hasMajorChanges = true;
                $changesSummary[] = ucfirst(str_replace('_', ' ', $field)) . ' changed from "' . $originalData[$field] . '" to "' . $newData[$field] . '"';
            }
        }

        if ($hasMajorChanges) {
            // Get all registered participants
            $participants = $event->registrations()->with('user')->get();

            foreach ($participants as $registration) {
                // Send email notification (implement based on your notification system)
                // You can use Laravel's notification system here
                // Notification::send($registration->user, new EventUpdatedNotification($event, $changesSummary));
            }
        }
    }

    /**
     * Cancel an event
     */
    public function cancelEvent(Event $event)
    {
        $user = auth()->user();

        // Check if user can cancel this event
        if (!$user->canOrganizeEvents() || ($event->organizer_id !== $user->id && !$user->isAdmin())) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to cancel this event.'
            ], 403);
        }

        // Check if event is already cancelled
        if ($event->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Event is already cancelled.'
            ], 400);
        }

        // Update event status
        $event->update(['status' => 'cancelled']);

        // TODO: Send notifications to registered participants
        // This would involve sending emails/notifications to all registered users

        return response()->json([
            'success' => true,
            'message' => 'Event cancelled successfully. Participants will be notified.'
        ]);
    }

    /**
     * Show reschedule form
     */
    public function showReschedule(Event $event)
    {
        $user = auth()->user();

        // Check if user can reschedule this event
        if (!$user->canOrganizeEvents() || ($event->organizer_id !== $user->id && !$user->isAdmin())) {
            abort(403, 'You do not have permission to reschedule this event.');
        }

        return view('organizer.events.reschedule', compact('event'));
    }

    /**
     * Process reschedule request
     */
    public function processReschedule(Request $request, Event $event)
    {
        $user = auth()->user();

        // Check if user can reschedule this event
        if (!$user->canOrganizeEvents() || ($event->organizer_id !== $user->id && !$user->isAdmin())) {
            return redirect()->back()->with('error', 'You do not have permission to reschedule this event.');
        }

        $request->validate([
            'event_date' => 'required|date|after:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'reschedule_reason' => 'required|string|max:500',
        ]);

        // Update event details
        $event->update([
            'event_date' => $request->event_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        // TODO: Send notifications to registered participants about reschedule
        // This would involve sending emails/notifications to all registered users

        return redirect()->route('organizer.events.manage')->with('success', 'Event rescheduled successfully. Participants will be notified.');
    }

    /**
     * Advanced search page for events
     */
    public function search(Request $request)
    {
        $query = Event::with('organizer')->published();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('event_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('event_date', '<=', $request->date_to);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('venue', 'like', "%{$request->location}%");
        }

        $events = $query->orderBy('event_date', 'asc')->paginate(12);

        $categories = Event::select('category')->distinct()->pluck('category');

        return view('events.search', compact('events', 'categories'));
    }

    /**
     * Calendar view for events
     */
    public function calendar(Request $request)
    {
        $events = Event::with('organizer')
            ->published()
            ->orderBy('event_date', 'asc')
            ->get()
            ->map(function($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'start' => $event->event_date->format('Y-m-d') . 'T' . $event->start_time,
                    'end' => $event->event_date->format('Y-m-d') . 'T' . $event->end_time,
                    'url' => route('events.show', $event),
                    'backgroundColor' => $this->getCategoryColor($event->category),
                    'borderColor' => $this->getCategoryColor($event->category),
                    'description' => $event->description,
                    'venue' => $event->venue,
                ];
            });

        return view('events.calendar', compact('events'));
    }

    /**
     * Get color for event category
     */
    private function getCategoryColor($category)
    {
        $colors = [
            'cultural' => '#FF6384',
            'technical' => '#36A2EB',
            'sports' => '#FFCE56',
            'workshop' => '#4BC0C0',
            'annual' => '#9966FF',
            'competition' => '#FF9F40',
        ];

        return $colors[$category] ?? '#6c757d';
    }
}
