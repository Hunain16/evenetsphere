<?php $__env->startSection('title', 'Events'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 font-futura" style="color: #000000;">
            <i class="fas fa-calendar" style="color: #333333;"></i> Events
        </h1>
        <div class="d-flex gap-2">
            <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->canOrganizeEvents()): ?>
                    <a href="<?php echo e(route('events.create')); ?>" class="btn btn-gold">
                        <i class="fas fa-plus"></i> Create Event
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filters -->
    <div class="card bg-dark border-gold shadow mb-4">
        <div class="card-header bg-dark border-gold">
            <h6 class="m-0 font-weight-bold text-gold">Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('events.index')); ?>">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <label class="form-label text-white">Search</label>
                        <input type="text" class="form-control" name="search"
                               placeholder="Search events..." value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label text-white">Category</label>
                        <select class="form-control" name="category">
                            <option value="">All Categories</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category); ?>" <?php echo e(request('category') == $category ? 'selected' : ''); ?>>
                                    <?php echo e(ucfirst($category)); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label text-white">Date Filter</label>
                        <select class="form-control" name="date_filter">
                            <option value="">All Dates</option>
                            <option value="upcoming" <?php echo e(request('date_filter') == 'upcoming' ? 'selected' : ''); ?>>Upcoming</option>
                            <option value="past" <?php echo e(request('date_filter') == 'past' ? 'selected' : ''); ?>>Past</option>
                            <option value="today" <?php echo e(request('date_filter') == 'today' ? 'selected' : ''); ?>>Today</option>
                        </select>
                    </div>
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->canOrganizeEvents()): ?>
                            <div class="col-md-2 mb-2">
                                <label class="form-label text-white">Status</label>
                                <select class="form-control" name="status">
                                    <option value="">All Status</option>
                                    <option value="draft" <?php echo e(request('status') == 'draft' ? 'selected' : ''); ?>>Draft</option>
                                    <option value="published" <?php echo e(request('status') == 'published' ? 'selected' : ''); ?>>Published</option>
                                    <option value="cancelled" <?php echo e(request('status') == 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                                    <option value="completed" <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>Completed</option>
                                </select>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <div class="col-md-3 mb-2">
                        <label class="form-label text-white">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gold me-2">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="<?php echo e(route('events.index')); ?>" class="btn btn-outline-light">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Events Grid -->
    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card bg-dark border-gold shadow h-100">
                    <?php if($event->banner_image): ?>
                        <img src="<?php echo e(Storage::url($event->banner_image)); ?>" class="card-img-top" alt="<?php echo e($event->title); ?>" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="<?php echo e($event->category_icon); ?> fa-3x text-gold"></i>
                        </div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge <?php echo e($event->status_badge); ?>"><?php echo e(ucfirst($event->status)); ?></span>
                            <span class="badge bg-gold text-dark"><?php echo e(ucfirst($event->category)); ?></span>
                        </div>

                        <h5 class="card-title text-white"><?php echo e($event->title); ?></h5>
                        <p class="card-text text-light small"><?php echo e(Str::limit($event->description, 100)); ?></p>
                            
                        <div class="mt-auto">
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <small class="text-gold">
                                        <i class="fas fa-calendar"></i> <?php echo e($event->formatted_date); ?>

                                    </small>
                                </div>
                                <div class="col-6">
                                    <small class="text-gold">
                                        <i class="fas fa-clock"></i> <?php echo e($event->formatted_time); ?>

                                    </small>
                                </div>
                            </div>

                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <small class="text-light">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo e($event->venue); ?>

                                    </small>
                                </div>
                                <div class="col-6">
                                    <small class="text-light">
                                        <i class="fas fa-users"></i> <?php echo e($event->registered_count); ?>/<?php echo e($event->max_participants); ?>

                                    </small>
                                </div>
                            </div>

                            <?php if($event->registration_fee > 0): ?>
                                <div class="text-center mb-2">
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-rupee-sign"></i> <?php echo e(number_format($event->registration_fee, 2)); ?>

                                    </span>
                                </div>
                            <?php endif; ?>

                            <div class="d-grid">
                                <a href="<?php echo e(route('events.show', $event)); ?>" class="btn btn-gold">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="card bg-dark border-gold shadow">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-gold mb-3"></i>
                        <h4 class="text-white">No events found</h4>
                        <p class="text-light">Try adjusting your search criteria or check back later.</p>
                        <?php if(auth()->guard()->check()): ?>
                            <?php if(auth()->user()->canOrganizeEvents()): ?>
                                <a href="<?php echo e(route('events.create')); ?>" class="btn btn-gold">
                                    <i class="fas fa-plus"></i> Create First Event
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if($events->hasPages()): ?>
        <div class="d-flex justify-content-center mt-4">
            <?php echo e($events->appends(request()->query())->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asp.APTECHNK1\Desktop\evenetsphere\resources\views/events/index.blade.php ENDPATH**/ ?>