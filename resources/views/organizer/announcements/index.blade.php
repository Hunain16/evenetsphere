@extends('layouts.app')

@section('title', 'Announcements - Organizer Dashboard')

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

    .announcement-card {
        background: #FFFFFF;
        border: 1px solid #e3e6f0;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .announcement-card:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .priority-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .priority-high {
        background: #FFE6E6;
        color: #DC3545;
    }

    .priority-medium {
        background: #FFF3CD;
        color: #856404;
    }

    .priority-low {
        background: #D4EDDA;
        color: #155724;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-active {
        background: #D4EDDA;
        color: #155724;
    }

    .status-inactive {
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

    .btn-outline-primary {
        color: #333333;
        border-color: #333333;
        border-radius: 8px;
    }

    .btn-outline-primary:hover {
        background: #333333;
        border-color: #333333;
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
                <i class="fas fa-bullhorn me-2"></i>Announcements
            </h1>
            <p class="text-muted mb-0">Manage announcements for your events</p>
        </div>
        <a href="{{ route('organizer.announcements.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Create Announcement
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['total'] }}</div>
                <div class="stat-label">Total Announcements</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['active'] }}</div>
                <div class="stat-label">Active</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['scheduled'] }}</div>
                <div class="stat-label">Scheduled</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['expired'] }}</div>
                <div class="stat-label">Expired</div>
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
            <form method="GET" action="{{ route('organizer.announcements.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <select name="type" class="form-control">
                            <option value="">All Types</option>
                            <option value="general" {{ request('type') === 'general' ? 'selected' : '' }}>General</option>
                            <option value="event" {{ request('type') === 'event' ? 'selected' : '' }}>Event</option>
                            <option value="urgent" {{ request('type') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-search me-2"></i>Filter
                        </button>
                        <a href="{{ route('organizer.announcements.index') }}" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Announcements List -->
    <div class="dashboard-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Your Announcements
            </h5>
        </div>
        <div class="card-body">
            @if($announcements->count() > 0)
                @foreach($announcements as $announcement)
                <div class="announcement-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="mb-1">{{ $announcement->title }}</h5>
                            <p class="text-muted mb-2">{{ Str::limit($announcement->content, 150) }}</p>
                        </div>
                        <div class="text-end">
                            <span class="priority-badge priority-{{ $announcement->priority }}">
                                {{ ucfirst($announcement->priority) }}
                            </span>
                            <br>
                            <span class="status-badge status-{{ $announcement->is_active ? 'active' : 'inactive' }} mt-1">
                                {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="row text-muted small mb-3">
                        <div class="col-md-4">
                            <i class="fas fa-calendar me-1"></i>
                            Published: {{ $announcement->published_at ? $announcement->published_at->format('M d, Y') : 'Not published' }}
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-clock me-1"></i>
                            Expires: {{ $announcement->expires_at ? $announcement->expires_at->format('M d, Y') : 'No expiry' }}
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-eye me-1"></i>
                            Views: {{ $announcement->views_count ?? 0 }}
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if($announcement->event)
                                <span class="badge bg-info">{{ $announcement->event->title }}</span>
                            @endif
                            <span class="badge bg-secondary">{{ ucfirst($announcement->type) }}</span>
                        </div>
                        <div>
                            <a href="{{ route('organizer.announcements.show', $announcement) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye me-1"></i>View
                            </a>
                            <a href="{{ route('organizer.announcements.edit', $announcement) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <form method="POST" action="{{ route('organizer.announcements.destroy', $announcement) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash me-1"></i>Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $announcements->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No announcements found</h5>
                    <p class="text-muted">Create your first announcement to communicate with participants.</p>
                    <a href="{{ route('organizer.announcements.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Announcement
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
