@extends('layouts.app')

@section('title', 'Organizer Details - EventSphere')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Organizer Details</h1>
            <p class="mb-0 text-muted">Detailed information and analytics for {{ $organizer->name }}</p>
        </div>
        <div>
            <a href="{{ route('admin.organizers.index') }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i>Back to Organizers
            </a>
            <a href="{{ route('admin.users.edit', $organizer) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-1"></i>Edit Organizer
            </a>
            <button class="btn btn-primary" onclick="sendMessage()">
                <i class="fas fa-envelope me-1"></i>Send Message
            </button>
        </div>
    </div>

    <!-- Organizer Profile -->
    <div class="row mb-4">
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <div class="icon-circle bg-primary mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-user text-white" style="font-size: 2rem; line-height: 80px;"></i>
                    </div>
                    <h5 class="font-weight-bold">{{ $organizer->name }}</h5>
                    <p class="text-muted">{{ $organizer->email }}</p>
                    @if($organizer->phone)
                    <p class="text-muted"><i class="fas fa-phone me-2"></i>{{ $organizer->phone }}</p>
                    @endif
                    <div class="row text-center mt-4">
                        <div class="col">
                            <div class="h5 font-weight-bold text-primary">{{ $organizer->organized_events_count }}</div>
                            <div class="small text-gray-500">Total Events</div>
                        </div>
                        <div class="col">
                            <div class="h5 font-weight-bold text-success">{{ $totalRegistrations }}</div>
                            <div class="small text-gray-500">Total Registrations</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Performance Stats -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Published Events</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $publishedEvents }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Completed Events</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $completedEvents }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Avg. Registrations</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $avgRegistrations }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Success Rate</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $successRate }}%</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-trophy fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Account Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>User ID:</strong> {{ $organizer->id }}</p>
                            <p><strong>Role:</strong> <span class="badge bg-primary">{{ ucfirst($organizer->role) }}</span></p>
                            <p><strong>Status:</strong> 
                                @if($organizer->organized_events_count > 0)
                                <span class="badge bg-success">Active</span>
                                @else
                                <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Join Date:</strong> {{ $organizer->created_at->format('M d, Y') }}</p>
                            <p><strong>Last Updated:</strong> {{ $organizer->updated_at->format('M d, Y') }}</p>
                            <p><strong>Member Since:</strong> {{ $organizer->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Events List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Organized Events ({{ $events->count() }})</h6>
            <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow">
                    <div class="dropdown-header">Filter by Status:</div>
                    <a class="dropdown-item" href="#" onclick="filterEvents('all')">All Events</a>
                    <a class="dropdown-item" href="#" onclick="filterEvents('published')">Published</a>
                    <a class="dropdown-item" href="#" onclick="filterEvents('completed')">Completed</a>
                    <a class="dropdown-item" href="#" onclick="filterEvents('cancelled')">Cancelled</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($events->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered" id="eventsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Registrations</th>
                            <th>Attendance</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                        <tr data-status="{{ $event->status }}">
                            <td>
                                <div class="font-weight-bold">{{ $event->title }}</div>
                                <div class="small text-muted">{{ Str::limit($event->description, 50) }}</div>
                            </td>
                            <td>
                                @if($event->event_date)
                                <div>{{ $event->event_date->format('M d, Y') }}</div>
                                @if($event->start_time)
                                <div class="small text-muted">{{ $event->start_time->format('g:i A') }}</div>
                                @endif
                                @else
                                <span class="text-muted">TBD</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $event->status === 'published' ? 'success' : ($event->status === 'completed' ? 'primary' : ($event->status === 'cancelled' ? 'danger' : 'warning')) }}">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $event->registrations_count }}</span>
                            </td>
                            <td>
                                <span class="badge bg-success">{{ $event->attendance_count }}</span>
                            </td>
                            <td>{{ $event->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-primary" title="View Event">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-warning" title="Edit Event">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.attendance.show', $event) }}" class="btn btn-sm btn-info" title="View Attendance">
                                        <i class="fas fa-qrcode"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-calendar-times fa-3x text-gray-300 mb-3"></i>
                <h5 class="text-gray-500">No Events Found</h5>
                <p class="text-muted">This organizer hasn't created any events yet.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Performance Chart -->
    @if($events->count() > 0)
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Event Performance Over Time</h6>
        </div>
        <div class="card-body">
            <div class="chart-area">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Message Modal -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Message to {{ $organizer->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="messageForm">
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="sendMessageSubmit()">Send Message</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// DataTable
$(document).ready(function() {
    $('#eventsTable').DataTable({
        "pageLength": 10,
        "order": [[ 5, "desc" ]], // Sort by created date
        "columnDefs": [
            { "orderable": false, "targets": 6 } // Disable sorting on Actions column
        ]
    });
});

function filterEvents(status) {
    const table = $('#eventsTable').DataTable();
    if (status === 'all') {
        table.search('').draw();
    } else {
        table.column(2).search(status).draw();
    }
}

function sendMessage() {
    new bootstrap.Modal(document.getElementById('messageModal')).show();
}

function sendMessageSubmit() {
    const form = document.getElementById('messageForm');
    // Here you would typically send the message via AJAX
    alert('Message sent successfully!');
    bootstrap.Modal.getInstance(document.getElementById('messageModal')).hide();
    form.reset();
}

@if($events->count() > 0)
// Performance Chart
const performanceCtx = document.getElementById('performanceChart').getContext('2d');
const eventTitles = @json($events->pluck('title'));
const eventRegistrations = @json($events->pluck('registrations_count'));
const eventAttendance = @json($events->pluck('attendance_count'));

const performanceChart = new Chart(performanceCtx, {
    type: 'line',
    data: {
        labels: eventTitles.map(title => title.length > 15 ? title.substring(0, 15) + '...' : title),
        datasets: [{
            label: 'Registrations',
            data: eventRegistrations,
            borderColor: 'rgb(78, 115, 223)',
            backgroundColor: 'rgba(78, 115, 223, 0.1)',
            tension: 0.3
        }, {
            label: 'Attendance',
            data: eventAttendance,
            borderColor: 'rgb(28, 200, 138)',
            backgroundColor: 'rgba(28, 200, 138, 0.1)',
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
@endif
</script>
@endpush
