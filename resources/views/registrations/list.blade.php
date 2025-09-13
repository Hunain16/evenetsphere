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
            <a href="{{ route('registrations.export', 'csv') }}" class="btn btn-outline-gold">
                <i class="fas fa-download"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card bg-dark border-gold shadow mb-4">
        <div class="card-header bg-dark border-gold">
            <h6 class="m-0 font-weight-bold text-gold">Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('registrations.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label text-white">Event</label>
                        <select class="form-control" name="event_id">
                            <option value="">All Events</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-white">Status</label>
                        <select class="form-control" name="status">
                            <option value="">All Status</option>
                            <option value="registered" {{ request('status') == 'registered' ? 'selected' : '' }}>Registered</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-white">Payment Status</label>
                        <select class="form-control" name="payment_status">
                            <option value="">All Payment Status</option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-white">Search</label>
                        <input type="text" class="form-control" name="search" 
                               placeholder="Search by name or email..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-white">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gold">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="{{ route('registrations.index') }}" class="btn btn-outline-light">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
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
                                    <a href="{{ route('registrations.show', $registration) }}" class="btn btn-sm btn-outline-gold">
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
                                    <form method="POST" action="{{ route('registrations.admin-cancel', $registration) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Are you sure you want to cancel this registration?')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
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
                {{ $registrations->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
