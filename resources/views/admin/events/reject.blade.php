@extends('layouts.app')

@section('title', 'Reject Event - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-times-circle" style="color: #dc3545;"></i> Reject Event
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Reject event: {{ $event->title }}</p>
        </div>
        <div>
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back to Events
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Event Summary -->
        <div class="col-lg-8">
            <div class="dashboard-card mb-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-info-circle" style="color: #333333;"></i> Event Summary
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h4 class="font-futura" style="color: #000000;">{{ $event->title }}</h4>
                            <p class="font-gilroy" style="color: #666666;">{{ Str::limit($event->description, 200) }}</p>
                            
                            <div class="row mt-3">
                                <div class="col-sm-6">
                                    <strong class="font-gilroy" style="color: #000000;">Organizer:</strong><br>
                                    <span class="font-gilroy" style="color: #666666;">{{ $event->organizer->name }}</span><br>
                                    <span class="font-gilroy" style="color: #666666;">{{ $event->organizer->email }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <strong class="font-gilroy" style="color: #000000;">Event Details:</strong><br>
                                    <span class="font-gilroy" style="color: #666666;">{{ $event->event_date->format('M d, Y') }}</span><br>
                                    <span class="font-gilroy" style="color: #666666;">{{ $event->venue }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            @if($event->featured_image)
                            <img src="{{ Storage::url($event->featured_image) }}" alt="Event Image" class="img-fluid rounded" style="max-height: 150px;">
                            @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 150px;">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rejection Form -->
        <div class="col-lg-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-ban" style="color: #dc3545;"></i> Rejection Details
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.events.reject', $event) }}" method="POST" id="rejectionForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label font-gilroy">Rejection Reason *</label>
                            <select class="form-control form-control-custom" id="rejection_reason" name="rejection_reason" required onchange="toggleCustomReason()">
                                <option value="">Select a reason</option>
                                <option value="inappropriate_content">Inappropriate Content</option>
                                <option value="insufficient_details">Insufficient Details</option>
                                <option value="scheduling_conflict">Scheduling Conflict</option>
                                <option value="venue_unavailable">Venue Unavailable</option>
                                <option value="budget_constraints">Budget Constraints</option>
                                <option value="safety_concerns">Safety Concerns</option>
                                <option value="policy_violation">Policy Violation</option>
                                <option value="duplicate_event">Duplicate Event</option>
                                <option value="custom">Other (Custom Reason)</option>
                            </select>
                        </div>

                        <div class="mb-3" id="customReasonField" style="display: none;">
                            <label for="custom_reason" class="form-label font-gilroy">Custom Reason *</label>
                            <input type="text" class="form-control form-control-custom" id="custom_reason" name="custom_reason" 
                                   placeholder="Enter custom rejection reason">
                        </div>

                        <div class="mb-3">
                            <label for="detailed_feedback" class="form-label font-gilroy">Detailed Feedback *</label>
                            <textarea class="form-control form-control-custom" id="detailed_feedback" name="detailed_feedback" rows="5" 
                                      placeholder="Provide detailed feedback to help the organizer understand the rejection..." required></textarea>
                            <small class="text-muted">This will be sent to the organizer</small>
                        </div>

                        <div class="mb-3">
                            <label for="suggestions" class="form-label font-gilroy">Suggestions for Improvement</label>
                            <textarea class="form-control form-control-custom" id="suggestions" name="suggestions" rows="3" 
                                      placeholder="Optional suggestions for how the organizer can improve their event proposal..."></textarea>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="allow_resubmission" name="allow_resubmission" checked>
                                <label class="form-check-label font-gilroy" for="allow_resubmission">
                                    Allow organizer to resubmit after improvements
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="send_notification" name="send_notification" checked>
                                <label class="form-check-label font-gilroy" for="send_notification">
                                    Send email notification to organizer
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="cc_department" name="cc_department">
                                <label class="form-check-label font-gilroy" for="cc_department">
                                    CC department head
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-times"></i> Reject Event
                            </button>
                            <a href="{{ route('admin.events.approve', $event) }}" class="btn btn-outline-gold">
                                <i class="fas fa-arrow-left"></i> Back to Approval
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Impact Warning -->
            <div class="dashboard-card mt-4">
                <div class="card-header" style="background: #fff3cd !important; border-bottom: 2px solid #ffc107;">
                    <h6 class="font-futura" style="color: #856404; margin: 0;">
                        <i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i> Rejection Impact
                    </h6>
                </div>
                <div class="card-body" style="background: #fff3cd !important;">
                    <ul class="list-unstyled mb-0">
                        <li class="font-gilroy" style="color: #856404;"><i class="fas fa-dot-circle me-2"></i>Event will be marked as rejected</li>
                        <li class="font-gilroy" style="color: #856404;"><i class="fas fa-dot-circle me-2"></i>Organizer will be notified</li>
                        <li class="font-gilroy" style="color: #856404;"><i class="fas fa-dot-circle me-2"></i>Event won't appear in public listings</li>
                        @if($event->registrations->count() > 0)
                        <li class="font-gilroy" style="color: #856404;"><i class="fas fa-dot-circle me-2"></i>{{ $event->registrations->count() }} registered participants will be notified</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Previous Rejections (if any) -->
    @if($event->rejectionHistory && $event->rejectionHistory->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-history" style="color: #333333;"></i> Previous Rejection History
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($event->rejectionHistory as $rejection)
                    <div class="border-start border-danger ps-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="font-futura" style="color: #000000;">{{ $rejection->reason }}</h6>
                                <p class="font-gilroy" style="color: #666666;">{{ $rejection->feedback }}</p>
                                <small class="text-muted">Rejected by {{ $rejection->admin->name }} on {{ $rejection->created_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
function toggleCustomReason() {
    const reasonSelect = document.getElementById('rejection_reason');
    const customField = document.getElementById('customReasonField');
    const customInput = document.getElementById('custom_reason');
    
    if (reasonSelect.value === 'custom') {
        customField.style.display = 'block';
        customInput.required = true;
    } else {
        customField.style.display = 'none';
        customInput.required = false;
        customInput.value = '';
    }
}

// Form validation
document.getElementById('rejectionForm').addEventListener('submit', function(e) {
    const reason = document.getElementById('rejection_reason').value;
    const customReason = document.getElementById('custom_reason').value;
    const feedback = document.getElementById('detailed_feedback').value;
    
    if (!reason) {
        e.preventDefault();
        alert('Please select a rejection reason');
        return false;
    }
    
    if (reason === 'custom' && !customReason.trim()) {
        e.preventDefault();
        alert('Please provide a custom rejection reason');
        return false;
    }
    
    if (!feedback.trim()) {
        e.preventDefault();
        alert('Please provide detailed feedback');
        return false;
    }
    
    if (!confirm('Are you sure you want to reject this event? This action will notify the organizer and cannot be easily undone.')) {
        e.preventDefault();
        return false;
    }
});

// Auto-resize textareas
document.querySelectorAll('textarea').forEach(textarea => {
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });
});
</script>
@endsection
