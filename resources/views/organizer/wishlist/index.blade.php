@extends('layouts.app')

@section('title', 'Wishlist Analytics - Organizer Dashboard')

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

    .event-card {
        background: #FFFFFF;
        border: 1px solid #e3e6f0;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
    }

    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .event-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: linear-gradient(135deg, #F8F0EB 0%, #E8D5C4 100%);
    }

    .wishlist-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #FF6B6B;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .event-content {
        padding: 1.5rem;
    }

    .event-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #333333;
        margin-bottom: 0.5rem;
    }

    .event-meta {
        color: #666666;
        font-size: 0.9rem;
        margin-bottom: 1rem;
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

    .btn-outline-primary {
        color: #333333;
        border-color: #333333;
        border-radius: 8px;
    }

    .btn-outline-primary:hover {
        background: #333333;
        border-color: #333333;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-heart me-2"></i>Wishlist Analytics
            </h1>
            <p class="text-muted mb-0">See which events are most desired by participants</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ number_format($stats['total_wishlisted']) }}</div>
                <div class="stat-label">Total Wishlists</div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['events_with_wishlists'] }}</div>
                <div class="stat-label">Events with Wishlists</div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ number_format($stats['avg_wishlists_per_event'], 1) }}</div>
                <div class="stat-label">Avg per Event</div>
            </div>
        </div>
    </div>

    <!-- Wishlisted Events -->
    <div class="dashboard-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-star me-2"></i>Most Wishlisted Events
            </h5>
        </div>
        <div class="card-body">
            @if($wishlistedEvents->count() > 0)
                <div class="row">
                    @foreach($wishlistedEvents as $event)
                    <div class="col-lg-6 col-xl-4">
                        <div class="event-card position-relative">
                            <div class="wishlist-badge">
                                <i class="fas fa-heart me-1"></i>{{ $event->wishlists_count }}
                            </div>
                            
                            @if($event->image)
                                <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="event-image">
                            @else
                                <div class="event-image d-flex align-items-center justify-content-center">
                                    <i class="fas fa-calendar-alt fa-3x text-muted"></i>
                                </div>
                            @endif
                            
                            <div class="event-content">
                                <h5 class="event-title">{{ $event->title }}</h5>
                                
                                <div class="event-meta">
                                    <div class="mb-2">
                                        <i class="fas fa-calendar me-2"></i>
                                        {{ $event->event_date ? $event->event_date->format('M d, Y') : 'Date TBD' }}
                                    </div>
                                    <div class="mb-2">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        {{ $event->location ?? 'Location TBD' }}
                                    </div>
                                    <div class="mb-2">
                                        <i class="fas fa-users me-2"></i>
                                        {{ $event->registrations_count ?? 0 }} registered
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge bg-{{ $event->status === 'published' ? 'success' : ($event->status === 'draft' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($event->status) }}
                                        </span>
                                    </div>
                                    <div>
                                        <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i>View
                                        </a>
                                        <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit me-1"></i>Edit
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $wishlistedEvents->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-heart-broken fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No wishlisted events found</h5>
                    <p class="text-muted">None of your events have been added to wishlists yet. Create engaging events to attract more interest!</p>
                    <a href="{{ route('events.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create New Event
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Tips for Increasing Wishlist Appeal -->
    <div class="dashboard-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-lightbulb me-2"></i>Tips to Increase Event Appeal
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-image me-2 text-primary"></i>Use Attractive Images</h6>
                    <p class="text-muted">Events with high-quality images get 3x more wishlists.</p>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-clock me-2 text-success"></i>Plan Ahead</h6>
                    <p class="text-muted">Events announced 2+ weeks in advance get more wishlists.</p>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-star me-2 text-warning"></i>Clear Descriptions</h6>
                    <p class="text-muted">Detailed event descriptions help participants understand value.</p>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-users me-2 text-info"></i>Limited Capacity</h6>
                    <p class="text-muted">Events with limited seats create urgency and more wishlists.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
