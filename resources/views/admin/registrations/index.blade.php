@extends('layouts.app')

@section('title', 'Registrations Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-white">
            <i class="fas fa-user-check text-gold"></i> Registrations Management
        </h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.registrations.export', 'csv') }}" class="btn btn-outline-gold">
                <i class="fas fa-download"></i> Export CSV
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Total Registrations</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total'] ?? 0 }}</div>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Confirmed</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['confirmed'] ?? 0 }}</div>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Pending</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['pending'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gold"></i>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Cancelled</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['cancelled'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gold"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Registrations Table -->
    <div class="card bg-dark border-gold shadow">
        <div class="card-header bg-dark border-gold">
            <h6 class="m-0 font-weight-bold text-gold">All Registrations</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Event</th>
                            <th>Registration Date</th>
                            <th>Status</th>
                            <th>Payment Status</th>
                            <th>Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $registration)
                        <tr>
                            <td>{{ $registration->id }}</td>
                            <td>
                                <div class="text-white">{{ $registration->user->name }}</div>
                                <small class="text-muted">{{ $registration->user->email }}</small>
                            </td>
                            <td>
                                <div class="text-white">{{ $registration->event->title }}</div>
                                <small class="text-muted">{{ $registration->event->event_date ? $registration->event->event_date->format('M d, Y') : 'No date' }}</small>
                            </td>
                            <td>{{ $registration->created_at ? $registration->created_at->format('M d, Y H:i') : 'Unknown' }}</td>
                            <td>
                                <span class="badge 
                                    @if($registration->status === 'registered') bg-success
                                    @elseif($registration->status === 'pending') bg-warning
                                    @elseif($registration->status === 'cancelled') bg-danger
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst($registration->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($registration->payment_status === 'paid') bg-success
                                    @elseif($registration->payment_status === 'pending') bg-warning
                                    @elseif($registration->payment_status === 'failed') bg-danger
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst($registration->payment_status) }}
                                </span>
                            </td>
                            <td>${{ number_format($registration->amount_paid ?? 0, 2) }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.registrations.show', $registration) }}" class="btn btn-sm btn-outline-gold">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($registration->status === 'pending')
                                    <form method="POST" action="{{ route('registrations.confirm', $registration) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No registrations found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($registrations->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $registrations->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
