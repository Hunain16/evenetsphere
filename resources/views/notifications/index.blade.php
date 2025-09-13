@extends('layouts.app')

@section('title', 'Notifications - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                    <i class="fas fa-bell" style="color: #333333;"></i> Notifications
                </h1>
                <p class="mb-0 font-gilroy" style="color: #666666;">Stay updated with announcements, certificates, and event updates</p>
                <div class="d-flex gap-2">
                    @if(isset($notifications) && $notifications->where('read_at', null)->count() > 0)
                        <form method="POST" action="{{ route('notifications.mark-all-read') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-gold">
                                <i class="fas fa-check-double"></i> Mark All Read
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Categories -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header py-3" style="background: #000000; border-radius: 12px 12px 0 0;">
                    <h5 class="font-futura text-white mb-0"><i class="fas fa-filter"></i> Notification Categories</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="notification-category-card text-center p-3" style="border: 1px solid #d3d3d3; border-radius: 8px;">
                                <i class="fas fa-bullhorn fa-2x mb-2" style="color: #e74c3c;"></i>
                                <h6 class="font-futura">Admin Announcements</h6>
                                <span class="badge bg-danger">{{ $adminAnnouncements ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="notification-category-card text-center p-3" style="border: 1px solid #d3d3d3; border-radius: 8px;">
                                <i class="fas fa-certificate fa-2x mb-2" style="color: #f39c12;"></i>
                                <h6 class="font-futura">Certificates</h6>
                                <span class="badge bg-warning">{{ $certificateNotifications ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="notification-category-card text-center p-3" style="border: 1px solid #d3d3d3; border-radius: 8px;">
                                <i class="fas fa-calendar-check fa-2x mb-2" style="color: #27ae60;"></i>
                                <h6 class="font-futura">Event Updates</h6>
                                <span class="badge bg-success">{{ $eventNotifications ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="notification-category-card text-center p-3" style="border: 1px solid #d3d3d3; border-radius: 8px;">
                                <i class="fas fa-users fa-2x mb-2" style="color: #3498db;"></i>
                                <h6 class="font-futura">Registration Updates</h6>
                                <span class="badge bg-info">{{ $registrationNotifications ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header py-3" style="background: #000000; border-radius: 12px 12px 0 0;">
                    <h5 class="font-futura text-white mb-0"><i class="fas fa-list"></i> All Notifications</h5>
                </div>
                <div class="card-body">
                    @if(isset($notifications) && $notifications->count() > 0)
                        <div class="notification-list">
                            @foreach($notifications as $notification)
                                <div class="notification-item {{ $notification->read_at ? 'read' : 'unread' }}" 
                                     data-notification-id="{{ $notification->id }}">
                                    <div class="d-flex align-items-start">
                                        <div class="notification-icon me-3">
                                            @switch($notification->type)
                                                @case('App\Notifications\EventRegistrationConfirmed')
                                                    <i class="fas fa-check-circle text-success fa-lg"></i>
                                                    @break
                                                @case('App\Notifications\EventReminder')
                                                    <i class="fas fa-calendar-alt text-warning fa-lg"></i>
                                                    @break
                                                @case('App\Notifications\AdminAnnouncement')
                                                    <i class="fas fa-bullhorn text-danger fa-lg"></i>
                                                    @break
                                                @case('App\Notifications\CertificateIssued')
                                                    <i class="fas fa-certificate text-warning fa-lg"></i>
                                                    @break
                                                @case('App\Notifications\EventUpdate')
                                                    <i class="fas fa-calendar-check text-success fa-lg"></i>
                                                    @break
                                                @case('App\Notifications\RegistrationUpdate')
                                                    <i class="fas fa-users text-info fa-lg"></i>
                                                    @break
                                                @case('App\Notifications\EmergencyEntryRequest')
                                                    <i class="fas fa-exclamation-triangle text-danger fa-lg"></i>
                                                    @break
                                                @case('App\Notifications\WaitlistUpdate')
                                                    <i class="fas fa-clock text-primary fa-lg"></i>
                                                    @break
                                                @default
                                                    <i class="fas fa-info-circle text-info fa-lg"></i>
                                            @endswitch
                                        </div>
                                        
                                        <div class="notification-content flex-grow-1">
                                            <h6 class="notification-title text-gold mb-1">
                                                {{ $notification->data['title'] ?? 'Notification' }}
                                            </h6>
                                            <p class="notification-message text-white mb-2">
                                                {{ $notification->data['message'] ?? 'You have a new notification.' }}
                                            </p>
                                            <small class="notification-time text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $notification->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                        
                                        <div class="notification-actions">
                                            @if(!$notification->read_at)
                                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-gold me-2" title="Mark as read">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Are you sure you want to delete this notification?')"
                                                        title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination -->
                        @if($notifications->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $notifications->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                            <h5 class="text-white">No Notifications</h5>
                            <p class="text-muted">You don't have any notifications yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-gold {
    border: 1px solid var(--gold) !important;
}

.btn-outline-gold {
    border: 1px solid var(--gold);
    color: var(--gold);
    background: transparent;
}

.btn-outline-gold:hover {
    background: var(--gold);
    color: var(--black);
}

.notification-item {
    padding: 1.5rem;
    border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    transition: all 0.3s ease;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item.unread {
    background: rgba(255, 215, 0, 0.05);
    border-left: 4px solid var(--gold);
}

.notification-item:hover {
    background: rgba(255, 215, 0, 0.1);
}

.notification-icon {
    font-size: 1.5rem;
    width: 40px;
    text-align: center;
}

.notification-title {
    font-weight: 600;
    font-size: 1.1rem;
}

.notification-message {
    line-height: 1.5;
}

.notification-time {
    font-size: 0.9rem;
}

.notification-actions {
    display: flex;
    align-items: center;
}

/* Pagination styling */
.pagination .page-link {
    background: var(--black);
    border: 1px solid var(--gold);
    color: var(--gold);
}

.pagination .page-link:hover {
    background: var(--gold);
    color: var(--black);
}

.pagination .page-item.active .page-link {
    background: var(--gold);
    border-color: var(--gold);
    color: var(--black);
}
</style>
@endsection
