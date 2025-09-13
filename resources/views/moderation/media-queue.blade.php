@extends('layouts.app')

@section('title', 'Media Moderation Queue - Go Good Co')

@push('styles')
<style>
/* Fix dashboard text colors to match Go Good Co theme */
.dashboard-card {
    background: #FFFFFF !important;
    border: 1px solid #e3e6f0 !important;
    color: #000000 !important;
}

.dashboard-card .card-body {
    color: #000000 !important;
}

.dashboard-card .card-header {
    background: #F8F0EB !important;
    border-bottom: 2px solid #333333 !important;
    color: #000000 !important;
}

.dashboard-card h1, .dashboard-card h2, .dashboard-card h3, .dashboard-card h4, .dashboard-card h5, .dashboard-card h6 {
    color: #000000 !important;
}

.dashboard-card p, .dashboard-card span, .dashboard-card div {
    color: #000000 !important;
}

.dashboard-card .text-muted {
    color: #666666 !important;
}

.table-custom {
    color: #000000 !important;
}

.table-custom th {
    color: #000000 !important;
    background-color: #F8F0EB !important;
}

.table-custom td {
    color: #000000 !important;
}

.btn-gold {
    background-color: #333333;
    border-color: #333333;
    color: #F8F0EB;
}

.btn-gold:hover {
    background-color: #555555;
    border-color: #555555;
    color: #F8F0EB;
}

.btn-outline-gold {
    border-color: #333333;
    color: #333333;
}

.btn-outline-gold:hover {
    background-color: #333333;
    border-color: #333333;
    color: #F8F0EB;
}

.media-thumbnail {
    width: 100px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-approved {
    background: #d4edda;
    color: #155724;
}

.status-rejected {
    background: #f8d7da;
    color: #721c24;
}
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-images" style="color: #333333;"></i> Media Moderation Queue
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Review and moderate uploaded media content</p>
        </div>
        <div>
            <a href="{{ route('moderation.index') }}" class="btn btn-outline-gold me-2">
                <i class="fas fa-arrow-left"></i> Back to Moderation
            </a>
            <button class="btn btn-gold" onclick="refreshQueue()">
                <i class="fas fa-sync-alt"></i> Refresh Queue
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body text-center">
                    <div class="text-warning mb-2">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h4 class="font-futura" style="color: #000000;">{{ $stats['pending'] ?? 0 }}</h4>
                    <p class="mb-0" style="color: #666666;">Pending Review</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body text-center">
                    <div class="text-success mb-2">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h4 class="font-futura" style="color: #000000;">{{ $stats['approved'] ?? 0 }}</h4>
                    <p class="mb-0" style="color: #666666;">Approved Today</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body text-center">
                    <div class="text-danger mb-2">
                        <i class="fas fa-times-circle fa-2x"></i>
                    </div>
                    <h4 class="font-futura" style="color: #000000;">{{ $stats['rejected'] ?? 0 }}</h4>
                    <p class="mb-0" style="color: #666666;">Rejected Today</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body text-center">
                    <div class="text-info mb-2">
                        <i class="fas fa-images fa-2x"></i>
                    </div>
                    <h4 class="font-futura" style="color: #000000;">{{ $stats['total'] ?? 0 }}</h4>
                    <p class="mb-0" style="color: #666666;">Total Media</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Media Queue -->
    <div class="dashboard-card">
        <div class="card-header">
            <h5 class="font-futura mb-0" style="color: #000000;">
                <i class="fas fa-list" style="color: #333333;"></i> Media Queue
            </h5>
        </div>
        <div class="card-body">
            @if(isset($media) && $media->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Media</th>
                            <th>Event</th>
                            <th>Uploaded By</th>
                            <th>Upload Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($media as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($item->file_type == 'image')
                                        <img src="{{ Storage::url($item->file_path ?? $item->file_url) }}" 
                                             alt="Media" class="media-thumbnail me-3">
                                    @else
                                        <div class="media-thumbnail me-3 d-flex align-items-center justify-content-center bg-light">
                                            <i class="fas fa-video fa-2x text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $item->caption ?: $item->original_name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $item->file_type }} • {{ $item->file_size_formatted ?? 'Unknown size' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <strong>{{ $item->event->title ?? 'Unknown Event' }}</strong>
                                <br>
                                <small class="text-muted">{{ $item->event->category ?? 'Unknown' }}</small>
                            </td>
                            <td>
                                {{ $item->uploadedBy->name ?? 'Unknown User' }}
                                <br>
                                <small class="text-muted">{{ $item->uploadedBy->email ?? 'No email' }}</small>
                            </td>
                            <td>
                                {{ $item->created_at->format('M d, Y') }}
                                <br>
                                <small class="text-muted">{{ $item->created_at->format('H:i A') }}</small>
                            </td>
                            <td>
                                <span class="status-badge status-{{ $item->status ?? 'pending' }}">
                                    {{ ucfirst($item->status ?? 'pending') }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-success" onclick="approveMedia({{ $item->id }})">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="rejectMedia({{ $item->id }})">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <button class="btn btn-sm btn-info" onclick="viewMedia({{ $item->id }})">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(isset($media) && $media->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $media->links() }}
            </div>
            @endif
            @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5 style="color: #666666;">No media items in queue</h5>
                <p style="color: #666666;">All media has been reviewed or no media has been uploaded yet.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function refreshQueue() {
    window.location.reload();
}

function approveMedia(mediaId) {
    if (confirm('Are you sure you want to approve this media?')) {
        fetch(`/moderation/media/${mediaId}/approve`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error approving media: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error approving media');
        });
    }
}

function rejectMedia(mediaId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        fetch(`/moderation/media/${mediaId}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error rejecting media: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error rejecting media');
        });
    }
}

function viewMedia(mediaId) {
    window.open(`/media/${mediaId}/view`, '_blank');
}
</script>
@endsection
