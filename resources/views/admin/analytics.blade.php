@extends('layouts.app')

@section('title', 'Analytics & Alerts - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-chart-line" style="color: #333333;"></i> Analytics & Alerts
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">System performance metrics and alerts</p>
        </div>
        <div>
            <button class="btn btn-outline-gold" onclick="refreshCharts()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
            <button class="btn btn-gold ms-2" onclick="exportReport()">
                <i class="fas fa-download"></i> Export Report
            </button>
        </div>
    </div>

    <!-- Alert Cards -->
    @if(isset($alerts) && $alerts->count() > 0)
    <div class="row mb-4">
        @foreach($alerts as $alert)
        <div class="col-md-4 mb-3">
            <div class="alert alert-{{ $alert->type }} dashboard-card" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-{{ $alert->icon }} fa-2x me-3"></i>
                    <div>
                        <h6 class="alert-heading font-futura mb-1">{{ $alert->title }}</h6>
                        <p class="mb-0 font-gilroy">{{ $alert->message }}</p>
                        <small class="text-muted">{{ $alert->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Key Metrics Row -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <h2 class="font-futura" style="color: #000000;">{{ $metrics['total_users'] ?? 0 }}</h2>
                    <p class="font-gilroy" style="color: #666666;">Total Users</p>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-success" style="width: {{ ($metrics['active_users_percentage'] ?? 0) }}%"></div>
                    </div>
                    <small class="text-muted">{{ $metrics['active_users_percentage'] ?? 0 }}% Active</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <h2 class="font-futura" style="color: #000000;">{{ $metrics['total_events'] ?? 0 }}</h2>
                    <p class="font-gilroy" style="color: #666666;">Total Events</p>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-primary" style="width: {{ ($metrics['published_events_percentage'] ?? 0) }}%"></div>
                    </div>
                    <small class="text-muted">{{ $metrics['published_events_percentage'] ?? 0 }}% Published</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <h2 class="font-futura" style="color: #000000;">{{ $metrics['total_registrations'] ?? 0 }}</h2>
                    <p class="font-gilroy" style="color: #666666;">Total Registrations</p>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-warning" style="width: {{ ($metrics['attendance_rate'] ?? 0) }}%"></div>
                    </div>
                    <small class="text-muted">{{ $metrics['attendance_rate'] ?? 0 }}% Attendance</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <h2 class="font-futura" style="color: #000000;">{{ $metrics['system_health'] ?? 100 }}%</h2>
                    <p class="font-gilroy" style="color: #666666;">System Health</p>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-info" style="width: {{ $metrics['system_health'] ?? 100 }}%"></div>
                    </div>
                    <small class="text-muted">All Systems Operational</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- User Registration Trends -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-user-plus" style="color: #333333;"></i> User Registration Trends
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="userRegistrationChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Event Popularity -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-star" style="color: #333333;"></i> Event Popularity
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="eventPopularityChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- System Performance Row -->
    <div class="row mb-4">
        <!-- Server Performance -->
        <div class="col-lg-8 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-server" style="color: #333333;"></i> Server Performance
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <div class="metric-item">
                                <h4 class="font-futura" style="color: #000000;">{{ $performance['cpu_usage'] ?? 0 }}%</h4>
                                <p class="font-gilroy" style="color: #666666;">CPU Usage</p>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-danger" style="width: {{ $performance['cpu_usage'] ?? 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="metric-item">
                                <h4 class="font-futura" style="color: #000000;">{{ $performance['memory_usage'] ?? 0 }}%</h4>
                                <p class="font-gilroy" style="color: #666666;">Memory Usage</p>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: {{ $performance['memory_usage'] ?? 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="metric-item">
                                <h4 class="font-futura" style="color: #000000;">{{ $performance['disk_usage'] ?? 0 }}%</h4>
                                <p class="font-gilroy" style="color: #666666;">Disk Usage</p>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-info" style="width: {{ $performance['disk_usage'] ?? 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="metric-item">
                                <h4 class="font-futura" style="color: #000000;">{{ $performance['response_time'] ?? 0 }}ms</h4>
                                <p class="font-gilroy" style="color: #666666;">Avg Response</p>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: {{ min(100, ($performance['response_time'] ?? 0) / 10) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-4 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-clock" style="color: #333333;"></i> Recent Activity
                    </h5>
                </div>
                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                    @if(isset($recentActivity) && $recentActivity->count() > 0)
                        @foreach($recentActivity as $activity)
                        <div class="activity-item d-flex align-items-center mb-3">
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

    <!-- Revenue Analytics -->
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-dollar-sign" style="color: #333333;"></i> Revenue Analytics
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart configurations
const chartOptions = {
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
};

// User Registration Chart
const userCtx = document.getElementById('userRegistrationChart').getContext('2d');
new Chart(userCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartData['user_registration']['labels'] ?? []) !!},
        datasets: [{
            label: 'New Users',
            data: {!! json_encode($chartData['user_registration']['data'] ?? []) !!},
            borderColor: '#333333',
            backgroundColor: 'rgba(51, 51, 51, 0.1)',
            tension: 0.4
        }]
    },
    options: chartOptions
});

// Event Popularity Chart
const eventCtx = document.getElementById('eventPopularityChart').getContext('2d');
new Chart(eventCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($chartData['event_popularity']['labels'] ?? []) !!},
        datasets: [{
            data: {!! json_encode($chartData['event_popularity']['data'] ?? []) !!},
            backgroundColor: ['#333333', '#666666', '#999999', '#CCCCCC', '#F8F0EB']
        }]
    },
    options: chartOptions
});

// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartData['revenue']['labels'] ?? []) !!},
        datasets: [{
            label: 'Revenue',
            data: {!! json_encode($chartData['revenue']['data'] ?? []) !!},
            backgroundColor: '#333333',
            borderColor: '#000000',
            borderWidth: 1
        }]
    },
    options: chartOptions
});

function refreshCharts() {
    location.reload();
}

function exportReport() {
    window.open('{{ route("admin.analytics.export") }}', '_blank');
}
</script>
@endsection
