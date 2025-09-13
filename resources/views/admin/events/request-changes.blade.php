@extends('layouts.app')

@section('title', 'Request Changes - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-edit" style="color: #ffc107;"></i> Request Changes
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Request modifications for: {{ $event->title }}</p>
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
                        <i class="fas fa-info-circle" style="color: #333333;"></i> Current Event Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-section mb-3">
                                <label class="font-gilroy fw-bold" style="color: #666666;">Title:</label>
                                <p class="font-gilroy" style="color: #000000;">{{ $event->title }}</p>
                            </div>
                            <div class="detail-section mb-3">
                                <label class="font-gilroy fw-bold" style="color: #666666;">Category:</label>
                                <p class="font-gilroy" style="color: #000000;">{{ ucfirst($event->category) }}</p>
                            </div>
                            <div class="detail-section mb-3">
                                <label class="font-gilroy fw-bold" style="color: #666666;">Venue:</label>
                                <p class="font-gilroy" style="color: #000000;">{{ $event->venue }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-section mb-3">
                                <label class="font-gilroy fw-bold" style="color: #666666;">Date & Time:</label>
                                <p class="font-gilroy" style="color: #000000;">{{ $event->event_date->format('M d, Y') }} at {{ $event->start_time }}</p>
                            </div>
                            <div class="detail-section mb-3">
                                <label class="font-gilroy fw-bold" style="color: #666666;">Capacity:</label>
                                <p class="font-gilroy" style="color: #000000;">{{ $event->max_participants }} participants</p>
                            </div>
                            <div class="detail-section mb-3">
                                <label class="font-gilroy fw-bold" style="color: #666666;">Organizer:</label>
                                <p class="font-gilroy" style="color: #000000;">{{ $event->organizer->name }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-section">
                        <label class="font-gilroy fw-bold" style="color: #666666;">Description:</label>
                        <div class="p-3 mt-2" style="background: #f8f9fa; border-radius: 8px;">
                            <p class="font-gilroy mb-0" style="color: #000000;">{{ $event->description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Change Request Form -->
        <div class="col-lg-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-clipboard-list" style="color: #ffc107;"></i> Change Requests
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.events.request-changes', $event) }}" method="POST" id="changesForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label font-gilroy">Areas Requiring Changes *</label>
                            <div class="change-categories">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="title_change" name="change_areas[]" value="title">
                                    <label class="form-check-label font-gilroy" for="title_change">Event Title</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="description_change" name="change_areas[]" value="description">
                                    <label class="form-check-label font-gilroy" for="description_change">Description</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="schedule_change" name="change_areas[]" value="schedule">
                                    <label class="form-check-label font-gilroy" for="schedule_change">Date/Time</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="venue_change" name="change_areas[]" value="venue">
                                    <label class="form-check-label font-gilroy" for="venue_change">Venue</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="capacity_change" name="change_areas[]" value="capacity">
                                    <label class="form-check-label font-gilroy" for="capacity_change">Capacity</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="requirements_change" name="change_areas[]" value="requirements">
                                    <label class="form-check-label font-gilroy" for="requirements_change">Requirements</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="image_change" name="change_areas[]" value="image">
                                    <label class="form-check-label font-gilroy" for="image_change">Featured Image</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="other_change" name="change_areas[]" value="other">
                                    <label class="form-check-label font-gilroy" for="other_change">Other</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="priority" class="form-label font-gilroy">Priority Level</label>
                            <select class="form-control form-control-custom" id="priority" name="priority" required>
                                <option value="">Select Priority</option>
                                <option value="low">Low - Minor improvements</option>
                                <option value="medium">Medium - Important changes</option>
                                <option value="high">High - Critical changes required</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="detailed_feedback" class="form-label font-gilroy">Detailed Change Requests *</label>
                            <textarea class="form-control form-control-custom" id="detailed_feedback" name="detailed_feedback" rows="6" 
                                      placeholder="Provide specific details about what needs to be changed and why..." required></textarea>
                            <small class="text-muted">Be specific about what changes are needed</small>
                        </div>

                        <div class="mb-3">
                            <label for="suggestions" class="form-label font-gilroy">Suggested Improvements</label>
                            <textarea class="form-control form-control-custom" id="suggestions" name="suggestions" rows="4" 
                                      placeholder="Provide specific suggestions for how to improve the event..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="deadline" class="form-label font-gilroy">Response Deadline</label>
                            <input type="date" class="form-control form-control-custom" id="deadline" name="deadline" 
                                   min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+7 days')) }}">
                            <small class="text-muted">When should the organizer respond by?</small>
                        </div>

                        <div class="mb-3">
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
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="schedule_followup" name="schedule_followup">
                                <label class="form-check-label font-gilroy" for="schedule_followup">
                                    Schedule automatic follow-up reminder
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-paper-plane"></i> Send Change Request
                            </button>
                            <a href="{{ route('admin.events.approve', $event) }}" class="btn btn-outline-gold">
                                <i class="fas fa-arrow-left"></i> Back to Approval
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Request Templates -->
            <div class="dashboard-card mt-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h6 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-templates" style="color: #333333;"></i> Quick Templates
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-sm btn-outline-gold" onclick="useTemplate('description')">
                            <i class="fas fa-file-text"></i> Improve Description
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-gold" onclick="useTemplate('schedule')">
                            <i class="fas fa-clock"></i> Schedule Conflict
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-gold" onclick="useTemplate('venue')">
                            <i class="fas fa-map-marker-alt"></i> Venue Issues
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-gold" onclick="useTemplate('safety')">
                            <i class="fas fa-shield-alt"></i> Safety Requirements
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Previous Change Requests -->
    @if($event->changeRequests && $event->changeRequests->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-history" style="color: #333333;"></i> Previous Change Requests
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($event->changeRequests as $request)
                    <div class="border-start border-warning ps-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="font-futura" style="color: #000000;">
                                    {{ ucfirst($request->priority) }} Priority Request
                                    <span class="badge bg-{{ $request->status == 'completed' ? 'success' : ($request->status == 'pending' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </h6>
                                <p class="font-gilroy" style="color: #666666;">{{ $request->feedback }}</p>
                                <small class="text-muted">
                                    Requested by {{ $request->admin->name }} on {{ $request->created_at->format('M d, Y H:i') }}
                                    @if($request->deadline)
                                    | Deadline: {{ $request->deadline->format('M d, Y') }}
                                    @endif
                                </small>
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
// Template functions
const templates = {
    description: {
        areas: ['description'],
        feedback: "The event description needs to be more detailed and informative. Please include:\n\n• Clear objectives and learning outcomes\n• Target audience information\n• Detailed agenda or program schedule\n• Prerequisites or requirements\n• What participants will gain from attending\n\nThis will help potential participants understand the value and relevance of your event.",
        suggestions: "Consider adding bullet points for key topics, speaker information if applicable, and any materials or resources that will be provided."
    },
    schedule: {
        areas: ['schedule'],
        feedback: "There is a scheduling conflict with your proposed date and time. Please review and propose alternative dates/times:\n\n• Check for conflicts with other major events\n• Consider academic calendar and exam periods\n• Ensure adequate time for setup and cleanup\n• Verify venue availability for your new proposed time\n\nPlease provide 2-3 alternative date/time options.",
        suggestions: "Use the college calendar to check for conflicts and consider peak attendance times for your target audience."
    },
    venue: {
        areas: ['venue'],
        feedback: "The proposed venue needs to be reconsidered due to:\n\n• Capacity limitations or safety concerns\n• Accessibility requirements not met\n• Technical equipment availability\n• Booking conflicts or availability issues\n\nPlease propose alternative venues that meet your event requirements.",
        suggestions: "Consider venues with appropriate capacity, accessibility features, and necessary technical infrastructure for your event type."
    },
    safety: {
        areas: ['requirements', 'other'],
        feedback: "Additional safety and compliance requirements need to be addressed:\n\n• Emergency evacuation procedures\n• First aid arrangements\n• Security measures if needed\n• COVID-19 safety protocols (if applicable)\n• Insurance and liability considerations\n\nPlease provide a safety plan addressing these concerns.",
        suggestions: "Consult with the campus safety office and review the event safety guidelines available on the college website."
    }
};

function useTemplate(type) {
    const template = templates[type];
    if (!template) return;
    
    // Check relevant areas
    template.areas.forEach(area => {
        const checkbox = document.getElementById(area + '_change');
        if (checkbox) checkbox.checked = true;
    });
    
    // Fill in feedback
    document.getElementById('detailed_feedback').value = template.feedback;
    
    // Fill in suggestions
    if (template.suggestions) {
        document.getElementById('suggestions').value = template.suggestions;
    }
    
    // Set medium priority as default
    document.getElementById('priority').value = 'medium';
}

// Form validation
document.getElementById('changesForm').addEventListener('submit', function(e) {
    const checkedAreas = document.querySelectorAll('input[name="change_areas[]"]:checked');
    const feedback = document.getElementById('detailed_feedback').value;
    const priority = document.getElementById('priority').value;
    
    if (checkedAreas.length === 0) {
        e.preventDefault();
        alert('Please select at least one area that requires changes');
        return false;
    }
    
    if (!feedback.trim()) {
        e.preventDefault();
        alert('Please provide detailed feedback about the required changes');
        return false;
    }
    
    if (!priority) {
        e.preventDefault();
        alert('Please select a priority level');
        return false;
    }
    
    if (!confirm('Are you sure you want to send this change request? The organizer will be notified and asked to make the specified modifications.')) {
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
