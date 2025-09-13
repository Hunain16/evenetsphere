@extends('layouts.app')

@section('title', 'Events')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 font-futura" style="color: #000000;">
            <i class="fas fa-calendar" style="color: #333333;"></i> Events
        </h1>
        <div class="d-flex gap-2">
            @auth
                @if(auth()->user()->canOrganizeEvents())
                    <a href="{{ route('events.create') }}" class="btn btn-gold">
                        <i class="fas fa-plus"></i> Create Event
                    </a>
                @endif
            @endauth
        </div>
    </div>

    <!-- Filters -->
    <div class="card bg-dark border-gold shadow mb-4">
        <div class="card-header bg-dark border-gold">
            <h6 class="m-0 font-weight-bold text-gold">Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('events.index') }}">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <label class="form-label text-white">Search</label>
                        <input type="text" class="form-control" name="search"
                               placeholder="Search events..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label text-white">Category</label>
                        <select class="form-control" name="category">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                    {{ ucfirst($category) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label text-white">Date Filter</label>
                        <select class="form-control" name="date_filter">
                            <option value="">All Dates</option>
                            <option value="upcoming" {{ request('date_filter') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                            <option value="past" {{ request('date_filter') == 'past' ? 'selected' : '' }}>Past</option>
                            <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
                        </select>
                    </div>
                    @auth
                        @if(auth()->user()->canOrganizeEvents())
                            <div class="col-md-2 mb-2">
                                <label class="form-label text-white">Status</label>
                                <select class="form-control" name="status">
                                    <option value="">All Status</option>
                                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                        @endif
                    @endauth
                    <div class="col-md-3 mb-2">
                        <label class="form-label text-white">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gold me-2">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="{{ route('events.index') }}" class="btn btn-outline-light">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Events Grid -->
    <div class="row">
        @forelse($events as $event)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card bg-dark border-gold shadow h-100">
                    @if($event->banner_image)
                        <img src="{{ Storage::url($event->banner_image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="{{ $event->category_icon }} fa-3x text-gold"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge {{ $event->status_badge }}">{{ ucfirst($event->status) }}</span>
                            <span class="badge bg-gold text-dark">{{ ucfirst($event->category) }}</span>
                        </div>

                        <h5 class="card-title text-white">{{ $event->title }}</h5>
                        <p class="card-text text-light small">{{ Str::limit($event->description, 100) }}</p>
                            
                        <div class="mt-auto">
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <small class="text-gold">
                                        <i class="fas fa-calendar"></i> {{ $event->formatted_date }}
                                    </small>
                                </div>
                                <div class="col-6">
                                    <small class="text-gold">
                                        <i class="fas fa-clock"></i> {{ $event->formatted_time }}
                                    </small>
                                </div>
                            </div>

                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <small class="text-light">
                                        <i class="fas fa-map-marker-alt"></i> {{ $event->venue }}
                                    </small>
                                </div>
                                <div class="col-6">
                                    <small class="text-light">
                                        <i class="fas fa-users"></i> {{ $event->registered_count }}/{{ $event->max_participants }}
                                    </small>
                                </div>
                            </div>

                            @if($event->registration_fee > 0)
                                <div class="text-center mb-2">
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-rupee-sign"></i> {{ number_format($event->registration_fee, 2) }}
                                    </span>
                                </div>
                            @endif

                            <div class="d-grid">
                                <a href="{{ route('events.show', $event) }}" class="btn btn-gold">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
        @empty
            <div class="col-12">
                <div class="card bg-dark border-gold shadow">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-gold mb-3"></i>
                        <h4 class="text-white">No events found</h4>
                        <p class="text-light">Try adjusting your search criteria or check back later.</p>
                        @auth
                            @if(auth()->user()->canOrganizeEvents())
                                <a href="{{ route('events.create') }}" class="btn btn-gold">
                                    <i class="fas fa-plus"></i> Create First Event
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($events->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $events->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
