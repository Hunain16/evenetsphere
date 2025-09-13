@extends('layouts.app')

@section('title', 'Admin Reports - Go Good Co')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-white">
                <i class="fas fa-chart-bar text-gold"></i> Admin Reports & Analytics
            </h1>
            <p class="mb-0 text-muted">Comprehensive analytics and reporting dashboard</p>
        </div>
        <div>
            <a href="{{ route('admin.reports.organizers') }}" class="btn btn-outline-gold me-2">
                <i class="fas fa-users me-1"></i>Organizer Reports
            </a>
            <a href="{{ route('admin.reports.events') }}" class="btn btn-gold">
                <i class="fas fa-calendar me-1"></i>Event Reports
            </a>
        </div>
    </div>

    <!-- Key Performance Indicators -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-dark border-gold shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Total Events</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_events'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gold"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-dark border-gold shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Total Registrations</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_registrations'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-dark border-gold shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Active Organizers</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_organizers'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-dark border-gold shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Total Participants</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_participants'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row mb-4">
        <!-- Monthly Trends -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Monthly Trends (Last 12 Months)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="monthlyTrendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Events -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Events by Registration</h6>
                </div>
                <div class="card-body">
                    @foreach($topEvents as $event)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-primary">
                                <i class="fas fa-star text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="font-weight-bold">{{ Str::limit($event->title, 30) }}</div>
                            <div class="small text-muted">{{ $event->organizer->name ?? 'Unknown' }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-weight-bold text-primary">{{ $event->registrations_count }}</div>
                            <div class="small text-gray-500">registrations</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Analytics -->
    <div class="row">
        <!-- Event Status Distribution -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Event Status Distribution</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Trends -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Activity</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Metric</th>
                                    <th>This Month</th>
                                    <th>Last Month</th>
                                    <th>Change</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Events Created</td>
                                    <td>{{ $monthlyData->last()['events'] ?? 0 }}</td>
                                    <td>{{ $monthlyData->slice(-2, 1)->first()['events'] ?? 0 }}</td>
                                    <td>
                                        @php
                                            $current = $monthlyData->last()['events'] ?? 0;
                                            $previous = $monthlyData->slice(-2, 1)->first()['events'] ?? 0;
                                            $change = $previous > 0 ? (($current - $previous) / $previous) * 100 : 0;
                                        @endphp
                                        <span class="badge bg-{{ $change >= 0 ? 'success' : 'danger' }}">
                                            {{ $change >= 0 ? '+' : '' }}{{ number_format($change, 1) }}%
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Registrations</td>
                                    <td>{{ $monthlyData->last()['registrations'] ?? 0 }}</td>
                                    <td>{{ $monthlyData->slice(-2, 1)->first()['registrations'] ?? 0 }}</td>
                                    <td>
                                        @php
                                            $current = $monthlyData->last()['registrations'] ?? 0;
                                            $previous = $monthlyData->slice(-2, 1)->first()['registrations'] ?? 0;
                                            $change = $previous > 0 ? (($current - $previous) / $previous) * 100 : 0;
                                        @endphp
                                        <span class="badge bg-{{ $change >= 0 ? 'success' : 'danger' }}">
                                            {{ $change >= 0 ? '+' : '' }}{{ number_format($change, 1) }}%
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Options -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Export Reports</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.reports.export', 'pdf') }}" class="btn btn-danger btn-block">
                                <i class="fas fa-file-pdf me-2"></i>Export as PDF
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.reports.export', 'excel') }}" class="btn btn-success btn-block">
                                <i class="fas fa-file-excel me-2"></i>Export as Excel
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.reports.export', 'csv') }}" class="btn btn-info btn-block">
                                <i class="fas fa-file-csv me-2"></i>Export as CSV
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
// Monthly Trends Chart
const monthlyCtx = document.getElementById('monthlyTrendsChart').getContext('2d');
const monthlyChart = new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: @json($monthlyData->pluck('month')),
        datasets: [{
            label: 'Events',
            data: @json($monthlyData->pluck('events')),
            borderColor: 'rgb(78, 115, 223)',
            backgroundColor: 'rgba(78, 115, 223, 0.1)',
            tension: 0.3
        }, {
            label: 'Registrations',
            data: @json($monthlyData->pluck('registrations')),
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

// Status Distribution Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
const statusChart = new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Published', 'Draft', 'Cancelled', 'Completed'],
        datasets: [{
            data: [
                {{ \App\Models\Event::where('status', 'published')->count() }},
                {{ \App\Models\Event::where('status', 'draft')->count() }},
                {{ \App\Models\Event::where('status', 'cancelled')->count() }},
                {{ \App\Models\Event::where('status', 'completed')->count() }}
            ],
            backgroundColor: [
                '#1cc88a',
                '#f6c23e',
                '#e74a3b',
                '#36b9cc'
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
