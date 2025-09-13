@extends('layouts.app')

@section('title', $media->caption ?: 'Media Detail - EventSphere')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/twogood.css') }}">
<link rel="stylesheet" href="{{ asset('css/custom-fonts.css') }}">
<style>
    body {
        background: #F8F0EB !important;
        color: #000000 !important;
        font-family: 'Gilroy', sans-serif;
    }
    
    .media-detail-container {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }
    
    .media-main-image {
        width: 100%;
        max-height: 600px;
        object-fit: contain;
        background: #f8f9fa;
    }
    
    .media-main-video {
        width: 100%;
        max-height: 600px;
        background: #000;
    }
    
    .media-info-section {
        padding: 30px;
    }
    
    .media-title {
        font-family: 'Futura', sans-serif;
        font-size: 2rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 15px;
        line-height: 1.3;
    }
    
    .media-description {
        color: #666;
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 20px;
    }
    
    .media-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 25px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 15px;
    }
    
    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #666;
        font-size: 0.95rem;
    }
    
    .meta-item i {
        color: #007bff;
        width: 16px;
    }
    
    .action-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 30px;
    }
    
    .btn-action {
        padding: 12px 24px;
        border-radius: 25px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-outline-custom {
        background: transparent;
        border: 2px solid #007bff;
        color: #007bff;
    }
    
    .btn-outline-custom:hover {
        background: #007bff;
        color: white;
        transform: translateY(-2px);
    }
    
    .related-section {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }
    
    .section-title {
        font-family: 'Futura', sans-serif;
        font-size: 1.5rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .related-media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }
    
    .related-media-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
    }
    
    .related-media-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        text-decoration: none;
        color: inherit;
    }
    
    .related-media-image {
        width: 100%;
        height: 150px;
        object-fit: cover;
    }
    
    .related-media-info {
        padding: 15px;
    }
    
    .related-media-title {
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
        font-size: 0.9rem;
        line-height: 1.3;
    }
    
    .related-media-event {
        color: #666;
        font-size: 0.8rem;
    }
    
    .breadcrumb-custom {
        background: transparent;
        padding: 0;
        margin-bottom: 20px;
    }
    
    .breadcrumb-custom .breadcrumb-item a {
        color: #007bff;
        text-decoration: none;
    }
    
    .breadcrumb-custom .breadcrumb-item.active {
        color: #666;
    }
    
    .event-info-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .event-title {
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    .event-details {
        display: flex;
        flex-direction: column;
        gap: 5px;
        font-size: 0.9rem;
        opacity: 0.9;
    }
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB; min-height: 100vh; padding: 20px;">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-custom">
            <li class="breadcrumb-item"><a href="{{ route('gallery.index') }}">Gallery</a></li>
            <li class="breadcrumb-item"><a href="{{ route('gallery.index', ['category' => $media->event->category]) }}">{{ ucfirst($media->event->category) }}</a></li>
            <li class="breadcrumb-item active">{{ $media->caption ?: 'Media Detail' }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Main Media Content -->
        <div class="col-lg-8">
            <div class="media-detail-container">
                <!-- Media Display -->
                <div class="text-center">
                    @if($media->file_type == 'image')
                        <img src="{{ $media->file_url }}" alt="{{ $media->caption }}" class="media-main-image">
                    @elseif($media->file_type == 'video')
                        <video controls class="media-main-video">
                            <source src="{{ $media->file_url }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    @endif
                </div>

                <!-- Media Information -->
                <div class="media-info-section">
                    <h1 class="media-title">{{ $media->caption ?: 'Untitled Media' }}</h1>
                    
                    @if($media->description)
                        <p class="media-description">{{ $media->description }}</p>
                    @endif

                    <!-- Meta Information -->
                    <div class="media-meta">
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            <span>{{ $media->event->title }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-user"></i>
                            <span>{{ $media->uploadedBy->name }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span>{{ $media->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-tag"></i>
                            <span>{{ ucfirst($media->event->category) }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-file"></i>
                            <span>{{ $media->file_size_formatted }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="{{ $media->file_icon }}"></i>
                            <span>{{ ucfirst($media->file_type) }}</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <a href="{{ $media->file_url }}" target="_blank" class="btn btn-action btn-primary-custom">
                            <i class="fas fa-external-link-alt"></i> View Full Size
                        </a>
                        
                        <a href="{{ $media->file_url }}" download="{{ $media->original_name }}" class="btn btn-action btn-outline-custom">
                            <i class="fas fa-download"></i> Download
                        </a>

                        @auth
                        <button class="btn btn-action {{ $isSaved ? 'btn-danger' : 'btn-outline-danger' }}" 
                                onclick="toggleSaveMedia({{ $media->id }}, this)"
                                data-saved="{{ $isSaved ? 'true' : 'false' }}">
                            <i class="fas fa-heart"></i>
                            <span class="save-text">{{ $isSaved ? 'Saved' : 'Save to Collection' }}</span>
                        </button>
                        @endauth

                        <button class="btn btn-action btn-outline-custom" onclick="shareMedia()">
                            <i class="fas fa-share"></i> Share
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Event Information -->
            <div class="event-info-card">
                <div class="event-title">{{ $media->event->title }}</div>
                <div class="event-details">
                    <div><i class="fas fa-calendar"></i> {{ $media->event->event_date ? \Carbon\Carbon::parse($media->event->event_date)->format('M d, Y') : 'Date TBA' }}</div>
                    <div><i class="fas fa-map-marker-alt"></i> {{ $media->event->location ?: 'Location TBA' }}</div>
                    <div><i class="fas fa-tag"></i> {{ ucfirst($media->event->category) }}</div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('events.show', $media->event) }}" class="btn btn-light btn-sm">
                        <i class="fas fa-eye"></i> View Event
                    </a>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="related-section">
                <h3 class="section-title">
                    <i class="fas fa-chart-bar"></i> Quick Stats
                </h3>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="stat-item">
                            <div class="stat-number">{{ $media->event->mediaGallery()->count() }}</div>
                            <div class="stat-label">Event Media</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-item">
                            <div class="stat-number">{{ $media->event->registrations()->count() }}</div>
                            <div class="stat-label">Participants</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Media from Same Event -->
    @if($relatedMedia->count() > 0)
    <div class="related-section">
        <h3 class="section-title">
            <i class="fas fa-images"></i> More from {{ $media->event->title }}
        </h3>
        <div class="related-media-grid">
            @foreach($relatedMedia as $item)
                <a href="{{ route('gallery.detail', $item) }}" class="related-media-card">
                    @if($item->file_type == 'image')
                        <img src="{{ $item->file_url }}" alt="{{ $item->caption }}" class="related-media-image">
                    @else
                        <div class="related-media-image d-flex align-items-center justify-content-center" style="background: #f8f9fa;">
                            <i class="fas fa-video fa-2x text-muted"></i>
                        </div>
                    @endif
                    <div class="related-media-info">
                        <div class="related-media-title">{{ $item->caption ?: 'Untitled' }}</div>
                        <div class="related-media-event">{{ $item->created_at->diffForHumans() }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Related Media from Same Category -->
    @if($categoryMedia->count() > 0)
    <div class="related-section">
        <h3 class="section-title">
            <i class="fas fa-layer-group"></i> More {{ ucfirst($media->event->category) }} Media
        </h3>
        <div class="related-media-grid">
            @foreach($categoryMedia as $item)
                <a href="{{ route('gallery.detail', $item) }}" class="related-media-card">
                    @if($item->file_type == 'image')
                        <img src="{{ $item->file_url }}" alt="{{ $item->caption }}" class="related-media-image">
                    @else
                        <div class="related-media-image d-flex align-items-center justify-content-center" style="background: #f8f9fa;">
                            <i class="fas fa-video fa-2x text-muted"></i>
                        </div>
                    @endif
                    <div class="related-media-info">
                        <div class="related-media-title">{{ $item->caption ?: 'Untitled' }}</div>
                        <div class="related-media-event">{{ $item->event->title }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
function toggleSaveMedia(mediaId, button) {
    const isSaved = button.getAttribute('data-saved') === 'true';
    const method = isSaved ? 'DELETE' : 'POST';
    const url = isSaved ? `/media/${mediaId}/unsave` : `/media/${mediaId}/save`;

    fetch(url, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Toggle button state
            const newSavedState = !isSaved;
            button.setAttribute('data-saved', newSavedState.toString());

            const saveText = button.querySelector('.save-text');
            if (newSavedState) {
                saveText.textContent = 'Saved';
                button.classList.remove('btn-outline-danger');
                button.classList.add('btn-danger');
            } else {
                saveText.textContent = 'Save to Collection';
                button.classList.remove('btn-danger');
                button.classList.add('btn-outline-danger');
            }

            // Show success message
            showToast(data.message, 'success');
        } else {
            showToast(data.message || 'Error saving media', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error saving media', 'error');
    });
}

function shareMedia() {
    if (navigator.share) {
        navigator.share({
            title: '{{ $media->caption ?: "Media from EventSphere" }}',
            text: 'Check out this media from {{ $media->event->title }}',
            url: window.location.href
        });
    } else {
        // Fallback: copy URL to clipboard
        navigator.clipboard.writeText(window.location.href).then(() => {
            showToast('Link copied to clipboard!', 'success');
        });
    }
}

function showToast(message, type) {
    // Simple toast notification
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;
    document.body.appendChild(toast);

    // Auto remove after 3 seconds
    setTimeout(() => {
        if (toast.parentElement) {
            toast.remove();
        }
    }, 3000);
}
</script>
@endsection
