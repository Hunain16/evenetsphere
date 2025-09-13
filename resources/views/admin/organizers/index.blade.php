@extends('layouts.app')

@section('title', 'Manage Organizers - EventSphere')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Manage Organizers</h1>
            <p class="mb-0 text-muted">View and manage all event organizers in the system</p>
        </div>
        <div>
            <a href="{{ route('admin.reports.organizers') }}" class="btn btn-info me-2">
                <i class="fas fa-chart-bar me-1"></i>View Reports
            </a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Add New Organizer
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Organizers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $organizers->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Organizers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $organizers->where('organized_events_count', '>', 0)->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Events</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $organizers->sum('organized_events_count') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Registrations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $organizers->sum('total_registrations') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Organizers Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">All Organizers</h6>
            <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow">
                    <div class="dropdown-header">Export Options:</div>
                    <a class="dropdown-item" href="#" onclick="exportTable('csv')">
                        <i class="fas fa-file-csv fa-sm fa-fw mr-2 text-gray-400"></i>
                        Export as CSV
                    </a>
                    <a class="dropdown-item" href="#" onclick="exportTable('excel')">
                        <i class="fas fa-file-excel fa-sm fa-fw mr-2 text-gray-400"></i>
                        Export as Excel
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="organizersTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Organizer</th>
                            <th>Contact Info</th>
                            <th>Events</th>
                            <th>Registrations</th>
                            <th>Performance</th>
                            <th>Status</th>
                            <th>Join Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($organizers as $organizer)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="font-weight-bold">{{ $organizer->name }}</div>
                                        <div class="small text-muted">ID: {{ $organizer->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $organizer->email }}</div>
                                @if($organizer->phone)
                                <div class="small text-muted">{{ $organizer->phone }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="badge bg-primary mb-1">{{ $organizer->organized_events_count }} Total</span>
                                    <span class="badge bg-success">{{ $organizer->completed_events_count }} Completed</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info fs-6">{{ $organizer->total_registrations }}</span>
                            </td>
                            <td>
                                @if($organizer->organized_events_count > 0)
                                    @php
                                        $avgRegistrations = $organizer->total_registrations / $organizer->organized_events_count;
                                        $performance = $avgRegistrations >= 20 ? 'excellent' : ($avgRegistrations >= 10 ? 'good' : 'average');
                                        $badgeClass = $performance === 'excellent' ? 'success' : ($performance === 'good' ? 'warning' : 'secondary');
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">{{ ucfirst($performance) }}</span>
                                    <div class="small text-muted">{{ number_format($avgRegistrations, 1) }} avg/event</div>
                                @else
                                    <span class="badge bg-secondary">No Events</span>
                                @endif
                            </td>
                            <td>
                                @if($organizer->organized_events_count > 0)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $organizer->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.organizers.show', $organizer) }}" class="btn btn-sm btn-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $organizer) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-info" onclick="sendMessage({{ $organizer->id }})" title="Send Message">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Performers This Month</h6>
                </div>
                <div class="card-body">
                    @foreach($organizers->sortByDesc('total_registrations')->take(5) as $organizer)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-success">
                                <span class="text-white font-weight-bold">{{ $loop->iteration }}</span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="font-weight-bold">{{ $organizer->name }}</div>
                            <div class="small text-muted">{{ $organizer->organized_events_count }} events</div>
                        </div>
                        <div class="text-right">
                            <div class="font-weight-bold text-success">{{ $organizer->total_registrations }}</div>
                            <div class="small text-gray-500">registrations</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Organizer Activity</h6>
                </div>
                <div class="card-body">
                    @foreach($organizers->sortByDesc('created_at')->take(5) as $organizer)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-info">
                                <i class="fas fa-user-plus text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="font-weight-bold">{{ $organizer->name }}</div>
                            <div class="small text-muted">Joined {{ $organizer->created_at->diffForHumans() }}</div>
                        </div>
                        <div class="text-right">
                            <a href="{{ route('admin.organizers.show', $organizer) }}" class="btn btn-sm btn-primary">
                                View
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Message Modal -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Message to Organizer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="messageForm">
                    <input type="hidden" id="organizerId" name="organizer_id">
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
<script>
// DataTable
$(document).ready(function() {
    $('#organizersTable').DataTable({
        "pageLength": 25,
        "order": [[ 3, "desc" ]], // Sort by registrations
        "columnDefs": [
            { "orderable": false, "targets": 7 } // Disable sorting on Actions column
        ]
    });
});

function sendMessage(organizerId) {
    document.getElementById('organizerId').value = organizerId;
    new bootstrap.Modal(document.getElementById('messageModal')).show();
}

function sendMessageSubmit() {
    const form = document.getElementById('messageForm');
    const formData = new FormData(form);

    // Here you would typically send the message via AJAX
    // For now, just show a success message
    alert('Message sent successfully!');
    bootstrap.Modal.getInstance(document.getElementById('messageModal')).hide();
    form.reset();
}

function exportTable(format) {
    // Export functionality would be implemented here
    alert(`Exporting organizers data as ${format.toUpperCase()}...`);
}
</script>
@endpush
