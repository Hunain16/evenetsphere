@extends('layouts.app')

@section('title', 'Attendance - ' . $event->title)

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="text-white"><i class="fas fa-user-check text-gold"></i> Attendance Management</h2>
                        <p class="text-muted mb-0">{{ $event->title }} - {{ $event->formatted_date }}</p>
                    </div>
                    <div>
                        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-light me-2">
                            <i class="fas fa-arrow-left"></i> Back to Event
                        </a>
                        <a href="{{ route('events.attendance.scanner', $event) }}" class="btn btn-gold me-2">
                            <i class="fas fa-qrcode"></i> QR Scanner
                        </a>
                        <a href="{{ route('events.attendance.export', $event) }}" class="btn btn-outline-gold">
                            <i class="fas fa-download"></i> Export
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-users fa-2x text-primary mb-2"></i>
                        <h4>{{ $attendanceStats['total_registered'] }}</h4>
                        <p class="text-muted mb-0">Total Registered</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                        <h4>{{ $attendanceStats['present'] }}</h4>
                        <p class="text-muted mb-0">Present</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-user-clock fa-2x text-warning mb-2"></i>
                        <h4>{{ $attendanceStats['late'] }}</h4>
                        <p class="text-muted mb-0">Late</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-user-times fa-2x text-danger mb-2"></i>
                        <h4>{{ $attendanceStats['absent'] }}</h4>
                        <p class="text-muted mb-0">Absent</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance List -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-list"></i> Participant List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Enrollment No</th>
                                <th>Registration Date</th>
                                <th>Status</th>
                                <th>Check-in Time</th>
                                <th>Check-out Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($registrations as $registration)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-circle fa-lg text-muted me-2"></i>
                                            <div>
                                                <strong>{{ $registration->user->name }}</strong><br>
                                                <small class="text-muted">{{ $registration->user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $registration->user->department }}</td>
                                    <td>{{ $registration->user->enrollment_no }}</td>
                                    <td>{{ $registration->created_at ? $registration->created_at->format('M d, Y') : 'Unknown' }}</td>
                                    <td>
                                        @if($registration->attendance)
                                            <span class="badge {{ $registration->attendance->status_badge }}">
                                                {{ ucfirst($registration->attendance->status) }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">Absent</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($registration->attendance && $registration->attendance->check_in_time)
                                            {{ $registration->attendance->check_in_time ? $registration->attendance->check_in_time->format('h:i A') : '-' }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($registration->attendance && $registration->attendance->check_out_time)
                                            {{ $registration->attendance->check_out_time ? $registration->attendance->check_out_time->format('h:i A') : '-' }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <!-- Manual Attendance Marking -->
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#attendanceModal"
                                                    data-registration-id="{{ $registration->id }}"
                                                    data-user-name="{{ $registration->user->name }}"
                                                    data-current-status="{{ $registration->attendance ? $registration->attendance->status : 'absent' }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            <!-- Check-out Button -->
                                            @if($registration->attendance && $registration->attendance->isPresent() && !$registration->attendance->hasCheckedOut())
                                                <form method="POST" action="{{ route('events.attendance.checkout', [$event, $registration->attendance]) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-info" 
                                                            onclick="return confirm('Mark check-out for {{ $registration->user->name }}?')">
                                                        <i class="fas fa-sign-out-alt"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-users fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">No confirmed registrations found for this event.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Modal -->
    <div class="modal fade" id="attendanceModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Mark Attendance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('events.attendance.mark', $event) }}">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="registration_id" id="modal-registration-id">
                        
                        <div class="mb-3">
                            <label class="form-label">Participant</label>
                            <p class="form-control-plaintext" id="modal-user-name"></p>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Attendance Status</label>
                            <select class="form-control" name="status" id="modal-status" required>
                                <option value="present">Present</option>
                                <option value="late">Late</option>
                                <option value="absent">Absent</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Attendance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<style>
.border-gold {
    border: 1px solid var(--admin-gold) !important;
}

.btn-gold {
    background: linear-gradient(45deg, var(--admin-gold), var(--admin-dark-gold));
    border: none;
    color: var(--admin-black);
    font-weight: 600;
}

.btn-gold:hover {
    background: linear-gradient(45deg, var(--admin-dark-gold), var(--admin-gold));
    color: var(--admin-black);
}

.btn-outline-gold {
    border: 1px solid var(--admin-gold);
    color: var(--admin-gold);
    background: transparent;
}

.btn-outline-gold:hover {
    background: var(--admin-gold);
    color: var(--admin-black);
}

.card {
    background: var(--admin-soft-black) !important;
    border: 1px solid var(--admin-gold);
}

.table-dark {
    background: var(--admin-black) !important;
}

.text-gold {
    color: var(--admin-gold) !important;
}
</style>

<script>
// Handle attendance modal
document.addEventListener('DOMContentLoaded', function() {
    const attendanceModal = document.getElementById('attendanceModal');
    if (attendanceModal) {
        attendanceModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const registrationId = button.getAttribute('data-registration-id');
            const userName = button.getAttribute('data-user-name');
            const currentStatus = button.getAttribute('data-current-status');

            document.getElementById('modal-registration-id').value = registrationId;
            document.getElementById('modal-user-name').textContent = userName;
            document.getElementById('modal-status').value = currentStatus;
        });
    }
});
</script>
@endsection
