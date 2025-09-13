@extends('layouts.public')

@section('title', 'Add to Calendar - ' . $event->title)

@push('styles')
<style>
    .calendar-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 20px;
        transition: transform 0.3s ease;
    }
    
    .calendar-card:hover {
        transform: translateY(-5px);
    }
    
    .calendar-provider {
        display: flex;
        align-items: center;
        padding: 20px;
        text-decoration: none;
        color: inherit;
        border-bottom: 1px solid #f0f0f0;
        transition: background-color 0.3s ease;
    }
    
    .calendar-provider:hover {
        background-color: #f8f9fa;
        text-decoration: none;
        color: inherit;
    }
    
    .calendar-provider:last-child {
        border-bottom: none;
    }
    
    .calendar-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 24px;
        color: white;
    }
    
    .google { background: linear-gradient(135deg, #4285f4, #34a853); }
    .outlook { background: linear-gradient(135deg, #0078d4, #106ebe); }
    .yahoo { background: linear-gradient(135deg, #6001d2, #410093); }
    .ics { background: linear-gradient(135deg, #6c757d, #495057); }
    
    .event-details {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 30px;
    }
    
    .detail-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .detail-item:last-child {
        margin-bottom: 0;
    }
    
    .detail-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: #007bff;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }
    
    .share-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }
    
    .share-btn {
        padding: 8px 15px;
        border-radius: 20px;
        text-decoration: none;
        color: white;
        font-size: 14px;
        transition: transform 0.2s ease;
    }
    
    .share-btn:hover {
        transform: translateY(-2px);
        text-decoration: none;
        color: white;
    }
    
    .share-facebook { background: #1877f2; }
    .share-twitter { background: #1da1f2; }
    .share-linkedin { background: #0077b5; }
    .share-whatsapp { background: #25d366; }
</style>
@endpush

@section('content')
<div class="container mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Events</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></li>
                    <li class="breadcrumb-item active">Add to Calendar</li>
                </ol>
            </nav>
            
            <h1 class="h2 mb-3">📅 Add to Calendar</h1>
            <p class="text-muted">Choose your preferred calendar application to add this event</p>
        </div>
    </div>

    <div class="row">
        <!-- Event Details -->
        <div class="col-md-4">
            <div class="event-details">
                <h5 class="mb-3">{{ $event->title }}</h5>
                
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div>
                        <strong>Date & Time</strong><br>
                        <span class="text-muted">{{ $event->event_date ? $event->event_date->format('M j, Y') : 'TBD' }}{{ $event->start_time ? ' at ' . $event->start_time->format('g:i A') : '' }}</span>
                    </div>
                </div>
                
                @if($event->venue)
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <strong>Venue</strong><br>
                        <span class="text-muted">{{ $event->venue }}</span>
                    </div>
                </div>
                @endif
                
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <strong>Organizer</strong><br>
                        <span class="text-muted">{{ $event->organizer->name }}</span>
                    </div>
                </div>
                
                @if($event->description)
                <div class="detail-item">
                    <div class="detail-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div>
                        <strong>Description</strong><br>
                        <span class="text-muted">{{ \Str::limit(strip_tags($event->description), 100) }}</span>
                    </div>
                </div>
                @endif
            </div>

            <!-- Share Event -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-share-alt"></i> Share Event</h6>
                </div>
                <div class="card-body">
                    <div class="share-buttons">
                        <a href="#" class="share-btn share-facebook" onclick="shareEvent('facebook')">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="#" class="share-btn share-twitter" onclick="shareEvent('twitter')">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="#" class="share-btn share-linkedin" onclick="shareEvent('linkedin')">
                            <i class="fab fa-linkedin-in"></i> LinkedIn
                        </a>
                        <a href="#" class="share-btn share-whatsapp" onclick="shareEvent('whatsapp')">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar Options -->
        <div class="col-md-8">
            <div class="calendar-card">
                <a href="{{ $calendarUrls['google'] }}" target="_blank" class="calendar-provider" onclick="trackCalendarAdd('google')">
                    <div class="calendar-icon google">
                        <i class="fab fa-google"></i>
                    </div>
                    <div>
                        <h5 class="mb-1">Google Calendar</h5>
                        <p class="mb-0 text-muted">Add to your Google Calendar account</p>
                    </div>
                </a>
                
                <a href="{{ $calendarUrls['outlook'] }}" target="_blank" class="calendar-provider" onclick="trackCalendarAdd('outlook')">
                    <div class="calendar-icon outlook">
                        <i class="fab fa-microsoft"></i>
                    </div>
                    <div>
                        <h5 class="mb-1">Outlook Calendar</h5>
                        <p class="mb-0 text-muted">Add to your Outlook or Office 365 calendar</p>
                    </div>
                </a>
                
                <a href="{{ $calendarUrls['yahoo'] }}" target="_blank" class="calendar-provider" onclick="trackCalendarAdd('yahoo')">
                    <div class="calendar-icon yahoo">
                        <i class="fab fa-yahoo"></i>
                    </div>
                    <div>
                        <h5 class="mb-1">Yahoo Calendar</h5>
                        <p class="mb-0 text-muted">Add to your Yahoo Calendar account</p>
                    </div>
                </a>
                
                <a href="{{ $calendarUrls['ics'] }}" class="calendar-provider" onclick="trackCalendarAdd('ics')">
                    <div class="calendar-icon ics">
                        <i class="fas fa-download"></i>
                    </div>
                    <div>
                        <h5 class="mb-1">Download ICS File</h5>
                        <p class="mb-0 text-muted">Download calendar file for other applications</p>
                    </div>
                </a>
            </div>

            <!-- Instructions -->
            <div class="alert alert-info">
                <h6><i class="fas fa-info-circle"></i> How it works:</h6>
                <ul class="mb-0">
                    <li>Click on your preferred calendar provider above</li>
                    <li>You'll be redirected to add the event to your calendar</li>
                    <li>The event details will be automatically filled in</li>
                    <li>You can modify the details before saving if needed</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function trackCalendarAdd(provider) {
    // Track calendar addition
    fetch(`{{ route('calendar.urls', $event) }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            provider: provider,
            event_id: {{ $event->id }}
        })
    }).catch(console.error);
}

function shareEvent(platform) {
    fetch(`{{ route('social.share-urls', $event) }}`)
        .then(response => response.json())
        .then(data => {
            if (data[platform]) {
                window.open(data[platform], '_blank', 'width=600,height=400');
                
                // Track share
                fetch(`{{ route('social.track-share', $event) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        platform: platform
                    })
                }).catch(console.error);
            }
        })
        .catch(console.error);
}
</script>
@endpush
@endsection
