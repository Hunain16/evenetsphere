<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\MediaGallery;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventMediaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:organizer,admin');
    }

    /**
     * Display media upload interface for event
     */
    public function index(Event $event)
    {
        // Check if user can manage this event
        if (auth()->user()->role !== 'admin' && $event->organizer_id !== auth()->id()) {
            abort(403, 'Unauthorized to manage media for this event.');
        }

        $media = $event->mediaGallery()->latest()->paginate(12);

        return view('events.media.index', compact('event', 'media'));
    }

    /**
     * Upload multiple media files
     */
    public function upload(Request $request, Event $event)
    {
        // Check if user can manage this event
        if (auth()->user()->role !== 'admin' && $event->organizer_id !== auth()->id()) {
            abort(403, 'Unauthorized to upload media for this event.');
        }

        $request->validate([
            'media.*' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:10240', // 10MB max
            'description.*' => 'nullable|string|max:255',
        ]);

        $uploadedFiles = [];

        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $index => $file) {
                $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('events/media/' . $event->id, $filename, 'public');

                $mediaType = in_array($file->getClientOriginalExtension(), ['mp4', 'mov', 'avi']) ? 'video' : 'image';

                $media = MediaGallery::create([
                    'event_id' => $event->id,
                    'uploaded_by' => auth()->id(),
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $mediaType,
                    'file_size' => $file->getSize(),
                    'description' => $request->description[$index] ?? null,
                    'status' => 'pending', // Requires admin approval
                ]);

                $uploadedFiles[] = $media;
            }
        }

        return redirect()->route('events.media.index', $event)
            ->with('success', count($uploadedFiles) . ' media files uploaded successfully and are pending approval.');
    }

    /**
     * Delete media file
     */
    public function destroy(Event $event, MediaGallery $media)
    {
        // Check if user can manage this event
        if (auth()->user()->role !== 'admin' && $event->organizer_id !== auth()->id()) {
            abort(403, 'Unauthorized to delete media for this event.');
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();

        return redirect()->route('events.media.index', $event)
            ->with('success', 'Media file deleted successfully.');
    }

    /**
     * Approve media (Admin only)
     */
    public function approve(Event $event, MediaGallery $media)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Only administrators can approve media.');
        }

        $media->update(['status' => 'approved']);

        return redirect()->back()
            ->with('success', 'Media approved successfully.');
    }

    /**
     * Reject media (Admin only)
     */
    public function reject(Request $request, Event $event, MediaGallery $media)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Only administrators can reject media.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:255',
        ]);

        $media->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->back()
            ->with('success', 'Media rejected successfully.');
    }
}
