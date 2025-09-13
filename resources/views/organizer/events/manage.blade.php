@extends('layouts.app')

@section('title', 'Manage Events - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-cog" style="color: #333333;"></i> Manage Events
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Organize and manage all your events</p>
        </div>
        <div>
            <a href="{{ route('events.create') }}" class="btn btn-gold">
                <i class="fas fa-plus"></i> Create New Event
            </a>
            <button class="btn btn-outline-gold ms-2" onclick="exportEvents()">
                <i class="fas fa-download"></i> Export
            </button>
        </div>
    </div>

    <!-- Filter and Search -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-body">
                    <form method="GET" action="{{ route('organizer.events.manage') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label font-gilroy">Search Events</label>
                            <input type="text" class="form-control form-control-custom" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Event title, venue...">
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label font-gilroy">Status</label>
                            <select class="form-control form-control-custom" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="category" class="form-label font-gilroy">Category</label>
                            <select class="form-control form-control-custom" id="category" name="category">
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
                            <label for="date_range" class="form-label font-gilroy">Date Range</label>
                            <select class="form-control form-control-custom" id="date_range" name="date_range">
                                <option value="">All Dates</option>
                                <option value="upcoming" {{ request('date_range') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                                <option value="past" {{ request('date_range') == 'past' ? 'selected' : '' }}>Past</option>
                                <option value="this_month" {{ request('date_range') == 'this_month' ? 'selected' : '' }}>This Month</option>
                                <option value="next_month" {{ request('date_range') == 'next_month' ? 'selected' : '' }}>Next Month</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label font-gilroy">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-gold">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                                <a href="{{ route('organizer.events.manage') }}" class="btn btn-outline-gold">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Events Grid/List Toggle -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="font-gilroy" style="color: #666666;">{{ $events->total() }} events found</span>
                </div>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-gold active" id="gridView" onclick="toggleView('grid')">
                        <i class="fas fa-th"></i> Grid
                    </button>
                    <button type="button" class="btn btn-outline-gold" id="listView" onclick="toggleView('list')">
                        <i class="fas fa-list"></i> List
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Events Grid View -->
    <div id="eventsGrid" class="row">
        @forelse($events as $event)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="dashboard-card event-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <span class="badge bg-{{ $event->status == 'published' ? 'success' : ($event->status == 'draft' ? 'warning' : 'danger') }}">
                        {{ ucfirst($event->status) }}
                    </span>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-gold dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('events.show', $event) }}"><i class="fas fa-eye"></i> View</a></li>
                            <li><a class="dropdown-item" href="{{ route('events.edit', $event) }}"><i class="fas fa-edit"></i> Edit</a></li>
                            <li><a class="dropdown-item" href="{{ route('organizer.events.reschedule', $event) }}"><i class="fas fa-calendar"></i> Reschedule</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('organizer.registrations', ['event' => $event->id]) }}"><i class="fas fa-users"></i> Registrations</a></li>
                            <li><a class="dropdown-item" href="{{ route('organizer.attendance', ['event' => $event->id]) }}"><i class="fas fa-qrcode"></i> Attendance</a></li>
                            <li><hr class="dropdown-divider"></li>
                            @if($event->status != 'cancelled')
                            <li><a class="dropdown-item text-warning" href="#" onclick="cancelEvent({{ $event->id }})"><i class="fas fa-ban"></i> Cancel</a></li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    @if($event->featured_image)
                    <img src="{{ Storage::url($event->featured_image) }}" alt="Event Image" class="img-fluid rounded mb-3" style="height: 150px; width: 100%; object-fit: cover;">
                    @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 150px;">
                        <i class="fas fa-image fa-2x text-muted"></i>
                    </div>
                    @endif
                    
                    <h5 class="font-futura" style="color: #000000;">{{ $event->title }}</h5>
                    <p class="font-gilroy text-muted">{{ Str::limit($event->description, 100) }}</p>
                    
                    <div class="event-details">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-calendar text-muted me-2"></i>
                            <span class="font-gilroy" style="color: #666666;">{{ $event->event_date->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-clock text-muted me-2"></i>
                            <span class="font-gilroy" style="color: #666666;">{{ $event->start_time }}</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-map-marker-alt text-muted me-2"></i>
                            <span class="font-gilroy" style="color: #666666;">{{ $event->venue }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-users text-muted me-2"></i>
                            <span class="font-gilroy" style="color: #666666;">{{ $event->registrations->count() }}/{{ $event->max_participants }}</span>
                        </div>
                    </div>
                </div>
                <div class="card-footer" style="background: #F8F0EB !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="progress flex-grow-1 me-3" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: {{ min(100, ($event->registrations->count() / $event->max_participants) * 100) }}%"></div>
                        </div>
                        <small class="text-muted">{{ round(($event->registrations->count() / $event->max_participants) * 100, 1) }}%</small>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                <h4 class="font-futura" style="color: #000000;">No Events Found</h4>
                <p class="font-gilroy text-muted">You haven't created any events yet or no events match your filters.</p>
                <a href="{{ route('events.create') }}" class="btn btn-gold">
                    <i class="fas fa-plus"></i> Create Your First Event
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Events List View (Hidden by default) -->
    <div id="eventsList" class="row" style="display: none;">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Date & Time</th>
                                    <th>Venue</th>
                                    <th>Status</th>
                                    <th>Registrations</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($events as $event)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($event->featured_image)
                                            <img src="{{ Storage::url($event->featured_image) }}" alt="Event" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                            <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                            @endif
                                            <div>
                                                <h6 class="font-futura mb-1" style="color: #000000;">{{ $event->title }}</h6>
                                                <small class="text-muted">{{ ucfirst($event->category) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-gilroy">
                                        {{ $event->event_date->format('M d, Y') }}<br>
                                        <small class="text-muted">{{ $event->start_time }}</small>
                                    </td>
                                    <td class="font-gilroy">{{ $event->venue }}</td>
                                    <td>
                                        <span class="badge bg-{{ $event->status == 'published' ? 'success' : ($event->status == 'draft' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($event->status) }}
                                        </span>
                                    </td>
                                    <td class="font-gilroy">
                                        {{ $event->registrations->count() }}/{{ $event->max_participants }}
                                        <div class="progress mt-1" style="height: 4px;">
                                            <div class="progress-bar bg-primary" style="width: {{ min(100, ($event->registrations->count() / $event->max_participants) * 100) }}%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-gold" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('organizer.registrations', ['event' => $event->id]) }}" class="btn btn-sm btn-outline-info" title="Registrations">
                                                <i class="fas fa-users"></i>
                                            </a>
                                            @if($event->status != 'cancelled')
                                            <button class="btn btn-sm btn-outline-warning" onclick="cancelEvent({{ $event->id }})" title="Cancel">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($events->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            {{ $events->links() }}
        </div>
    </div>
    @endif
</div>

<script>
function toggleView(view) {
    const gridView = document.getElementById('eventsGrid');
    const listView = document.getElementById('eventsList');
    const gridBtn = document.getElementById('gridView');
    const listBtn = document.getElementById('listView');
    
    if (view === 'grid') {
        gridView.style.display = 'flex';
        listView.style.display = 'none';
        gridBtn.classList.add('active');
        listBtn.classList.remove('active');
    } else {
        gridView.style.display = 'none';
        listView.style.display = 'block';
        listBtn.classList.add('active');
        gridBtn.classList.remove('active');
    }
    
    localStorage.setItem('eventsView', view);
}

function cancelEvent(eventId) {
    if (confirm('Are you sure you want to cancel this event? This will notify all registered participants.')) {
        fetch(`/organizer/events/${eventId}/cancel`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
}

function exportEvents() {
    const params = new URLSearchParams(window.location.search);
    window.open(`{{ route('organizer.events.export') }}?${params.toString()}`, '_blank');
}

// Load saved view preference
document.addEventListener('DOMContentLoaded', function() {
    const savedView = localStorage.getItem('eventsView');
    if (savedView) {
        toggleView(savedView);
    }
});
</script>
@endsection
