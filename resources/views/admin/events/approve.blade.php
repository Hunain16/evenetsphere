@extends('layouts.app')

@section('title', 'Approve Event - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-check-circle" style="color: #28a745;"></i> Approve Event
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Review and approve event: {{ $event->title }}</p>
        </div>
        <div>
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back to Events
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Event Details -->
        <div class="col-lg-8">
            <div class="dashboard-card mb-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-info-circle" style="color: #333333;"></i> Event Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="font-futura" style="color: #000000;">Basic Information</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="font-gilroy fw-bold" style="color: #666666;">Title:</td>
                                    <td class="font-gilroy" style="color: #000000;">{{ $event->title }}</td>
                                </tr>
                                <tr>
                                    <td class="font-gilroy fw-bold" style="color: #666666;">Category:</td>
                                    <td class="font-gilroy" style="color: #000000;">{{ ucfirst($event->category) }}</td>
                                </tr>
                                <tr>
                                    <td class="font-gilroy fw-bold" style="color: #666666;">Organizer:</td>
                                    <td class="font-gilroy" style="color: #000000;">{{ $event->organizer->name }}</td>
                                </tr>
                                <tr>
                                    <td class="font-gilroy fw-bold" style="color: #666666;">Department:</td>
                                    <td class="font-gilroy" style="color: #000000;">{{ $event->organizer->department }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="font-futura" style="color: #000000;">Event Schedule</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="font-gilroy fw-bold" style="color: #666666;">Date:</td>
                                    <td class="font-gilroy" style="color: #000000;">{{ $event->event_date->format('M d, Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="font-gilroy fw-bold" style="color: #666666;">Time:</td>
                                    <td class="font-gilroy" style="color: #000000;">{{ $event->start_time }} - {{ $event->end_time }}</td>
                                </tr>
                                <tr>
                                    <td class="font-gilroy fw-bold" style="color: #666666;">Venue:</td>
                                    <td class="font-gilroy" style="color: #000000;">{{ $event->venue }}</td>
                                </tr>
                                <tr>
                                    <td class="font-gilroy fw-bold" style="color: #666666;">Capacity:</td>
                                    <td class="font-gilroy" style="color: #000000;">{{ $event->max_participants }} participants</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6 class="font-futura" style="color: #000000;">Description</h6>
                        <div class="p-3" style="background: #f8f9fa; border-radius: 8px;">
                            <p class="font-gilroy mb-0" style="color: #000000;">{{ $event->description }}</p>
                        </div>
                    </div>

                    @if($event->requirements)
                    <div class="mt-4">
                        <h6 class="font-futura" style="color: #000000;">Requirements</h6>
                        <div class="p-3" style="background: #f8f9fa; border-radius: 8px;">
                            <p class="font-gilroy mb-0" style="color: #000000;">{{ $event->requirements }}</p>
                        </div>
                    </div>
                    @endif

                    @if($event->featured_image)
                    <div class="mt-4">
                        <h6 class="font-futura" style="color: #000000;">Featured Image</h6>
                        <img src="{{ Storage::url($event->featured_image) }}" alt="Event Image" class="img-fluid rounded" style="max-height: 300px;">
                    </div>
                    @endif
                </div>
            </div>

            <!-- Approval History -->
            @if($event->approvalHistory && $event->approvalHistory->count() > 0)
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-history" style="color: #333333;"></i> Approval History
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($event->approvalHistory as $history)
                    <div class="d-flex align-items-start mb-3">
                        <div class="me-3">
                            <i class="fas fa-{{ $history->action == 'approved' ? 'check-circle text-success' : ($history->action == 'rejected' ? 'times-circle text-danger' : 'clock text-warning') }}"></i>
                        </div>
                        <div>
                            <div class="font-gilroy fw-bold" style="color: #000000;">
                                {{ ucfirst($history->action) }} by {{ $history->admin->name }}
                            </div>
                            <div class="text-muted small">{{ $history->created_at->format('M d, Y H:i') }}</div>
                            @if($history->comments)
                            <div class="mt-2 p-2" style="background: #f8f9fa; border-radius: 4px;">
                                <small class="font-gilroy" style="color: #666666;">{{ $history->comments }}</small>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Approval Actions -->
        <div class="col-lg-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-gavel" style="color: #333333;"></i> Approval Actions
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.events.approve', $event) }}" method="POST" id="approvalForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="action" class="form-label font-gilroy">Decision</label>
                            <select class="form-control form-control-custom" id="action" name="action" required onchange="toggleCommentsField()">
                                <option value="">Select Action</option>
                                <option value="approve">Approve Event</option>
                                <option value="reject">Reject Event</option>
                                <option value="request_changes">Request Changes</option>
                            </select>
                        </div>

                        <div class="mb-3" id="commentsField" style="display: none;">
                            <label for="comments" class="form-label font-gilroy">Comments/Reason</label>
                            <textarea class="form-control form-control-custom" id="comments" name="comments" rows="4" 
                                      placeholder="Provide reason for rejection or changes needed..."></textarea>
                        </div>

                        <div class="mb-3" id="approvalOptions" style="display: none;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="send_notification" name="send_notification" checked>
                                <label class="form-check-label font-gilroy" for="send_notification">
                                    Send notification to organizer
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="auto_publish" name="auto_publish">
                                <label class="form-check-label font-gilroy" for="auto_publish">
                                    Auto-publish event after approval
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-gold" id="submitBtn" disabled>
                                <i class="fas fa-check"></i> Submit Decision
                            </button>
                            <a href="{{ route('admin.events.view-details', $event) }}" class="btn btn-outline-gold">
                                <i class="fas fa-eye"></i> View Full Details
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Event Statistics -->
            <div class="dashboard-card mt-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-chart-bar" style="color: #333333;"></i> Event Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="stat-item">
                                <h4 class="font-futura" style="color: #000000;">{{ $event->registrations->count() }}</h4>
                                <p class="font-gilroy text-muted">Registrations</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item">
                                <h4 class="font-futura" style="color: #000000;">{{ $event->views ?? 0 }}</h4>
                                <p class="font-gilroy text-muted">Views</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <div class="d-flex justify-content-between">
                            <span class="font-gilroy" style="color: #666666;">Capacity Used:</span>
                            <span class="font-gilroy fw-bold" style="color: #000000;">
                                {{ round(($event->registrations->count() / $event->max_participants) * 100, 1) }}%
                            </span>
                        </div>
                        <div class="progress mt-2" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: {{ min(100, ($event->registrations->count() / $event->max_participants) * 100) }}%"></div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <small class="text-muted font-gilroy">
                            <i class="fas fa-clock"></i> Created {{ $event->created_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-card mt-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-bolt" style="color: #333333;"></i> Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit Event
                        </a>
                        <a href="{{ route('admin.registrations.index', ['event' => $event->id]) }}" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-users"></i> View Registrations
                        </a>
                        <button class="btn btn-outline-warning btn-sm" onclick="contactOrganizer()">
                            <i class="fas fa-envelope"></i> Contact Organizer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleCommentsField() {
    const action = document.getElementById('action').value;
    const commentsField = document.getElementById('commentsField');
    const approvalOptions = document.getElementById('approvalOptions');
    const submitBtn = document.getElementById('submitBtn');
    const commentsTextarea = document.getElementById('comments');
    
    if (action === 'reject' || action === 'request_changes') {
        commentsField.style.display = 'block';
        commentsTextarea.required = true;
        approvalOptions.style.display = 'none';
    } else if (action === 'approve') {
        commentsField.style.display = 'block';
        commentsTextarea.required = false;
        approvalOptions.style.display = 'block';
    } else {
        commentsField.style.display = 'none';
        approvalOptions.style.display = 'none';
        commentsTextarea.required = false;
    }
    
    submitBtn.disabled = !action;
}

function contactOrganizer() {
    const organizerEmail = '{{ $event->organizer->email }}';
    const subject = encodeURIComponent('Regarding Event: {{ $event->title }}');
    const body = encodeURIComponent('Dear {{ $event->organizer->name }},\n\nI am contacting you regarding your event "{{ $event->title }}".\n\nBest regards,\n{{ auth()->user()->name }}\nEventSphere Admin');
    
    window.location.href = `mailto:${organizerEmail}?subject=${subject}&body=${body}`;
}

// Form validation
document.getElementById('approvalForm').addEventListener('submit', function(e) {
    const action = document.getElementById('action').value;
    const comments = document.getElementById('comments').value;
    
    if ((action === 'reject' || action === 'request_changes') && !comments.trim()) {
        e.preventDefault();
        alert('Please provide a reason for ' + action.replace('_', ' '));
        return false;
    }
    
    const confirmMessage = action === 'approve' ? 
        'Are you sure you want to approve this event?' :
        action === 'reject' ?
        'Are you sure you want to reject this event?' :
        'Are you sure you want to request changes for this event?';
    
    if (!confirm(confirmMessage)) {
        e.preventDefault();
        return false;
    }
});
</script>
@endsection
