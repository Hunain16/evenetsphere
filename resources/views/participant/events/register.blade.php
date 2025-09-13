@extends('layouts.app')

@section('title', 'Register for Event - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-user-plus" style="color: #333333;"></i> Event Registration
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Register for: {{ $event->title }}</p>
        </div>
        <div>
            <a href="{{ route('events.show', $event) }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back to Event
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Event Summary -->
        <div class="col-lg-4 order-lg-2">
            <div class="dashboard-card sticky-top" style="top: 20px;">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-calendar" style="color: #333333;"></i> Event Summary
                    </h5>
                </div>
                <div class="card-body">
                    @if($event->featured_image)
                    <img src="{{ Storage::url($event->featured_image) }}" alt="Event Image" class="img-fluid rounded mb-3">
                    @endif
                    
                    <h5 class="font-futura" style="color: #000000;">{{ $event->title }}</h5>
                    <p class="font-gilroy text-muted">{{ Str::limit($event->description, 100) }}</p>
                    
                    <div class="event-details">
                        <div class="detail-item mb-2">
                            <i class="fas fa-calendar text-muted me-2"></i>
                            <span class="font-gilroy" style="color: #000000;">{{ $event->event_date->format('M d, Y') }}</span>
                        </div>
                        <div class="detail-item mb-2">
                            <i class="fas fa-clock text-muted me-2"></i>
                            <span class="font-gilroy" style="color: #000000;">{{ $event->start_time }} - {{ $event->end_time }}</span>
                        </div>
                        <div class="detail-item mb-2">
                            <i class="fas fa-map-marker-alt text-muted me-2"></i>
                            <span class="font-gilroy" style="color: #000000;">{{ $event->venue }}</span>
                        </div>
                        <div class="detail-item mb-2">
                            <i class="fas fa-users text-muted me-2"></i>
                            <span class="font-gilroy" style="color: #000000;">{{ $event->registrations->count() }}/{{ $event->max_participants }} registered</span>
                        </div>
                        @if($event->registration_fee > 0)
                        <div class="detail-item mb-2">
                            <i class="fas fa-money-bill-wave text-muted me-2"></i>
                            <span class="font-gilroy" style="color: #000000;">₹{{ number_format($event->registration_fee, 2) }}</span>
                        </div>
                        @else
                        <div class="detail-item mb-2">
                            <i class="fas fa-gift text-success me-2"></i>
                            <span class="font-gilroy text-success">Free Event</span>
                        </div>
                        @endif
                    </div>

                    <!-- Registration Status -->
                    <div class="registration-status mt-3">
                        @if($event->registrations->count() >= $event->max_participants)
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> Event is full
                        </div>
                        @elseif($event->registration_deadline && $event->registration_deadline->isPast())
                        <div class="alert alert-warning">
                            <i class="fas fa-clock"></i> Registration deadline passed
                        </div>
                        @else
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Registration available
                        </div>
                        @endif
                    </div>

                    <!-- Organizer Info -->
                    <div class="organizer-info mt-3 pt-3 border-top">
                        <h6 class="font-futura" style="color: #000000;">Organized by</h6>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-2">
                                <div class="avatar-sm">{{ strtoupper(substr($event->organizer->name, 0, 1)) }}</div>
                            </div>
                            <div>
                                <span class="font-gilroy" style="color: #000000;">{{ $event->organizer->name }}</span><br>
                                <small class="text-muted">{{ $event->organizer->department ?? 'Organizer' }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Form -->
        <div class="col-lg-8 order-lg-1">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-user-plus" style="color: #333333;"></i> Registration Form
                    </h5>
                </div>
                <div class="card-body">
                    @if($event->registrations->count() >= $event->max_participants)
                    <!-- Event Full Message -->
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-4x text-muted mb-3"></i>
                        <h4 class="font-futura" style="color: #000000;">Event is Full</h4>
                        <p class="font-gilroy text-muted">This event has reached its maximum capacity. You can join the waitlist to be notified if spots become available.</p>
                        <a href="{{ route('waitlist.join', $event) }}" class="btn btn-warning">
                            <i class="fas fa-list"></i> Join Waitlist
                        </a>
                    </div>
                    @elseif($event->registration_deadline && $event->registration_deadline->isPast())
                    <!-- Registration Closed Message -->
                    <div class="text-center py-5">
                        <i class="fas fa-clock fa-4x text-muted mb-3"></i>
                        <h4 class="font-futura" style="color: #000000;">Registration Closed</h4>
                        <p class="font-gilroy text-muted">The registration deadline for this event has passed.</p>
                        <p class="font-gilroy text-muted">Deadline was: {{ $event->registration_deadline->format('M d, Y H:i') }}</p>
                    </div>
                    @else
                    <!-- Registration Form -->
                    <form action="{{ route('participant.events.register', $event) }}" method="POST" id="registrationForm">
                        @csrf
                        
                        <!-- Personal Information -->
                        <div class="form-section mb-4">
                            <h6 class="font-futura section-title" style="color: #000000;">Personal Information</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label font-gilroy">Full Name *</label>
                                        <input type="text" class="form-control form-control-custom" id="name" name="name" 
                                               value="{{ auth()->user()->name }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label font-gilroy">Email Address *</label>
                                        <input type="email" class="form-control form-control-custom" id="email" name="email" 
                                               value="{{ auth()->user()->email }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="mobile" class="form-label font-gilroy">Mobile Number *</label>
                                        <input type="tel" class="form-control form-control-custom" id="mobile" name="mobile" 
                                               value="{{ auth()->user()->mobile }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="enrollment_no" class="form-label font-gilroy">Enrollment Number</label>
                                        <input type="text" class="form-control form-control-custom" id="enrollment_no" name="enrollment_no" 
                                               value="{{ auth()->user()->enrollment_no }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="department" class="form-label font-gilroy">Department</label>
                                        <select class="form-control form-control-custom" id="department" name="department">
                                            <option value="">Select Department</option>
                                            <option value="computer_science" {{ auth()->user()->department == 'computer_science' ? 'selected' : '' }}>Computer Science</option>
                                            <option value="information_technology" {{ auth()->user()->department == 'information_technology' ? 'selected' : '' }}>Information Technology</option>
                                            <option value="electronics" {{ auth()->user()->department == 'electronics' ? 'selected' : '' }}>Electronics</option>
                                            <option value="mechanical" {{ auth()->user()->department == 'mechanical' ? 'selected' : '' }}>Mechanical</option>
                                            <option value="civil" {{ auth()->user()->department == 'civil' ? 'selected' : '' }}>Civil</option>
                                            <option value="other" {{ auth()->user()->department == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="year" class="form-label font-gilroy">Academic Year</label>
                                        <select class="form-control form-control-custom" id="year" name="year">
                                            <option value="">Select Year</option>
                                            <option value="1">First Year</option>
                                            <option value="2">Second Year</option>
                                            <option value="3">Third Year</option>
                                            <option value="4">Fourth Year</option>
                                            <option value="postgraduate">Postgraduate</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Event-Specific Questions -->
                        @if($event->custom_fields && count($event->custom_fields) > 0)
                        <div class="form-section mb-4">
                            <h6 class="font-futura section-title" style="color: #000000;">Additional Information</h6>
                            @foreach($event->custom_fields as $field)
                            <div class="mb-3">
                                <label for="custom_{{ $field['id'] }}" class="form-label font-gilroy">
                                    {{ $field['label'] }}
                                    @if($field['required']) * @endif
                                </label>
                                @if($field['type'] == 'text')
                                <input type="text" class="form-control form-control-custom" id="custom_{{ $field['id'] }}" 
                                       name="custom_fields[{{ $field['id'] }}]" {{ $field['required'] ? 'required' : '' }}>
                                @elseif($field['type'] == 'textarea')
                                <textarea class="form-control form-control-custom" id="custom_{{ $field['id'] }}" 
                                          name="custom_fields[{{ $field['id'] }}]" rows="3" {{ $field['required'] ? 'required' : '' }}></textarea>
                                @elseif($field['type'] == 'select')
                                <select class="form-control form-control-custom" id="custom_{{ $field['id'] }}" 
                                        name="custom_fields[{{ $field['id'] }}]" {{ $field['required'] ? 'required' : '' }}>
                                    <option value="">Select an option</option>
                                    @foreach($field['options'] as $option)
                                    <option value="{{ $option }}">{{ $option }}</option>
                                    @endforeach
                                </select>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <!-- Dietary Requirements / Special Needs -->
                        <div class="form-section mb-4">
                            <h6 class="font-futura section-title" style="color: #000000;">Special Requirements</h6>
                            <div class="mb-3">
                                <label for="dietary_requirements" class="form-label font-gilroy">Dietary Requirements</label>
                                <select class="form-control form-control-custom" id="dietary_requirements" name="dietary_requirements">
                                    <option value="">No special requirements</option>
                                    <option value="vegetarian">Vegetarian</option>
                                    <option value="vegan">Vegan</option>
                                    <option value="gluten_free">Gluten Free</option>
                                    <option value="halal">Halal</option>
                                    <option value="other">Other (specify below)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="special_needs" class="form-label font-gilroy">Special Needs / Accessibility Requirements</label>
                                <textarea class="form-control form-control-custom" id="special_needs" name="special_needs" rows="3" 
                                          placeholder="Please describe any accessibility requirements or special needs..."></textarea>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="form-section mb-4">
                            <h6 class="font-futura section-title" style="color: #000000;">Terms & Conditions</h6>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="agree_terms" name="agree_terms" required>
                                <label class="form-check-label font-gilroy" for="agree_terms">
                                    I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a> *
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="agree_privacy" name="agree_privacy" required>
                                <label class="form-check-label font-gilroy" for="agree_privacy">
                                    I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy Policy</a> *
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="marketing_consent" name="marketing_consent">
                                <label class="form-check-label font-gilroy" for="marketing_consent">
                                    I consent to receive marketing communications about future events
                                </label>
                            </div>
                        </div>

                        <!-- Payment Information -->
                        @if($event->registration_fee > 0)
                        <div class="form-section mb-4">
                            <h6 class="font-futura section-title" style="color: #000000;">Payment Information</h6>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> 
                                Registration fee: <strong>₹{{ number_format($event->registration_fee, 2) }}</strong>
                                <br>You will be redirected to the payment gateway after submitting this form.
                            </div>
                        </div>
                        @endif

                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-gold btn-lg" id="submitBtn">
                                <i class="fas fa-user-plus"></i> 
                                @if($event->registration_fee > 0)
                                    Proceed to Payment
                                @else
                                    Register for Event
                                @endif
                            </button>
                            <a href="{{ route('events.show', $event) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Cancel Registration
                            </a>
                        </div>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-futura">Terms and Conditions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="font-gilroy">
                    <h6>Event Registration Terms</h6>
                    <p>By registering for this event, you agree to the following terms and conditions:</p>
                    <ul>
                        <li>Registration is subject to availability and approval by the organizers</li>
                        <li>You must attend the event at the specified date, time, and venue</li>
                        <li>Cancellation policy: Refunds are available up to 24 hours before the event</li>
                        <li>The organizers reserve the right to cancel or reschedule the event</li>
                        <li>You consent to photography and videography during the event</li>
                        <li>You are responsible for your personal belongings during the event</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Privacy Modal -->
<div class="modal fade" id="privacyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-futura">Privacy Policy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="font-gilroy">
                    <h6>Data Collection and Usage</h6>
                    <p>We collect and use your personal information for the following purposes:</p>
                    <ul>
                        <li>Event registration and attendance tracking</li>
                        <li>Communication regarding the event</li>
                        <li>Certificate generation and distribution</li>
                        <li>Future event recommendations (with consent)</li>
                    </ul>
                    <p>Your data is stored securely and will not be shared with third parties without your consent.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.user-avatar .avatar-sm {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #333333;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 12px;
}

.section-title {
    border-bottom: 2px solid #333333;
    padding-bottom: 5px;
    margin-bottom: 15px;
}

.form-section {
    border-left: 3px solid #333333;
    padding-left: 15px;
}
</style>

<script>
// Form validation
document.getElementById('registrationForm').addEventListener('submit', function(e) {
    const agreeTerms = document.getElementById('agree_terms').checked;
    const agreePrivacy = document.getElementById('agree_privacy').checked;
    
    if (!agreeTerms || !agreePrivacy) {
        e.preventDefault();
        alert('Please agree to the Terms and Conditions and Privacy Policy to continue.');
        return false;
    }
    
    // Disable submit button to prevent double submission
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
});

// Auto-save form data
function saveFormData() {
    const formData = new FormData(document.getElementById('registrationForm'));
    const data = {};
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    localStorage.setItem('registration_form_{{ $event->id }}', JSON.stringify(data));
}

// Load saved form data
function loadFormData() {
    const savedData = localStorage.getItem('registration_form_{{ $event->id }}');
    if (savedData) {
        const data = JSON.parse(savedData);
        for (let [key, value] of Object.entries(data)) {
            const field = document.querySelector(`[name="${key}"]`);
            if (field) {
                if (field.type === 'checkbox') {
                    field.checked = value === 'on';
                } else {
                    field.value = value;
                }
            }
        }
    }
}

// Auto-save on input change
document.addEventListener('DOMContentLoaded', function() {
    loadFormData();
    
    const form = document.getElementById('registrationForm');
    if (form) {
        form.addEventListener('input', function() {
            setTimeout(saveFormData, 500);
        });
    }
});

// Clear saved data on successful submission
document.getElementById('registrationForm').addEventListener('submit', function() {
    localStorage.removeItem('registration_form_{{ $event->id }}');
});
</script>
@endsection
