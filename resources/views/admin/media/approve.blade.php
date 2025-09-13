@extends('layouts.app')

@section('title', 'Approve Media - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-check-circle" style="color: #28a745;"></i> Approve Media
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Review and approve media content</p>
        </div>
        <div>
            <a href="{{ route('admin.media.moderation') }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back to Moderation
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Media Preview -->
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="card-header" style="background: #d4edda !important; border-bottom: 2px solid #28a745;">
                    <h5 class="font-futura" style="color: #155724; margin: 0;">
                        <i class="fas fa-image" style="color: #28a745;"></i> Media Preview
                    </h5>
                </div>
                <div class="card-body text-center">
                    @if($media->file_type == 'image')
                        <img src="{{ Storage::url($media->file_path) }}" alt="Media" class="img-fluid rounded" style="max-height: 500px;">
                    @elseif($media->file_type == 'video')
                        <video controls class="img-fluid rounded" style="max-height: 500px;">
                            <source src="{{ Storage::url($media->file_path) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    @else
                        <div class="file-preview bg-light rounded p-5">
                            <i class="fas fa-file fa-4x text-muted mb-3"></i>
                            <h5 class="font-futura" style="color: #000000;">{{ $media->file_name }}</h5>
                            <p class="font-gilroy text-muted">{{ formatBytes($media->file_size) }}</p>
                            <a href="{{ Storage::url($media->file_path) }}" class="btn btn-outline-primary" target="_blank">
                                <i class="fas fa-download"></i> Download File
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Media Information & Approval Form -->
        <div class="col-lg-4">
            <!-- Media Details -->
            <div class="dashboard-card mb-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-info-circle" style="color: #333333;"></i> Media Information
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td class="font-gilroy fw-bold" style="color: #666666;">Title:</td>
                            <td class="font-gilroy" style="color: #000000;">{{ $media->title ?? 'Untitled' }}</td>
                        </tr>
                        <tr>
                            <td class="font-gilroy fw-bold" style="color: #666666;">File Name:</td>
                            <td class="font-gilroy" style="color: #000000;">{{ $media->file_name }}</td>
                        </tr>
                        <tr>
                            <td class="font-gilroy fw-bold" style="color: #666666;">File Size:</td>
                            <td class="font-gilroy" style="color: #000000;">{{ formatBytes($media->file_size) }}</td>
                        </tr>
                        <tr>
                            <td class="font-gilroy fw-bold" style="color: #666666;">File Type:</td>
                            <td><span class="badge bg-info">{{ strtoupper($media->file_type) }}</span></td>
                        </tr>
                        <tr>
                            <td class="font-gilroy fw-bold" style="color: #666666;">Event:</td>
                            <td class="font-gilroy" style="color: #000000;">
                                @if($media->event)
                                    {{ $media->event->title }}
                                @else
                                    <span class="text-muted">No Event</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="font-gilroy fw-bold" style="color: #666666;">Uploaded By:</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-2">
                                        <div class="avatar-sm">{{ strtoupper(substr($media->uploader->name ?? 'U', 0, 1)) }}</div>
                                    </div>
                                    <div>
                                        <span class="font-gilroy" style="color: #000000;">{{ $media->uploader->name ?? 'Unknown' }}</span><br>
                                        <small class="text-muted">{{ $media->uploader->role ?? 'User' }}</small>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-gilroy fw-bold" style="color: #666666;">Upload Date:</td>
                            <td class="font-gilroy" style="color: #000000;">{{ $media->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="font-gilroy fw-bold" style="color: #666666;">Current Status:</td>
                            <td>
                                <span class="badge bg-warning">Pending Approval</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Approval Form -->
            <div class="dashboard-card">
                <div class="card-header" style="background: #d4edda !important; border-bottom: 2px solid #28a745;">
                    <h5 class="font-futura" style="color: #155724; margin: 0;">
                        <i class="fas fa-check" style="color: #28a745;"></i> Approve Media
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.media.action', [$media, 'approve']) }}" method="POST" id="approvalForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="approval_notes" class="form-label font-gilroy">Approval Notes</label>
                            <textarea class="form-control form-control-custom" id="approval_notes" name="approval_notes" rows="3" 
                                      placeholder="Add any notes about this approval..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="visibility" class="form-label font-gilroy">Visibility Settings</label>
                            <select class="form-control form-control-custom" id="visibility" name="visibility">
                                <option value="public">Public - Visible to all users</option>
                                <option value="event_participants">Event Participants Only</option>
                                <option value="organizers">Organizers Only</option>
                                <option value="private">Private - Admin Only</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="featured" name="featured">
                                <label class="form-check-label font-gilroy" for="featured">
                                    Mark as Featured Content
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="notify_uploader" name="notify_uploader" checked>
                                <label class="form-check-label font-gilroy" for="notify_uploader">
                                    Notify uploader of approval
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="add_to_gallery" name="add_to_gallery" checked>
                                <label class="form-check-label font-gilroy" for="add_to_gallery">
                                    Add to public gallery
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="tags" class="form-label font-gilroy">Tags (Optional)</label>
                            <input type="text" class="form-control form-control-custom" id="tags" name="tags" 
                                   placeholder="Enter tags separated by commas">
                            <small class="text-muted">Tags help users find this content more easily</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Approve Media
                            </button>
                            <a href="{{ route('admin.media.moderation') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-card mt-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h6 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-bolt" style="color: #333333;"></i> Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-warning btn-sm" onclick="rejectMedia()">
                            <i class="fas fa-times"></i> Reject Instead
                        </button>
                        <button class="btn btn-outline-info btn-sm" onclick="requestChanges()">
                            <i class="fas fa-edit"></i> Request Changes
                        </button>
                        <a href="{{ route('admin.media.view', $media) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-eye"></i> View Full Details
                        </a>
                        @if($media->event)
                        <a href="{{ route('events.show', $media->event) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-calendar"></i> View Event
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval History -->
    @if($media->moderationHistory && $media->moderationHistory->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-history" style="color: #333333;"></i> Moderation History
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($media->moderationHistory as $history)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-{{ $history->action == 'approved' ? 'success' : ($history->action == 'rejected' ? 'danger' : 'warning') }}"></div>
                            <div class="timeline-content">
                                <h6 class="font-futura" style="color: #000000;">{{ ucfirst($history->action) }}</h6>
                                <p class="font-gilroy text-muted">{{ $history->notes }}</p>
                                <small class="text-muted">
                                    by {{ $history->moderator->name }} on {{ $history->created_at->format('M d, Y H:i') }}
                                </small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.user-avatar .avatar-sm {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #333333;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 12px;
}

.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -35px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -30px;
    top: 17px;
    width: 2px;
    height: calc(100% + 5px);
    background: #dee2e6;
}
</style>

<script>
function rejectMedia() {
    if (confirm('Reject this media instead of approving it?')) {
        window.location.href = '{{ route("admin.media.action", [$media, "reject"]) }}';
    }
}

function requestChanges() {
    const changes = prompt('What changes would you like to request?');
    if (changes) {
        fetch('{{ route("admin.media.action", [$media, "request-changes"]) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                changes_requested: changes
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Changes requested successfully');
                window.location.href = '{{ route("admin.media.moderation") }}';
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
}

// Form validation
document.getElementById('approvalForm').addEventListener('submit', function(e) {
    if (!confirm('Are you sure you want to approve this media? This will make it visible according to the selected visibility settings.')) {
        e.preventDefault();
        return false;
    }
});

// Auto-save draft notes
let notesTimeout;
document.getElementById('approval_notes').addEventListener('input', function() {
    clearTimeout(notesTimeout);
    notesTimeout = setTimeout(() => {
        localStorage.setItem('approval_notes_{{ $media->id }}', this.value);
    }, 1000);
});

// Load saved notes
document.addEventListener('DOMContentLoaded', function() {
    const savedNotes = localStorage.getItem('approval_notes_{{ $media->id }}');
    if (savedNotes) {
        document.getElementById('approval_notes').value = savedNotes;
    }
});

// Clear saved notes on successful submission
document.getElementById('approvalForm').addEventListener('submit', function() {
    localStorage.removeItem('approval_notes_{{ $media->id }}');
});
</script>
@endsection
