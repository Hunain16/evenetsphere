@extends('layouts.app')

@section('title', 'Organizer Reports - Go Good Co')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Organizer Reports</h1>
            <p class="mb-0 text-muted">Detailed analytics for all event organizers</p>
        </div>
        <div>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i>Back to Reports
            </a>
            <a href="{{ route('admin.organizers.index') }}" class="btn btn-primary">
                <i class="fas fa-users me-1"></i>Manage Organizers
            </a>
        </div>
    </div>

    <!-- Organizer Statistics -->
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Events Organized</div>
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
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Organizer Performance</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="organizersTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Organizer</th>
                            <th>Email</th>
                            <th>Total Events</th>
                            <th>Completed Events</th>
                            <th>Total Registrations</th>
                            <th>Avg. Registrations/Event</th>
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
                                        @if($organizer->organized_events_count > 0)
                                        <div class="small text-success">Active</div>
                                        @else
                                        <div class="small text-muted">Inactive</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $organizer->email }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $organizer->organized_events_count }}</span>
                            </td>
                            <td>
                                <span class="badge bg-success">{{ $organizer->completed_events_count }}</span>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $organizer->total_registrations }}</span>
                            </td>
                            <td>
                                @if($organizer->organized_events_count > 0)
                                <span class="badge bg-warning">{{ number_format($organizer->total_registrations / $organizer->organized_events_count, 1) }}</span>
                                @else
                                <span class="badge bg-secondary">0</span>
                                @endif
                            </td>
                            <td>{{ $organizer->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('admin.organizers.show', $organizer) }}" class="btn btn-sm btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.users.edit', $organizer) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top Performers -->
    <div class="row">
        <!-- Most Active Organizers -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Most Active Organizers (by Events)</h6>
                </div>
                <div class="card-body">
                    @foreach($organizers->sortByDesc('organized_events_count')->take(5) as $organizer)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-primary">
                                <span class="text-white font-weight-bold">{{ $loop->iteration }}</span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="font-weight-bold">{{ $organizer->name }}</div>
                            <div class="small text-muted">{{ $organizer->email }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-weight-bold text-primary">{{ $organizer->organized_events_count }}</div>
                            <div class="small text-gray-500">events</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Highest Registration Organizers -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Highest Registration Organizers</h6>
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
                            <div class="small text-muted">{{ $organizer->email }}</div>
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
    </div>

    <!-- Performance Chart -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Organizer Performance Comparison</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="organizerChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// DataTable
$(document).ready(function() {
    $('#organizersTable').DataTable({
        "pageLength": 25,
        "order": [[ 4, "desc" ]], // Sort by total registrations
        "columnDefs": [
            { "orderable": false, "targets": 7 } // Disable sorting on Actions column
        ]
    });
});

// Organizer Performance Chart
const organizerCtx = document.getElementById('organizerChart').getContext('2d');
const topOrganizers = @json($organizers->sortByDesc('total_registrations')->take(10)->values());

const organizerChart = new Chart(organizerCtx, {
    type: 'bar',
    data: {
        labels: topOrganizers.map(org => org.name.length > 15 ? org.name.substring(0, 15) + '...' : org.name),
        datasets: [{
            label: 'Total Events',
            data: topOrganizers.map(org => org.organized_events_count),
            backgroundColor: 'rgba(78, 115, 223, 0.8)',
            borderColor: 'rgba(78, 115, 223, 1)',
            borderWidth: 1
        }, {
            label: 'Total Registrations',
            data: topOrganizers.map(org => org.total_registrations),
            backgroundColor: 'rgba(28, 200, 138, 0.8)',
            borderColor: 'rgba(28, 200, 138, 1)',
            borderWidth: 1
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
</script>
@endpush
