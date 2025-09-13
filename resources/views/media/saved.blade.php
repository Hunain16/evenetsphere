@extends('layouts.app')

@section('title', 'Saved Media - EventSphere')

@push('styles')
<style>
    body {
        background: #F8F0EB !important;
        color: #000000 !important;
        font-family: 'Gilroy', sans-serif;
    }
    
    .saved-media-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        overflow: hidden;
        height: 100%;
        position: relative;
    }
    
    .saved-media-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .saved-media-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .saved-media-card:hover .saved-media-image {
        transform: scale(1.05);
    }
    
    .saved-media-overlay {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 10;
    }
    
    .saved-media-info {
        padding: 20px;
    }
    
    .saved-media-title {
        font-family: 'Futura', sans-serif;
        font-size: 1.1rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 8px;
        line-height: 1.3;
    }
    
    .saved-media-event {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 10px;
    }
    
    .saved-media-meta {
        display: flex;
        justify-content: between;
        align-items: center;
        font-size: 0.8rem;
        color: #999;
    }
    
    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        margin-bottom: 20px;
    }
    
    .stats-number {
        font-size: 2rem;
        font-weight: bold;
        font-family: 'Futura', sans-serif;
    }
    
    .stats-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }
    
    .filter-section {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .unsave-btn {
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .unsave-btn:hover {
        background: #c82333;
        transform: scale(1.1);
    }
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB; min-height: 100vh; padding: 20px;">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0" style="color: #333; font-family: 'Futura', sans-serif;">
                        <i class="fas fa-heart" style="color: #dc3545;"></i> Saved Media
                    </h1>
                    <p class="mb-0" style="color: #666;">Your collection of saved photos and videos</p>
                </div>
                <div>
                    <a href="{{ route('gallery.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-images"></i> Browse Gallery
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-number">{{ $stats['total'] }}</div>
                <div class="stats-label">Total Saved</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="stats-number">{{ $stats['images'] }}</div>
                <div class="stats-label">Images</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="stats-number">{{ $stats['videos'] }}</div>
                <div class="stats-label">Videos</div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="filter-section">
        <form method="GET" action="{{ route('media.saved') }}" id="filterForm">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search saved media..." 
                           value="{{ request('search') }}" onchange="document.getElementById('filterForm').submit();">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select" onchange="document.getElementById('filterForm').submit();">
                        <option value="all">All Types</option>
                        <option value="image" {{ request('type') == 'image' ? 'selected' : '' }}>Images</option>
                        <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>Videos</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-secondary" onclick="clearFilters()">
                        <i class="fas fa-times"></i> Clear Filters
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Saved Media Grid -->
    <div class="row">
        @forelse($savedMedia as $savedItem)
            @php $media = $savedItem->media; @endphp
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="saved-media-card">
                    <div class="saved-media-overlay">
                        <button class="unsave-btn" onclick="unsaveMedia({{ $media->id }})" title="Remove from saved">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                    
                    <div class="position-relative" style="overflow: hidden;">
                        @if($media->file_type == 'image')
                            <img src="{{ $media->file_url }}" alt="{{ $media->caption }}" class="saved-media-image">
                        @elseif($media->file_type == 'video')
                            <video class="saved-media-image" poster="{{ asset('images/video-poster.jpg') }}">
                                <source src="{{ $media->file_url }}" type="video/mp4">
                            </video>
                            <div class="position-absolute top-50 start-50 translate-middle">
                                <i class="fas fa-play-circle fa-3x text-white" style="opacity: 0.8;"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="saved-media-info">
                        <h5 class="saved-media-title">{{ $media->caption ?: 'Untitled' }}</h5>
                        <p class="saved-media-event">
                            <i class="fas fa-calendar"></i> {{ $media->event->title }}
                        </p>
                        <div class="saved-media-meta">
                            <span><i class="fas fa-user"></i> {{ $media->uploadedBy->name }}</span>
                            <span><i class="fas fa-clock"></i> {{ $savedItem->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-sm btn-primary" onclick="viewMedia({{ $media->id }})">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <a href="{{ $media->file_url }}" download class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-heart fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No saved media yet</h4>
                    <p class="text-muted">Start saving your favorite photos and videos from the gallery!</p>
                    <a href="{{ route('gallery.index') }}" class="btn btn-primary">
                        <i class="fas fa-images"></i> Browse Gallery
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($savedMedia->hasPages())
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $savedMedia->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Media Modal -->
<div class="modal fade" id="mediaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mediaTitle">Media</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" id="mediaContent">
                <!-- Media content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="downloadBtn">Download</button>
            </div>
        </div>
    </div>
</div>

<script>
function clearFilters() {
    window.location.href = '{{ route("media.saved") }}';
}

function unsaveMedia(mediaId) {
    if (confirm('Remove this media from your saved collection?')) {
        fetch(`/media/${mediaId}/unsave`, {
            method: 'DELETE',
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
                alert(data.message || 'Error removing media');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error removing media');
        });
    }
}

function viewMedia(mediaId) {
    fetch(`/media/${mediaId}/view`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('mediaTitle').textContent = data.media.caption || 'Untitled';
                
                let content = '';
                if (data.media.file_type === 'image') {
                    content = `<img src="${data.media.file_url}" class="img-fluid" alt="${data.media.caption}">`;
                } else if (data.media.file_type === 'video') {
                    content = `<video controls class="img-fluid"><source src="${data.media.file_url}" type="video/mp4"></video>`;
                }
                
                document.getElementById('mediaContent').innerHTML = content;
                document.getElementById('downloadBtn').onclick = () => window.open(data.media.file_url, '_blank');
                
                new bootstrap.Modal(document.getElementById('mediaModal')).show();
            }
        })
        .catch(error => console.error('Error:', error));
}
</script>
@endsection
