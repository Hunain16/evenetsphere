@extends('layouts.app')

@section('title', 'Event Details - Go Good Co')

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

.event-banner {
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-radius: 10px;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-published {
    background: #d4edda;
    color: #155724;
}

.status-draft {
    background: #fff3cd;
    color: #856404;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

.status-completed {
    background: #cce5ff;
    color: #0066cc;
}
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-calendar" style="color: #333333;"></i> Event Details
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">{{ $event->title }}</p>
        </div>
        <div>
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-gold me-2">
                <i class="fas fa-arrow-left"></i> Back to Events
            </a>
            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-gold">
                <i class="fas fa-edit"></i> Edit Event
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Event Details -->
        <div class="col-lg-8 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-info-circle" style="color: #333333;"></i> Event Information
                    </h5>
                </div>
                <div class="card-body">
                    @if($event->banner_image)
                    <img src="{{ Storage::url($event->banner_image) }}" alt="{{ $event->title }}" class="event-banner mb-4">
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Title:</strong>
                            <p>{{ $event->title }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <br>
                            <span class="status-badge status-{{ $event->status }}">
                                {{ ucfirst($event->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Category:</strong>
                            <p>{{ ucfirst($event->category) }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Organizer:</strong>
                            <p>{{ $event->organizer->name ?? 'Unknown' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Date & Time:</strong>
                            <p>{{ $event->event_date ? $event->event_date->format('M d, Y') : 'Not set' }}</p>
                            <p>{{ $event->start_time ? $event->start_time->format('H:i A') : 'Not set' }} - {{ $event->end_time ? $event->end_time->format('H:i A') : 'Not set' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Venue:</strong>
                            <p>{{ $event->venue ?? 'Not specified' }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Description:</strong>
                        <p>{{ $event->description ?? 'No description provided' }}</p>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Max Participants:</strong>
                            <p>{{ $event->max_participants ?? 'Unlimited' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Registration Fee:</strong>
                            <p>${{ number_format($event->registration_fee ?? 0, 2) }}</p>
                        </div>
                    </div>

                    @if($event->requirements)
                    <div class="mb-3">
                        <strong>Requirements:</strong>
                        <p>{{ $event->requirements }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistics & Actions -->
        <div class="col-lg-4">
            <!-- Statistics -->
            <div class="dashboard-card mb-4">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-chart-bar" style="color: #333333;"></i> Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <h4 style="color: #000000;">{{ $event->registrations_count ?? 0 }}</h4>
                            <small style="color: #666666;">Registrations</small>
                        </div>
                        <div class="col-6 mb-3">
                            <h4 style="color: #000000;">{{ $event->attendance_count ?? 0 }}</h4>
                            <small style="color: #666666;">Attended</small>
                        </div>
                        <div class="col-6">
                            <h4 style="color: #000000;">{{ $event->certificates_count ?? 0 }}</h4>
                            <small style="color: #666666;">Certificates</small>
                        </div>
                        <div class="col-6">
                            <h4 style="color: #000000;">{{ $event->feedback_count ?? 0 }}</h4>
                            <small style="color: #666666;">Feedback</small>
                        </div>
                    </div>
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
                        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit Event
                        </a>
                        <a href="{{ route('admin.registrations.index', ['event_id' => $event->id]) }}" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-users"></i> View Registrations
                        </a>
                        <a href="{{ route('admin.attendance.show', $event) }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-user-check"></i> Attendance
                        </a>
                        <button class="btn btn-outline-danger btn-sm" onclick="deleteEvent()">
                            <i class="fas fa-trash"></i> Delete Event
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deleteEvent() {
    if (confirm('Are you sure you want to delete this event? This action cannot be undone and will affect all registered participants.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.events.destroy", $event) }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        form.appendChild(methodInput);
        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
