<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\MediaGallery;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
// use Intervention\Image\Facades\Image; // Commented out to avoid GD dependency issues

class MediaGalleryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display media gallery for an event
     */
    public function index(Event $event, Request $request)
    {
        $query = $event->mediaGallery()->with('uploadedBy');

        // Filter by type
        if ($request->filled('type')) {
            if ($request->type === 'image') {
                $query->images();
            } elseif ($request->type === 'video') {
                $query->videos();
            }
        }

        // Filter by featured
        if ($request->filled('featured')) {
            $query->featured();
        }

        $media = $query->ordered()->paginate(12);
        $stats = [
            'total' => $event->mediaGallery()->count(),
            'images' => $event->mediaGallery()->images()->count(),
            'videos' => $event->mediaGallery()->videos()->count(),
            'featured' => $event->mediaGallery()->featured()->count(),
        ];

        return view('media.index', compact('event', 'media', 'stats'));
    }

    /**
     * Show upload form
     */
    public function create(Event $event)
    {
        $this->authorize('manageRegistrations', $event);
        return view('media.create', compact('event'));
    }

    /**
     * Store uploaded media
     */
    public function store(Request $request, Event $event)
    {
        $this->authorize('manageRegistrations', $event);

        $request->validate([
            'files.*' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:20480', // 20MB max
            'captions.*' => 'nullable|string|max:255',
        ]);

        $uploadedFiles = [];

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $index => $file) {
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $fileSize = $file->getSize();

                // Determine file type
                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                $videoExtensions = ['mp4', 'mov', 'avi'];

                if (in_array(strtolower($extension), $imageExtensions)) {
                    $fileType = 'image';
                } elseif (in_array(strtolower($extension), $videoExtensions)) {
                    $fileType = 'video';
                } else {
                    $fileType = 'document';
                }

                // Generate unique filename
                $filename = time() . '_' . Str::random(10) . '.' . $extension;
                $path = $file->storeAs('media/' . $event->id, $filename, 'public');

                // Create media record
                $media = MediaGallery::create([
                    'event_id' => $event->id,
                    'file_url' => $path,
                    'file_type' => $fileType,
                    'file_size' => $fileSize,
                    'original_name' => $originalName,
                    'caption' => $request->captions[$index] ?? null,
                    'uploaded_by' => auth()->id(),
                    'sort_order' => MediaGallery::where('event_id', $event->id)->max('sort_order') + 1,
                ]);

                $uploadedFiles[] = $media;
            }
        }

        return redirect()->route('media.index', $event)
            ->with('success', 'Uploaded ' . count($uploadedFiles) . ' files successfully.');
    }

    /**
     * Update media item
     */
    public function update(Request $request, Event $event, MediaGallery $media)
    {
        $this->authorize('manageRegistrations', $event);

        if ($media->event_id !== $event->id) {
            abort(404);
        }

        $request->validate([
            'caption' => 'nullable|string|max:255',
            'is_featured' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $media->update($request->only(['caption', 'is_featured', 'sort_order']));

        return redirect()->back()->with('success', 'Media updated successfully.');
    }

    /**
     * Delete media item
     */
    public function destroy(Event $event, MediaGallery $media)
    {
        $this->authorize('manageRegistrations', $event);

        if ($media->event_id !== $event->id) {
            abort(404);
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($media->file_url)) {
            Storage::disk('public')->delete($media->file_url);
        }

        $media->delete();

        return redirect()->back()->with('success', 'Media deleted successfully.');
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Event $event, MediaGallery $media)
    {
        $this->authorize('manageRegistrations', $event);

        if ($media->event_id !== $event->id) {
            abort(404);
        }

        $media->update(['is_featured' => !$media->is_featured]);

        return response()->json([
            'success' => true,
            'is_featured' => $media->is_featured,
            'message' => $media->is_featured ? 'Added to featured' : 'Removed from featured'
        ]);
    }

    /**
     * Bulk operations
     */
    public function bulkAction(Request $request, Event $event)
    {
        $this->authorize('manageRegistrations', $event);

        $request->validate([
            'action' => 'required|in:delete,feature,unfeature',
            'media_ids' => 'required|array',
            'media_ids.*' => 'exists:media_galleries,id',
        ]);

        $mediaItems = MediaGallery::whereIn('id', $request->media_ids)
            ->where('event_id', $event->id)
            ->get();

        $count = 0;
        foreach ($mediaItems as $media) {
            switch ($request->action) {
                case 'delete':
                    if (Storage::disk('public')->exists($media->file_url)) {
                        Storage::disk('public')->delete($media->file_url);
                    }
                    $media->delete();
                    $count++;
                    break;
                case 'feature':
                    $media->update(['is_featured' => true]);
                    $count++;
                    break;
                case 'unfeature':
                    $media->update(['is_featured' => false]);
                    $count++;
                    break;
            }
        }

        $actionText = [
            'delete' => 'deleted',
            'feature' => 'featured',
            'unfeature' => 'unfeatured',
        ];

        return redirect()->back()->with('success', "Successfully {$actionText[$request->action]} {$count} items.");
    }

    /**
     * Download media file
     */
    public function download(Event $event, MediaGallery $media)
    {
        if ($media->event_id !== $event->id) {
            abort(404);
        }

        if (!Storage::disk('public')->exists($media->file_url)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        return Storage::disk('public')->download($media->file_url, $media->original_name);
    }

    /**
     * Display main media gallery page
     */
    public function gallery(Request $request)
    {
        $query = MediaGallery::with(['event', 'uploadedBy']);

        // Filter by category
        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereHas('event', function($q) use ($request) {
                $q->where('category', $request->category);
            });
        }

        // Filter by type
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('file_type', $request->type);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('caption', 'like', "%{$search}%")
                  ->orWhere('original_name', 'like', "%{$search}%")
                  ->orWhereHas('event', function($eventQuery) use ($search) {
                      $eventQuery->where('title', 'like', "%{$search}%");
                  });
            });
        }

        // Sort
        $sortBy = $request->get('sort', 'newest');
        switch ($sortBy) {
            case 'oldest':
                $query->oldest();
                break;
            case 'popular':
                $query->orderBy('likes_count', 'desc');
                break;
            case 'event_date':
                $query->join('events', 'media_galleries.event_id', '=', 'events.id')
                      ->orderBy('events.event_date', 'desc')
                      ->select('media_galleries.*');
                break;
            default:
                $query->latest();
        }

        $media = $query->paginate(12);

        // Statistics
        $stats = [
            'total' => MediaGallery::count(),
            'images' => MediaGallery::where('file_type', 'image')->count(),
            'videos' => MediaGallery::where('file_type', 'video')->count(),
            'categories' => MediaGallery::join('events', 'media_gallery.event_id', '=', 'events.id')
                                      ->selectRaw('events.category, COUNT(*) as count')
                                      ->groupBy('events.category')
                                      ->pluck('count', 'category')
                                      ->toArray()
        ];

        return view('media.gallery', compact('media', 'stats'));
    }

    /**
     * Display public gallery page with category overview
     */
    public function publicGallery(Request $request)
    {
        // Get media items for preview
        $mediaItems = MediaGallery::with(['event', 'uploadedBy'])
            ->where('status', 'approved')
            ->latest()
            ->limit(20)
            ->get();

        // Get categories with media counts and representative images
        $categories = Event::select('category')
            ->whereHas('mediaGallery', function($q) {
                $q->where('status', 'approved');
            })
            ->distinct()
            ->pluck('category')
            ->filter()
            ->mapWithKeys(function($category) {
                $count = MediaGallery::whereHas('event', function($q) use ($category) {
                    $q->where('category', $category);
                })->where('status', 'approved')->count();

                // Get a representative image for this category
                $representativeImage = MediaGallery::whereHas('event', function($q) use ($category) {
                    $q->where('category', $category);
                })
                ->where('status', 'approved')
                ->where('file_type', 'like', 'image%')
                ->inRandomOrder()
                ->first();

                return [$category => [
                    'count' => $count,
                    'image' => $representativeImage
                ]];
            });

        // Get category images with fallback to default images
        $categoryImages = $this->getCategoryImages($categories);

        return view('public.gallery', compact('mediaItems', 'categories', 'categoryImages'));
    }

    /**
     * Get category images with fallbacks
     */
    private function getCategoryImages($categories)
    {
        $categoryImages = [];

        // Define more specific and relevant images for each category
        $fallbackImages = [
            'cultural' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400&h=300&fit=crop', // Concert/music performance
            'technical' => 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=400&h=300&fit=crop', // Technology/coding
            'sports' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=400&h=300&fit=crop', // Sports stadium
            'workshop' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=400&h=300&fit=crop', // Workshop/learning
            'seminar' => 'https://images.unsplash.com/photo-1560439514-4e9645039924?w=400&h=300&fit=crop', // Conference/seminar
            'annual' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=400&h=300&fit=crop', // Graduation/celebration
            'competition' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=400&h=300&fit=crop', // Competition/trophy
            'all' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=400&h=300&fit=crop' // General events
        ];

        foreach ($categories as $category => $data) {
            if (isset($data['image']) && $data['image']) {
                $categoryImages[$category] = $data['image']->file_url;
            } else {
                $categoryImages[$category] = $fallbackImages[$category] ?? $fallbackImages['all'];
            }
        }

        // Add fallback for 'all' category
        $categoryImages['all'] = $fallbackImages['all'];

        return $categoryImages;
    }

    /**
     * Display gallery with cards layout
     */
    public function galleryCards(Request $request)
    {
        $query = MediaGallery::with(['event', 'uploadedBy'])
            ->where('status', 'approved');

        // Filter by category
        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereHas('event', function($q) use ($request) {
                $q->where('category', $request->category);
            });
        }

        // Filter by type
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('file_type', $request->type);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('caption', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('event', function($eventQuery) use ($search) {
                      $eventQuery->where('title', 'like', "%{$search}%");
                  });
            });
        }

        // Sort options
        switch ($request->get('sort', 'newest')) {
            case 'oldest':
                $query->oldest();
                break;
            case 'name':
                $query->orderBy('caption');
                break;
            case 'event':
                $query->join('events', 'media_gallery.event_id', '=', 'events.id')
                      ->orderBy('events.title');
                break;
            default:
                $query->latest();
        }

        $media = $query->paginate(12);

        // Get categories for filter
        $categories = \App\Models\Event::select('category')
            ->whereHas('mediaGallery', function($q) {
                $q->where('status', 'approved');
            })
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort();

        // Statistics
        $stats = [
            'total' => MediaGallery::where('status', 'approved')->count(),
            'images' => MediaGallery::where('status', 'approved')->where('file_type', 'image')->count(),
            'videos' => MediaGallery::where('status', 'approved')->where('file_type', 'video')->count(),
            'events' => MediaGallery::where('status', 'approved')->distinct('event_id')->count('event_id'),
        ];

        return view('gallery.cards', compact('media', 'stats', 'categories'));
    }

    /**
     * Save media to user's saved collection
     */
    public function saveMedia(MediaGallery $media)
    {
        $user = auth()->user();

        // Check if already saved
        $existingSave = \App\Models\SavedMedia::where('user_id', $user->id)
            ->where('media_id', $media->id)
            ->first();

        if ($existingSave) {
            return response()->json([
                'success' => false,
                'message' => 'Media already saved to your collection'
            ]);
        }

        \App\Models\SavedMedia::create([
            'user_id' => $user->id,
            'media_id' => $media->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Media saved to your collection'
        ]);
    }

    /**
     * Remove media from user's saved collection
     */
    public function unsaveMedia(MediaGallery $media)
    {
        $user = auth()->user();

        $savedMedia = \App\Models\SavedMedia::where('user_id', $user->id)
            ->where('media_id', $media->id)
            ->first();

        if (!$savedMedia) {
            return response()->json([
                'success' => false,
                'message' => 'Media not found in your collection'
            ]);
        }

        $savedMedia->delete();

        return response()->json([
            'success' => true,
            'message' => 'Media removed from your collection'
        ]);
    }

    /**
     * Display user's saved media
     */
    public function savedMedia(Request $request)
    {
        $user = auth()->user();

        $query = \App\Models\SavedMedia::where('user_id', $user->id)
            ->with(['media.event', 'media.uploadedBy']);

        // Filter by type
        if ($request->filled('type') && $request->type !== 'all') {
            $query->whereHas('media', function($q) use ($request) {
                $q->where('file_type', $request->type);
            });
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('media', function($q) use ($search) {
                $q->where('caption', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('event', function($eventQuery) use ($search) {
                      $eventQuery->where('title', 'like', "%{$search}%");
                  });
            });
        }

        $savedMedia = $query->latest()->paginate(12);

        $stats = [
            'total' => \App\Models\SavedMedia::where('user_id', $user->id)->count(),
            'images' => \App\Models\SavedMedia::where('user_id', $user->id)
                ->whereHas('media', function($q) {
                    $q->where('file_type', 'image');
                })->count(),
            'videos' => \App\Models\SavedMedia::where('user_id', $user->id)
                ->whereHas('media', function($q) {
                    $q->where('file_type', 'video');
                })->count(),
        ];

        return view('media.saved', compact('savedMedia', 'stats'));
    }

    /**
     * View single media item
     */
    public function view(MediaGallery $media)
    {
        return response()->json([
            'success' => true,
            'media' => [
                'id' => $media->id,
                'title' => $media->caption ?: $media->original_name,
                'file_type' => $media->file_type,
                'url' => Storage::url($media->file_url),
                'event' => $media->event->title ?? 'Unknown Event',
                'uploaded_by' => $media->uploadedBy->name ?? 'Unknown User',
                'created_at' => $media->created_at->format('M d, Y H:i'),
            ]
        ]);
    }

    /**
     * Show detailed view of a media item
     */
    public function showDetail(MediaGallery $media)
    {
        // Load relationships
        $media->load(['event', 'uploadedBy']);

        // Get related media from the same event
        $relatedMedia = MediaGallery::where('event_id', $media->event_id)
            ->where('id', '!=', $media->id)
            ->where('status', 'approved')
            ->with(['event', 'uploadedBy'])
            ->latest()
            ->limit(6)
            ->get();

        // Get media from the same category
        $categoryMedia = MediaGallery::whereHas('event', function($q) use ($media) {
                $q->where('category', $media->event->category);
            })
            ->where('id', '!=', $media->id)
            ->where('status', 'approved')
            ->with(['event', 'uploadedBy'])
            ->latest()
            ->limit(6)
            ->get();

        // Check if user has saved this media
        $isSaved = false;
        if (auth()->check()) {
            $isSaved = \App\Models\SavedMedia::where('user_id', auth()->id())
                ->where('media_id', $media->id)
                ->exists();
        }

        return view('gallery.detail', compact('media', 'relatedMedia', 'categoryMedia', 'isSaved'));
    }

    /**
     * Organizer media upload index
     */
    public function organizerIndex()
    {
        $user = auth()->user();
        $events = $user->organizedEvents()->latest()->get();
        $recentMedia = MediaGallery::whereIn('event_id', $events->pluck('id'))
                                  ->with('event')
                                  ->latest()
                                  ->limit(10)
                                  ->get();

        return view('organizer.media.index', compact('events', 'recentMedia'));
    }

    /**
     * Organizer media upload
     */
    public function organizerUpload(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'files.*' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:20480',
            'captions.*' => 'nullable|string|max:255',
        ]);

        $event = Event::findOrFail($request->event_id);

        // Check if user can upload to this event
        if ($event->organizer_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized to upload media for this event.');
        }

        $uploadedFiles = [];

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $index => $file) {
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $fileSize = $file->getSize();

                // Determine file type
                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                $videoExtensions = ['mp4', 'mov', 'avi'];

                if (in_array(strtolower($extension), $imageExtensions)) {
                    $fileType = 'image';
                } elseif (in_array(strtolower($extension), $videoExtensions)) {
                    $fileType = 'video';
                } else {
                    $fileType = 'document';
                }

                // Generate unique filename
                $filename = time() . '_' . Str::random(10) . '.' . $extension;
                $path = $file->storeAs('media/' . $event->id, $filename, 'public');

                // Create media record
                $media = MediaGallery::create([
                    'event_id' => $event->id,
                    'file_url' => $path,
                    'file_type' => $fileType,
                    'file_size' => $fileSize,
                    'original_name' => $originalName,
                    'caption' => $request->captions[$index] ?? null,
                    'uploaded_by' => auth()->id(),
                    'sort_order' => MediaGallery::where('event_id', $event->id)->max('sort_order') + 1,
                ]);

                $uploadedFiles[] = $media;
            }
        }

        return redirect()->back()
            ->with('success', 'Uploaded ' . count($uploadedFiles) . ' files successfully.');
    }

    /**
     * Organizer delete media
     */
    public function organizerDelete(MediaGallery $media)
    {
        $event = $media->event;

        // Check if user can delete this media
        if ($event->organizer_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized to delete this media.');
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($media->file_url)) {
            Storage::disk('public')->delete($media->file_url);
        }

        $media->delete();

        return redirect()->back()->with('success', 'Media deleted successfully.');
    }

    /**
     * View uploaded media
     */
    public function viewUploaded()
    {
        $user = auth()->user();
        $events = $user->organizedEvents()->pluck('id');
        $media = MediaGallery::whereIn('event_id', $events)
                            ->with('event')
                            ->latest()
                            ->paginate(12);

        return view('organizer.media.uploaded', compact('media'));
    }

    /**
     * Show upload form
     */
    public function showUploadForm()
    {
        $events = Event::where('status', 'published')
            ->orderBy('event_date', 'desc')
            ->get();

        return view('media.upload-form', compact('events'));
    }

    /**
     * Upload media (general upload method)
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi|max:20480',
            'event_id' => 'required|exists:events,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $event = Event::findOrFail($request->event_id);

        // Check if user can upload to this event
        if (auth()->user()->role !== 'admin' && $event->organizer_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized to upload to this event'], 403);
        }

        $file = $request->file('file');
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('media_gallery', $filename, 'public');

        $media = MediaGallery::create([
            'event_id' => $event->id,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path,
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Media uploaded successfully',
            'media' => $media
        ]);
    }
}
