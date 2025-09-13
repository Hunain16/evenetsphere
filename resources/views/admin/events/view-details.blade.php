@extends('layouts.app')

@section('title', 'Event Details - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-eye" style="color: #333333;"></i> Event Details
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Complete information for: {{ $event->title }}</p>
        </div>
        <div>
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back to Events
            </a>
            <div class="btn-group ms-2">
                <button type="button" class="btn btn-gold dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-cog"></i> Actions
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('admin.events.edit', $event) }}"><i class="fas fa-edit"></i> Edit Event</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.events.approve', $event) }}"><i class="fas fa-check"></i> Approve/Reject</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('admin.registrations.index', ['event' => $event->id]) }}"><i class="fas fa-users"></i> View Registrations</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.attendance.show', $event) }}"><i class="fas fa-qrcode"></i> Attendance</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="#" onclick="deleteEvent()"><i class="fas fa-trash"></i> Delete Event</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Event Status Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-{{ $event->status == 'published' ? 'success' : ($event->status == 'draft' ? 'warning' : 'danger') }} dashboard-card" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-{{ $event->status == 'published' ? 'check-circle' : ($event->status == 'draft' ? 'clock' : 'times-circle') }} fa-2x me-3"></i>
                    <div>
                        <h5 class="alert-heading font-futura mb-1">Event Status: {{ ucfirst($event->status) }}</h5>
                        <p class="mb-0 font-gilroy">
                            @if($event->status == 'published')
                                This event is live and visible to all users
                            @elseif($event->status == 'draft')
                                This event is in draft mode and not visible to public
                            @else
                                This event has been cancelled
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Event Information -->
        <div class="col-lg-8">
            <!-- Basic Details -->
            <div class="dashboard-card mb-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-info-circle" style="color: #333333;"></i> Basic Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="font-futura" style="color: #000000;">{{ $event->title }}</h2>
                            <p class="font-gilroy lead" style="color: #666666;">{{ $event->description }}</p>
                            
                            <div class="row mt-4">
                                <div class="col-sm-6">
                                    <div class="info-item mb-3">
                                        <label class="font-gilroy fw-bold" style="color: #666666;">Category:</label>
                                        <span class="badge bg-primary ms-2">{{ ucfirst($event->category) }}</span>
                                    </div>
                                    <div class="info-item mb-3">
                                        <label class="font-gilroy fw-bold" style="color: #666666;">Event Date:</label>
                                        <p class="font-gilroy mb-0" style="color: #000000;">{{ $event->event_date->format('l, F d, Y') }}</p>
                                    </div>
                                    <div class="info-item mb-3">
                                        <label class="font-gilroy fw-bold" style="color: #666666;">Time:</label>
                                        <p class="font-gilroy mb-0" style="color: #000000;">{{ $event->start_time }} - {{ $event->end_time }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="info-item mb-3">
                                        <label class="font-gilroy fw-bold" style="color: #666666;">Venue:</label>
                                        <p class="font-gilroy mb-0" style="color: #000000;">{{ $event->venue }}</p>
                                    </div>
                                    <div class="info-item mb-3">
                                        <label class="font-gilroy fw-bold" style="color: #666666;">Capacity:</label>
                                        <p class="font-gilroy mb-0" style="color: #000000;">{{ $event->max_participants }} participants</p>
                                    </div>
                                    <div class="info-item mb-3">
                                        <label class="font-gilroy fw-bold" style="color: #666666;">Registration Fee:</label>
                                        <p class="font-gilroy mb-0" style="color: #000000;">
                                            @if($event->registration_fee > 0)
                                                ₹{{ number_format($event->registration_fee, 2) }}
                                            @else
                                                Free
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            @if($event->featured_image)
                            <img src="{{ Storage::url($event->featured_image) }}" alt="Event Image" class="img-fluid rounded shadow" style="max-height: 250px;">
                            @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center shadow" style="height: 250px;">
                                <div class="text-center">
                                    <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                    <p class="text-muted font-gilroy">No image uploaded</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    @if($event->requirements)
                    <div class="mt-4">
                        <label class="font-gilroy fw-bold" style="color: #666666;">Requirements:</label>
                        <div class="p-3 mt-2" style="background: #f8f9fa; border-radius: 8px;">
                            <p class="font-gilroy mb-0" style="color: #000000;">{{ $event->requirements }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Organizer Information -->
            <div class="dashboard-card mb-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-user-tie" style="color: #333333;"></i> Organizer Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="organizer-avatar me-3">
                                    <div class="avatar-circle">
                                        {{ strtoupper(substr($event->organizer->name, 0, 2)) }}
                                    </div>
                                </div>
                                <div>
                                    <h6 class="font-futura mb-1" style="color: #000000;">{{ $event->organizer->name }}</h6>
                                    <p class="font-gilroy mb-0" style="color: #666666;">{{ $event->organizer->email }}</p>
                                    <p class="font-gilroy mb-0" style="color: #666666;">{{ $event->organizer->mobile }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item mb-2">
                                <label class="font-gilroy fw-bold" style="color: #666666;">Department:</label>
                                <span class="font-gilroy ms-2" style="color: #000000;">{{ $event->organizer->department }}</span>
                            </div>
                            <div class="info-item mb-2">
                                <label class="font-gilroy fw-bold" style="color: #666666;">Role:</label>
                                <span class="badge bg-warning ms-2">{{ ucfirst($event->organizer->role) }}</span>
                            </div>
                            <div class="info-item">
                                <label class="font-gilroy fw-bold" style="color: #666666;">Member Since:</label>
                                <span class="font-gilroy ms-2" style="color: #000000;">{{ $event->organizer->created_at->format('M Y') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button class="btn btn-outline-gold btn-sm" onclick="contactOrganizer()">
                            <i class="fas fa-envelope"></i> Contact Organizer
                        </button>
                        <a href="{{ route('admin.users.show', $event->organizer) }}" class="btn btn-outline-primary btn-sm ms-2">
                            <i class="fas fa-user"></i> View Profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- Registration & Attendance -->
            <div class="dashboard-card mb-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-users" style="color: #333333;"></i> Registration & Attendance
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <div class="stat-item">
                                <h3 class="font-futura" style="color: #000000;">{{ $event->registrations->count() }}</h3>
                                <p class="font-gilroy text-muted">Total Registrations</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="stat-item">
                                <h3 class="font-futura" style="color: #000000;">{{ $event->attendances->count() }}</h3>
                                <p class="font-gilroy text-muted">Attended</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="stat-item">
                                <h3 class="font-futura" style="color: #000000;">{{ $event->max_participants - $event->registrations->count() }}</h3>
                                <p class="font-gilroy text-muted">Available Spots</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="stat-item">
                                <h3 class="font-futura" style="color: #000000;">{{ $event->attendances->count() > 0 ? round(($event->attendances->count() / $event->registrations->count()) * 100, 1) : 0 }}%</h3>
                                <p class="font-gilroy text-muted">Attendance Rate</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="font-gilroy" style="color: #666666;">Registration Progress:</span>
                            <span class="font-gilroy fw-bold" style="color: #000000;">
                                {{ round(($event->registrations->count() / $event->max_participants) * 100, 1) }}%
                            </span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-primary" style="width: {{ min(100, ($event->registrations->count() / $event->max_participants) * 100) }}%"></div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('admin.registrations.index', ['event' => $event->id]) }}" class="btn btn-outline-gold btn-sm">
                            <i class="fas fa-list"></i> View All Registrations
                        </a>
                        <a href="{{ route('admin.attendance.show', $event) }}" class="btn btn-outline-info btn-sm ms-2">
                            <i class="fas fa-qrcode"></i> Manage Attendance
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Stats -->
            <div class="dashboard-card mb-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-chart-bar" style="color: #333333;"></i> Quick Stats
                    </h5>
                </div>
                <div class="card-body">
                    <div class="stat-item text-center mb-3">
                        <h4 class="font-futura" style="color: #000000;">{{ $event->views ?? 0 }}</h4>
                        <p class="font-gilroy text-muted">Total Views</p>
                    </div>
                    <div class="stat-item text-center mb-3">
                        <h4 class="font-futura" style="color: #000000;">{{ $event->wishlistUsers->count() }}</h4>
                        <p class="font-gilroy text-muted">Wishlisted</p>
                    </div>
                    <div class="stat-item text-center">
                        <h4 class="font-futura" style="color: #000000;">{{ $event->feedback->count() }}</h4>
                        <p class="font-gilroy text-muted">Feedback Received</p>
                    </div>
                </div>
            </div>

            <!-- Event Timeline -->
            <div class="dashboard-card mb-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-clock" style="color: #333333;"></i> Event Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="font-futura" style="color: #000000;">Event Created</h6>
                                <small class="text-muted">{{ $event->created_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        @if($event->published_at)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="font-futura" style="color: #000000;">Published</h6>
                                <small class="text-muted">{{ $event->published_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="font-futura" style="color: #000000;">Event Date</h6>
                                <small class="text-muted">{{ $event->event_date->format('M d, Y') }} at {{ $event->start_time }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-activity" style="color: #333333;"></i> Recent Activity
                    </h5>
                </div>
                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                    @if($recentActivity && $recentActivity->count() > 0)
                        @foreach($recentActivity as $activity)
                        <div class="activity-item d-flex align-items-start mb-3">
                            <div class="activity-icon me-3">
                                <i class="fas fa-{{ $activity->icon }} text-muted"></i>
                            </div>
                            <div class="activity-content">
                                <p class="mb-1 font-gilroy" style="color: #000000;">{{ $activity->description }}</p>
                                <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted font-gilroy">No recent activity</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.organizer-avatar .avatar-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #333333;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
}

.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -23px;
    top: 5px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 3px solid #fff;
    box-shadow: 0 0 0 2px #dee2e6;
}

.timeline-content {
    background: #f8f9fa;
    padding: 10px 15px;
    border-radius: 8px;
}
</style>

<script>
function contactOrganizer() {
    const organizerEmail = '{{ $event->organizer->email }}';
    const subject = encodeURIComponent('Regarding Event: {{ $event->title }}');
    const body = encodeURIComponent('Dear {{ $event->organizer->name }},\n\nI am contacting you regarding your event "{{ $event->title }}".\n\nBest regards,\n{{ auth()->user()->name }}\nEventSphere Admin');
    
    window.location.href = `mailto:${organizerEmail}?subject=${subject}&body=${body}`;
}

function deleteEvent() {
    if (confirm('Are you sure you want to delete this event? This action cannot be undone and will affect all registered participants.')) {
        fetch('{{ route("admin.events.destroy", $event) }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '{{ route("admin.events.index") }}';
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
}
</script>
@endsection
