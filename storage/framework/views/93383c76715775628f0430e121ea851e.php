<?php $__env->startSection('title', 'Gallery - EventSphere'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/twogood.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/custom-fonts.css')); ?>">
<style>
    body {
        background: #F8F0EB !important;
        color: #000000 !important;
        font-family: 'Gilroy', sans-serif;
    }
    
    .gallery-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        overflow: hidden;
        height: 100%;
    }
    
    .gallery-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .gallery-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .gallery-card:hover .gallery-image {
        transform: scale(1.05);
    }
    
    .gallery-video {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }
    
    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.7) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .gallery-card:hover .gallery-overlay {
        opacity: 1;
    }
    
    .gallery-info {
        padding: 20px;
    }
    
    .gallery-title {
        font-family: 'Futura', sans-serif;
        font-size: 1.1rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .gallery-title a:hover {
        color: #007bff !important;
        transition: color 0.3s ease;
    }
    
    .gallery-event {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 10px;
    }
    
    .gallery-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.8rem;
        color: #999;
    }
    
    .filter-section {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
    
    .btn-filter {
        background: #333;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 20px;
        margin: 5px;
        transition: all 0.3s ease;
    }
    
    .btn-filter:hover, .btn-filter.active {
        background: #007bff;
        color: white;
        transform: translateY(-2px);
    }
    
    .video-play-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 3rem;
        color: white;
        opacity: 0.8;
        transition: opacity 0.3s ease;
    }
    
    .gallery-card:hover .video-play-icon {
        opacity: 1;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid" style="background: #F8F0EB; min-height: 100vh; padding: 20px;">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0" style="color: #333; font-family: 'Futura', sans-serif;">
                        <i class="fas fa-images" style="color: #007bff;"></i> Media Gallery
                    </h1>
                    <p class="mb-0" style="color: #666;">
                        Explore photos and videos from our events
                    </p>

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" style="margin-top: 10px;">
                        <ol class="breadcrumb" style="background: none; padding: 0; margin: 0;">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(route('public.gallery')); ?>" style="color: #007bff; text-decoration: none;">
                                    <i class="fas fa-home"></i> Gallery Home
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page" style="color: #666;">
                                All Events
                            </li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?php echo e(route('events.index')); ?>" class="btn btn-outline-primary">
                        <i class="fas fa-calendar"></i> Browse Events
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number"><?php echo e($stats['total']); ?></div>
                <div class="stats-label">Total Media</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="stats-number"><?php echo e($stats['images']); ?></div>
                <div class="stats-label">Images</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="stats-number"><?php echo e($stats['videos']); ?></div>
                <div class="stats-label">Videos</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="stats-number"><?php echo e($stats['events']); ?></div>
                <div class="stats-label">Events</div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="filter-section">
        <form method="GET" action="<?php echo e(route('gallery.index')); ?>" id="filterForm">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search media..." 
                           value="<?php echo e(request('search')); ?>" onchange="document.getElementById('filterForm').submit();">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" onchange="document.getElementById('filterForm').submit();">
                        <option value="all">All Categories</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category); ?>" <?php echo e(request('category') == $category ? 'selected' : ''); ?>>
                                <?php echo e(ucfirst($category)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select" onchange="document.getElementById('filterForm').submit();">
                        <option value="all">All Types</option>
                        <option value="image" <?php echo e(request('type') == 'image' ? 'selected' : ''); ?>>Images</option>
                        <option value="video" <?php echo e(request('type') == 'video' ? 'selected' : ''); ?>>Videos</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sort By</label>
                    <select name="sort" class="form-select" onchange="document.getElementById('filterForm').submit();">
                        <option value="newest" <?php echo e(request('sort') == 'newest' ? 'selected' : ''); ?>>Newest First</option>
                        <option value="oldest" <?php echo e(request('sort') == 'oldest' ? 'selected' : ''); ?>>Oldest First</option>
                        <option value="name" <?php echo e(request('sort') == 'name' ? 'selected' : ''); ?>>By Name</option>
                        <option value="event" <?php echo e(request('sort') == 'event' ? 'selected' : ''); ?>>By Event</option>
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

    <!-- Media Gallery Grid -->
    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $media; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="gallery-card">
                    <div class="position-relative" style="overflow: hidden;">
                        <?php if($item->file_type == 'image'): ?>
                            <a href="<?php echo e(route('gallery.detail', $item)); ?>" style="text-decoration: none;">
                                <img src="<?php echo e($item->file_url); ?>" alt="<?php echo e($item->caption); ?>" class="gallery-image">
                            </a>
                            <div class="gallery-overlay">
                                <a href="<?php echo e(route('gallery.detail', $item)); ?>" class="btn btn-light btn-sm me-2">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                                <?php if(auth()->guard()->check()): ?>
                                <button class="btn btn-danger btn-sm" onclick="toggleSaveMedia(<?php echo e($item->id); ?>, this)"
                                        data-saved="<?php echo e(auth()->user()->savedMedia->contains('media_id', $item->id) ? 'true' : 'false'); ?>">
                                    <i class="fas fa-heart"></i>
                                    <span class="save-text"><?php echo e(auth()->user()->savedMedia->contains('media_id', $item->id) ? 'Saved' : 'Save'); ?></span>
                                </button>
                                <?php endif; ?>
                            </div>
                        <?php elseif($item->file_type == 'video'): ?>
                            <a href="<?php echo e(route('gallery.detail', $item)); ?>" style="text-decoration: none;">
                                <video class="gallery-video" poster="<?php echo e(asset('images/video-poster.jpg')); ?>">
                                    <source src="<?php echo e($item->file_url); ?>" type="video/mp4">
                                </video>
                                <div class="video-play-icon">
                                    <i class="fas fa-play-circle"></i>
                                </div>
                            </a>
                            <div class="gallery-overlay">
                                <a href="<?php echo e(route('gallery.detail', $item)); ?>" class="btn btn-light btn-sm me-2">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                                <?php if(auth()->guard()->check()): ?>
                                <button class="btn btn-danger btn-sm" onclick="toggleSaveMedia(<?php echo e($item->id); ?>, this)"
                                        data-saved="<?php echo e(auth()->user()->savedMedia->contains('media_id', $item->id) ? 'true' : 'false'); ?>">
                                    <i class="fas fa-heart"></i>
                                    <span class="save-text"><?php echo e(auth()->user()->savedMedia->contains('media_id', $item->id) ? 'Saved' : 'Save'); ?></span>
                                </button>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="gallery-info">
                        <h5 class="gallery-title">
                            <a href="<?php echo e(route('gallery.detail', $item)); ?>" style="text-decoration: none; color: inherit;">
                                <?php echo e($item->caption ?: 'Untitled'); ?>

                            </a>
                        </h5>
                        <p class="gallery-event">
                            <i class="fas fa-calendar"></i> <?php echo e($item->event->title); ?>

                        </p>
                        <div class="gallery-meta">
                            <span><i class="fas fa-user"></i> <?php echo e($item->uploadedBy->name); ?></span>
                            <span><i class="fas fa-clock"></i> <?php echo e($item->created_at->diffForHumans()); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-images fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No media found</h4>
                    <p class="text-muted">Try adjusting your filters or check back later for new content.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if($media->hasPages()): ?>
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    <?php echo e($media->appends(request()->query())->links()); ?>

                </div>
            </div>
        </div>
    <?php endif; ?>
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
    window.location.href = '<?php echo e(route("gallery.index")); ?>';
}

function viewMedia(mediaId) {
    // Implementation for viewing media in modal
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
                document.getElementById('downloadBtn').onclick = () => downloadMedia(mediaId);
                
                new bootstrap.Modal(document.getElementById('mediaModal')).show();
            }
        })
        .catch(error => console.error('Error:', error));
}

function playVideo(mediaId) {
    viewMedia(mediaId);
}

function downloadMedia(mediaId) {
    window.open(`/media/${mediaId}/download`, '_blank');
}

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
                saveText.textContent = 'Save';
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asp.APTECHNK1\Desktop\evenetsphere\resources\views/gallery/cards.blade.php ENDPATH**/ ?>