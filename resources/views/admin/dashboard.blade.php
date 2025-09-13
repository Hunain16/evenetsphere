@extends('layouts.app')

@section('title', 'Admin Dashboard - Eventsphere    ')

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
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;"">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;"><i class="fas fa-tachometer-alt" style="color: #333333;"></i> Admin Dashboard</h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Welcome back, {{ auth()->user()->name }}! Here's what's happening with EventSphere.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.events.create') }}" class="btn btn-gold">
                <i class="fas fa-plus"></i> Create Event
            </a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-outline-gold">
                <i class="fas fa-user-plus"></i> Add User
            </a>
        </div>
    </div>

    <!-- Stats Cards Row -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card dashboard-card">
                <div class="stat-number">{{ $stats['total_events'] ?? 0 }}</div>
                <div class="stat-label">Total Events</div>
                <i class="fas fa-calendar fa-2x mt-3" style="color: #333333;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card dashboard-card">
                <div class="stat-number">{{ $stats['total_registrations'] ?? 0 }}</div>
                <div class="stat-label">Total Registrations</div>
                <i class="fas fa-users fa-2x mt-3" style="color: #333333;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card dashboard-card">
                <div class="stat-number">{{ $stats['total_organizers'] ?? 0 }}</div>
                <div class="stat-label">Total Organizers</div>
                <i class="fas fa-user-tie fa-2x mt-3" style="color: #333333;"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card dashboard-card">
                <div class="stat-number">{{ $stats['total_participants'] ?? 0 }}</div>
                <div class="stat-label">Total Participants</div>
                <i class="fas fa-graduation-cap fa-2x mt-3" style="color: #333333;"></i>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Monthly Events Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="dashboard-card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background: #000000; border-radius: 12px 12px 0 0; border-bottom: 1px solid #e0e0e0;">
                    <h6 class="m-0 font-futura text-white">Monthly Events & Registrations</h6>
                </div>
                <div class="card-body p-4">
                    <div class="chart-area">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Event Categories Pie Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="dashboard-card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background: #000000; border-radius: 12px 12px 0 0; border-bottom: 1px solid #e0e0e0;">
                    <h6 class="m-0 font-futura text-white">Event Categories</h6>
                </div>
                <div class="card-body p-4">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Events & Top Organizers -->
    <div class="row">
        <!-- Recent Events -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header py-3" style="background: #000000; border-radius: 12px 12px 0 0; border-bottom: 1px solid #e0e0e0;">
                    <h6 class="m-0 font-futura text-white">Recent Events</h6>
                </div>
                <div class="card-body p-4">
                    @if(isset($recent_events) && $recent_events->count() > 0)
                        @foreach($recent_events as $event)
                        <div class="d-flex align-items-center mb-3 p-3" style="background: #f8f8f8; border-radius: 8px; border-left: 4px solid #000000;">
                            <div class="mr-3">
                                <div class="icon-circle" style="background: #000000; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-calendar text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small font-gilroy" style="color: #333333;">{{ $event->created_at->format('M d, Y') }}</div>
                                <div class="font-futura" style="color: #000000;">{{ $event->title }}</div>
                                <div class="small font-gilroy" style="color: #666666;">by {{ $event->organizer->name ?? 'Unknown' }}</div>
                            </div>
                            <div class="text-right">
                                <span class="badge" style="background: {{ $event->status === 'published' ? '#000000' : '#666666' }}; color: white; padding: 4px 8px; border-radius: 4px;">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="font-gilroy" style="color: #666666;">No recent events found.</p>
                    @endif
                    <div class="text-center">
                        <a href="{{ route('admin.events.index') }}" class="btn btn-primary btn-sm">View All Events</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Organizers -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Organizers</h6>
                </div>
                <div class="card-body">
                    @if(isset($top_organizers) && $top_organizers->count() > 0)
                        @foreach($top_organizers as $organizer)
                        <div class="d-flex align-items-center mb-3">
                            <div class="mr-3">
                                <div class="icon-circle bg-success">
                                    <i class="fas fa-user-tie text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="font-weight-bold">{{ $organizer->name }}</div>
                                <div class="small text-muted">{{ $organizer->email }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-weight-bold text-primary">{{ $organizer->organized_events_count ?? 0 }}</div>
                                <div class="small text-gray-500">Events</div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted">No organizers found.</p>
                    @endif
                    <div class="text-center">
                        <a href="{{ route('admin.organizers.index') }}" class="btn btn-success btn-sm">View All Organizers</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-plus me-2"></i>Create Event
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.users.create') }}" class="btn btn-success btn-block">
                                <i class="fas fa-user-plus me-2"></i>Add User
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.reports.index') }}" class="btn btn-info btn-block">
                                <i class="fas fa-chart-bar me-2"></i>View Reports
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.attendance.index') }}" class="btn btn-warning btn-block">
                                <i class="fas fa-qrcode me-2"></i>Attendance
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Monthly Events Chart
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
const monthlyChart = new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: @json($monthly_data->pluck('month') ?? []),
        datasets: [{
            label: 'Events',
            data: @json($monthly_data->pluck('events') ?? []),
            borderColor: 'rgb(78, 115, 223)',
            backgroundColor: 'rgba(78, 115, 223, 0.1)',
            tension: 0.3
        }, {
            label: 'Registrations',
            data: @json($monthly_data->pluck('registrations') ?? []),
            borderColor: 'rgb(28, 200, 138)',
            backgroundColor: 'rgba(28, 200, 138, 0.1)',
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Category Pie Chart
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
const categoryChart = new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: @json($category_stats->pluck('category') ?? []),
        datasets: [{
            data: @json($category_stats->pluck('count') ?? []),
            backgroundColor: [
                '#4e73df',
                '#1cc88a',
                '#36b9cc',
                '#f6c23e',
                '#e74a3b',
                '#858796'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
            }
        }
    }
});
</script>
@endpush
