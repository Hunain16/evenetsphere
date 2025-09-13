<?php $__env->startSection('title', 'Gallery - EventSphere'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .gallery-hero {
        min-height: 100vh;
        position: relative;
        width: 100%;
        padding: 0 2vw;
        padding-top: 18vh;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        background: linear-gradient(135deg, #fefefe 0%, #f9f7f4 100%);
    }

    .gallery-hero h1 {
        font-size: clamp(4rem, 12vw, 14rem);
        text-transform: uppercase;
        font-family: 'Futura', sans-serif;
        font-weight: 700;
        line-height: 0.85;
        letter-spacing: -0.02em;
        text-align: center;
        margin-bottom: 3vw;
        color: #1a1a1a;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .gallery-hero p {
        font-size: clamp(1rem, 1.5vw, 1.8rem);
        text-align: center;
        max-width: 65%;
        line-height: 1.7;
        color: #555;
        font-family: 'Gilroy', sans-serif;
        font-weight: 400;
        margin-bottom: 4vw;
    }

    .gallery-content {
        padding: 8vw 5vw;
        background-color: #F8F0EB;
        position: relative;
    }

    .gallery-content::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #333333 0%, #666666 50%, #333333 100%);
    }

    .category-filters {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 1.5rem;
        margin-bottom: 4rem;
        padding: 0 2rem;
    }

    .category-filter {
        padding: 0;
        border: 2px solid #333333;
        background: #F8F0EB;
        color: #333333;
        font-family: 'Futura', sans-serif;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        border-radius: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
        text-decoration: none;
        display: inline-block;
        width: 280px;
        height: 200px;
    }

    .category-filter-image {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 23px 23px 0 0;
        transition: transform 0.4s ease;
    }

    .category-filter:hover .category-filter-image {
        transform: scale(1.1);
    }

    .category-filter-content {
        padding: 15px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        height: 80px;
        background: linear-gradient(to bottom, rgba(248,240,235,0.95), rgba(248,240,235,1));
    }

    .category-filter::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(51,51,51,0.1) 0%, rgba(51,51,51,0.3) 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
        border-radius: 23px;
    }

    .category-filter:hover::after {
        opacity: 1;
    }

    .category-filter::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s ease;
    }

    .category-filter:hover::before {
        left: 100%;
    }

    .category-filter:hover,
    .category-filter.active {
        background: #333333;
        color: #F8F0EB !important;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        border-color: #000000;
        text-decoration: none;
    }

    /* Row-based Gallery Styles - Enhanced Theme Design */
    .gallery-rows {
        margin-top: 3rem;
        padding: 0 2rem;
    }

    .gallery-card {
        background: #FFFFFF;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        border: 2px solid #333333;
        height: 100%;
        min-height: 420px;
        display: flex;
        flex-direction: column;
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
    }

    .gallery-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #333333 0%, #666666 50%, #333333 100%);
        z-index: 1;
    }

    .gallery-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        border-color: #000000;
    }

    .gallery-image-container {
        position: relative;
        width: 100%;
        height: 260px;
        overflow: hidden;
        background: #f5f5f5;
        border-radius: 15px 15px 0 0;
    }

    .gallery-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
        display: block;
        transition: all 0.4s ease;
        filter: brightness(0.95) contrast(1.05);
        max-width: 100%;
    }

    .gallery-card:hover .gallery-image {
        transform: scale(1.1);
        filter: brightness(1.1) contrast(1.2);
    }

    .gallery-video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.4s ease;
    }

    .gallery-info {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        background: #FFFFFF;
        position: relative;
        min-height: 140px;
        border-top: 1px solid #e0e0e0;
    }

    .gallery-title {
        font-family: 'Futura', sans-serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: #000000;
        margin-bottom: 0.75rem;
        line-height: 1.2;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .gallery-description {
        color: #333333;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 1.25rem;
        flex-grow: 1;
        font-family: 'Gilroy', sans-serif;
        font-weight: 400;
    }

    .gallery-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid #d3d3d3;
    }

    .gallery-meta .badge {
        font-size: 0.8rem;
        padding: 0.4rem 0.8rem;
        font-weight: 600;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-family: 'Futura', sans-serif;
    }

    .badge.bg-primary {
        background: #333333 !important;
        color: #F8F0EB !important;
    }

    .badge.bg-success {
        background: #2d5a27 !important;
        color: #F8F0EB !important;
    }

    .badge.bg-warning {
        background: #b8860b !important;
        color: #F8F0EB !important;
    }

    .badge.bg-info {
        background: #1e3a8a !important;
        color: #F8F0EB !important;
    }

    .badge.bg-secondary {
        background: #4a5568 !important;
        color: #F8F0EB !important;
    }

    .badge.bg-danger {
        background: #991b1b !important;
        color: #F8F0EB !important;
    }

    .gallery-meta small {
        color: #666666;
        font-weight: 500;
        font-family: 'Gilroy', sans-serif;
    }

    .no-media-card {
        background: #F8F0EB;
        border-radius: 20px;
        border: 2px dashed #333333;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .gallery-overlay h3 {
        font-family: 'Futura', sans-serif;
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
    }

    .gallery-overlay p {
        font-size: 0.9rem;
        opacity: 0.9;
        margin: 0;
    }

    .floating-images {
        position: relative;
        height: 100vh;
        overflow: hidden;
    }

    .img-container {
        position: absolute;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        cursor: pointer;
        border: 3px solid #333333;
    }

    .img-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #333333 0%, #666666 50%, #333333 100%);
        z-index: 2;
    }

    .img-container:hover {
        transform: scale(1.08) rotate(2deg);
        z-index: 10;
        box-shadow: 0 25px 50px rgba(0,0,0,0.35);
        border-color: #000000;
    }

    .img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
        transition: all 0.4s ease;
        filter: brightness(0.9) contrast(1.1);
        max-width: 100%;
        display: block;
    }

    .img-container:hover img {
        transform: scale(1.1);
        filter: brightness(1.1) contrast(1.2);
    }

    .img-name {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(51,51,51,0.95));
        color: #F8F0EB;
        padding: 1.25rem;
        font-family: 'Futura', sans-serif;
        font-size: 0.9rem;
        text-align: center;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }

    .img-container:hover .img-name {
        transform: translateY(0);
    }

    /* Floating image positions - Responsive sizes */
    .img1 { top: 10%; left: 5%; width: min(200px, 15vw); height: min(250px, 18vw); }
    .img2 { top: 15%; right: 10%; width: min(180px, 13vw); height: min(220px, 16vw); }
    .img3 { top: 40%; left: 15%; width: min(220px, 16vw); height: min(280px, 20vw); }
    .img4 { top: 35%; right: 5%; width: min(190px, 14vw); height: min(240px, 17vw); }
    .img5 { top: 65%; left: 8%; width: min(210px, 15vw); height: min(260px, 19vw); }
    .img6 { top: 60%; right: 15%; width: min(200px, 15vw); height: min(250px, 18vw); }
    .img7 { top: 20%; left: 35%; width: min(180px, 13vw); height: min(230px, 17vw); }
    .img8 { top: 50%; left: 40%; width: min(200px, 15vw); height: min(250px, 18vw); }
    .img9 { top: 25%; right: 35%; width: min(190px, 14vw); height: min(240px, 17vw); }
    .img10 { top: 70%; left: 30%; width: min(180px, 13vw); height: min(220px, 16vw); }
    .img11 { top: 75%; right: 30%; width: min(200px, 15vw); height: min(250px, 18vw); }
    .img12 { top: 45%; left: 60%; width: min(190px, 14vw); height: min(240px, 17vw); }

    @media (max-width: 768px) {
        .floating-images {
            display: none;
        }

        .category-filters {
            gap: 1rem;
            padding: 0 1rem;
        }

        .category-filter {
            width: 240px;
            height: 180px;
        }

        .category-filter-image {
            height: 100px;
        }

        .category-filter-content {
            height: 80px;
            padding: 10px 15px;
        }

        .gallery-rows {
            margin-top: 2rem;
        }

        .gallery-card {
            margin-bottom: 1rem;
            min-height: 380px;
            width: 100%;
        }

        .gallery-image-container {
            height: 240px;
            width: 100%;
        }

        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center;
            max-width: 100%;
        }

        .gallery-info {
            padding: 1rem;
        }

        .gallery-title {
            font-size: 1rem;
        }

        .gallery-description {
            font-size: 0.85rem;
        }

        .gallery-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
    }

    @media (max-width: 576px) {
        .category-filters {
            gap: 0.8rem;
            padding: 0 0.5rem;
        }

        .category-filter {
            width: 200px;
            height: 160px;
        }

        .category-filter-image {
            height: 90px;
        }

        .category-filter-content {
            height: 70px;
            padding: 8px 12px;
        }

        .category-filter-content div {
            font-size: 0.8rem;
        }

        .category-filter-content small {
            font-size: 0.65rem;
        }

        .gallery-card {
            min-height: 320px;
            width: 100%;
            margin-bottom: 1rem;
        }

        .gallery-image-container {
            height: 200px;
            width: 100%;
        }

        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center;
            max-width: 100%;
        }

        .gallery-info {
            padding: 0.75rem;
        }

        .gallery-title {
            font-size: 0.9rem;
        }

        .gallery-description {
            font-size: 0.8rem;
        }
    }

    /* Extra responsive fixes for very small screens */
    @media (max-width: 480px) {
        .col-lg-3, .col-md-6, .col-sm-6 {
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }

        .gallery-card {
            min-height: 300px;
        }

        .gallery-image-container {
            height: 180px;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="gallery-hero">
    <h1>Gallery</h1>
    <p>
        Explore moments of community, connection, and positive change through our visual stories.
    </p>
</div>

<div class="gallery-content">
    <!-- Category Filters -->
    <div class="category-filters">
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter active" data-category="all">
            <img src="<?php echo e($categoryImages['all'] ?? 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=400&h=300&fit=crop'); ?>"
                 alt="All Events" class="category-filter-image">
            <div class="category-filter-content">
                <div>All Events</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;"><?php echo e($mediaItems->count()); ?> items</small>
            </div>
        </a>

        <?php if(isset($categories['cultural']) && $categories['cultural']['count'] > 0): ?>
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter" data-category="cultural">
            <img src="<?php echo e($categoryImages['cultural'] ?? 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=400&h=300&fit=crop'); ?>"
                 alt="Cultural Events" class="category-filter-image">
            <div class="category-filter-content">
                <div>Cultural Events</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;"><?php echo e($categories['cultural']['count']); ?> items</small>
            </div>
        </a>
        <?php endif; ?>

        <?php if(isset($categories['technical']) && $categories['technical']['count'] > 0): ?>
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter" data-category="technical">
            <img src="<?php echo e($categoryImages['technical'] ?? 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=400&h=300&fit=crop'); ?>"
                 alt="Technical Fests" class="category-filter-image">
            <div class="category-filter-content">
                <div>Technical Fests</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;"><?php echo e($categories['technical']['count']); ?> items</small>
            </div>
        </a>
        <?php endif; ?>

        <?php if(isset($categories['sports']) && $categories['sports']['count'] > 0): ?>
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter" data-category="sports">
            <img src="<?php echo e($categoryImages['sports'] ?? 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=300&fit=crop'); ?>"
                 alt="Sports Meets" class="category-filter-image">
            <div class="category-filter-content">
                <div>Sports Meets</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;"><?php echo e($categories['sports']['count']); ?> items</small>
            </div>
        </a>
        <?php endif; ?>

        <?php if(isset($categories['annual']) && $categories['annual']['count'] > 0): ?>
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter" data-category="annual">
            <img src="<?php echo e($categoryImages['annual'] ?? 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=400&h=300&fit=crop'); ?>"
                 alt="Annual Day Functions" class="category-filter-image">
            <div class="category-filter-content">
                <div>Annual Day Functions</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;"><?php echo e($categories['annual']['count']); ?> items</small>
            </div>
        </a>
        <?php endif; ?>

        <?php if(isset($categories['workshop']) && $categories['workshop']['count'] > 0): ?>
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter" data-category="workshop">
            <img src="<?php echo e($categoryImages['workshop'] ?? 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=400&h=300&fit=crop'); ?>"
                 alt="Workshops & Seminars" class="category-filter-image">
            <div class="category-filter-content">
                <div>Workshops & Seminars</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;"><?php echo e($categories['workshop']['count']); ?> items</small>
            </div>
        </a>
        <?php endif; ?>

        <?php if(isset($categories['seminar']) && $categories['seminar']['count'] > 0): ?>
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter" data-category="seminar">
            <img src="<?php echo e($categoryImages['seminar'] ?? 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=400&h=300&fit=crop'); ?>"
                 alt="Seminars" class="category-filter-image">
            <div class="category-filter-content">
                <div>Seminars</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;"><?php echo e($categories['seminar']['count']); ?> items</small>
            </div>
        </a>
        <?php endif; ?>

        <?php if(isset($categories['competition']) && $categories['competition']['count'] > 0): ?>
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter" data-category="competition">
            <img src="<?php echo e($categoryImages['competition'] ?? 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=400&h=300&fit=crop'); ?>"
                 alt="Intercollegiate Competitions" class="category-filter-image">
            <div class="category-filter-content">
                <div>Intercollegiate Competitions</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;"><?php echo e($categories['competition']['count']); ?> items</small>
            </div>
        </a>
        <?php endif; ?>

        <!-- Show fallback categories if no data exists -->
        <?php if(!isset($categories) || $categories->isEmpty()): ?>
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter" data-category="cultural">
            <img src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=400&h=300&fit=crop"
                 alt="Cultural Events" class="category-filter-image">
            <div class="category-filter-content">
                <div>Cultural Events</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;">Explore</small>
            </div>
        </a>
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter" data-category="technical">
            <img src="https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=400&h=300&fit=crop"
                 alt="Technical Fests" class="category-filter-image">
            <div class="category-filter-content">
                <div>Technical Fests</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;">Explore</small>
            </div>
        </a>
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter" data-category="sports">
            <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&h=300&fit=crop"
                 alt="Sports Meets" class="category-filter-image">
            <div class="category-filter-content">
                <div>Sports Meets</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;">Explore</small>
            </div>
        </a>
        <a href="<?php echo e(route('gallery.index')); ?>" class="category-filter" data-category="annual">
            <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=400&h=300&fit=crop"
                 alt="Annual Day Functions" class="category-filter-image">
            <div class="category-filter-content">
                <div>Annual Day Functions</div>
                <small style="font-size: 0.7rem; opacity: 0.8; font-weight: 400;">Explore</small>
            </div>
        </a>
        <?php endif; ?>
    </div>

    <!-- Floating Images Section (Desktop) -->
  

    <!-- Row-based Gallery Section -->
<div class="gallery-rows" style="margin-top:40px;">
    <?php $__empty_1 = true; $__currentLoopData = $mediaItems->chunk(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        
        <div class="gallery-row" style="margin-bottom:30px;">
            <div style="display:flex; flex-wrap:wrap; gap:20px;">
                <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $media): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div style="flex:1 1 calc(25% - 20px); background:#F8F0EB; border-radius:12px; overflow:hidden; box-shadow:0px 5px 15px rgba(51,51,51,0.1); border: 2px solid #333333;">
                    <div style="width:100%; height:200px; overflow:hidden;">
                        <?php if(str_contains($media->file_type, 'image')): ?>
                            <img src="<?php echo e($media->file_url); ?>"
                                 alt="<?php echo e($media->caption ?? $media->event->title); ?>"
                                 style="width:100%; height:100%; object-fit:cover; transition: transform 0.3s ease;"
                                 onmouseover="this.style.transform='scale(1.05)'"
                                 onmouseout="this.style.transform='scale(1)'">
                        <?php else: ?>
                            <video controls style="width:100%; height:100%; object-fit:cover;">
                                <source src="<?php echo e($media->file_url); ?>" type="<?php echo e($media->file_type); ?>">
                                Your browser does not support the video tag.
                            </video>
                        <?php endif; ?>
                    </div>
                    <div style="padding:15px;">
                        <h5 style="font-size:1.1rem; font-weight:600; margin-bottom:8px; color:#000000;"><?php echo e($media->event->title ?? 'Event'); ?></h5>
                        <p style="font-size:0.9rem; color:#666666; margin-bottom:10px;"><?php echo e(Str::limit($media->caption ?? $media->event->description ?? 'Event media', 80)); ?></p>
                        <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.85rem;">
                            <span style="background:#333333; color:#F8F0EB; padding:3px 8px; border-radius:5px;">
                                <?php echo e(ucfirst($media->event->category ?? 'other')); ?>

                            </span>
                            <small style="color:#666666;"><?php echo e($media->created_at->format('M d, Y')); ?></small>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        
        <div style="display:flex; flex-wrap:wrap; gap:20px; margin-bottom:30px;">

            
            <a href="<?php echo e(route('gallery.index')); ?>" style="text-decoration: none; flex:1 1 calc(25% - 20px);">
                <div style="background:#F8F0EB; border-radius:12px; overflow:hidden; box-shadow:0px 5px 15px rgba(51,51,51,0.1); border: 2px solid #333333; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="width:100%; height:200px; overflow:hidden;">
                        <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&h=600&fit=crop"
                             alt="Cultural Dance Performance"
                             style="width:100%; height:100%; object-fit:cover; transition: transform 0.3s ease;"
                             onmouseover="this.style.transform='scale(1.05)'"
                             onmouseout="this.style.transform='scale(1)'">
                    </div>
                    <div style="padding:15px;">
                        <h5 style="font-size:1.1rem; font-weight:600; margin-bottom:8px; color:#000000;">Cultural Dance Performance</h5>
                        <p style="font-size:0.9rem; color:#666666; margin-bottom:10px;">Students showcasing traditional dance forms during cultural fest</p>
                        <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.85rem;">
                            <span style="background:#333333; color:#F8F0EB; padding:3px 8px; border-radius:5px;">Cultural</span>
                            <small style="color:#666666;">Sample Event</small>
                        </div>
                    </div>
                </div>
            </a>

            <div style="flex:1 1 calc(25% - 20px); background:#F8F0EB; border-radius:12px; overflow:hidden; box-shadow:0px 5px 15px rgba(51,51,51,0.1); border: 2px solid #333333;">
                <div style="width:100%; height:200px; overflow:hidden;">
                    <img src="<?php echo e(asset('images/cultural2.jpg')); ?>" alt="Music Festival" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div style="padding:15px;">
                    <h5 style="font-size:1.1rem; font-weight:600; margin-bottom:8px; color:#000000;">Music Festival</h5>
                    <p style="font-size:0.9rem; color:#666666; margin-bottom:10px;">Annual music festival featuring student bands and performances</p>
                    <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.85rem;">
                        <span style="background:#333333; color:#F8F0EB; padding:3px 8px; border-radius:5px;">Cultural</span>
                        <small style="color:#666666;">Sample Event</small>
                    </div>
                </div>
            </div>

            
            <div style="flex:1 1 calc(25% - 20px); background:#F8F0EB; border-radius:12px; overflow:hidden; box-shadow:0px 5px 15px rgba(51,51,51,0.1); border: 2px solid #333333;">
                <div style="width:100%; height:200px; overflow:hidden;">
                    <img src="<?php echo e(asset('images/tech1.jpg')); ?>" alt="Coding Competition" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div style="padding:15px;">
                    <h5 style="font-size:1.1rem; font-weight:600; margin-bottom:8px; color:#000000;">Coding Competition</h5>
                    <p style="font-size:0.9rem; color:#666666; margin-bottom:10px;">Students participating in programming challenges and hackathons</p>
                    <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.85rem;">
                        <span style="background:#333333; color:#F8F0EB; padding:3px 8px; border-radius:5px;">Technical</span>
                        <small style="color:#666666;">Sample Event</small>
                    </div>
                </div>
            </div>

            <div style="flex:1 1 calc(25% - 20px); background:#F8F0EB; border-radius:12px; overflow:hidden; box-shadow:0px 5px 15px rgba(51,51,51,0.1); border: 2px solid #333333;">
                <div style="width:100%; height:200px; overflow:hidden;">
                    <img src="<?php echo e(asset('images/tech2.jpg')); ?>" alt="Robotics Exhibition" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div style="padding:15px;">
                    <h5 style="font-size:1.1rem; font-weight:600; margin-bottom:8px; color:#000000;">Robotics Exhibition</h5>
                    <p style="font-size:0.9rem; color:#666666; margin-bottom:10px;">Innovative robotics projects and demonstrations by students</p>
                    <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.85rem;">
                        <span style="background:#333333; color:#F8F0EB; padding:3px 8px; border-radius:5px;">Technical</span>
                        <small style="color:#666666;">Sample Event</small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>


</div>

<script>
// Add smooth hover effects and animations
document.addEventListener('DOMContentLoaded', function() {
    // Add click animation to category filters
    const categoryFilters = document.querySelectorAll('.category-filter');
    categoryFilters.forEach(filter => {
        filter.addEventListener('click', function(e) {
            // Add a brief animation before navigation
            this.style.transform = 'translateY(-3px) scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'translateY(-3px)';
            }, 150);
        });
    });

    // Add loading animation for gallery cards
    const galleryCards = document.querySelectorAll('[style*="flex:1 1 calc(25% - 20px)"]');
    galleryCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asp.APTECHNK1\Desktop\evenetsphere\resources\views/public/gallery.blade.php ENDPATH**/ ?>