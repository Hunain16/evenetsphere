@extends('layouts.app')

@section('title', 'Content Moderation Dashboard - Go Good Co')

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

.moderation-card {
    background: #FFFFFF !important;
    border: 1px solid #e3e6f0 !important;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 20px;
    transition: transform 0.3s ease;
    color: #000000 !important;
}

.moderation-card:hover {
    transform: translateY(-5px);
}

.stats-card {
    background: #333333 !important;
    color: #F8F0EB !important;
    border-radius: 15px;
    padding: 25px;
    text-align: center;
    margin-bottom: 20px;
    transition: transform 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
}

.stats-card.pending {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%) !important;
    color: #000000 !important;
}

.stats-card.approved {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
    color: #FFFFFF !important;
}

.stats-card.activity {
    background: linear-gradient(135deg, #17a2b8 0%, #117a8b 100%) !important;
    color: #FFFFFF !important;
}

.stats-number {
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 10px;
    font-family: 'Futura', sans-serif;
}
    
    .stats-label {
        font-size: 1rem;
        opacity: 0.9;
    }
    
    .queue-card {
        border: 1px solid #e9ecef;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        background: white;
        transition: all 0.3s ease;
    }
    
    .queue-card:hover {
        border-color: #007bff;
        box-shadow: 0 5px 15px rgba(0,123,255,0.1);
    }
    
    .activity-item {
        border-left: 4px solid #007bff;
        padding: 15px;
        margin-bottom: 15px;
        background: #f8f9fa;
        border-radius: 0 10px 10px 0;
        transition: all 0.3s ease;
    }
    
    .activity-item:hover {
        background: #e9ecef;
    }
    
    .activity-meta {
        font-size: 0.9rem;
        color: #666;
        margin-top: 5px;
    }
    
    .action-badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .action-approved {
        background: #d4edda;
        color: #155724;
    }
    
    .action-rejected {
        background: #f8d7da;
        color: #721c24;
    }
    
    .quick-action-btn {
        border-radius: 25px;
        padding: 12px 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }
    
    .quick-action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-shield-alt" style="color: #333333;"></i> Content Moderation Dashboard
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Manage and review user-generated content for Go Good Co</p>
        </div>
        <div>
            <a href="{{ route('moderation.history') }}" class="btn btn-outline-gold me-2">
                <i class="fas fa-history"></i> Moderation History
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-gold">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card pending">
                <div class="stats-number">{{ $stats['pending_media'] }}</div>
                <div class="stats-label">Pending Media</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card pending">
                <div class="stats-number">{{ $stats['pending_feedback'] }}</div>
                <div class="stats-label">Pending Feedback</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $stats['reported_content'] }}</div>
                <div class="stats-label">Reported Content</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card activity">
                <div class="stats-number">{{ $stats['total_moderated_today'] }}</div>
                <div class="stats-label">Moderated Today</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Quick Actions -->
        <div class="col-md-4">
            <div class="moderation-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="{{ route('moderation.media-queue') }}" class="btn btn-warning quick-action-btn">
                            <i class="fas fa-images"></i> Review Media Queue
                            @if($stats['pending_media'] > 0)
                                <span class="badge bg-danger ms-2">{{ $stats['pending_media'] }}</span>
                            @endif
                        </a>
                        
                        <a href="{{ route('moderation.feedback-queue') }}" class="btn btn-info quick-action-btn">
                            <i class="fas fa-comments"></i> Review Feedback Queue
                            @if($stats['pending_feedback'] > 0)
                                <span class="badge bg-danger ms-2">{{ $stats['pending_feedback'] }}</span>
                            @endif
                        </a>
                        
                        <button class="btn btn-secondary quick-action-btn" disabled>
                            <i class="fas fa-flag"></i> Review Reports
                            <span class="badge bg-secondary ms-2">Coming Soon</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Moderation Guidelines -->
            <div class="moderation-card">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Moderation Guidelines</h6>
                </div>
                <div class="card-body">
                    <div class="small">
                        <h6>Media Content:</h6>
                        <ul class="mb-3">
                            <li>Check for appropriate content</li>
                            <li>Verify relevance to event</li>
                            <li>Ensure no copyright violations</li>
                            <li>Look for spam or promotional content</li>
                        </ul>
                        
                        <h6>Feedback Reviews:</h6>
                        <ul class="mb-0">
                            <li>Check for constructive criticism</li>
                            <li>Remove offensive language</li>
                            <li>Verify authenticity of reviews</li>
                            <li>Maintain balanced perspectives</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="col-md-8">
            <div class="moderation-card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-clock"></i> Recent Moderation Activities</h5>
                </div>
                <div class="card-body">
                    @if($recentActivities->count() > 0)
                        @foreach($recentActivities as $activity)
                            <div class="activity-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-{{ $activity['type'] === 'media' ? 'image' : 'comment' }} text-primary me-2"></i>
                                            <strong>{{ ucfirst($activity['type']) }}</strong>
                                            <span class="action-badge {{ $activity['action'] === 'approved' ? 'action-approved' : 'action-rejected' }} ms-2">
                                                {{ ucfirst($activity['action']) }}
                                            </span>
                                        </div>
                                        
                                        <div class="mb-1">
                                            <strong>Content:</strong> {{ $activity['content'] }}
                                        </div>
                                        
                                        <div class="activity-meta">
                                            <i class="fas fa-calendar"></i> Event: {{ $activity['event'] }}
                                            <span class="mx-2">|</span>
                                            <i class="fas fa-user"></i> Moderator: {{ $activity['moderator'] }}
                                            <span class="mx-2">|</span>
                                            <i class="fas fa-clock"></i> {{ $activity['timestamp']->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-history fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Recent Activities</h5>
                            <p class="text-muted">Moderation activities will appear here once you start reviewing content.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="queue-card">
                <h6 class="text-primary mb-3"><i class="fas fa-images"></i> Media Moderation Summary</h6>
                <div class="row text-center">
                    <div class="col-4">
                        <div class="h4 text-warning">{{ $stats['pending_media'] }}</div>
                        <small class="text-muted">Pending</small>
                    </div>
                    <div class="col-4">
                        <div class="h4 text-success">
                            {{ \App\Models\MediaGallery::where('status', 'approved')->count() }}
                        </div>
                        <small class="text-muted">Approved</small>
                    </div>
                    <div class="col-4">
                        <div class="h4 text-danger">
                            {{ \App\Models\MediaGallery::where('status', 'rejected')->count() }}
                        </div>
                        <small class="text-muted">Rejected</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="queue-card">
                <h6 class="text-info mb-3"><i class="fas fa-comments"></i> Feedback Moderation Summary</h6>
                <div class="row text-center">
                    <div class="col-4">
                        <div class="h4 text-warning">{{ $stats['pending_feedback'] }}</div>
                        <small class="text-muted">Pending</small>
                    </div>
                    <div class="col-4">
                        <div class="h4 text-success">
                            {{ \App\Models\Feedback::where('status', 'approved')->count() }}
                        </div>
                        <small class="text-muted">Approved</small>
                    </div>
                    <div class="col-4">
                        <div class="h4 text-danger">
                            {{ \App\Models\Feedback::where('status', 'rejected')->count() }}
                        </div>
                        <small class="text-muted">Rejected</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
