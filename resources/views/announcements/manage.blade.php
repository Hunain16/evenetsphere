@extends('layouts.app')

@section('title', 'Manage Announcements - Go Good Co')

@push('styles')
<style>
/* Fix dashboard text colors to match Go Good Co theme */
.dashboard-card {
    background: #FFFFFF !important;
    border: 1px solid #e3e6f0 !important;
    color: #000000 !important;
}

.dashboard-card .card-body {
    color: #000000 !important;
}

.dashboard-card .card-header {
    background: #F8F0EB !important;
    border-bottom: 2px solid #333333 !important;
    color: #000000 !important;
}

.dashboard-card h1, .dashboard-card h2, .dashboard-card h3, .dashboard-card h4, .dashboard-card h5, .dashboard-card h6 {
    color: #000000 !important;
}

.dashboard-card p, .dashboard-card span, .dashboard-card div {
    color: #000000 !important;
}

.dashboard-card .text-muted {
    color: #666666 !important;
}

.table-custom {
    color: #000000 !important;
}

.table-custom th {
    color: #000000 !important;
    background-color: #F8F0EB !important;
}

.table-custom td {
    color: #000000 !important;
}

.btn-gold {
    background-color: #333333;
    border-color: #333333;
    color: #F8F0EB;
}

.btn-gold:hover {
    background-color: #555555;
    border-color: #555555;
    color: #F8F0EB;
}

.btn-outline-gold {
    border-color: #333333;
    color: #333333;
}

.btn-outline-gold:hover {
    background-color: #333333;
    border-color: #333333;
    color: #F8F0EB;
}

.priority-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.priority-low {
    background: #e2e3e5;
    color: #6c757d;
}

.priority-normal {
    background: #cce5ff;
    color: #0066cc;
}

.priority-high {
    background: #fff3cd;
    color: #856404;
}

.priority-urgent {
    background: #f8d7da;
    color: #721c24;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-active {
    background: #d4edda;
    color: #155724;
}

.status-scheduled {
    background: #cce5ff;
    color: #0066cc;
}

.status-expired {
    background: #f8d7da;
    color: #721c24;
}

.status-inactive {
    background: #e2e3e5;
    color: #6c757d;
}
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-bullhorn" style="color: #333333;"></i> Manage Announcements
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Create and manage system announcements for Go Good Co</p>
        </div>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-gold me-2">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <a href="{{ route('announcements.create') }}" class="btn btn-gold">
                <i class="fas fa-plus"></i> Create Announcement
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body text-center">
                    <div class="text-primary mb-2">
                        <i class="fas fa-bullhorn fa-2x"></i>
                    </div>
                    <h4 class="font-futura" style="color: #000000;">{{ $stats['total'] ?? 0 }}</h4>
                    <p class="mb-0" style="color: #666666;">Total Announcements</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body text-center">
                    <div class="text-success mb-2">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h4 class="font-futura" style="color: #000000;">{{ $stats['active'] ?? 0 }}</h4>
                    <p class="mb-0" style="color: #666666;">Active</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body text-center">
                    <div class="text-info mb-2">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h4 class="font-futura" style="color: #000000;">{{ $stats['scheduled'] ?? 0 }}</h4>
                    <p class="mb-0" style="color: #666666;">Scheduled</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="dashboard-card">
                <div class="card-body text-center">
                    <div class="text-warning mb-2">
                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                    </div>
                    <h4 class="font-futura" style="color: #000000;">{{ $stats['expired'] ?? 0 }}</h4>
                    <p class="mb-0" style="color: #666666;">Expired</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Announcements List -->
    <div class="dashboard-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="font-futura mb-0" style="color: #000000;">
                    <i class="fas fa-list" style="color: #333333;"></i> All Announcements
                </h5>
                <div>
                    <select class="form-select form-select-sm" onchange="filterByStatus(this.value)">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="expired">Expired</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(isset($announcements) && $announcements->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($announcements as $announcement)
                        <tr>
                            <td>
                                <strong>{{ $announcement->title }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($announcement->content, 60) }}</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ ucfirst($announcement->type) }}</span>
                            </td>
                            <td>
                                <span class="priority-badge priority-{{ $announcement->priority }}">
                                    {{ ucfirst($announcement->priority) }}
                                </span>
                            </td>
                            <td>
                                @if($announcement->is_active && $announcement->published_at <= now() && (!$announcement->expires_at || $announcement->expires_at > now()))
                                    <span class="status-badge status-active">Active</span>
                                @elseif($announcement->published_at > now())
                                    <span class="status-badge status-scheduled">Scheduled</span>
                                @elseif($announcement->expires_at && $announcement->expires_at <= now())
                                    <span class="status-badge status-expired">Expired</span>
                                @else
                                    <span class="status-badge status-inactive">Inactive</span>
                                @endif
                            </td>
                            <td>
                                {{ $announcement->created_at->format('M d, Y') }}
                                <br>
                                <small class="text-muted">{{ $announcement->created_at->format('H:i A') }}</small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteAnnouncement({{ $announcement->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($announcements->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $announcements->links() }}
            </div>
            @endif
            @else
            <div class="text-center py-5">
                <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                <h5 style="color: #666666;">No announcements found</h5>
                <p style="color: #666666;">Create your first announcement to get started.</p>
                <a href="{{ route('announcements.create') }}" class="btn btn-gold">
                    <i class="fas fa-plus"></i> Create Announcement
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function filterByStatus(status) {
    const url = new URL(window.location);
    if (status) {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }
    window.location = url;
}

function deleteAnnouncement(announcementId) {
    if (confirm('Are you sure you want to delete this announcement?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/announcements/${announcementId}`;
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        form.appendChild(methodInput);
        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
