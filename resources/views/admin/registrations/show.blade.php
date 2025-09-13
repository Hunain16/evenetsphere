@extends('layouts.app')

@section('title', 'Registration Details - Go Good Co')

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

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-registered {
    background: #d4edda;
    color: #155724;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

.status-attended {
    background: #cce5ff;
    color: #0066cc;
}

.qr-code {
    max-width: 200px;
    height: auto;
    border: 2px solid #333333;
    border-radius: 10px;
    padding: 10px;
    background: #FFFFFF;
}
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-user-check" style="color: #333333;"></i> Registration Details
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">{{ $registration->user->name ?? 'Unknown User' }} - {{ $registration->event->title ?? 'Unknown Event' }}</p>
        </div>
        <div>
            <a href="{{ route('admin.registrations.index') }}" class="btn btn-outline-gold me-2">
                <i class="fas fa-arrow-left"></i> Back to Registrations
            </a>
            @if($registration->status === 'registered')
            <button class="btn btn-gold" onclick="markAttended()">
                <i class="fas fa-check"></i> Mark Attended
            </button>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Registration Details -->
        <div class="col-lg-8 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-info-circle" style="color: #333333;"></i> Registration Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Participant Name:</strong>
                            <p>{{ $registration->user->name ?? 'Unknown User' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Email:</strong>
                            <p>{{ $registration->user->email ?? 'No email' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Event:</strong>
                            <p>{{ $registration->event->title ?? 'Unknown Event' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <br>
                            <span class="status-badge status-{{ $registration->status }}">
                                {{ ucfirst($registration->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Registration Date:</strong>
                            <p>{{ $registration->created_at ? $registration->created_at->format('M d, Y H:i A') : 'Unknown' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Registration Fee:</strong>
                            <p>${{ number_format($registration->registration_fee ?? 0, 2) }}</p>
                        </div>
                    </div>

                    @if($registration->additional_info)
                    <div class="mb-3">
                        <strong>Additional Information:</strong>
                        <p>{{ $registration->additional_info }}</p>
                    </div>
                    @endif

                    @if($registration->special_requirements)
                    <div class="mb-3">
                        <strong>Special Requirements:</strong>
                        <p>{{ $registration->special_requirements }}</p>
                    </div>
                    @endif

                    @if($registration->emergency_contact)
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Emergency Contact:</strong>
                            <p>{{ $registration->emergency_contact }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Emergency Phone:</strong>
                            <p>{{ $registration->emergency_phone ?? 'Not provided' }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Event Details -->
            @if($registration->event)
            <div class="dashboard-card mt-4">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-calendar" style="color: #333333;"></i> Event Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Event Date:</strong>
                            <p>{{ $registration->event->event_date ? $registration->event->event_date->format('M d, Y') : 'Not set' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Time:</strong>
                            <p>{{ $registration->event->start_time ? $registration->event->start_time->format('H:i A') : 'Not set' }} - {{ $registration->event->end_time ? $registration->event->end_time->format('H:i A') : 'Not set' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Venue:</strong>
                            <p>{{ $registration->event->venue ?? 'Not specified' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Category:</strong>
                            <p>{{ ucfirst($registration->event->category) }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Description:</strong>
                        <p>{{ Str::limit($registration->event->description ?? 'No description', 200) }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- QR Code & Actions -->
        <div class="col-lg-4">
            <!-- QR Code -->
            @if($registration->qr_code)
            <div class="dashboard-card mb-4">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-qrcode" style="color: #333333;"></i> QR Code
                    </h5>
                </div>
                <div class="card-body text-center">
                    <img src="data:image/png;base64,{{ $registration->qr_code }}" alt="QR Code" class="qr-code mb-3">
                    <p style="color: #666666;">Scan this QR code for attendance</p>
                    <button class="btn btn-outline-gold btn-sm" onclick="downloadQR()">
                        <i class="fas fa-download"></i> Download QR
                    </button>
                </div>
            </div>
            @endif

            <!-- Attendance Status -->
            <div class="dashboard-card mb-4">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-user-check" style="color: #333333;"></i> Attendance
                    </h5>
                </div>
                <div class="card-body">
                    @if($registration->attendance)
                    <div class="text-center">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h5 style="color: #000000;">Attended</h5>
                        <p style="color: #666666;">{{ $registration->attendance->created_at->format('M d, Y H:i A') }}</p>
                        @if($registration->attendance->marked_by)
                        <small style="color: #666666;">Marked by: {{ $registration->attendance->markedBy->name }}</small>
                        @endif
                    </div>
                    @else
                    <div class="text-center">
                        <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                        <h5 style="color: #000000;">Not Attended</h5>
                        <p style="color: #666666;">Participant has not attended yet</p>
                        @if($registration->status === 'registered')
                        <button class="btn btn-gold btn-sm" onclick="markAttended()">
                            <i class="fas fa-check"></i> Mark Attended
                        </button>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-bolt" style="color: #333333;"></i> Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.events.show', $registration->event) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-calendar"></i> View Event
                        </a>
                        <button class="btn btn-outline-info btn-sm" onclick="sendNotification()">
                            <i class="fas fa-bell"></i> Send Notification
                        </button>
                        @if($registration->status === 'registered')
                        <button class="btn btn-outline-warning btn-sm" onclick="cancelRegistration()">
                            <i class="fas fa-times"></i> Cancel Registration
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function markAttended() {
    if (confirm('Mark this participant as attended?')) {
        fetch('{{ route("admin.attendance.mark", $registration) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error marking attendance');
        });
    }
}

function cancelRegistration() {
    if (confirm('Are you sure you want to cancel this registration?')) {
        fetch('{{ route("admin.registrations.cancel", $registration) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error cancelling registration');
        });
    }
}

function sendNotification() {
    const message = prompt('Enter notification message:');
    if (message) {
        fetch('{{ route("admin.registrations.notify", $registration) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Notification sent successfully');
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error sending notification');
        });
    }
}

function downloadQR() {
    const qrImage = document.querySelector('.qr-code');
    const link = document.createElement('a');
    link.download = 'registration-qr-{{ $registration->id }}.png';
    link.href = qrImage.src;
    link.click();
}
</script>
@endsection
