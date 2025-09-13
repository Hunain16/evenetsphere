@extends('layouts.app')

@section('title', 'Attendance Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-white">
            <i class="fas fa-clipboard-check text-gold"></i> Attendance Management
        </h1>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-dark border-gold shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Total Events</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_events'] ?? 0 }}</div>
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
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['events_with_attendance'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gold"></i>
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
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_attendance'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gold"></i>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Present Count</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['present_count'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gold"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Events Table -->
    <div class="card bg-dark border-gold shadow">
        <div class="card-header bg-dark border-gold">
            <h6 class="m-0 font-weight-bold text-gold">Events & Attendance</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date</th>
                            <th>Organizer</th>
                            <th>Registered</th>
                            <th>Attended</th>
                            <th>Attendance Rate</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                        @php
                            $registeredCount = $event->registrations ? $event->registrations->count() : 0;
                            $attendedCount = $event->attendance ? $event->attendance->where('attended', true)->count() : 0;
                            $attendanceRate = $registeredCount > 0 ? round(($attendedCount / $registeredCount) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td>
                                <div class="text-white">{{ $event->title }}</div>
                                <small class="text-muted">{{ $event->venue ?? 'No venue' }}</small>
                            </td>
                            <td>{{ $event->event_date ? $event->event_date->format('M d, Y') : 'No date' }}</td>
                            <td>{{ $event->organizer->name ?? 'Unknown' }}</td>
                            <td>
                                <span class="badge bg-info">{{ $registeredCount }}</span>
                            </td>
                            <td>
                                <span class="badge bg-success">{{ $attendedCount }}</span>
                            </td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar 
                                        @if($attendanceRate >= 80) bg-success
                                        @elseif($attendanceRate >= 60) bg-warning
                                        @else bg-danger
                                        @endif" 
                                        role="progressbar" 
                                        style="width: {{ $attendanceRate }}%">
                                        {{ $attendanceRate }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.attendance.show', $event) }}" class="btn btn-sm btn-outline-gold">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="{{ route('events.attendance.export', $event) }}" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-download"></i> Export
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No events found</td>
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
