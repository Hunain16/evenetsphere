<?php $__env->startSection('title', 'My Feedback - Event Sphere'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0" style="color: #000000; font-family: 'Futura', sans-serif; font-weight: 700;">
                        <i class="fas fa-comments me-2"></i>My Feedback
                    </h1>
                    <p class="text-muted mb-0">Manage your event feedback and reviews</p>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: #d4edda; border-color: #c3e6cb; color: #155724;">
                    <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background-color: #f8d7da; border-color: #f5c6cb; color: #721c24;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Events Available for Feedback -->
            <div class="card mb-4" style="background-color: #F8F0EB; border: 2px solid #333333; border-radius: 15px;">
                <div class="card-header" style="background-color: #333333; color: #F8F0EB; border-radius: 13px 13px 0 0;">
                    <h5 class="mb-0" style="font-family: 'Futura', sans-serif; font-weight: 700;">
                        <i class="fas fa-star me-2"></i>Events Available for Feedback
                    </h5>
                </div>
                <div class="card-body">
                    <?php if($registeredEvents->count() > 0): ?>
                        <div class="row">
                            <?php $__currentLoopData = $registeredEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $userFeedback = $event->feedback->where('user_id', auth()->id())->first();
                                    $canLeaveFeedback = !$userFeedback && $event->event_date < now();
                                ?>
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <div class="card h-100" style="border: 1px solid #333333; border-radius: 10px;">
                                        <div class="card-body">
                                            <h6 class="card-title" style="color: #000000; font-weight: 600;"><?php echo e($event->title); ?></h6>
                                            <p class="card-text text-muted small"><?php echo e(Str::limit($event->description, 80)); ?></p>
                                            <p class="small mb-2">
                                                <i class="fas fa-calendar me-1"></i>
                                                <?php echo e($event->event_date->format('M d, Y')); ?>

                                            </p>
                                            
                                            <?php if($userFeedback): ?>
                                                <div class="alert alert-info small mb-2" style="background-color: #d1ecf1; border-color: #bee5eb;">
                                                    <i class="fas fa-check-circle me-1"></i>
                                                    Feedback submitted (<?php echo e($userFeedback->rating); ?>/5 stars)
                                                </div>
                                            <?php elseif($canLeaveFeedback): ?>
                                                <button class="btn btn-primary btn-sm" onclick="showFeedbackModal(<?php echo e($event->id); ?>, '<?php echo e($event->title); ?>')" style="background-color: #333333; border-color: #333333;">
                                                    <i class="fas fa-plus me-1"></i>Leave Feedback
                                                </button>
                                            <?php else: ?>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>
                                                    Feedback available after event
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Events Found</h5>
                            <p class="text-muted">You haven't registered for any events yet.</p>
                            <a href="<?php echo e(route('events.index')); ?>" class="btn btn-primary" style="background-color: #333333; border-color: #333333;">
                                <i class="fas fa-search me-1"></i>Browse Events
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- My Feedback History -->
            <div class="card" style="background-color: #F8F0EB; border: 2px solid #333333; border-radius: 15px;">
                <div class="card-header" style="background-color: #333333; color: #F8F0EB; border-radius: 13px 13px 0 0;">
                    <h5 class="mb-0" style="font-family: 'Futura', sans-serif; font-weight: 700;">
                        <i class="fas fa-history me-2"></i>My Feedback History
                    </h5>
                </div>
                <div class="card-body">
                    <?php if($userFeedback->count() > 0): ?>
                        <?php $__currentLoopData = $userFeedback; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feedback): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="card mb-3" style="border: 1px solid #d3d3d3; border-radius: 10px;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="card-title mb-1" style="color: #000000; font-weight: 600;">
                                                <?php echo e($feedback->event->title); ?>

                                            </h6>
                                            <div class="mb-2">
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <?php if($i <= $feedback->rating): ?>
                                                        <i class="fas fa-star text-warning"></i>
                                                    <?php else: ?>
                                                        <i class="far fa-star text-muted"></i>
                                                    <?php endif; ?>
                                                <?php endfor; ?>
                                                <span class="ms-2 small text-muted">(<?php echo e($feedback->rating); ?>/5)</span>
                                            </div>
                                            <?php if($feedback->comment): ?>
                                                <p class="card-text"><?php echo e($feedback->comment); ?></p>
                                            <?php endif; ?>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                Submitted on <?php echo e($feedback->created_at->format('M d, Y g:i A')); ?>

                                            </small>
                                            <span class="badge ms-2 
                                                <?php if($feedback->status === 'approved'): ?> bg-success
                                                <?php elseif($feedback->status === 'rejected'): ?> bg-danger
                                                <?php else: ?> bg-warning <?php endif; ?>">
                                                <?php echo e(ucfirst($feedback->status)); ?>

                                            </span>
                                        </div>
                                        <div class="ms-3">
                                            <?php if($feedback->status === 'pending'): ?>
                                                <form method="POST" action="<?php echo e(route('participant.feedback.delete', $feedback)); ?>" class="d-inline">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                            onclick="return confirm('Are you sure you want to delete this feedback?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            <?php echo e($userFeedback->links()); ?>

                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Feedback Yet</h5>
                            <p class="text-muted">You haven't submitted any feedback yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Feedback Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: #F8F0EB; border: 2px solid #333333;">
            <div class="modal-header" style="background-color: #333333; color: #F8F0EB;">
                <h5 class="modal-title" style="font-family: 'Futura', sans-serif; font-weight: 700;">
                    <i class="fas fa-star me-2"></i>Leave Feedback
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo e(route('participant.feedback.submit')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <input type="hidden" name="event_id" id="modal-event-id">
                    
                    <div class="mb-3">
                        <label class="form-label" style="color: #000000; font-weight: 600;">Event</label>
                        <p id="modal-event-title" class="text-muted"></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" style="color: #000000; font-weight: 600;">Rating *</label>
                        <div class="rating-input">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <input type="radio" name="rating" value="<?php echo e($i); ?>" id="star<?php echo e($i); ?>" required>
                                <label for="star<?php echo e($i); ?>" class="star-label">
                                    <i class="fas fa-star"></i>
                                </label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="comment" class="form-label" style="color: #000000; font-weight: 600;">Comment (Optional)</label>
                        <textarea name="comment" id="comment" class="form-control" rows="4" 
                                  placeholder="Share your experience with this event..."
                                  style="border: 1px solid #333333; border-radius: 8px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #333333;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background-color: #333333; border-color: #333333;">
                        <i class="fas fa-paper-plane me-1"></i>Submit Feedback
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
}

.rating-input input[type="radio"] {
    display: none;
}

.star-label {
    color: #ddd;
    font-size: 1.5rem;
    cursor: pointer;
    transition: color 0.2s;
    margin-right: 0.25rem;
}

.rating-input input[type="radio"]:checked ~ .star-label,
.rating-input .star-label:hover,
.rating-input .star-label:hover ~ .star-label {
    color: #ffc107;
}
</style>

<script>
function showFeedbackModal(eventId, eventTitle) {
    document.getElementById('modal-event-id').value = eventId;
    document.getElementById('modal-event-title').textContent = eventTitle;
    
    // Reset rating
    document.querySelectorAll('input[name="rating"]').forEach(input => {
        input.checked = false;
    });
    
    // Reset comment
    document.getElementById('comment').value = '';
    
    new bootstrap.Modal(document.getElementById('feedbackModal')).show();
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asp.APTECHNK1\Desktop\evenetsphere\resources\views/feedback/participant-index.blade.php ENDPATH**/ ?>