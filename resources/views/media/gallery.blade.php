@extends('layouts.app')

@section('title', 'Media Gallery - EventSphere')

@push('styles')
<style>
/* Fix dashboard text colors */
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

.media-item {
    transition: transform 0.3s ease;
    cursor: pointer;
}

.media-item:hover {
    transform: scale(1.05);
}

.category-filter {
    border-radius: 25px;
    padding: 8px 16px;
    margin: 4px;
    transition: all 0.3s ease;
    border: 2px solid #333333;
    background: transparent;
    color: #333333;
}

.category-filter.active {
    background: #333333 !important;
    color: #F8F0EB !important;
}

.category-filter:hover {
    background: #333333 !important;
    color: #F8F0EB !important;
}

.media-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.media-item:hover .media-overlay {
    opacity: 1;
}

.media-thumbnail {
    width: 100%;
    height: 250px;
    object-fit: cover;
    object-position: center center;
    border-radius: 8px;
    max-width: 100%;
    display: block;
}

.video-thumbnail {
    width: 100%;
    height: 250px;
    background: #000;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
    max-width: 100%;
}

/* Responsive media gallery */
@media (max-width: 768px) {
    .media-thumbnail, .video-thumbnail {
        height: 200px;
    }
}

@media (max-width: 576px) {
    .media-thumbnail, .video-thumbnail {
        height: 180px;
    }

    .col-lg-3, .col-md-4, .col-sm-6 {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-images" style="color: #333333;"></i> Media Gallery
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Browse event photos and videos by category</p>
        </div>
        <div>
            <button class="btn btn-outline-gold" onclick="toggleView()">
                <i class="fas fa-th" id="viewIcon"></i> <span id="viewText">Grid View</span>
            </button>
            <a href="{{ route('media.upload') }}" class="btn btn-gold ms-2">
                <i class="fas fa-upload"></i> Upload Media
            </a>
        </div>
    </div>

    <!-- Category Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-filter" style="color: #333333;"></i> Filter by Category
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-center">
                        <button class="btn category-filter active" data-category="all" onclick="filterByCategory('all')">
                            <i class="fas fa-globe"></i> All Events
                        </button>
                        <button class="btn category-filter" data-category="cultural" onclick="filterByCategory('cultural')">
                            <i class="fas fa-theater-masks"></i> Cultural Events
                        </button>
                        <button class="btn category-filter" data-category="technical" onclick="filterByCategory('technical')">
                            <i class="fas fa-laptop-code"></i> Technical Fests
                        </button>
                        <button class="btn category-filter" data-category="sports" onclick="filterByCategory('sports')">
                            <i class="fas fa-running"></i> Sports Meets
                        </button>
                        <button class="btn category-filter" data-category="annual" onclick="filterByCategory('annual')">
                            <i class="fas fa-calendar-star"></i> Annual Day Functions
                        </button>
                        <button class="btn category-filter" data-category="workshop" onclick="filterByCategory('workshop')">
                            <i class="fas fa-chalkboard-teacher"></i> Workshops and Seminars
                        </button>
                        <button class="btn category-filter" data-category="competition" onclick="filterByCategory('competition')">
                            <i class="fas fa-trophy"></i> Intercollegiate Competitions
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Sort -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" class="form-control form-control-custom" id="searchInput" placeholder="Search media by title, event, or tags...">
                <button class="btn btn-outline-gold" type="button" onclick="searchMedia()">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-end">
                <select class="form-control form-control-custom me-2" id="sortBy" onchange="sortMedia()" style="width: auto;">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="popular">Most Popular</option>
                    <option value="event_date">Event Date</option>
                </select>
                <select class="form-control form-control-custom" id="mediaType" onchange="filterByType()" style="width: auto;">
                    <option value="all">All Media</option>
                    <option value="image">Images Only</option>
                    <option value="video">Videos Only</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Media Grid -->
    <div class="row" id="mediaGrid">
        @forelse($media as $item)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 media-item" 
             data-category="{{ $item->event->category ?? 'other' }}" 
             data-type="{{ $item->file_type }}"
             data-date="{{ $item->created_at->timestamp }}"
             data-title="{{ strtolower($item->title ?? '') }}"
             data-event="{{ strtolower($item->event->title ?? '') }}">
            <div class="dashboard-card h-100">
                <div class="card-body p-0 position-relative">
                    @if($item->file_type == 'image')
                        <img src="{{ Storage::url($item->file_path) }}" alt="{{ $item->title }}" class="media-thumbnail">
                    @elseif($item->file_type == 'video')
                        <div class="video-thumbnail">
                            <i class="fas fa-play-circle"></i>
                        </div>
                    @else
                        <div class="video-thumbnail">
                            <i class="fas fa-file"></i>
                        </div>
                    @endif
                    
                    <div class="media-overlay">
                        <div class="text-center">
                            <button class="btn btn-light btn-sm me-2" onclick="viewMedia({{ $item->id }})">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-light btn-sm" onclick="downloadMedia({{ $item->id }})">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-footer" style="background: #F8F0EB !important;">
                    <h6 class="font-futura mb-1" style="color: #000000;">{{ $item->title ?? 'Untitled' }}</h6>
                    <small class="text-muted d-block">
                        <i class="fas fa-calendar me-1"></i> 
                        {{ $item->event->title ?? 'General' }}
                    </small>
                    <small class="text-muted d-block">
                        <i class="fas fa-clock me-1"></i> 
                        {{ $item->created_at->format('M d, Y') }}
                    </small>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="badge bg-{{ $item->event->category == 'cultural' ? 'primary' : ($item->event->category == 'technical' ? 'success' : ($item->event->category == 'sports' ? 'warning' : 'secondary')) }}">
                            {{ ucfirst($item->event->category ?? 'Other') }}
                        </span>
                        <div>
                            <i class="fas fa-heart text-muted me-1"></i>
                            <small class="text-muted">{{ $item->likes_count ?? 0 }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-images fa-4x text-muted mb-3"></i>
                <h4 class="font-futura" style="color: #000000;">No Media Found</h4>
                <p class="font-gilroy text-muted">No media items match your current filter criteria.</p>
                <a href="{{ route('media.upload') }}" class="btn btn-gold">
                    <i class="fas fa-upload"></i> Upload First Media
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($media->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            {{ $media->links() }}
        </div>
    </div>
    @endif
</div>

<!-- Media View Modal -->
<div class="modal fade" id="mediaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-futura" id="mediaTitle">Media Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" id="mediaContent">
                <!-- Media content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-gold" id="downloadBtn">
                    <i class="fas fa-download"></i> Download
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentCategory = 'all';
let currentType = 'all';
let currentSort = 'newest';

function filterByCategory(category) {
    currentCategory = category;
    
    // Update active button
    document.querySelectorAll('.category-filter').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector(`[data-category="${category}"]`).classList.add('active');
    
    applyFilters();
}

function filterByType() {
    currentType = document.getElementById('mediaType').value;
    applyFilters();
}

function sortMedia() {
    currentSort = document.getElementById('sortBy').value;
    applyFilters();
}

function searchMedia() {
    applyFilters();
}

function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const mediaItems = document.querySelectorAll('.media-item');
    let visibleItems = [];
    
    mediaItems.forEach(item => {
        const category = item.dataset.category;
        const type = item.dataset.type;
        const title = item.dataset.title;
        const event = item.dataset.event;
        
        let show = true;
        
        // Category filter
        if (currentCategory !== 'all' && category !== currentCategory) {
            show = false;
        }
        
        // Type filter
        if (currentType !== 'all' && type !== currentType) {
            show = false;
        }
        
        // Search filter
        if (searchTerm && !title.includes(searchTerm) && !event.includes(searchTerm)) {
            show = false;
        }
        
        if (show) {
            item.style.display = 'block';
            visibleItems.push(item);
        } else {
            item.style.display = 'none';
        }
    });
    
    // Sort visible items
    if (currentSort === 'newest') {
        visibleItems.sort((a, b) => b.dataset.date - a.dataset.date);
    } else if (currentSort === 'oldest') {
        visibleItems.sort((a, b) => a.dataset.date - b.dataset.date);
    }
    
    // Reorder DOM elements
    const grid = document.getElementById('mediaGrid');
    visibleItems.forEach(item => {
        grid.appendChild(item);
    });
}

function viewMedia(mediaId) {
    fetch(`/media/${mediaId}/view`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('mediaTitle').textContent = data.media.title || 'Untitled';
            
            let content = '';
            if (data.media.file_type === 'image') {
                content = `<img src="${data.media.url}" class="img-fluid" alt="${data.media.title}">`;
            } else if (data.media.file_type === 'video') {
                content = `<video controls class="img-fluid"><source src="${data.media.url}" type="video/mp4"></video>`;
            }
            
            document.getElementById('mediaContent').innerHTML = content;
            document.getElementById('downloadBtn').onclick = () => downloadMedia(mediaId);
            
            new bootstrap.Modal(document.getElementById('mediaModal')).show();
        }
    });
}

function downloadMedia(mediaId) {
    window.open(`/media/${mediaId}/download`, '_blank');
}

function toggleView() {
    const grid = document.getElementById('mediaGrid');
    const icon = document.getElementById('viewIcon');
    const text = document.getElementById('viewText');
    
    if (grid.classList.contains('row')) {
        // Switch to list view
        grid.classList.remove('row');
        grid.classList.add('list-view');
        icon.className = 'fas fa-list';
        text.textContent = 'List View';
    } else {
        // Switch to grid view
        grid.classList.remove('list-view');
        grid.classList.add('row');
        icon.className = 'fas fa-th';
        text.textContent = 'Grid View';
    }
}

// Initialize filters on page load
document.addEventListener('DOMContentLoaded', function() {
    applyFilters();
});
</script>
@endsection
