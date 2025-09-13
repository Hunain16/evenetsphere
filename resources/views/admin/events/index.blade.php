@extends('layouts.app')

@section('title', 'Events Management')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 font-futura" style="color: #000000;">
            <i class="fas fa-calendar" style="color: #333333;"></i> Events Management
        </h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.events.create') }}" class="btn btn-gold">
                <i class="fas fa-plus"></i> Create Event
            </a>
            <a href="{{ route('admin.events.export', 'csv') }}" class="btn btn-outline-gold">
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Total Events</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total'] ?? 0 }}</div>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Published</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['published'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-eye fa-2x text-success"></i>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Draft</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['draft'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-edit fa-2x text-warning"></i>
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
                            <div class="text-xs font-weight-bold text-gold text-uppercase mb-1">Upcoming</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['upcoming'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card bg-dark border-gold shadow mb-4">
        <div class="card-header bg-dark border-gold">
            <h6 class="m-0 font-weight-bold text-gold">Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.events.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label text-white">Category</label>
                        <select class="form-control" name="category">
                            <option value="">All Categories</option>
                            <option value="cultural" {{ request('category') == 'cultural' ? 'selected' : '' }}>Cultural</option>
                            <option value="technical" {{ request('category') == 'technical' ? 'selected' : '' }}>Technical</option>
                            <option value="sports" {{ request('category') == 'sports' ? 'selected' : '' }}>Sports</option>
                            <option value="workshop" {{ request('category') == 'workshop' ? 'selected' : '' }}>Workshop</option>
                            <option value="seminar" {{ request('category') == 'seminar' ? 'selected' : '' }}>Seminar</option>
                            <option value="other" {{ request('category') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-white">Status</label>
                        <select class="form-control" name="status">
                            <option value="">All Status</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-white">Date Filter</label>
                        <select class="form-control" name="date_filter">
                            <option value="">All Dates</option>
                            <option value="upcoming" {{ request('date_filter') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                            <option value="past" {{ request('date_filter') == 'past' ? 'selected' : '' }}>Past</option>
                            <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-white">Search</label>
                        <input type="text" class="form-control" name="search" 
                               placeholder="Search by title, description..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-white">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gold">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-light">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Events Table -->
    <div class="card bg-dark border-gold shadow">
        <div class="card-header bg-dark border-gold">
            <h6 class="m-0 font-weight-bold text-gold">All Events</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Organizer</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Registrations</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                        <tr>
                            <td>{{ $event->id }}</td>
                            <td>
                                <div class="text-white">{{ $event->title }}</div>
                                <small class="text-muted">{{ Str::limit($event->description, 50) }}</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ ucfirst($event->category) }}</span>
                            </td>
                            <td>
                                <div class="text-white">{{ $event->organizer->name }}</div>
                                <small class="text-muted">{{ $event->organizer->email }}</small>
                            </td>
                            <td>{{ $event->event_date ? $event->event_date->format('M d, Y') : 'No date' }}</td>
                            <td>
                                <span class="badge 
                                    @if($event->status === 'published') bg-success
                                    @elseif($event->status === 'draft') bg-warning
                                    @elseif($event->status === 'cancelled') bg-danger
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="text-white">{{ $event->registrations_count ?? 0 }}</span>
                                @if($event->max_participants)
                                    <small class="text-muted">/ {{ $event->max_participants }}</small>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.events.show', $event) }}" class="btn btn-sm btn-outline-gold">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.registrations.index', ['event_id' => $event->id]) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-users"></i>
                                    </a>
                                    <a href="{{ route('admin.attendance.show', $event) }}" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-user-check"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Are you sure you want to delete this event?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No events found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($events->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $events->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
