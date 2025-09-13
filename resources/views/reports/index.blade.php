@extends('layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                    <i class="fas fa-chart-bar" style="color: #333333;"></i> Reports & Analytics
                </h1>
                <div class="d-flex gap-2">
                    <select class="form-select" id="dateRange" onchange="updateDateRange()">
                        <option value="7" {{ ($dateRange ?? 30) == 7 ? 'selected' : '' }}>Last 7 days</option>
                        <option value="30" {{ ($dateRange ?? 30) == 30 ? 'selected' : '' }}>Last 30 days</option>
                        <option value="90" {{ ($dateRange ?? 30) == 90 ? 'selected' : '' }}>Last 90 days</option>
                        <option value="365" {{ ($dateRange ?? 30) == 365 ? 'selected' : '' }}>Last year</option>
                    </select>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-download"></i> Export
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('reports.export', 'csv') }}?type=events">
                                <i class="fas fa-calendar"></i> Events Report (CSV)
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('reports.export', 'csv') }}?type=registrations">
                                <i class="fas fa-users"></i> Registrations Report (CSV)
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('reports.export', 'csv') }}?type=attendance">
                                <i class="fas fa-check-circle"></i> Attendance Report (CSV)
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Performance Indicators -->
    <div class="row">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Events</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kpis['total_events'] ?? 0 }}</div>
                            <div class="text-xs text-muted">{{ $kpis['active_events'] ?? 0 }} active</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Registrations</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($kpis['total_registrations'] ?? 0) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Attendance Rate</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kpis['avg_attendance_rate'] ?? 0 }}%</div>
                            <div class="text-xs text-muted">{{ number_format($kpis['total_attendance'] ?? 0) }} attended</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Certificates Issued</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($kpis['total_certificates'] ?? 0) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-certificate fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Overview -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">🎯 EventSphere Core Features</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="feature-item d-flex align-items-center">
                                <div class="feature-icon me-3">
                                    <i class="fas fa-calendar text-success fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Events</h6>
                                    <div><span class="badge bg-success">✓ Active</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="feature-item d-flex align-items-center">
                                <div class="feature-icon me-3">
                                    <i class="fas fa-user-check text-success fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Attendance</h6>
                                    <div><span class="badge bg-success">✓ Active</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="feature-item d-flex align-items-center">
                                <div class="feature-icon me-3">
                                    <i class="fas fa-certificate text-success fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Certificates</h6>
                                    <div><span class="badge bg-success">✓ Active</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="feature-item d-flex align-items-center">
                                <div class="feature-icon me-3">
                                    <i class="fas fa-chart-bar text-success fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Reports</h6>
                                    <div><span class="badge bg-success">✓ Active</span></div>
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
<script>
// Date range change handler
function updateDateRange() {
    const dateRange = document.getElementById('dateRange').value;
    window.location.href = `{{ route('reports.index') }}?date_range=${dateRange}`;
}
</script>
@endpush
@endsection
