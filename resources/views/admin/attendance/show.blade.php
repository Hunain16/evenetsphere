@extends('layouts.app')

@section('title', 'Event Attendance - ' . $event->title)

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-white">
                <i class="fas fa-user-check text-gold"></i> Event Attendance
            </h1>
            <p class="text-muted mb-0">{{ $event->title }} - {{ $event->event_date ? $event->event_date->format('M d, Y') : 'No date' }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline-light">
                <i class="fas fa-arrow-left"></i> Back to Attendance
            </a>
            <a href="{{ route('events.attendance.scanner', $event) }}" class="btn btn-gold">
                <i class="fas fa-qrcode"></i> QR Scanner
            </a>
            <a href="{{ route('events.attendance.export', $event) }}" class="btn btn-outline-gold">
                <i class="fas fa-download"></i> Export
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-dark border-gold shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Total Registered</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $attendanceStats['total_registered'] }}</div>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Present</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $attendanceStats['present'] }}</div>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Absent</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $attendanceStats['absent'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-times fa-2x text-danger"></i>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Attendance Rate</div>
                            <div class="h5 mb-0 font-weight-bold text-white">
                                {{ $attendanceStats['total_registered'] > 0 ? round(($attendanceStats['present'] / $attendanceStats['total_registered']) * 100, 1) : 0 }}%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-pie fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="card bg-dark border-gold shadow">
        <div class="card-header bg-dark border-gold">
            <h6 class="m-0 font-weight-bold text-gold">Participant Attendance</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>Participant</th>
                            <th>Email</th>
                            <th>Registration Date</th>
                            <th>Check-in Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $registration)
                        <tr>
                            <td>
                                <div class="text-white">{{ $registration->user->name }}</div>
                                <small class="text-muted">ID: {{ $registration->user->id }}</small>
                            </td>
                            <td>{{ $registration->user->email }}</td>
                            <td>{{ $registration->created_at ? $registration->created_at->format('M d, Y H:i') : 'Unknown' }}</td>
                            <td>
                                @if($registration->attendance && $registration->attendance->check_in_time)
                                    {{ $registration->attendance->check_in_time->format('M d, Y H:i') }}
                                @else
                                    <span class="text-muted">Not checked in</span>
                                @endif
                            </td>
                            <td>
                                @if($registration->attendance)
                                    <span class="badge {{ $registration->attendance->attended ? 'bg-success' : 'bg-danger' }}">
                                        {{ $registration->attendance->attended ? 'Present' : 'Absent' }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">Not Marked</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    @if(!$registration->attendance || !$registration->attendance->attended)
                                    <form method="POST" action="{{ route('events.attendance.mark', $event) }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="registration_id" value="{{ $registration->id }}">
                                        <input type="hidden" name="status" value="present">
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Present
                                        </button>
                                    </form>
                                    @endif

                                    @if(!$registration->attendance || $registration->attendance->attended)
                                    <form method="POST" action="{{ route('events.attendance.mark', $event) }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="registration_id" value="{{ $registration->id }}">
                                        <input type="hidden" name="status" value="absent">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-times"></i> Absent
                                        </button>
                                    </form>
                                    @endif

                                    @if($registration->attendance && $registration->attendance->attended)
                                    <form method="POST" action="{{ route('events.attendance.checkout', [$event, $registration->attendance]) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-sign-out-alt"></i> Check-out
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No registrations found for this event</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
