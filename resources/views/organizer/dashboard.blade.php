@extends('layouts.app')

@section('title', 'Organizer Dashboard - Go Good Co')

@push('styles')
<style>
/* Fix dashboard text colors */
.stat-card .stat-number {
    color: #000000 !important;
    font-weight: bold;
    font-size: 2rem;
}

.stat-card .stat-label {
    color: #666666 !important;
    font-size: 0.9rem;
}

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

.table-custom {
    color: #000000 !important;
}

.table-custom th {
    color: #000000 !important;
    background-color: #F8F0EB !important;
}

.table-custom td {
    color: #000000 !important;
}

.btn-outline-purple {
    border: 2px solid #8e44ad;
    color: #8e44ad;
    background: transparent;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-outline-purple:hover {
    background: #8e44ad;
    color: #ffffff;
    border-color: #8e44ad;
    transform: translateY(-2px);
}
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-chart-line" style="color: #333333;"></i> Organizer Dashboard
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Welcome back, {{ auth()->user()->name }}! Here's your event overview.</p>
        </div>
        <div>
            <a href="{{ route('events.create') }}" class="btn btn-gold">
                <i class="fas fa-plus"></i> Create New Event
            </a>
            <a href="{{ route('organizer.analytics') }}" class="btn btn-outline-gold ms-2">
                <i class="fas fa-chart-bar"></i> Analytics
            </a>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-calendar fa-2x" style="color: #333333;"></i>
                    </div>
                    <h2 class="font-futura" style="color: #000000;">{{ $stats['total_events'] ?? 0 }}</h2>
                    <p class="font-gilroy" style="color: #666666;">Total Events</p>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-primary" style="width: {{ ($stats['published_percentage'] ?? 0) }}%"></div>
                    </div>
                    <small class="text-muted">{{ $stats['published_percentage'] ?? 0 }}% Published</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-users fa-2x" style="color: #333333;"></i>
                    </div>
                    <h2 class="font-futura" style="color: #000000;">{{ $stats['total_registrations'] ?? 0 }}</h2>
                    <p class="font-gilroy" style="color: #666666;">Total Registrations</p>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-success" style="width: {{ ($stats['attendance_rate'] ?? 0) }}%"></div>
                    </div>
                    <small class="text-muted">{{ $stats['attendance_rate'] ?? 0 }}% Attendance</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-star fa-2x" style="color: #333333;"></i>
                    </div>
                    <h2 class="font-futura" style="color: #000000;">{{ $stats['avg_rating'] ?? 0 }}</h2>
                    <p class="font-gilroy" style="color: #666666;">Average Rating</p>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-warning" style="width: {{ ($stats['avg_rating'] ?? 0) * 20 }}%"></div>
                    </div>
                    <small class="text-muted">Based on {{ $stats['total_feedback'] ?? 0 }} reviews</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-certificate fa-2x" style="color: #333333;"></i>
                    </div>
                    <h2 class="font-futura" style="color: #000000;">{{ $stats['certificates_issued'] ?? 0 }}</h2>
                    <p class="font-gilroy" style="color: #666666;">Certificates Issued</p>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-info" style="width: {{ ($stats['certificate_completion_rate'] ?? 0) }}%"></div>
                    </div>
                    <small class="text-muted">{{ $stats['certificate_completion_rate'] ?? 0 }}% Completion</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Categories Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-calendar-alt" style="color: #333333;"></i> My Events by Status
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Event Category Tabs -->
                    <ul class="nav nav-tabs mb-3" id="eventTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button" role="tab">
                                <i class="fas fa-clock"></i> Upcoming ({{ $stats['upcoming_events'] ?? 0 }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="ongoing-tab" data-bs-toggle="tab" data-bs-target="#ongoing" type="button" role="tab">
                                <i class="fas fa-play"></i> Ongoing ({{ $stats['ongoing_events'] ?? 0 }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab">
                                <i class="fas fa-check"></i> Completed ({{ $stats['completed_events'] ?? 0 }})
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="eventTabContent">
                        <!-- Upcoming Events -->
                        <div class="tab-pane fade show active" id="upcoming" role="tabpanel">
                            @if($upcomingEvents->count() > 0)
                                <div class="row">
                                    @foreach($upcomingEvents->take(6) as $event)
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card border-left-primary h-100">
                                            <div class="card-body">
                                                <h6 class="card-title" style="color: #000000;">
                                                    <a href="{{ route('events.show', $event) }}" style="color: #000000; text-decoration: none;">
                                                        {{ Str::limit($event->title, 30) }}
                                                    </a>
                                                </h6>
                                                <p class="card-text small" style="color: #666666;">
                                                    <i class="fas fa-calendar"></i> {{ $event->event_date->format('M d, Y') }}<br>
                                                    <i class="fas fa-clock"></i> {{ $event->start_time ? $event->start_time->format('g:i A') : 'TBD' }}<br>
                                                    <i class="fas fa-map-marker-alt"></i> {{ Str::limit($event->venue, 20) }}
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="badge bg-primary">{{ $event->registrations_count ?? 0 }} registered</span>
                                                    <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-primary">View</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @if($upcomingEvents->count() > 6)
                                    <div class="text-center">
                                        <a href="{{ route('organizer.events.manage') }}?status=upcoming" class="btn btn-outline-primary">
                                            View All Upcoming Events
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-calendar-plus fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No upcoming events</h5>
                                    <p class="text-muted">Create your next event to engage your audience!</p>
                                    <a href="{{ route('events.create') }}" class="btn btn-primary">Create Event</a>
                                </div>
                            @endif
                        </div>

                        <!-- Ongoing Events -->
                        <div class="tab-pane fade" id="ongoing" role="tabpanel">
                            @if($ongoingEvents->count() > 0)
                                <div class="row">
                                    @foreach($ongoingEvents->take(6) as $event)
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card border-left-success h-100">
                                            <div class="card-body">
                                                <h6 class="card-title" style="color: #000000;">
                                                    <a href="{{ route('events.show', $event) }}" style="color: #000000; text-decoration: none;">
                                                        {{ Str::limit($event->title, 30) }}
                                                    </a>
                                                </h6>
                                                <p class="card-text small" style="color: #666666;">
                                                    <i class="fas fa-calendar"></i> {{ $event->event_date->format('M d, Y') }}<br>
                                                    <i class="fas fa-clock"></i> {{ $event->start_time ? $event->start_time->format('g:i A') : 'TBD' }}<br>
                                                    <i class="fas fa-map-marker-alt"></i> {{ Str::limit($event->venue, 20) }}
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="badge bg-success">Live Now</span>
                                                    <div>
                                                        <a href="{{ route('organizer.attendance') }}" class="btn btn-sm btn-success">Attendance</a>
                                                        <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-success">View</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-play-circle fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No ongoing events</h5>
                                    <p class="text-muted">Events currently in progress will appear here.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Completed Events -->
                        <div class="tab-pane fade" id="completed" role="tabpanel">
                            @if($completedEvents->count() > 0)
                                <div class="row">
                                    @foreach($completedEvents->take(6) as $event)
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card border-left-info h-100">
                                            <div class="card-body">
                                                <h6 class="card-title" style="color: #000000;">
                                                    <a href="{{ route('events.show', $event) }}" style="color: #000000; text-decoration: none;">
                                                        {{ Str::limit($event->title, 30) }}
                                                    </a>
                                                </h6>
                                                <p class="card-text small" style="color: #666666;">
                                                    <i class="fas fa-calendar"></i> {{ $event->event_date->format('M d, Y') }}<br>
                                                    <i class="fas fa-clock"></i> {{ $event->start_time ? $event->start_time->format('g:i A') : 'TBD' }}<br>
                                                    <i class="fas fa-map-marker-alt"></i> {{ Str::limit($event->venue, 20) }}
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="badge bg-info">{{ $event->registrations_count ?? 0 }} attended</span>
                                                    <div>
                                                        <a href="{{ route('organizer.certificates') }}" class="btn btn-sm btn-warning">Certificates</a>
                                                        <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-info">View</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @if($completedEvents->count() > 6)
                                    <div class="text-center">
                                        <a href="{{ route('organizer.events.manage') }}?status=completed" class="btn btn-outline-info">
                                            View All Completed Events
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-check-circle fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No completed events</h5>
                                    <p class="text-muted">Your completed events will appear here.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Analytics Row -->
    <div class="row mb-4">
        <!-- Event Performance Chart -->
        <div class="col-lg-8 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-chart-area" style="color: #333333;"></i> Event Performance Overview
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="performanceChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-bolt" style="color: #333333;"></i> Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('events.create') }}" class="btn btn-gold">
                            <i class="fas fa-plus"></i> Create New Event
                        </a>
                        <a href="{{ route('organizer.events.manage') }}" class="btn btn-outline-primary">
                            <i class="fas fa-cog"></i> Manage Events
                        </a>
                        <a href="{{ route('organizer.registrations') }}" class="btn btn-outline-info">
                            <i class="fas fa-users"></i> View Registrations
                        </a>
                        <a href="{{ route('organizer.attendance') }}" class="btn btn-outline-success">
                            <i class="fas fa-qrcode"></i> Scan Attendance
                        </a>
                        <a href="{{ route('organizer.certificates') }}" class="btn btn-outline-warning">
                            <i class="fas fa-certificate"></i> Manage Certificates
                        </a>
                        <a href="{{ route('organizer.media-upload') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-images"></i> Upload Media
                        </a>
                        <a href="{{ route('organizer.reports') }}" class="btn btn-outline-dark">
                            <i class="fas fa-chart-bar"></i> Reports
                        </a>
                        <a href="{{ route('organizer.announcements') }}" class="btn btn-outline-purple">
                            <i class="fas fa-bullhorn"></i> Announcements
                        </a>
                        <a href="{{ route('profile.index') }}" class="btn btn-outline-gold">
                            <i class="fas fa-user"></i> Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Analytics Charts -->
    <div class="row mb-4">
        <!-- Event Categories Chart -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-chart-pie" style="color: #333333;"></i> Event Categories
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="categoriesChart" height="150"></canvas>
                </div>
            </div>
        </div>

        <!-- Monthly Registrations Chart -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-chart-bar" style="color: #333333;"></i> Monthly Registrations
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="registrationsChart" height="150"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Events and Upcoming Events -->
    <div class="row mb-4">
        <!-- Upcoming Events -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-calendar-plus" style="color: #333333;"></i> Upcoming Events
                    </h5>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    @if($upcomingEvents && $upcomingEvents->count() > 0)
                        @foreach($upcomingEvents as $event)
                        <div class="event-item d-flex align-items-center mb-3 p-3" style="background: #f8f9fa; border-radius: 8px;">
                            <div class="event-date me-3 text-center" style="min-width: 60px;">
                                <div class="font-futura fw-bold" style="color: #000000; font-size: 18px;">{{ $event->event_date->format('d') }}</div>
                                <div class="font-gilroy" style="color: #666666; font-size: 12px;">{{ $event->event_date->format('M') }}</div>
                            </div>
                            <div class="event-details flex-grow-1">
                                <h6 class="font-futura mb-1" style="color: #000000;">{{ $event->title }}</h6>
                                <p class="font-gilroy mb-1" style="color: #666666; font-size: 14px;">{{ $event->venue }} • {{ $event->start_time }}</p>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-{{ $event->status == 'published' ? 'success' : 'warning' }} me-2">{{ ucfirst($event->status) }}</span>
                                    <small class="text-muted">{{ $event->registrations->count() }}/{{ $event->max_participants }} registered</small>
                                </div>
                            </div>
                            <div class="event-actions">
                                <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-gold">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="font-gilroy text-muted">No upcoming events</p>
                            <a href="{{ route('events.create') }}" class="btn btn-gold">Create Your First Event</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-clock" style="color: #333333;"></i> Recent Activity
                    </h5>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    @if($recentActivity && $recentActivity->count() > 0)
                        @foreach($recentActivity as $activity)
                        <div class="activity-item d-flex align-items-start mb-3">
                            <div class="activity-icon me-3">
                                <i class="fas fa-{{ $activity->icon }} text-muted"></i>
                            </div>
                            <div class="activity-content">
                                <p class="mb-1 font-gilroy" style="color: #000000;">{{ $activity->description }}</p>
                                <small class="text-muted">{{ $activity->time->diffForHumans() }}</small>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-history fa-3x text-muted mb-3"></i>
                            <p class="font-gilroy text-muted">No recent activity</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications and Alerts -->
    @if(isset($alerts) && $alerts->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-bell" style="color: #333333;"></i> Important Notifications
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($alerts as $alert)
                    <div class="alert alert-{{ $alert->type }} d-flex align-items-center" role="alert">
                        <i class="fas fa-{{ $alert->icon }} fa-lg me-3"></i>
                        <div>
                            <h6 class="alert-heading font-futura mb-1">{{ $alert->title }}</h6>
                            <p class="mb-0 font-gilroy">{{ $alert->message }}</p>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Performance Chart
const ctx = document.getElementById('performanceChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartData['labels'] ?? []) !!},
        datasets: [{
            label: 'Registrations',
            data: {!! json_encode($chartData['registrations'] ?? []) !!},
            borderColor: '#333333',
            backgroundColor: 'rgba(51, 51, 51, 0.1)',
            tension: 0.4
        }, {
            label: 'Attendance',
            data: {!! json_encode($chartData['attendance'] ?? []) !!},
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    font: {
                        family: 'Gilroy-Medium'
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    font: {
                        family: 'Gilroy-Medium'
                    }
                }
            },
            x: {
                ticks: {
                    font: {
                        family: 'Gilroy-Medium'
                    }
                }
            }
        }
    }
});

// Event Categories Pie Chart
const categoriesCtx = document.getElementById('categoriesChart').getContext('2d');
new Chart(categoriesCtx, {
    type: 'doughnut',
    data: {
        labels: ['Cultural', 'Technical', 'Sports', 'Workshop', 'Annual'],
        datasets: [{
            data: [
                {{ $upcomingEvents->where('category', 'cultural')->count() + $ongoingEvents->where('category', 'cultural')->count() + $completedEvents->where('category', 'cultural')->count() }},
                {{ $upcomingEvents->where('category', 'technical')->count() + $ongoingEvents->where('category', 'technical')->count() + $completedEvents->where('category', 'technical')->count() }},
                {{ $upcomingEvents->where('category', 'sports')->count() + $ongoingEvents->where('category', 'sports')->count() + $completedEvents->where('category', 'sports')->count() }},
                {{ $upcomingEvents->where('category', 'workshop')->count() + $ongoingEvents->where('category', 'workshop')->count() + $completedEvents->where('category', 'workshop')->count() }},
                {{ $upcomingEvents->where('category', 'annual')->count() + $ongoingEvents->where('category', 'annual')->count() + $completedEvents->where('category', 'annual')->count() }}
            ],
            backgroundColor: [
                '#FF6384',
                '#36A2EB',
                '#FFCE56',
                '#4BC0C0',
                '#9966FF'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: {
                        family: 'Gilroy-Medium',
                        size: 12
                    },
                    padding: 15
                }
            }
        }
    }
});

// Monthly Registrations Bar Chart
const registrationsCtx = document.getElementById('registrationsChart').getContext('2d');
new Chart(registrationsCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartData['labels'] ?? []) !!},
        datasets: [{
            label: 'Registrations',
            data: {!! json_encode($chartData['registrations'] ?? []) !!},
            backgroundColor: 'rgba(51, 51, 51, 0.8)',
            borderColor: '#333333',
            borderWidth: 1,
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    font: {
                        family: 'Gilroy-Medium'
                    }
                }
            },
            x: {
                ticks: {
                    font: {
                        family: 'Gilroy-Medium'
                    }
                }
            }
        }
    }
});
</script>
@endsection
