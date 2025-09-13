@extends('layouts.app')

@section('title', 'Event Calendar - EventSphere')

@push('styles')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
<style>
    body {
        background: #F8F0EB !important;
        color: #000000 !important;
        font-family: 'Gilroy', sans-serif;
    }
    
    .calendar-container {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        padding: 30px;
    }
    
    .fc {
        font-family: 'Gilroy', sans-serif;
    }
    
    .fc-event {
        border-radius: 8px;
        border: none;
        padding: 2px 6px;
        font-size: 12px;
    }
    
    .fc-daygrid-event {
        margin: 1px 0;
    }
    
    .legend {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .legend-color {
        width: 16px;
        height: 16px;
        border-radius: 4px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB; min-height: 100vh; padding: 20px;">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-3" style="color: #333; font-family: 'Futura', sans-serif;">
                <i class="fas fa-calendar-alt" style="color: #007bff;"></i> Event Calendar
            </h1>
            <p class="lead" style="color: #666;">View all events in calendar format</p>
        </div>
    </div>

    <!-- Legend -->
    <div class="row mb-4">
        <div class="col-12">
            <div style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); padding: 20px;">
                <h6 style="color: #333; margin-bottom: 15px;">Event Categories:</h6>
                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #FF6384;"></div>
                        <span>Cultural</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #36A2EB;"></div>
                        <span>Technical</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #FFCE56;"></div>
                        <span>Sports</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #4BC0C0;"></div>
                        <span>Workshop</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #9966FF;"></div>
                        <span>Annual</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #FF9F40;"></div>
                        <span>Competition</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar -->
    <div class="row">
        <div class="col-12">
            <div class="calendar-container">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>

<!-- Event Details Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventTitle">Event Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="eventDetails">
                <!-- Event details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" class="btn btn-primary" id="viewEventBtn">View Full Details</a>
            </div>
        </div>
    </div>
</div>

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        events: {!! json_encode($events) !!},
        eventClick: function(info) {
            info.jsEvent.preventDefault();
            
            // Populate modal with event details
            document.getElementById('eventTitle').textContent = info.event.title;
            document.getElementById('eventDetails').innerHTML = `
                <p><strong>Description:</strong> ${info.event.extendedProps.description || 'No description available'}</p>
                <p><strong>Venue:</strong> ${info.event.extendedProps.venue}</p>
                <p><strong>Date:</strong> ${info.event.start.toLocaleDateString()}</p>
                <p><strong>Time:</strong> ${info.event.start.toLocaleTimeString()} - ${info.event.end ? info.event.end.toLocaleTimeString() : 'N/A'}</p>
            `;
            document.getElementById('viewEventBtn').href = info.event.url;
            
            // Show modal
            new bootstrap.Modal(document.getElementById('eventModal')).show();
        },
        eventDidMount: function(info) {
            // Add tooltip
            info.el.setAttribute('title', info.event.title + ' - ' + info.event.extendedProps.venue);
        },
        height: 'auto',
        aspectRatio: 1.8,
        eventDisplay: 'block',
        dayMaxEvents: 3,
        moreLinkClick: 'popover'
    });
    
    calendar.render();
});
</script>
@endsection
