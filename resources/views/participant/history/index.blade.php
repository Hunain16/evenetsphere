@extends('layouts.app')

@section('title', 'Event History - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-history" style="color: #333333;"></i> Event History
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Your past event participation and achievements</p>
        </div>
        <div>
            <button class="btn btn-outline-gold" onclick="exportHistory()">
                <i class="fas fa-download"></i> Export History
            </button>
            <div class="btn-group ms-2" role="group">
                <button type="button" class="btn btn-gold dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="?filter=attended">Attended Events</a></li>
                    <li><a class="dropdown-item" href="?filter=registered">All Registrations</a></li>
                    <li><a class="dropdown-item" href="?filter=certificates">With Certificates</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="?category=cultural">Cultural Events</a></li>
                    <li><a class="dropdown-item" href="?category=technical">Technical Events</a></li>
                    <li><a class="dropdown-item" href="?category=sports">Sports Events</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="?">All Events</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-calendar-check fa-2x text-success mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ $stats['attended'] ?? 0 }}</h3>
                    <p class="font-gilroy text-muted">Events Attended</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-user-plus fa-2x text-primary mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ $stats['registered'] ?? 0 }}</h3>
                    <p class="font-gilroy text-muted">Total Registrations</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-certificate fa-2x text-warning mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ $stats['certificates'] ?? 0 }}</h3>
                    <p class="font-gilroy text-muted">Certificates Earned</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-star fa-2x text-info mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ number_format($stats['avg_rating'] ?? 0, 1) }}</h3>
                    <p class="font-gilroy text-muted">Average Rating Given</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline View Toggle -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="font-gilroy" style="color: #666666;">{{ $events->total() }} events in your history</span>
                </div>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-gold active" id="timelineView" onclick="toggleView('timeline')">
                        <i class="fas fa-stream"></i> Timeline
                    </button>
                    <button type="button" class="btn btn-outline-gold" id="gridView" onclick="toggleView('grid')">
                        <i class="fas fa-th"></i> Grid
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline View -->
    <div id="timelineContainer" class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-timeline" style="color: #333333;"></i> Event Timeline
                    </h5>
                </div>
                <div class="card-body">
                    @if($events->count() > 0)
                    <div class="timeline">
                        @foreach($events as $event)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-{{ $event->pivot->attended ? 'success' : ($event->pivot->status == 'confirmed' ? 'primary' : 'warning') }}">
                                <i class="fas fa-{{ $event->pivot->attended ? 'check' : ($event->pivot->status == 'confirmed' ? 'user' : 'clock') }}"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-card dashboard-card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-2">
                                                @if($event->featured_image)
                                                <img src="{{ Storage::url($event->featured_image) }}" alt="Event" class="img-fluid rounded">
                                                @else
                                                <div class="event-placeholder bg-light rounded d-flex align-items-center justify-content-center" style="height: 80px;">
                                                    <i class="fas fa-calendar fa-2x text-muted"></i>
                                                </div>
                                                @endif
                                            </div>
                                            <div class="col-md-7">
                                                <h5 class="font-futura" style="color: #000000;">{{ $event->title }}</h5>
                                                <p class="font-gilroy text-muted">{{ Str::limit($event->description, 100) }}</p>
                                                
                                                <div class="event-details">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <small class="text-muted">
                                                                <i class="fas fa-calendar me-1"></i> {{ $event->event_date->format('M d, Y') }}
                                                            </small>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <small class="text-muted">
                                                                <i class="fas fa-map-marker-alt me-1"></i> {{ $event->venue }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-1">
                                                        <div class="col-sm-6">
                                                            <small class="text-muted">
                                                                <i class="fas fa-tag me-1"></i> {{ ucfirst($event->category) }}
                                                            </small>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <small class="text-muted">
                                                                <i class="fas fa-user me-1"></i> {{ $event->organizer->name }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="event-status text-end">
                                                    <!-- Status Badge -->
                                                    @if($event->pivot->attended)
                                                        <span class="badge bg-success mb-2">Attended</span>
                                                    @elseif($event->pivot->status == 'confirmed')
                                                        <span class="badge bg-primary mb-2">Registered</span>
                                                    @elseif($event->pivot->status == 'pending')
                                                        <span class="badge bg-warning mb-2">Pending</span>
                                                    @else
                                                        <span class="badge bg-secondary mb-2">{{ ucfirst($event->pivot->status) }}</span>
                                                    @endif
                                                    
                                                    <!-- Certificate Badge -->
                                                    @if($event->pivot->certificate_issued)
                                                        <br><span class="badge bg-warning">
                                                            <i class="fas fa-certificate"></i> Certificate
                                                        </span>
                                                    @endif
                                                    
                                                    <!-- Actions -->
                                                    <div class="mt-3">
                                                        <div class="btn-group-vertical btn-group-sm" role="group">
                                                            <a href="{{ route('events.show', $event) }}" class="btn btn-outline-primary btn-sm">
                                                                <i class="fas fa-eye"></i> View Event
                                                            </a>
                                                            @if($event->pivot->certificate_issued)
                                                            <a href="{{ route('participant.certificates.download', $event->pivot->certificate_id) }}" class="btn btn-outline-warning btn-sm">
                                                                <i class="fas fa-download"></i> Certificate
                                                            </a>
                                                            @endif
                                                            @if($event->pivot->attended && !$event->pivot->feedback_given)
                                                            <a href="{{ route('participant.feedback.create', ['event' => $event->id]) }}" class="btn btn-outline-info btn-sm">
                                                                <i class="fas fa-comment"></i> Give Feedback
                                                            </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Additional Info -->
                                        @if($event->pivot->attended)
                                        <div class="row mt-3 pt-3 border-top">
                                            <div class="col-md-6">
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i> 
                                                    Attended on {{ $event->pivot->attended_at ? $event->pivot->attended_at->format('M d, Y H:i') : $event->event_date->format('M d, Y') }}
                                                </small>
                                            </div>
                                            <div class="col-md-6">
                                                @if($event->pivot->feedback_given)
                                                <small class="text-success">
                                                    <i class="fas fa-check me-1"></i> Feedback provided
                                                </small>
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                        <h4 class="font-futura" style="color: #000000;">No Event History</h4>
                        <p class="font-gilroy text-muted">You haven't participated in any events yet.</p>
                        <a href="{{ route('events.index') }}" class="btn btn-gold">
                            <i class="fas fa-search"></i> Browse Events
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Grid View (Hidden by default) -->
    <div id="gridContainer" class="row" style="display: none;">
        @foreach($events as $event)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="dashboard-card h-100">
                <div class="card-header d-flex justify-content-between align-items-center" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <span class="badge bg-{{ $event->pivot->attended ? 'success' : 'primary' }}">
                        {{ $event->pivot->attended ? 'Attended' : 'Registered' }}
                    </span>
                    <small class="text-muted">{{ $event->event_date->format('M d, Y') }}</small>
                </div>
                <div class="card-body">
                    @if($event->featured_image)
                    <img src="{{ Storage::url($event->featured_image) }}" alt="Event" class="img-fluid rounded mb-3" style="height: 150px; width: 100%; object-fit: cover;">
                    @endif
                    
                    <h5 class="font-futura" style="color: #000000;">{{ $event->title }}</h5>
                    <p class="font-gilroy text-muted">{{ Str::limit($event->description, 80) }}</p>
                    
                    <div class="event-details">
                        <small class="text-muted d-block">
                            <i class="fas fa-map-marker-alt me-1"></i> {{ $event->venue }}
                        </small>
                        <small class="text-muted d-block">
                            <i class="fas fa-tag me-1"></i> {{ ucfirst($event->category) }}
                        </small>
                    </div>
                </div>
                <div class="card-footer" style="background: #F8F0EB !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if($event->pivot->certificate_issued)
                            <span class="badge bg-warning">
                                <i class="fas fa-certificate"></i> Certificate
                            </span>
                            @endif
                        </div>
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('events.show', $event) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($event->pivot->certificate_issued)
                            <a href="{{ route('participant.certificates.download', $event->pivot->certificate_id) }}" class="btn btn-outline-warning btn-sm">
                                <i class="fas fa-download"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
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

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -37px;
    top: 20px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 12px;
    z-index: 1;
}

.timeline-card {
    margin-left: 20px;
}

.event-placeholder {
    min-height: 80px;
}
</style>

<script>
function toggleView(view) {
    const timelineContainer = document.getElementById('timelineContainer');
    const gridContainer = document.getElementById('gridContainer');
    const timelineBtn = document.getElementById('timelineView');
    const gridBtn = document.getElementById('gridView');
    
    if (view === 'timeline') {
        timelineContainer.style.display = 'block';
        gridContainer.style.display = 'none';
        timelineBtn.classList.add('active');
        gridBtn.classList.remove('active');
    } else {
        timelineContainer.style.display = 'none';
        gridContainer.style.display = 'flex';
        gridBtn.classList.add('active');
        timelineBtn.classList.remove('active');
    }
    
    localStorage.setItem('historyView', view);
}

function exportHistory() {
    const params = new URLSearchParams(window.location.search);
    window.open(`{{ route('participant.history.export') }}?${params.toString()}`, '_blank');
}

// Load saved view preference
document.addEventListener('DOMContentLoaded', function() {
    const savedView = localStorage.getItem('historyView');
    if (savedView) {
        toggleView(savedView);
    }
});

// Smooth scroll for timeline
document.addEventListener('DOMContentLoaded', function() {
    const timelineItems = document.querySelectorAll('.timeline-item');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateX(0)';
            }
        });
    }, {
        threshold: 0.1
    });
    
    timelineItems.forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-20px)';
        item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(item);
    });
});
</script>
@endsection
