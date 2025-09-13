@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                    <i class="fas fa-user" style="color: #333333;"></i> User Details
                </h1>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit User
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Users
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- User Information -->
    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar-lg mx-auto mb-3">
                            <div class="avatar-initial bg-primary rounded-circle" style="width: 80px; height: 80px; line-height: 80px; font-size: 2rem;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        </div>
                        <h5 class="mb-1">{{ $user->name }}</h5>
                        <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : ($user->role === 'organizer' ? 'bg-warning' : 'bg-info') }} mb-2">
                            {{ ucfirst($user->role) }}
                        </span>
                        <div>
                            <span class="badge {{ ($user->is_active ?? true) ? 'bg-success' : 'bg-secondary' }}">
                                {{ ($user->is_active ?? true) ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>

                    <table class="table table-sm">
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Mobile:</strong></td>
                            <td>{{ $user->mobile ?? 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Department:</strong></td>
                            <td>{{ $user->department ?? 'Not specified' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Enrollment No:</strong></td>
                            <td>{{ $user->enrollment_no ?? 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Joined:</strong></td>
                            <td>{{ $user->created_at ? $user->created_at->format('M d, Y') : 'Unknown' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Last Login:</strong></td>
                            <td>{{ $user->last_login_at ? $user->last_login_at->format('M d, Y g:i A') : 'Never' }}</td>
                        </tr>
                    </table>

                    <div class="mt-3">
                        @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ ($user->is_active ?? true) ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                <i class="fas {{ ($user->is_active ?? true) ? 'fa-ban' : 'fa-check' }}"></i>
                                {{ ($user->is_active ?? true) ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Registrations</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $user->registrations->count() }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Events Organized</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $user->organizedEvents->count() }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-plus fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Certificates</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $user->certificates->count() }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-certificate fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Feedback Given</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $user->feedback->count() }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-comments fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Registrations -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Registrations</h6>
                </div>
                <div class="card-body">
                    @if($user->registrations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Registered</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->registrations->take(5) as $registration)
                                    <tr>
                                        <td>
                                            <a href="{{ route('events.show', $registration->event) }}" class="text-decoration-none">
                                                {{ $registration->event->title }}
                                            </a>
                                        </td>
                                        <td>{{ $registration->event->event_date ? $registration->event->event_date->format('M d, Y') : 'TBD' }}</td>
                                        <td>
                                            <span class="badge {{ $registration->status === 'registered' ? 'bg-success' : 'bg-warning' }}">
                                                {{ ucfirst($registration->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $registration->created_at ? $registration->created_at->format('M d, Y') : 'Unknown' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($user->registrations->count() > 5)
                        <div class="text-center">
                            <a href="{{ route('users.registrations', $user) }}" class="btn btn-sm btn-outline-primary">
                                View All Registrations
                            </a>
                        </div>
                        @endif
                    @else
                        <p class="text-muted text-center">No registrations found.</p>
                    @endif
                </div>
            </div>

            <!-- Recent Organized Events (if organizer/admin) -->
            @if($user->role === 'organizer' || $user->role === 'admin')
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Organized Events</h6>
                </div>
                <div class="card-body">
                    @if($user->organizedEvents->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Date</th>
                                        <th>Registrations</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->organizedEvents->take(5) as $event)
                                    <tr>
                                        <td>
                                            <a href="{{ route('events.show', $event) }}" class="text-decoration-none">
                                                {{ $event->title }}
                                            </a>
                                        </td>
                                        <td>{{ $event->event_date ? $event->event_date->format('M d, Y') : 'TBD' }}</td>
                                        <td>{{ $event->registrations->count() }}</td>
                                        <td>
                                            <span class="badge {{ $event->status === 'published' ? 'bg-success' : ($event->status === 'draft' ? 'bg-warning' : 'bg-secondary') }}">
                                                {{ ucfirst($event->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($user->organizedEvents->count() > 5)
                        <div class="text-center">
                            <a href="{{ route('users.events', $user) }}" class="btn btn-sm btn-outline-primary">
                                View All Events
                            </a>
                        </div>
                        @endif
                    @else
                        <p class="text-muted text-center">No organized events found.</p>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
