@extends('layouts.app')

@section('title', 'Attendance Management')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-clipboard-check" style="color: #333333;"></i> Attendance Management
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Manage attendance for your events</p>
        </div>
    </div>

    <!-- Statistics Cards -->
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Events with Attendance</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['events_with_attendance'] }}</div>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Total Registrations</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_registrations'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-info"></i>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Total Attendance</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_attendance'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-check fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Search Events</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Search by title or description">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Event Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Statuses</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-gold me-2">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('attendance.index') }}" class="btn btn-outline-light">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Events Table -->
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-list"></i> Your Events</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Registrations</th>
                            <th>Attendance</th>
                            <th>Attendance Rate</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                            <tr>
                                <td>
                                    <div>
                                        <strong>{{ $event->title }}</strong><br>
                                        <small class="text-muted">{{ Str::limit($event->description, 50) }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if($event->event_date)
                                        {{ $event->event_date->format('M d, Y') }}<br>
                                        <small class="text-muted">{{ $event->event_date->format('h:i A') }}</small>
                                    @else
                                        <span class="text-muted">No date set</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $event->status === 'published' ? 'success' : ($event->status === 'completed' ? 'primary' : ($event->status === 'cancelled' ? 'danger' : 'secondary')) }}">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $event->registrations_count }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $event->attendance_count }}</span>
                                </td>
                                <td>
                                    @php
                                        $rate = $event->registrations_count > 0 ? round(($event->attendance_count / $event->registrations_count) * 100, 1) : 0;
                                    @endphp
                                    <span class="badge bg-{{ $rate >= 80 ? 'success' : ($rate >= 60 ? 'warning' : 'danger') }}">
                                        {{ $rate }}%
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('events.attendance', $event) }}" class="btn btn-sm btn-outline-gold">
                                            <i class="fas fa-eye"></i> Manage
                                        </a>
                                        <a href="{{ route('events.attendance.scanner', $event) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-qrcode"></i> Scanner
                                        </a>
                                        <a href="{{ route('events.attendance.export', $event) }}" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-download"></i> Export
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-calendar fa-2x mb-2"></i>
                                <p>No events found</p>
                                <a href="{{ route('events.create') }}" class="btn btn-gold">
                                    <i class="fas fa-plus"></i> Create Your First Event
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($events->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $events->links() }}
            </div>
            @endif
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

.btn-outline-gold {
    border-color: #f4c430;
    color: #f4c430;
}

.btn-outline-gold:hover {
    background-color: #f4c430;
    border-color: #f4c430;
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

.table-striped > tbody > tr:nth-of-type(odd) > td {
    background-color: rgba(255, 255, 255, 0.05);
}

.table th, .table td {
    border-color: #4a5568;
    color: #f7fafc;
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
</style>
@endpush
