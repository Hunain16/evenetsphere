@extends('layouts.app')

@section('title', 'Cancel Event - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-ban" style="color: #dc3545;"></i> Cancel Event
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Cancel event: {{ $event->title }}</p>
        </div>
        <div>
            <a href="{{ route('organizer.events.manage') }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back to Events
            </a>
        </div>
    </div>

    <!-- Warning Alert -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-warning dashboard-card" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                    <div>
                        <h5 class="alert-heading font-futura mb-1">⚠️ Event Cancellation</h5>
                        <p class="mb-0 font-gilroy">This action will cancel the event and notify all registered participants. This action can be reversed if needed.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Event Information -->
        <div class="col-lg-8">
            <div class="dashboard-card mb-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-calendar" style="color: #333333;"></i> Event Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            @if($event->featured_image)
                            <img src="{{ Storage::url($event->featured_image) }}" alt="Event Image" class="img-fluid rounded mb-3" style="max-height: 200px;">
                            @endif
                            
                            <h4 class="font-futura" style="color: #000000;">{{ $event->title }}</h4>
                            <p class="font-gilroy" style="color: #666666;">{{ $event->description }}</p>
                            
                            <div class="event-details">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="detail-item mb-3">
                                            <i class="fas fa-calendar text-muted me-2"></i>
                                            <span class="font-gilroy" style="color: #000000;">{{ $event->event_date->format('M d, Y') }}</span>
                                        </div>
                                        <div class="detail-item mb-3">
                                            <i class="fas fa-clock text-muted me-2"></i>
                                            <span class="font-gilroy" style="color: #000000;">{{ $event->start_time }} - {{ $event->end_time }}</span>
                                        </div>
                                        <div class="detail-item mb-3">
                                            <i class="fas fa-map-marker-alt text-muted me-2"></i>
                                            <span class="font-gilroy" style="color: #000000;">{{ $event->venue }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="detail-item mb-3">
                                            <i class="fas fa-users text-muted me-2"></i>
                                            <span class="font-gilroy" style="color: #000000;">{{ $event->registrations->count() }}/{{ $event->max_participants }} registered</span>
                                        </div>
                                        <div class="detail-item mb-3">
                                            <i class="fas fa-tag text-muted me-2"></i>
                                            <span class="font-gilroy" style="color: #000000;">{{ ucfirst($event->category) }}</span>
                                        </div>
                                        <div class="detail-item mb-3">
                                            <i class="fas fa-info-circle text-muted me-2"></i>
                                            <span class="badge bg-{{ $event->status == 'published' ? 'success' : 'warning' }}">{{ ucfirst($event->status) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <!-- Registration Statistics -->
                            <h6 class="font-futura" style="color: #000000;">Registration Statistics</h6>
                            <div class="stats-grid">
                                <div class="stat-item text-center mb-3">
                                    <h4 class="font-futura" style="color: #000000;">{{ $event->registrations->count() }}</h4>
                                    <p class="font-gilroy text-muted">Total Registrations</p>
                                </div>
                                <div class="stat-item text-center mb-3">
                                    <h4 class="font-futura" style="color: #28a745;">{{ $event->registrations->where('status', 'confirmed')->count() }}</h4>
                                    <p class="font-gilroy text-muted">Confirmed</p>
                                </div>
                                <div class="stat-item text-center mb-3">
                                    <h4 class="font-futura" style="color: #ffc107;">{{ $event->registrations->where('status', 'pending')->count() }}</h4>
                                    <p class="font-gilroy text-muted">Pending</p>
                                </div>
                                <div class="stat-item text-center mb-3">
                                    <h4 class="font-futura" style="color: #17a2b8;">{{ $event->attendances->count() }}</h4>
                                    <p class="font-gilroy text-muted">Attended</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Impact Analysis -->
            <div class="dashboard-card">
                <div class="card-header" style="background: #fff3cd !important; border-bottom: 2px solid #ffc107;">
                    <h5 class="font-futura" style="color: #856404; margin: 0;">
                        <i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i> Cancellation Impact
                    </h5>
                </div>
                <div class="card-body" style="background: #fff3cd !important;">
                    <p class="font-gilroy" style="color: #856404;">The following will happen when you cancel this event:</p>
                    <ul class="list-unstyled">
                        <li class="font-gilroy mb-2" style="color: #856404;">
                            <i class="fas fa-envelope text-warning me-2"></i>
                            <strong>{{ $event->registrations->count() }} participants</strong> will be notified via email
                        </li>
                        <li class="font-gilroy mb-2" style="color: #856404;">
                            <i class="fas fa-money-bill-wave text-warning me-2"></i>
                            <strong>Refunds will be processed</strong> for paid registrations (if applicable)
                        </li>
                        <li class="font-gilroy mb-2" style="color: #856404;">
                            <i class="fas fa-calendar-times text-warning me-2"></i>
                            <strong>Event status</strong> will be changed to "Cancelled"
                        </li>
                        <li class="font-gilroy mb-2" style="color: #856404;">
                            <i class="fas fa-bell text-warning me-2"></i>
                            <strong>Push notifications</strong> will be sent to mobile app users
                        </li>
                        <li class="font-gilroy mb-2" style="color: #856404;">
                            <i class="fas fa-undo text-warning me-2"></i>
                            <strong>This action can be reversed</strong> if you change your mind
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Cancellation Form -->
        <div class="col-lg-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #f8d7da !important; border-bottom: 2px solid #dc3545;">
                    <h5 class="font-futura" style="color: #721c24; margin: 0;">
                        <i class="fas fa-ban" style="color: #dc3545;"></i> Cancel Event
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('organizer.events.cancel', $event) }}" method="POST" id="cancellationForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="cancellation_reason" class="form-label font-gilroy">Reason for Cancellation *</label>
                            <select class="form-control form-control-custom" id="cancellation_reason" name="cancellation_reason" required>
                                <option value="">Select a reason</option>
                                <option value="weather_conditions">Weather Conditions</option>
                                <option value="venue_unavailable">Venue Unavailable</option>
                                <option value="speaker_unavailable">Speaker/Guest Unavailable</option>
                                <option value="low_registration">Low Registration Numbers</option>
                                <option value="technical_issues">Technical Issues</option>
                                <option value="health_safety">Health & Safety Concerns</option>
                                <option value="budget_constraints">Budget Constraints</option>
                                <option value="scheduling_conflict">Scheduling Conflict</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="mb-3" id="customReasonField" style="display: none;">
                            <label for="custom_reason" class="form-label font-gilroy">Custom Reason *</label>
                            <input type="text" class="form-control form-control-custom" id="custom_reason" name="custom_reason" 
                                   placeholder="Enter custom reason">
                        </div>

                        <div class="mb-3">
                            <label for="cancellation_message" class="form-label font-gilroy">Message to Participants *</label>
                            <textarea class="form-control form-control-custom" id="cancellation_message" name="cancellation_message" rows="4" 
                                      placeholder="This message will be sent to all registered participants..." required></textarea>
                            <small class="text-muted">This message will be included in the cancellation email.</small>
                        </div>

                        <div class="mb-3">
                            <label for="alternative_action" class="form-label font-gilroy">Alternative Action</label>
                            <select class="form-control form-control-custom" id="alternative_action" name="alternative_action">
                                <option value="none">No Alternative</option>
                                <option value="reschedule">Will Reschedule Later</option>
                                <option value="online">Move to Online Format</option>
                                <option value="postpone">Postpone Indefinitely</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="process_refunds" name="process_refunds" checked>
                                <label class="form-check-label font-gilroy" for="process_refunds">
                                    Process automatic refunds
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="send_notifications" name="send_notifications" checked>
                                <label class="form-check-label font-gilroy" for="send_notifications">
                                    Send email notifications
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="send_push_notifications" name="send_push_notifications" checked>
                                <label class="form-check-label font-gilroy" for="send_push_notifications">
                                    Send push notifications
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="keep_registration_data" name="keep_registration_data" checked>
                                <label class="form-check-label font-gilroy" for="keep_registration_data">
                                    Keep registration data for future events
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-ban"></i> Cancel Event
                            </button>
                            <a href="{{ route('organizer.events.manage') }}" class="btn btn-outline-gold">
                                <i class="fas fa-arrow-left"></i> Go Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Alternative Actions -->
            <div class="dashboard-card mt-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h6 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-lightbulb" style="color: #333333;"></i> Consider These Alternatives
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('organizer.events.reschedule', $event) }}" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-calendar-alt"></i> Reschedule Event
                        </a>
                        <a href="{{ route('events.edit', $event) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit Event Details
                        </a>
                        <button class="btn btn-outline-info btn-sm" onclick="convertToOnline()">
                            <i class="fas fa-video"></i> Convert to Online
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" onclick="postponeEvent()">
                            <i class="fas fa-pause"></i> Postpone Event
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Handle custom reason field
document.getElementById('cancellation_reason').addEventListener('change', function() {
    const customField = document.getElementById('customReasonField');
    const customInput = document.getElementById('custom_reason');
    
    if (this.value === 'other') {
        customField.style.display = 'block';
        customInput.required = true;
    } else {
        customField.style.display = 'none';
        customInput.required = false;
        customInput.value = '';
    }
});

// Auto-populate message based on reason
document.getElementById('cancellation_reason').addEventListener('change', function() {
    const messageField = document.getElementById('cancellation_message');
    const reason = this.value;
    
    if (messageField.value.trim() === '') {
        let defaultMessage = '';
        
        switch(reason) {
            case 'weather_conditions':
                defaultMessage = 'Due to unfavorable weather conditions, we have decided to cancel this event for the safety of all participants. We apologize for any inconvenience caused.';
                break;
            case 'venue_unavailable':
                defaultMessage = 'Unfortunately, the venue is no longer available for this event. We are working on finding an alternative and will keep you updated.';
                break;
            case 'speaker_unavailable':
                defaultMessage = 'Our featured speaker/guest is unable to attend due to unforeseen circumstances. We apologize for the cancellation and any inconvenience caused.';
                break;
            case 'low_registration':
                defaultMessage = 'Due to insufficient registrations, we have decided to cancel this event. We appreciate your interest and hope to see you at future events.';
                break;
            case 'health_safety':
                defaultMessage = 'In the interest of health and safety, we have decided to cancel this event. Your safety is our top priority.';
                break;
            default:
                defaultMessage = 'We regret to inform you that this event has been cancelled. We apologize for any inconvenience this may cause.';
        }
        
        messageField.value = defaultMessage;
    }
});

// Form validation
document.getElementById('cancellationForm').addEventListener('submit', function(e) {
    const reason = document.getElementById('cancellation_reason').value;
    const customReason = document.getElementById('custom_reason').value;
    const message = document.getElementById('cancellation_message').value;
    
    if (!reason) {
        e.preventDefault();
        alert('Please select a cancellation reason');
        return false;
    }
    
    if (reason === 'other' && !customReason.trim()) {
        e.preventDefault();
        alert('Please provide a custom reason');
        return false;
    }
    
    if (!message.trim()) {
        e.preventDefault();
        alert('Please provide a message to participants');
        return false;
    }
    
    if (!confirm('Are you sure you want to cancel this event? This will notify all {{ $event->registrations->count() }} registered participants.')) {
        e.preventDefault();
        return false;
    }
});

function convertToOnline() {
    if (confirm('Convert this event to an online format instead of cancelling?')) {
        // Redirect to edit page with online format suggestion
        window.location.href = '{{ route("events.edit", $event) }}?suggest=online';
    }
}

function postponeEvent() {
    if (confirm('Postpone this event indefinitely instead of cancelling?')) {
        // Implementation for postponing
        alert('Postpone feature will be implemented');
    }
}

// Auto-save draft message
let messageTimeout;
document.getElementById('cancellation_message').addEventListener('input', function() {
    clearTimeout(messageTimeout);
    messageTimeout = setTimeout(() => {
        localStorage.setItem('cancellation_message_{{ $event->id }}', this.value);
    }, 1000);
});

// Load saved message
document.addEventListener('DOMContentLoaded', function() {
    const savedMessage = localStorage.getItem('cancellation_message_{{ $event->id }}');
    if (savedMessage && document.getElementById('cancellation_message').value.trim() === '') {
        document.getElementById('cancellation_message').value = savedMessage;
    }
});

// Clear saved message on successful submission
document.getElementById('cancellationForm').addEventListener('submit', function() {
    localStorage.removeItem('cancellation_message_{{ $event->id }}');
});
</script>
@endsection
