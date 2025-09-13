<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Event;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display organizer's wishlist management
     */
    public function organizerIndex()
    {
        $user = auth()->user();

        // Get events that are wishlisted by users for this organizer's events
        $wishlistedEventsQuery = Event::where('organizer_id', $user->id)
            ->withCount('wishlists')
            ->whereHas('wishlists')
            ->orderBy('wishlists_count', 'desc');

        $wishlistedEvents = $wishlistedEventsQuery->paginate(12);

        $stats = [
            'total_wishlisted' => Wishlist::whereHas('event', function($q) use ($user) {
                $q->where('organizer_id', $user->id);
            })->count(),
            'events_with_wishlists' => Event::where('organizer_id', $user->id)
                ->has('wishlists')->count(),
            'avg_wishlists_per_event' => $this->calculateAverageWishlistsPerEvent($user->id),
        ];

        return view('organizer.wishlist.index', compact('wishlistedEvents', 'stats'));
    }

    private function calculateAverageWishlistsPerEvent($organizerId)
    {
        $totalEvents = Event::where('organizer_id', $organizerId)->count();
        if ($totalEvents == 0) {
            return 0;
        }

        $totalWishlists = Wishlist::whereHas('event', function($q) use ($organizerId) {
            $q->where('organizer_id', $organizerId);
        })->count();

        return round($totalWishlists / $totalEvents, 2);
    }

    /**
     * Display user's wishlist
     */
    public function index()
    {
        $user = auth()->user();
        $wishlistedEvents = $user->wishlistedEvents()
            ->with(['organizer', 'registrations'])
            ->orderBy('wishlists.created_at', 'desc')
            ->paginate(12);

        return view('wishlist.index', compact('wishlistedEvents'));
    }

    /**
     * Add event to wishlist
     */
    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id'
        ]);

        $user = auth()->user();
        $eventId = $request->event_id;

        // Check if already in wishlist
        $exists = Wishlist::where('user_id', $user->id)
            ->where('event_id', $eventId)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Event is already in your wishlist'
            ], 400);
        }

        // Add to wishlist
        Wishlist::create([
            'user_id' => $user->id,
            'event_id' => $eventId
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Event added to wishlist successfully'
        ]);
    }

    /**
     * Remove event from wishlist
     */
    public function destroy(Event $event)
    {
        $user = auth()->user();
        
        $wishlistItem = Wishlist::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->first();

        if (!$wishlistItem) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found in wishlist'
            ], 404);
        }

        $wishlistItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event removed from wishlist successfully'
        ]);
    }

    /**
     * Toggle wishlist status
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id'
        ]);

        $user = auth()->user();
        $eventId = $request->event_id;

        $wishlistItem = Wishlist::where('user_id', $user->id)
            ->where('event_id', $eventId)
            ->first();

        if ($wishlistItem) {
            // Remove from wishlist
            $wishlistItem->delete();
            $action = 'removed';
            $inWishlist = false;
        } else {
            // Add to wishlist
            Wishlist::create([
                'user_id' => $user->id,
                'event_id' => $eventId
            ]);
            $action = 'added';
            $inWishlist = true;
        }

        return response()->json([
            'success' => true,
            'action' => $action,
            'in_wishlist' => $inWishlist,
            'message' => "Event {$action} " . ($action === 'added' ? 'to' : 'from') . " wishlist successfully"
        ]);
    }

    /**
     * Check if event is in user's wishlist
     */
    public function check(Event $event)
    {
        $user = auth()->user();
        
        $inWishlist = Wishlist::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->exists();

        return response()->json([
            'in_wishlist' => $inWishlist
        ]);
    }

    /**
     * Share wishlist
     */
    public function share()
    {
        $user = auth()->user();
        $wishlistedEvents = $user->wishlistedEvents()
            ->with(['organizer'])
            ->get();

        // Generate shareable link (you can implement token-based sharing)
        $shareToken = base64_encode($user->id . '-' . time());
        
        return response()->json([
            'success' => true,
            'share_url' => route('wishlist.public', $shareToken),
            'events_count' => $wishlistedEvents->count()
        ]);
    }

    /**
     * Public wishlist view (for sharing)
     */
    public function publicView($token)
    {
        try {
            $decoded = base64_decode($token);
            $parts = explode('-', $decoded);
            $userId = $parts[0] ?? null;

            if (!$userId) {
                abort(404);
            }

            $user = \App\Models\User::findOrFail($userId);
            $wishlistedEvents = $user->wishlistedEvents()
                ->with(['organizer'])
                ->where('status', 'published')
                ->get();

            return view('wishlist.public', compact('wishlistedEvents', 'user'));
        } catch (\Exception $e) {
            abort(404);
        }
    }
}
