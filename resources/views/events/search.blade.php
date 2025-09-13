@extends('layouts.app')

@section('title', 'Search Events - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB; min-height: 100vh; padding: 20px;">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-3" style="color: #333; font-family: 'Futura', sans-serif;">
                <i class="fas fa-search" style="color: #007bff;"></i> Advanced Event Search
            </h1>
            <p class="lead" style="color: #666;">Find events that match your interests</p>
        </div>
    </div>

    <!-- Search Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); padding: 30px;">
                <form method="GET" action="{{ route('events.search') }}">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Search Keywords</label>
                            <input type="text" name="search" class="form-control" placeholder="Event title, description..." 
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                        {{ ucfirst($category) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">From Date</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">To Date</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="Venue..." 
                                   value="{{ request('location') }}">
                        </div>
                        <div class="col-md-1 mb-3">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Search Results -->
    <div class="row">
        @forelse($events as $event)
            <div class="col-lg-4 col-md-6 mb-4">
                <div style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); overflow: hidden; height: 100%;">
                    <div style="padding: 20px;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-primary">{{ ucfirst($event->category) }}</span>
                            <small class="text-muted">{{ $event->event_date->format('M d, Y') }}</small>
                        </div>
                        
                        <h5 style="color: #333; font-family: 'Futura', sans-serif;">{{ $event->title }}</h5>
                        <p class="text-muted mb-3">{{ Str::limit($event->description, 100) }}</p>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-map-marker-alt"></i> {{ $event->venue }}<br>
                                <i class="fas fa-clock"></i> {{ $event->start_time }} - {{ $event->end_time }}<br>
                                <i class="fas fa-user"></i> {{ $event->organizer->name }}
                            </small>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">
                                {{ $event->registrations->count() }}/{{ $event->max_participants }} registered
                            </span>
                            <a href="{{ route('events.show', $event) }}" class="btn btn-outline-primary btn-sm">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-search fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No events found</h4>
                    <p class="text-muted">Try adjusting your search criteria</p>
                    <a href="{{ route('events.index') }}" class="btn btn-primary">
                        Browse All Events
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($events->hasPages())
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $events->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
