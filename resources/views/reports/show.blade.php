<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Report - {{ $event->title }} - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-calendar-alt"></i> EventSphere
            </a>
            
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('events.index') }}">Events</a>
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
            </div>
            
            <div class="navbar-nav">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user"></i> {{ auth()->user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('profile.show') }}">
                            <i class="fas fa-user-circle"></i> Profile
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2><i class="fas fa-chart-line"></i> Event Report</h2>
                        <p class="text-muted mb-0">{{ $event->title }} - {{ $event->formatted_date }}</p>
                    </div>
                    <div>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Back to Reports
                        </a>
                        <button class="btn btn-primary" onclick="window.print()">
                            <i class="fas fa-print"></i> Print Report
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Event Overview -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle"></i> Event Overview</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Organizer:</strong> {{ $event->organizer->name }}</p>
                                <p><strong>Category:</strong> {{ ucfirst($event->category) }}</p>
                                <p><strong>Venue:</strong> {{ $event->venue }}</p>
                                <p><strong>Date & Time:</strong> {{ $event->formatted_date }} at {{ $event->start_time }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong> 
                                    <span class="badge {{ $event->status_badge }}">{{ ucfirst($event->status) }}</span>
                                </p>
                                <p><strong>Registration Fee:</strong> 
                                    {{ $event->registration_fee ? '$' . number_format($event->registration_fee, 2) : 'Free' }}
                                </p>
                                <p><strong>Max Participants:</strong> {{ $event->max_participants ?? 'Unlimited' }}</p>
                                <p><strong>Created:</strong> {{ $event->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                @if($event->banner_image)
                    <div class="card">
                        <img src="{{ Storage::url($event->banner_image) }}" class="card-img-top" alt="Event Banner" style="height: 200px; object-fit: cover;">
                    </div>
                @endif
            </div>
        </div>

        <!-- Key Metrics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-users fa-2x text-primary mb-2"></i>
                        <h3>{{ $stats['total_registrations'] }}</h3>
                        <p class="text-muted mb-0">Total Registrations</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                        <h3>{{ $stats['total_attendance'] }}</h3>
                        <p class="text-muted mb-0">Attended</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-percentage fa-2x text-info mb-2"></i>
                        <h3>{{ $stats['attendance_rate'] }}%</h3>
                        <p class="text-muted mb-0">Attendance Rate</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-star fa-2x text-warning mb-2"></i>
                        <h3>{{ $stats['average_rating'] ?: 'N/A' }}</h3>
                        <p class="text-muted mb-0">Average Rating</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Timeline -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-line"></i> Registration Timeline</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="registrationTimelineChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-pie"></i> Department Distribution</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="departmentChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Statistics -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-clock"></i> Registration Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <td>Confirmed Registrations</td>
                                    <td><span class="badge bg-success">{{ $stats['confirmed_registrations'] }}</span></td>
                                </tr>
                                <tr>
                                    <td>Pending Registrations</td>
                                    <td><span class="badge bg-warning">{{ $stats['pending_registrations'] }}</span></td>
                                </tr>
                                <tr>
                                    <td>Cancelled Registrations</td>
                                    <td><span class="badge bg-danger">{{ $stats['cancelled_registrations'] }}</span></td>
                                </tr>
                                <tr>
                                    <td>Waitlist Count</td>
                                    <td><span class="badge bg-secondary">{{ $stats['waitlist_count'] }}</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-dollar-sign"></i> Financial Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <td>Registration Fee</td>
                                    <td>${{ number_format($event->registration_fee ?? 0, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Total Revenue</td>
                                    <td><strong>${{ number_format($stats['total_revenue'], 2) }}</strong></td>
                                </tr>
                                <tr>
                                    <td>Paid Registrations</td>
                                    <td>{{ $stats['paid_registrations'] }}</td>
                                </tr>
                                <tr>
                                    <td>Pending Payments</td>
                                    <td>{{ $stats['pending_payments'] }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feedback Summary -->
        @if($stats['total_feedback'] > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-comments"></i> Feedback Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h2 class="text-warning">{{ $stats['average_rating'] }}</h2>
                                        <div class="mb-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $stats['average_rating'])
                                                    <i class="fas fa-star text-warning"></i>
                                                @else
                                                    <i class="far fa-star text-muted"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <p class="text-muted">{{ $stats['total_feedback'] }} reviews</p>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6>Rating Distribution</h6>
                                    @for($i = 5; $i >= 1; $i--)
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="me-2">{{ $i }} <i class="fas fa-star text-warning"></i></span>
                                            <div class="progress flex-grow-1 me-2" style="height: 20px;">
                                                @php
                                                    $percentage = $stats['total_feedback'] > 0 ? 
                                                                 ($stats['rating_distribution'][$i] / $stats['total_feedback']) * 100 : 0;
                                                @endphp
                                                <div class="progress-bar bg-warning" style="width: {{ $percentage }}%"></div>
                                            </div>
                                            <span class="text-muted">{{ $stats['rating_distribution'][$i] }}</span>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Recent Feedback -->
        @if($recentFeedback->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-quote-left"></i> Recent Feedback</h5>
                        </div>
                        <div class="card-body">
                            @foreach($recentFeedback as $feedback)
                                <div class="border-bottom pb-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="mb-1">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $feedback->rating)
                                                        <i class="fas fa-star text-warning"></i>
                                                    @else
                                                        <i class="far fa-star text-muted"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            @if($feedback->comment)
                                                <p class="mb-1">{{ $feedback->comment }}</p>
                                            @endif
                                            <small class="text-muted">{{ $feedback->display_name }}</small>
                                        </div>
                                        <small class="text-muted">{{ $feedback->created_at->format('M d, Y') }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Export Options -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-download"></i> Export Options</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ route('reports.export-event', ['event' => $event, 'format' => 'pdf']) }}" 
                                   class="btn btn-outline-danger w-100 mb-2">
                                    <i class="fas fa-file-pdf"></i> Export as PDF
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('reports.export-event', ['event' => $event, 'format' => 'excel']) }}" 
                                   class="btn btn-outline-success w-100 mb-2">
                                    <i class="fas fa-file-excel"></i> Export as Excel
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('reports.export-event', ['event' => $event, 'format' => 'csv']) }}" 
                                   class="btn btn-outline-primary w-100 mb-2">
                                    <i class="fas fa-file-csv"></i> Export as CSV
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Registration Timeline Chart
        const timelineCtx = document.getElementById('registrationTimelineChart').getContext('2d');
        new Chart(timelineCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData['timeline']['labels']) !!},
                datasets: [{
                    label: 'Daily Registrations',
                    data: {!! json_encode($chartData['timeline']['data']) !!},
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Department Distribution Chart
        const deptCtx = document.getElementById('departmentChart').getContext('2d');
        new Chart(deptCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartData['departments']['labels']) !!},
                datasets: [{
                    data: {!! json_encode($chartData['departments']['data']) !!},
                    backgroundColor: [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0',
                        '#9966FF',
                        '#FF9F40',
                        '#FF6384',
                        '#C9CBCF'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>

    <style>
        @media print {
            .btn, .navbar, .card-header .btn {
                display: none !important;
            }
            .container {
                max-width: 100% !important;
            }
        }
    </style>
</body>
</html>
