@extends('layouts.app')

@section('title', 'Create Announcement - Event Sphere')

@push('styles')
<style>
/* Dashboard text color fixes */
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

.form-control, .form-select {
    color: #000000 !important;
    background-color: #FFFFFF !important;
    border-color: #e3e6f0 !important;
}

.form-label {
    color: #000000 !important;
    font-weight: 500;
}

.btn-gold {
    background-color: #333333;
    border-color: #333333;
    color: #F8F0EB;
}

.btn-gold:hover {
    background-color: #555555;
    border-color: #555555;
    color: #F8F0EB;
}

.btn-outline-gold {
    border-color: #333333;
    color: #333333;
}

.btn-outline-gold:hover {
    background-color: #333333;
    border-color: #333333;
    color: #F8F0EB;
}
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-plus-circle" style="color: #333333;"></i> Create Announcement
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Create a new announcement for Event Sphere</p>
        </div>
        <div>
            <a href="{{ route('announcements.manage') }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back to Manage
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Create Form -->
        <div class="col-lg-8 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-edit" style="color: #333333;"></i> Announcement Details
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('announcements.store') }}">
                        @csrf

                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                   id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Content -->
                        <div class="mb-3">
                            <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('content') is-invalid @enderror"
                                      id="content" name="content" rows="6" required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Type and Priority -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                                    <select class="form-select @error('type') is-invalid @enderror"
                                            id="type" name="type" required>
                                        <option value="">Select Type</option>
                                        <option value="general" {{ old('type') == 'general' ? 'selected' : '' }}>General</option>
                                        <option value="event" {{ old('type') == 'event' ? 'selected' : '' }}>Event</option>
                                        <option value="system" {{ old('type') == 'system' ? 'selected' : '' }}>System</option>
                                        <option value="emergency" {{ old('type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                                    <select class="form-select @error('priority') is-invalid @enderror"
                                            id="priority" name="priority" required>
                                        <option value="">Select Priority</option>
                                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                        <option value="normal" {{ old('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                        <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                    </select>
                                        @error('priority')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Target Audience -->
                            <div class="mb-3">
                                <label class="form-label">Target Audience <span class="text-danger">*</span></label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="target_audience[]" 
                                                   value="all" id="audience_all" 
                                                   {{ in_array('all', old('target_audience', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="audience_all">All Users</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="target_audience[]" 
                                                   value="admin" id="audience_admin"
                                                   {{ in_array('admin', old('target_audience', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="audience_admin">Administrators</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="target_audience[]" 
                                                   value="organizer" id="audience_organizer"
                                                   {{ in_array('organizer', old('target_audience', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="audience_organizer">Organizers</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="target_audience[]" 
                                                   value="participant" id="audience_participant"
                                                   {{ in_array('participant', old('target_audience', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="audience_participant">Participants</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="target_audience[]" 
                                                   value="visitor" id="audience_visitor"
                                                   {{ in_array('visitor', old('target_audience', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="audience_visitor">Visitors</label>
                                        </div>
                                    </div>
                                </div>
                                @error('target_audience')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Related Event -->
                            <div class="mb-3">
                                <label for="event_id" class="form-label">Related Event (Optional)</label>
                                <select class="form-control @error('event_id') is-invalid @enderror" 
                                        id="event_id" name="event_id">
                                    <option value="">No related event</option>
                                    @foreach($events as $event)
                                        <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                            {{ $event->title }} - {{ $event->formatted_date }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('event_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Scheduling -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="published_at" class="form-label">Publish Date & Time</label>
                                        <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror" 
                                               id="published_at" name="published_at" value="{{ old('published_at') }}">
                                        <small class="form-text text-muted">Leave empty to publish immediately</small>
                                        @error('published_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="expires_at" class="form-label">Expiry Date & Time</label>
                                        <input type="datetime-local" class="form-control @error('expires_at') is-invalid @enderror" 
                                               id="expires_at" name="expires_at" value="{{ old('expires_at') }}">
                                        <small class="form-text text-muted">Leave empty for no expiry</small>
                                        @error('expires_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Send Notification -->
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="send_notification" 
                                           value="1" id="send_notification" 
                                           {{ old('send_notification') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="send_notification">
                                        Send email notifications to target audience
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('announcements.manage') }}" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Create Announcement
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Guidelines -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="fas fa-info-circle"></i> Guidelines</h6>
                    </div>
                    <div class="card-body">
                        <h6>Announcement Types:</h6>
                        <ul class="small">
                            <li><strong>General:</strong> Regular announcements</li>
                            <li><strong>Event:</strong> Event-related updates</li>
                            <li><strong>System:</strong> System maintenance or updates</li>
                            <li><strong>Emergency:</strong> Urgent notifications</li>
                        </ul>
                        
                        <h6>Priority Levels:</h6>
                        <ul class="small">
                            <li><strong>Low:</strong> Optional information</li>
                            <li><strong>Normal:</strong> Standard announcements</li>
                            <li><strong>High:</strong> Important updates</li>
                            <li><strong>Urgent:</strong> Critical notifications</li>
                        </ul>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-lightbulb"></i>
                            <strong>Tip:</strong> Use clear, concise language and include all relevant details.
                        </div>
                    </div>
                </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-gold">
                                <i class="fas fa-save"></i> Create Announcement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Guidelines -->
        <div class="col-lg-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-info-circle" style="color: #333333;"></i> Guidelines
                    </h5>
                </div>
                <div class="card-body">
                    <h6 style="color: #000000;">Announcement Types:</h6>
                    <ul style="color: #666666;">
                        <li><strong>General:</strong> Regular announcements</li>
                        <li><strong>Event:</strong> Event-related updates</li>
                        <li><strong>System:</strong> System maintenance</li>
                        <li><strong>Emergency:</strong> Urgent notifications</li>
                    </ul>

                    <h6 style="color: #000000;" class="mt-3">Priority Levels:</h6>
                    <ul style="color: #666666;">
                        <li><strong>Low:</strong> General information</li>
                        <li><strong>Normal:</strong> Standard announcements</li>
                        <li><strong>High:</strong> Important updates</li>
                        <li><strong>Urgent:</strong> Critical notifications</li>
                    </ul>

                    <h6 style="color: #000000;" class="mt-3">Best Practices:</h6>
                    <ul style="color: #666666;">
                        <li>Use clear, concise titles</li>
                        <li>Include all relevant details</li>
                        <li>Set appropriate priority levels</li>
                        <li>Target the right audience</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-check "All Users" when checked and uncheck others
document.addEventListener('DOMContentLoaded', function() {
    const allCheckbox = document.getElementById('audience_all');
    const otherCheckboxes = document.querySelectorAll('input[name="target_audience[]"]:not(#audience_all)');

    if (allCheckbox) {
        allCheckbox.addEventListener('change', function() {
            if (this.checked) {
                otherCheckboxes.forEach(function(checkbox) {
                    checkbox.checked = false;
                });
            }
        });
    }

    // Uncheck "All Users" when any other audience is selected
    otherCheckboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            if (this.checked && allCheckbox) {
                allCheckbox.checked = false;
            }
        });
    });
});
</script>
@endsection
