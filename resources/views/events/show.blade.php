@extends('layouts.public')

@section('title', $event->title . ' - EventSphere')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
    /* Override Two Good Co CSS for scrolling */
    html, body {
        background: #F8F0EB !important;
        color: #000000 !important;
        font-family: 'Gilroy', sans-serif;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        height: auto !important;
        min-height: 100vh;
        position: relative !important;
    }

    #main {
        overflow-y: auto !important;
        overflow-x: hidden !important;
        height: auto !important;
        min-height: 100vh;
        position: relative !important;
    }

    /* Override any fixed positioning that might interfere */
    #page1, #page3, #page4, #page5, .page6, .page7 {
        position: relative !important;
        overflow: visible !important;
        height: auto !important;
        min-height: auto !important;
    }

    #scroller {
        overflow: visible !important;
    }

    .event-container {
        background: #F8F0EB !important;
        color: #000000 !important;
        min-height: 100vh;
        padding: 2rem 0;
        overflow-y: auto !important;
        position: relative !important;
    }
    .event-card {
        background: #F8F0EB !important;
        border: 1px solid #d3d3d3;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 2rem;
    }
    .event-header {
        background: linear-gradient(135deg, #333333 0%, #000000 100%);
        color: #F8F0EB;
        padding: 2rem;
        text-align: center;
    }
    .event-title {
        font-family: 'Futura', sans-serif;
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 1rem;
        color: #F8F0EB !important;
    }
    .event-meta {
        display: flex;
        justify-content: center;
        gap: 2rem;
        flex-wrap: wrap;
        margin-top: 1rem;
    }
    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #F8F0EB;
        font-family: 'Gilroy', sans-serif;
    }
    .event-content {
        padding: 2rem;
        background: #F8F0EB !important;
        color: #000000 !important;
    }
    .section-title {
        font-family: 'Futura', sans-serif;
        font-size: 1.5rem;
        color: #000000 !important;
        margin-bottom: 1rem;
        border-bottom: 2px solid #333333;
        padding-bottom: 0.5rem;
    }
    .btn-primary-custom {
        background: #333333;
        color: #F8F0EB;
        border: none;
        border-radius: 25px;
        padding: 12px 30px;
        font-family: 'Gilroy', sans-serif;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-primary-custom:hover {
        background: #000000;
        color: #F8F0EB;
        transform: translateY(-2px);
    }
    .btn-outline-custom {
        background: transparent;
        color: #333333;
        border: 2px solid #333333;
        border-radius: 25px;
        padding: 12px 30px;
        font-family: 'Gilroy', sans-serif;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-outline-custom:hover {
        background: #333333;
        color: #F8F0EB;
        transform: translateY(-2px);
    }
    .info-card {
        background: #F8F0EB !important;
        border: 1px solid #d3d3d3;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    .info-card h6 {
        color: #000000 !important;
        font-family: 'Futura', sans-serif;
        margin-bottom: 0.5rem;
    }
    .info-card p {
        color: #666666 !important;
        margin: 0;
    }
    .badge-custom {
        background: #333333;
        color: #F8F0EB;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-family: 'Gilroy', sans-serif;
        font-weight: 500;
    }

    /* Ensure smooth scrolling */
    * {
        scroll-behavior: smooth;
    }

    /* Make sure container allows scrolling */
    .container {
        max-height: none !important;
        overflow: visible !important;
    }

    /* Fix any locomotive scroll interference */
    [data-scroll-container] {
        overflow: visible !important;
        height: auto !important;
    }
</style>
@endpush

@section('content')
<div class="event-container">
    <div class="container">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Event Header -->
        <div class="event-card">
            <div class="event-header">
                <h1 class="event-title">{{ $event->title }}</h1>
                <div class="event-meta">
                    <div class="meta-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span>{{ $event->event_date ? $event->event_date->format('M d, Y') : 'TBD' }}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-clock"></i>
                        <span>{{ $event->start_time ? $event->start_time->format('g:i A') : 'TBD' }}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ $event->venue }}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-users"></i>
                        <span>{{ $event->registered_count }}/{{ $event->max_participants }} participants</span>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="badge-custom me-2">{{ ucfirst($event->status) }}</span>
                    <span class="badge-custom me-2">{{ ucfirst($event->category) }}</span>
                    @if($event->is_featured)
                        <span class="badge-custom">Featured</span>
                    @endif
                </div>
            </div>

            <div class="event-content">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Event Banner -->
                        @if($event->banner_image)
                            <div class="mb-4">
                                <img src="{{ Storage::url($event->banner_image) }}" class="img-fluid rounded" alt="{{ $event->title }}" style="width: 100%; height: 300px; object-fit: cover; border-radius: 15px;">
                            </div>
                        @endif

                        <!-- Event Description -->
                        <div class="mb-4">
                            <h3 class="section-title">About This Event</h3>
                            <div style="color: #000000; font-family: 'Gilroy', sans-serif; line-height: 1.6;">
                                {!! nl2br(e($event->description)) !!}
                            </div>
                        </div>
                        @if($event->requirements)
                            <div class="mb-4">
                                <h3 class="section-title">Requirements</h3>
                                <div style="color: #000000; font-family: 'Gilroy', sans-serif; line-height: 1.6;">
                                    {!! nl2br(e($event->requirements)) !!}
                                </div>
                            </div>
                        @endif

                        @if($event->tags && count($event->tags) > 0)
                            <div class="mb-4">
                                <h3 class="section-title">Tags</h3>
                                <div>
                                    @foreach($event->tags as $tag)
                                        <span class="badge-custom me-2 mb-2">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <!-- Event Info Sidebar -->
                        <div class="info-card">
                            <h6><i class="fas fa-info-circle"></i> Event Details</h6>
                            <div class="mb-2">
                                <strong>Organizer:</strong><br>
                                <span>{{ $event->organizer->name }}</span>
                            </div>
                            <div class="mb-2">
                                <strong>Category:</strong><br>
                                <span>{{ ucfirst($event->category) }}</span>
                            </div>
                            @if($event->registration_fee > 0)
                                <div class="mb-2">
                                    <strong>Registration Fee:</strong><br>
                                    <span>₹{{ number_format($event->registration_fee, 2) }}</span>
                                </div>
                            @else
                                <div class="mb-2">
                                    <strong>Registration:</strong><br>
                                    <span class="text-success">Free</span>
                                </div>
                            @endif
                            @if($event->registration_deadline)
                                <div class="mb-2">
                                    <strong>Registration Deadline:</strong><br>
                                    <span>{{ $event->registration_deadline->format('M d, Y') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Registration Actions -->
                        <div class="info-card">
                            <h6><i class="fas fa-ticket-alt"></i> Registration</h6>
                            @auth
                                @if($isRegistered)
                                    <div class="alert alert-success" style="background: rgba(40, 167, 69, 0.1); border: 2px solid #28a745; color: #28a745; border-radius: 10px;">
                                        <i class="fas fa-check-circle"></i> You are registered for this event!
                                    </div>
                                    <form method="POST" action="{{ route('events.cancel', $event) }}" class="mb-3">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-custom w-100"
                                                onclick="return confirm('Are you sure you want to cancel your registration?')">
                                            <i class="fas fa-times"></i> Cancel Registration
                                        </button>
                                    </form>
                                    <a href="{{ route('registrations.my-registrations') }}" class="btn btn-primary-custom w-100 mb-3">
                                        <i class="fas fa-qrcode"></i> View QR Code
                                    </a>

                                    <!-- Calendar Integration -->
                                    <div class="mb-3">
                                        <h6 style="color: #000000; font-family: 'Futura', sans-serif;">Add to Calendar</h6>
                                        <div class="row">
                                            <div class="col-6 mb-2">
                                                <button class="btn btn-outline-custom btn-sm w-100" onclick="addToGoogleCalendar()">
                                                    <i class="fab fa-google"></i> Google
                                                </button>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <button class="btn btn-outline-custom btn-sm w-100" onclick="addToOutlookCalendar()">
                                                    <i class="fab fa-microsoft"></i> Outlook
                                                </button>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <button class="btn btn-outline-custom btn-sm w-100" onclick="downloadICS()">
                                                    <i class="fas fa-download"></i> ICS
                                                </button>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <button class="btn btn-outline-custom btn-sm w-100" onclick="addToYahooCalendar()">
                                                    <i class="fab fa-yahoo"></i> Yahoo
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    @if($event->isRegistrationOpen())
                                        <div class="text-center mb-3">
                                            <h5 style="color: #28a745; font-family: 'Futura', sans-serif;">{{ $event->available_slots }} slots available</h5>
                                        </div>
                                        <form method="POST" action="{{ route('events.register', $event) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-primary-custom w-100 mb-3">
                                                <i class="fas fa-user-plus"></i> Register Now
                                            </button>
                                        </form>

                                        <!-- Calendar Integration -->
                                        <div class="mb-3">
                                            <h6 style="color: #000000; font-family: 'Futura', sans-serif;">Add to Calendar</h6>
                                            <div class="row">
                                                <div class="col-6 mb-2">
                                                    <button class="btn btn-outline-custom btn-sm w-100" onclick="addToGoogleCalendar()">
                                                        <i class="fab fa-google"></i> Google
                                                    </button>
                                                </div>
                                                <div class="col-6 mb-2">
                                                    <button class="btn btn-outline-custom btn-sm w-100" onclick="addToOutlookCalendar()">
                                                        <i class="fab fa-microsoft"></i> Outlook
                                                    </button>
                                                </div>
                                                <div class="col-6 mb-2">
                                                    <button class="btn btn-outline-custom btn-sm w-100" onclick="downloadICS()">
                                                        <i class="fas fa-download"></i> ICS
                                                    </button>
                                                </div>
                                                <div class="col-6 mb-2">
                                                    <button class="btn btn-outline-custom btn-sm w-100" onclick="addToYahooCalendar()">
                                                        <i class="fab fa-yahoo"></i> Yahoo
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-warning" style="background: rgba(255, 193, 7, 0.1); border: 2px solid #ffc107; color: #856404; border-radius: 10px;">
                                            <i class="fas fa-exclamation-triangle"></i> Registration is closed
                                        </div>
                                    @endif
                                @endif
                            @else
                                <div class="alert alert-info" style="background: rgba(23, 162, 184, 0.1); border: 2px solid #17a2b8; color: #0c5460; border-radius: 10px;">
                                    <i class="fas fa-info-circle"></i> Please login to register for this event
                                </div>
                                <a href="{{ route('login') }}" class="btn btn-primary-custom w-100">
                                    <i class="fas fa-sign-in-alt"></i> Login to Register
                                </a>
                            @endauth

                            @if($event->registration_deadline)
                                <div class="mt-3">
                                    <small style="color: #666666;">
                                        <i class="fas fa-clock"></i> Registration deadline:
                                        {{ $event->registration_deadline ? $event->registration_deadline->format('M d, Y h:i A') : 'Not specified' }}
                                    </small>
                                </div>
                            @endif
                        </div>

                        <!-- Social Sharing -->
                        <div class="info-card">
                            <h6><i class="fas fa-share-alt"></i> Share This Event</h6>
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <button class="btn btn-outline-custom btn-sm w-100" onclick="shareOnFacebook()">
                                        <i class="fab fa-facebook"></i> Facebook
                                    </button>
                                </div>
                                <div class="col-6 mb-2">
                                    <button class="btn btn-outline-custom btn-sm w-100" onclick="shareOnTwitter()">
                                        <i class="fab fa-twitter"></i> Twitter
                                    </button>
                                </div>
                                <div class="col-6 mb-2">
                                    <button class="btn btn-outline-custom btn-sm w-100" onclick="shareOnLinkedIn()">
                                        <i class="fab fa-linkedin"></i> LinkedIn
                                    </button>
                                </div>
                                <div class="col-6 mb-2">
                                    <button class="btn btn-outline-custom btn-sm w-100" onclick="shareOnWhatsApp()">
                                        <i class="fab fa-whatsapp"></i> WhatsApp
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Disable Locomotive Scroll for this page to allow normal scrolling
    document.addEventListener('DOMContentLoaded', function() {
        // Remove locomotive scroll attributes
        const main = document.querySelector('#main');
        if (main) {
            main.removeAttribute('data-scroll-container');
            main.style.transform = 'none';
            main.style.overflow = 'visible';
            main.style.height = 'auto';
        }

        // Remove scroll attributes from all elements
        const scrollElements = document.querySelectorAll('[data-scroll]');
        scrollElements.forEach(el => {
            el.removeAttribute('data-scroll');
            el.removeAttribute('data-scroll-speed');
            el.removeAttribute('data-scroll-direction');
        });

        // Ensure body can scroll normally
        document.body.style.overflow = 'auto';
        document.documentElement.style.overflow = 'auto';

        // Kill any existing locomotive scroll instance
        if (window.locoScroll) {
            window.locoScroll.destroy();
        }
    });
</script>
<script>
    // Event data for calendar integration
    const eventData = {
        title: "{{ $event->title }}",
        startDate: "{{ $event->event_date ? $event->event_date->format('Y-m-d') : '' }}",
        startTime: "{{ $event->start_time ? $event->start_time->format('H:i') : '09:00' }}",
        endTime: "{{ $event->end_time ? $event->end_time->format('H:i') : '17:00' }}",
        description: "{{ strip_tags($event->description) }}",
        location: "{{ $event->venue }}",
        url: "{{ url()->current() }}"
    };

    // Calendar Integration Functions
    function addToGoogleCalendar() {
        if (!eventData.startDate) {
            alert('Event date is not available');
            return;
        }

        const startDateTime = eventData.startDate + 'T' + eventData.startTime + ':00';
        const endDateTime = eventData.startDate + 'T' + eventData.endTime + ':00';

        const googleUrl = `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(eventData.title)}&dates=${startDateTime.replace(/[-:]/g, '')}/${endDateTime.replace(/[-:]/g, '')}&details=${encodeURIComponent(eventData.description)}&location=${encodeURIComponent(eventData.location)}`;

        window.open(googleUrl, '_blank');
    }

    function addToOutlookCalendar() {
        if (!eventData.startDate) {
            alert('Event date is not available');
            return;
        }

        const startDateTime = eventData.startDate + 'T' + eventData.startTime;
        const endDateTime = eventData.startDate + 'T' + eventData.endTime;

        const outlookUrl = `https://outlook.live.com/calendar/0/deeplink/compose?subject=${encodeURIComponent(eventData.title)}&startdt=${startDateTime}&enddt=${endDateTime}&body=${encodeURIComponent(eventData.description)}&location=${encodeURIComponent(eventData.location)}`;

        window.open(outlookUrl, '_blank');
    }

    function addToYahooCalendar() {
        if (!eventData.startDate) {
            alert('Event date is not available');
            return;
        }

        const startDateTime = eventData.startDate.replace(/-/g, '') + 'T' + eventData.startTime.replace(':', '') + '00';

        const yahooUrl = `https://calendar.yahoo.com/?v=60&view=d&type=20&title=${encodeURIComponent(eventData.title)}&st=${startDateTime}&dur=0200&desc=${encodeURIComponent(eventData.description)}&in_loc=${encodeURIComponent(eventData.location)}`;

        window.open(yahooUrl, '_blank');
    }

    function downloadICS() {
        window.location.href = "{{ route('calendar.ics', $event->id) }}";
    }

    // Social Sharing Functions
    function shareOnFacebook() {
        const facebookUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(eventData.url)}`;
        window.open(facebookUrl, '_blank', 'width=600,height=400');
    }

    function shareOnTwitter() {
        const twitterText = `Check out this event: ${eventData.title}`;
        const twitterUrl = `https://twitter.com/intent/tweet?text=${encodeURIComponent(twitterText)}&url=${encodeURIComponent(eventData.url)}`;
        window.open(twitterUrl, '_blank', 'width=600,height=400');
    }

    function shareOnLinkedIn() {
        const linkedInUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(eventData.url)}`;
        window.open(linkedInUrl, '_blank', 'width=600,height=400');
    }

    function shareOnWhatsApp() {
        const whatsappText = `Check out this event: ${eventData.title} - ${eventData.url}`;
        const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(whatsappText)}`;
        window.open(whatsappUrl, '_blank');
    }
</script>
@endpush
@endsection


