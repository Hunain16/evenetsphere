@extends('layouts.app')

@section('title', 'Notifications - Organizer Dashboard')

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

    .notification-item {
        background: #FFFFFF;
        border: 1px solid #e3e6f0;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .notification-item:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .notification-item.unread {
        border-left: 4px solid #333333;
        background: #F8F9FA;
    }

    .notification-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
    }

    .notification-icon.info {
        background: #E3F2FD;
        color: #1976D2;
    }

    .notification-icon.success {
        background: #E8F5E8;
        color: #4CAF50;
    }

    .notification-icon.warning {
        background: #FFF3E0;
        color: #FF9800;
    }

    .notification-icon.error {
        background: #FFEBEE;
        color: #F44336;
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
                <i class="fas fa-bell me-2"></i>Notifications
            </h1>
            <p class="text-muted mb-0">Stay updated with your event activities</p>
        </div>
        <div>
            <button type="button" class="btn btn-outline-primary me-2" onclick="markAllAsRead()">
                <i class="fas fa-check-double me-2"></i>Mark All Read
            </button>
            <button type="button" class="btn btn-primary" onclick="refreshNotifications()">
                <i class="fas fa-sync-alt me-2"></i>Refresh
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['total'] }}</div>
                <div class="stat-label">Total Notifications</div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['unread'] }}</div>
                <div class="stat-label">Unread</div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['read'] }}</div>
                <div class="stat-label">Read</div>
            </div>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="dashboard-card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Your Notifications
            </h5>
        </div>
        <div class="card-body">
            @if($notifications->count() > 0)
                @foreach($notifications as $notification)
                <div class="notification-item {{ $notification->read_at ? '' : 'unread' }}">
                    <div class="d-flex align-items-start">
                        <div class="notification-icon info">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $notification->data['title'] ?? 'Notification' }}</h6>
                            <p class="text-muted mb-2">{{ $notification->data['message'] ?? 'You have a new notification' }}</p>
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <div class="text-end">
                            @if(!$notification->read_at)
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="markAsRead('{{ $notification->id }}')">
                                    <i class="fas fa-check me-1"></i>Mark Read
                                </button>
                            @else
                                <span class="badge bg-success">Read</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $notifications->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No notifications found</h5>
                    <p class="text-muted">You're all caught up! New notifications will appear here.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/mark-as-read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function markAllAsRead() {
    fetch('/notifications/mark-all-read', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function refreshNotifications() {
    location.reload();
}
</script>
@endsection
