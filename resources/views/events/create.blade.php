@extends('layouts.app')

@section('title', 'Create Event')

@section('content')
<div style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh; padding: 20px;">
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 font-futura" style="color: #000000;">
            <i class="fas fa-plus" style="color: #333333;"></i> Create New Event
        </h1>
        <p class="mb-0 font-gilroy" style="color: #666666;">Create and configure your event details</p>
    </div>
    <div>
        <a href="{{ route('events.index') }}" class="btn btn-outline-gold">
            <i class="fas fa-arrow-left"></i> Back to Events
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="dashboard-card">
            <div class="card-header py-3" style="background: #000000; border-radius: 12px 12px 0 0; border-bottom: 1px solid #e0e0e0;">
                <h5 class="font-futura text-white mb-0"><i class="fas fa-calendar-plus"></i> Event Information</h5>
            </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger" style="background: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; border-radius: 8px;">
                                <ul class="mb-0 font-gilroy">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label for="title" class="form-label font-gilroy" style="color: #000000;">Event Title <span style="color: #dc3545;">*</span></label>
                                    <input type="text" class="form-control-custom" id="title" name="title"
                                           value="{{ old('title') }}" required placeholder="Enter event title">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="category" class="form-label font-gilroy" style="color: #000000;">Category <span style="color: #dc3545;">*</span></label>
                                    <select class="form-control-custom" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                                                {{ ucfirst($category) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="event_date" class="form-label">Event Date *</label>
                                    <input type="date" class="form-control" id="event_date" name="event_date" 
                                           value="{{ old('event_date') }}" min="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="start_time" class="form-label">Start Time *</label>
                                    <input type="time" class="form-control" id="start_time" name="start_time" 
                                           value="{{ old('start_time') }}" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="end_time" class="form-label">End Time</label>
                                    <input type="time" class="form-control" id="end_time" name="end_time" 
                                           value="{{ old('end_time') }}">
                                </div>
                            </div>

                            <!-- Enhanced Venue & Capacity Management -->
                            <div class="dashboard-card mb-4">
                                <div class="card-header py-3" style="background: #000000; border-radius: 12px 12px 0 0;">
                                    <h6 class="font-futura text-white mb-0"><i class="fas fa-map-marker-alt"></i> Venue & Capacity Management</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="venue" class="form-label font-gilroy" style="color: #000000;">Venue <span style="color: #dc3545;">*</span></label>
                                            <input type="text" class="form-control-custom" id="venue" name="venue"
                                                   value="{{ old('venue') }}" required placeholder="Enter venue name/location">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="venue_type" class="form-label font-gilroy" style="color: #000000;">Venue Type</label>
                                            <select class="form-control-custom" id="venue_type" name="venue_type">
                                                <option value="">Select venue type</option>
                                                <option value="auditorium" {{ old('venue_type') == 'auditorium' ? 'selected' : '' }}>Auditorium</option>
                                                <option value="conference_hall" {{ old('venue_type') == 'conference_hall' ? 'selected' : '' }}>Conference Hall</option>
                                                <option value="classroom" {{ old('venue_type') == 'classroom' ? 'selected' : '' }}>Classroom</option>
                                                <option value="outdoor" {{ old('venue_type') == 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                                                <option value="online" {{ old('venue_type') == 'online' ? 'selected' : '' }}>Online</option>
                                                <option value="hybrid" {{ old('venue_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Dynamic Seat Management -->
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="max_participants" class="form-label font-gilroy" style="color: #000000;">Total Seat Capacity <span style="color: #dc3545;">*</span></label>
                                            <input type="number" class="form-control-custom" id="max_participants" name="max_participants"
                                                   value="{{ old('max_participants') }}" min="1" required placeholder="e.g., 100">
                                            <small class="form-text" style="color: #666666;">Maximum number of participants</small>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="reserved_seats" class="form-label font-gilroy" style="color: #000000;">Reserved Seats</label>
                                            <input type="number" class="form-control-custom" id="reserved_seats" name="reserved_seats"
                                                   value="{{ old('reserved_seats', 0) }}" min="0" placeholder="e.g., 10">
                                            <small class="form-text" style="color: #666666;">Seats reserved for VIPs/organizers</small>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="waitlist_limit" class="form-label font-gilroy" style="color: #000000;">Waitlist Limit</label>
                                            <input type="number" class="form-control-custom" id="waitlist_limit" name="waitlist_limit"
                                                   value="{{ old('waitlist_limit', 50) }}" min="0" placeholder="e.g., 50">
                                            <small class="form-text" style="color: #666666;">Maximum waitlist capacity</small>
                                        </div>
                                    </div>

                                    <!-- Seat Management Options -->
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="enable_waitlist" value="1"
                                                       id="enable_waitlist" {{ old('enable_waitlist') ? 'checked' : '' }}>
                                                <label class="form-check-label font-gilroy" for="enable_waitlist" style="color: #000000;">
                                                    Enable Automatic Waitlist
                                                </label>
                                                <small class="form-text d-block" style="color: #666666;">
                                                    Automatically add users to waitlist when capacity is full
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="allow_emergency_entry" value="1"
                                                       id="allow_emergency_entry" {{ old('allow_emergency_entry') ? 'checked' : '' }}>
                                                <label class="form-check-label font-gilroy" for="allow_emergency_entry" style="color: #000000;">
                                                    Allow Emergency Entry Requests
                                                </label>
                                                <small class="form-text d-block" style="color: #666666;">
                                                    Users can request emergency entry when event is full
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Live Capacity Display -->
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="capacity-preview p-3" style="background: #f8f9fa; border-radius: 8px; border: 1px solid #dee2e6;">
                                                <h6 class="font-futura mb-2" style="color: #000000;">Capacity Preview</h6>
                                                <div class="row text-center">
                                                    <div class="col-md-3">
                                                        <div class="capacity-stat">
                                                            <div class="capacity-number" id="totalCapacity" style="font-size: 1.5rem; font-weight: bold; color: #007bff;">0</div>
                                                            <div class="capacity-label" style="color: #666666;">Total Capacity</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="capacity-stat">
                                                            <div class="capacity-number" id="availableSeats" style="font-size: 1.5rem; font-weight: bold; color: #28a745;">0</div>
                                                            <div class="capacity-label" style="color: #666666;">Available Seats</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="capacity-stat">
                                                            <div class="capacity-number" id="reservedSeats" style="font-size: 1.5rem; font-weight: bold; color: #ffc107;">0</div>
                                                            <div class="capacity-label" style="color: #666666;">Reserved Seats</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="capacity-stat">
                                                            <div class="capacity-number" id="waitlistCapacity" style="font-size: 1.5rem; font-weight: bold; color: #6c757d;">0</div>
                                                            <div class="capacity-label" style="color: #666666;">Waitlist Capacity</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="registration_fee" class="form-label font-gilroy" style="color: #000000;">Registration Fee</label>
                                    <input type="number" class="form-control-custom" id="registration_fee" name="registration_fee"
                                           value="{{ old('registration_fee', 0) }}" min="0" step="0.01" placeholder="0.00">
                                    <small class="form-text" style="color: #666666;">Leave 0 for free events</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="currency" class="form-label font-gilroy" style="color: #000000;">Currency</label>
                                    <select class="form-control-custom" id="currency" name="currency">
                                        <option value="USD" {{ old('currency', 'USD') == 'USD' ? 'selected' : '' }}>USD ($)</option>
                                        <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                        <option value="GBP" {{ old('currency') == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                                        <option value="INR" {{ old('currency') == 'INR' ? 'selected' : '' }}>INR (₹)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="registration_deadline" class="form-label">Registration Deadline</label>
                                    <input type="datetime-local" class="form-control" id="registration_deadline" name="registration_deadline" 
                                           value="{{ old('registration_deadline') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="banner_image" class="form-label">Banner Image</label>
                                    <input type="file" class="form-control" id="banner_image" name="banner_image" 
                                           accept="image/*">
                                    <small class="text-muted">Max size: 2MB. Formats: JPEG, PNG, JPG, GIF</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="requirements" class="form-label">Requirements</label>
                                <textarea class="form-control" id="requirements" name="requirements" rows="3">{{ old('requirements') }}</textarea>
                                <small class="text-muted">Any special requirements or instructions for participants</small>
                            </div>

                            <div class="mb-3">
                                <label for="tags" class="form-label">Tags</label>
                                <input type="text" class="form-control" id="tags" name="tags" 
                                       value="{{ old('tags') }}" placeholder="e.g., programming, workshop, beginner">
                                <small class="text-muted">Separate tags with commas</small>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('events.index') }}" class="btn btn-outline-light">
                                    <i class="fas fa-arrow-left"></i> Cancel
                                </a>
                                <div>
                                    <button type="submit" class="btn btn-gold">
                                        <i class="fas fa-save"></i> Create Event
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
.border-gold {
    border-color: #f4c430 !important;
}

.text-gold {
    color: #f4c430 !important;
}

.btn-gold {
    background-color: #f4c430;
    border-color: #f4c430;
    color: #000;
}

.btn-gold:hover {
    background-color: #e6b800;
    border-color: #e6b800;
    color: #000;
}

.card {
    background-color: #2d3748;
    border: 1px solid #4a5568;
}

.card-header {
    background-color: #1a202c;
    border-bottom: 1px solid #4a5568;
    color: #f7fafc;
}

.card-body {
    background-color: #2d3748;
}

.form-control, .form-select {
    background-color: #4a5568;
    border-color: #718096;
    color: #f7fafc;
}

.form-control:focus, .form-select:focus {
    background-color: #4a5568;
    border-color: #f4c430;
    color: #f7fafc;
    box-shadow: 0 0 0 0.2rem rgba(244, 196, 48, 0.25);
}

.form-label {
    color: #e2e8f0;
}

.text-muted {
    color: #a0aec0 !important;
}

.alert-danger {
    background-color: #fed7d7;
    border-color: #feb2b2;
    color: #742a2a;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dynamic Capacity Calculation
    const maxParticipantsInput = document.getElementById('max_participants');
    const reservedSeatsInput = document.getElementById('reserved_seats');
    const waitlistLimitInput = document.getElementById('waitlist_limit');

    const totalCapacityDisplay = document.getElementById('totalCapacity');
    const availableSeatsDisplay = document.getElementById('availableSeats');
    const reservedSeatsDisplay = document.getElementById('reservedSeats');
    const waitlistCapacityDisplay = document.getElementById('waitlistCapacity');

    function updateCapacityPreview() {
        const totalCapacity = parseInt(maxParticipantsInput.value) || 0;
        const reservedSeats = parseInt(reservedSeatsInput.value) || 0;
        const waitlistLimit = parseInt(waitlistLimitInput.value) || 0;

        const availableSeats = Math.max(0, totalCapacity - reservedSeats);

        // Update displays
        totalCapacityDisplay.textContent = totalCapacity;
        availableSeatsDisplay.textContent = availableSeats;
        reservedSeatsDisplay.textContent = reservedSeats;
        waitlistCapacityDisplay.textContent = waitlistLimit;

        // Update colors based on capacity
        if (totalCapacity > 0) {
            totalCapacityDisplay.style.color = '#007bff';
            availableSeatsDisplay.style.color = availableSeats > 0 ? '#28a745' : '#dc3545';
            reservedSeatsDisplay.style.color = '#ffc107';
            waitlistCapacityDisplay.style.color = '#6c757d';
        }

        // Validation warnings
        if (reservedSeats > totalCapacity) {
            reservedSeatsInput.style.borderColor = '#dc3545';
            reservedSeatsDisplay.style.color = '#dc3545';
        } else {
            reservedSeatsInput.style.borderColor = '';
        }
    }

    // Event listeners for real-time updates
    maxParticipantsInput.addEventListener('input', updateCapacityPreview);
    reservedSeatsInput.addEventListener('input', updateCapacityPreview);
    waitlistLimitInput.addEventListener('input', updateCapacityPreview);

    // Initialize on page load
    updateCapacityPreview();

    // Venue type specific suggestions
    const venueTypeSelect = document.getElementById('venue_type');
    venueTypeSelect.addEventListener('change', function() {
        const venueType = this.value;
        let suggestedCapacity = '';

        switch(venueType) {
            case 'auditorium':
                suggestedCapacity = '200';
                break;
            case 'conference_hall':
                suggestedCapacity = '100';
                break;
            case 'classroom':
                suggestedCapacity = '30';
                break;
            case 'outdoor':
                suggestedCapacity = '500';
                break;
            case 'online':
                suggestedCapacity = '1000';
                break;
            case 'hybrid':
                suggestedCapacity = '150';
                break;
        }

        if (suggestedCapacity && !maxParticipantsInput.value) {
            maxParticipantsInput.value = suggestedCapacity;
            updateCapacityPreview();
        }
    });
});
</script>
@endpush
</div>
