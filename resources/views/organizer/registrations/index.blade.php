@extends('layouts.app')

@section('title', 'Registrations - Organizer Dashboard')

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

    .registration-card {
        background: #FFFFFF;
        border: 1px solid #e3e6f0;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .registration-card:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-pending {
        background: #FFF3CD;
        color: #856404;
    }

    .status-approved {
        background: #D4EDDA;
        color: #155724;
    }

    .status-rejected {
        background: #F8D7DA;
        color: #721C24;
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

    .btn-success {
        border-radius: 8px;
    }

    .btn-danger {
        border-radius: 8px;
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
                <i class="fas fa-user-check me-2"></i>Registrations
            </h1>
            <p class="text-muted mb-0">Approve or reject participant registrations</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['total'] }}</div>
                <div class="stat-label">Total Registrations</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['pending'] }}</div>
                <div class="stat-label">Pending</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['approved'] }}</div>
                <div class="stat-label">Approved</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['rejected'] }}</div>
                <div class="stat-label">Rejected</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="dashboard-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filters
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('organizer.registrations') }}">
                <div class="row">
                    <div class="col-md-3">
                        <select name="event_id" class="form-control">
                            <option value="">All Events</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="payment_status" class="form-control">
                            <option value="">All Payment Status</option>
                            <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Payment Pending</option>
                            <option value="completed" {{ request('payment_status') === 'completed' ? 'selected' : '' }}>Payment Completed</option>
                            <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Payment Failed</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-search me-2"></i>Filter
                        </button>
                        <a href="{{ route('organizer.registrations') }}" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Registrations List -->
    <div class="dashboard-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Registration Requests
            </h5>
        </div>
        <div class="card-body">
            @if($registrations->count() > 0)
                @foreach($registrations as $registration)
                <div class="registration-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="flex-grow-1">
                            <h5 class="mb-1">{{ $registration->user->name }}</h5>
                            <p class="text-muted mb-1">{{ $registration->user->email }}</p>
                            <p class="text-muted mb-2">Event: <strong>{{ $registration->event->title }}</strong></p>
                        </div>
                        <div class="text-end">
                            <span class="status-badge status-{{ $registration->status }}">
                                {{ ucfirst($registration->status) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="row text-muted small mb-3">
                        <div class="col-md-3">
                            <i class="fas fa-calendar me-1"></i>
                            Registered: {{ $registration->created_at->format('M d, Y') }}
                        </div>
                        <div class="col-md-3">
                            <i class="fas fa-phone me-1"></i>
                            {{ $registration->user->mobile ?? 'No phone' }}
                        </div>
                        <div class="col-md-3">
                            <i class="fas fa-building me-1"></i>
                            {{ $registration->user->department ?? 'No department' }}
                        </div>
                        <div class="col-md-3">
                            <i class="fas fa-money-bill me-1"></i>
                            Payment: {{ ucfirst($registration->payment_status ?? 'pending') }}
                        </div>
                    </div>

                    @if($registration->notes)
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-sticky-note me-1"></i>
                                <strong>Notes:</strong> {{ $registration->notes }}
                            </small>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-info">{{ $registration->user->enrollment_no ?? 'No ID' }}</span>
                            @if($registration->event->registration_fee > 0)
                                <span class="badge bg-success">${{ $registration->event->registration_fee }}</span>
                            @else
                                <span class="badge bg-secondary">Free</span>
                            @endif
                        </div>
                        <div>
                            @if($registration->status === 'pending')
                                <button type="button" class="btn btn-sm btn-success" onclick="approveRegistration({{ $registration->id }})">
                                    <i class="fas fa-check me-1"></i>Approve
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" onclick="rejectRegistration({{ $registration->id }})">
                                    <i class="fas fa-times me-1"></i>Reject
                                </button>
                            @else
                                <span class="text-muted">Action taken: {{ $registration->updated_at->diffForHumans() }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $registrations->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-user-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No registrations found</h5>
                    <p class="text-muted">No registration requests match your current filters.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function approveRegistration(registrationId) {
    if (confirm('Are you sure you want to approve this registration?')) {
        fetch(`/organizer/registrations/${registrationId}/approve`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error approving registration: ' + data.message);
            }
        });
    }
}

function rejectRegistration(registrationId) {
    if (confirm('Are you sure you want to reject this registration?')) {
        fetch(`/organizer/registrations/${registrationId}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error rejecting registration: ' + data.message);
            }
        });
    }
}
</script>
@endsection
