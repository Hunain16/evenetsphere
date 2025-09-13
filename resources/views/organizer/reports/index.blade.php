@extends('layouts.app')

@section('title', 'Reports - Organizer Dashboard')

@push('styles')
<style>
    .dashboard-card {
        background: #FFFFFF;
        border: 1px solid #e3e6f0;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 1.5rem;
    }

    .dashboard-card .card-header {
        background: #F8F0EB;
        border-bottom: 1px solid #e3e6f0;
        border-radius: 12px 12px 0 0;
        padding: 1rem 1.5rem;
    }

    .stat-card {
        background: linear-gradient(135deg, #FFFFFF 0%, #F8F0EB 100%);
        border: 1px solid #e3e6f0;
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: #333333;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #666666;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .event-performance-card {
        background: #FFFFFF;
        border: 1px solid #e3e6f0;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .event-performance-card:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .performance-bar {
        height: 8px;
        background: #E9ECEF;
        border-radius: 4px;
        overflow: hidden;
    }

    .performance-fill {
        height: 100%;
        background: linear-gradient(90deg, #28A745 0%, #20C997 100%);
        transition: width 0.3s ease;
    }

    .btn-primary {
        background: #333333;
        border-color: #333333;
        border-radius: 8px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
    }

    .btn-primary:hover {
        background: #555555;
        border-color: #555555;
    }

    .btn-outline-primary {
        color: #333333;
        border-color: #333333;
        border-radius: 8px;
    }

    .btn-outline-primary:hover {
        background: #333333;
        border-color: #333333;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #D3D3D3;
    }

    .form-control:focus {
        border-color: #333333;
        box-shadow: 0 0 0 0.2rem rgba(51, 51, 51, 0.1);
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-chart-bar me-2"></i>Reports & Analytics
            </h1>
            <p class="text-muted mb-0">Track your event performance and participant engagement</p>
        </div>
        <div>
            <button type="button" class="btn btn-outline-primary me-2" onclick="exportReport('pdf')">
                <i class="fas fa-file-pdf me-2"></i>Export PDF
            </button>
            <button type="button" class="btn btn-primary" onclick="exportReport('excel')">
                <i class="fas fa-file-excel me-2"></i>Export Excel
            </button>
        </div>
    </div>

    <!-- Key Performance Indicators -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['total_events'] }}</div>
                <div class="stat-label">Total Events</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['published_events'] }}</div>
                <div class="stat-label">Published Events</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['total_registrations'] }}</div>
                <div class="stat-label">Total Registrations</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ number_format($stats['avg_attendance_rate'], 1) }}%</div>
                <div class="stat-label">Avg Attendance Rate</div>
            </div>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="dashboard-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-calendar-alt me-2"></i>Date Range
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('organizer.reports') }}">
                <div class="row">
                    <div class="col-md-3">
                        <select name="date_range" class="form-control">
                            <option value="7" {{ $dateRange == 7 ? 'selected' : '' }}>Last 7 days</option>
                            <option value="30" {{ $dateRange == 30 ? 'selected' : '' }}>Last 30 days</option>
                            <option value="90" {{ $dateRange == 90 ? 'selected' : '' }}>Last 3 months</option>
                            <option value="365" {{ $dateRange == 365 ? 'selected' : '' }}>Last year</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-sync-alt me-2"></i>Update Report
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Event Performance -->
    <div class="dashboard-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-trophy me-2"></i>Event Performance
            </h5>
        </div>
        <div class="card-body">
            @if($recentEvents->count() > 0)
                @foreach($recentEvents as $event)
                @php
                    $registrationCount = $event->registrations->count();
                    $attendanceCount = $event->attendance->where('attended', true)->count();
                    $attendanceRate = $registrationCount > 0 ? ($attendanceCount / $registrationCount) * 100 : 0;
                @endphp
                <div class="event-performance-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $event->title }}</h6>
                            <p class="text-muted mb-2">{{ $event->event_date ? $event->event_date->format('M d, Y') : 'Date TBD' }}</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-{{ $event->status === 'published' ? 'success' : ($event->status === 'draft' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($event->status) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 mb-0 text-primary">{{ $registrationCount }}</div>
                                <small class="text-muted">Registrations</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 mb-0 text-success">{{ $attendanceCount }}</div>
                                <small class="text-muted">Attended</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 mb-0 text-info">{{ number_format($attendanceRate, 1) }}%</div>
                                <small class="text-muted">Attendance Rate</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="h4 mb-0 text-warning">{{ $event->feedback->count() }}</div>
                                <small class="text-muted">Feedback</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">Attendance Progress</small>
                            <small class="text-muted">{{ number_format($attendanceRate, 1) }}%</small>
                        </div>
                        <div class="performance-bar">
                            <div class="performance-fill" style="width: {{ $attendanceRate }}%"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if($event->category)
                                <span class="badge bg-info">{{ ucfirst($event->category) }}</span>
                            @endif
                            @if($event->registration_fee > 0)
                                <span class="badge bg-success">${{ $event->registration_fee }}</span>
                            @else
                                <span class="badge bg-secondary">Free</span>
                            @endif
                        </div>
                        <div>
                            <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye me-1"></i>View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="text-center py-5">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No event data available</h5>
                    <p class="text-muted">Create and publish events to see performance analytics.</p>
                    <a href="{{ route('events.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Event
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Insights -->
    <div class="dashboard-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-lightbulb me-2"></i>Quick Insights
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-users me-2 text-primary"></i>Engagement Tips</h6>
                    <ul class="text-muted">
                        <li>Events with images get 40% more registrations</li>
                        <li>Early bird pricing increases registration by 25%</li>
                        <li>Follow-up emails improve attendance rates</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-chart-line me-2 text-success"></i>Performance Metrics</h6>
                    <ul class="text-muted">
                        <li>Average attendance rate: {{ number_format($stats['avg_attendance_rate'], 1) }}%</li>
                        <li>Total events organized: {{ $stats['total_events'] }}</li>
                        <li>Total participants reached: {{ $stats['total_registrations'] }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportReport(format) {
    const dateRange = document.querySelector('select[name="date_range"]').value;
    const url = format === 'pdf' 
        ? `/organizer/reports/export/pdf?date_range=${dateRange}`
        : `/organizer/reports/export/excel?date_range=${dateRange}`;
    
    window.open(url, '_blank');
}
</script>
@endsection
