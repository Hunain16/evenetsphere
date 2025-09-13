<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details - {{ $registration->event->title }} - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body style="background: #F8F0EB !important; color: #000000 !important;">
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
                    <h2><i class="fas fa-user-check"></i> Registration Details</h2>
                    <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Registrations
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Registration Information -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle"></i> Registration Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Participant Details</h6>
                                <p><strong>Name:</strong> {{ $registration->user->name }}</p>
                                <p><strong>Email:</strong> {{ $registration->user->email }}</p>
                                <p><strong>Mobile:</strong> {{ $registration->user->mobile ?? 'Not provided' }}</p>
                                <p><strong>Department:</strong> {{ $registration->user->department ?? 'Not provided' }}</p>
                                <p><strong>Enrollment No:</strong> {{ $registration->user->enrollment_no ?? 'Not provided' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Registration Details</h6>
                                <p><strong>Registration Date:</strong> {{ $registration->created_at->format('M d, Y g:i A') }}</p>
                                <p><strong>Status:</strong> 
                                    <span class="badge {{ $registration->status_badge }}">
                                        {{ ucfirst($registration->status) }}
                                    </span>
                                </p>
                                <p><strong>Payment Status:</strong> 
                                    <span class="badge {{ $registration->payment_status_badge }}">
                                        {{ ucfirst($registration->payment_status) }}
                                    </span>
                                </p>
                                @if($registration->payment_amount)
                                    <p><strong>Payment Amount:</strong> ${{ number_format($registration->payment_amount, 2) }}</p>
                                @endif
                                @if($registration->payment_date)
                                    <p><strong>Payment Date:</strong> {{ $registration->payment_date->format('M d, Y g:i A') }}</p>
                                @endif
                            </div>
                        </div>

                        @if($registration->special_requirements)
                            <hr>
                            <h6>Special Requirements</h6>
                            <p>{{ $registration->special_requirements }}</p>
                        @endif
                    </div>
                </div>

                <!-- Event Information -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-calendar"></i> Event Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Event:</strong> {{ $registration->event->title }}</p>
                                <p><strong>Date:</strong> {{ $registration->event->event_date ? $registration->event->event_date->format('M d, Y') : 'No date' }}</p>
                                <p><strong>Time:</strong> {{ $registration->event->start_time }} - {{ $registration->event->end_time ?? 'TBD' }}</p>
                                <p><strong>Venue:</strong> {{ $registration->event->location }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Category:</strong> {{ ucfirst($registration->event->category) }}</p>
                                <p><strong>Organizer:</strong> {{ $registration->event->organizer->name }}</p>
                                @if($registration->event->registration_fee)
                                    <p><strong>Registration Fee:</strong> ${{ number_format($registration->event->registration_fee, 2) }}</p>
                                @endif
                                @if($registration->event->max_participants)
                                    <p><strong>Max Participants:</strong> {{ $registration->event->max_participants }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Information -->
                @if($attendance)
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5><i class="fas fa-user-check"></i> Attendance Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Status:</strong>
                                        <span class="badge {{ $attendance->attended ? 'bg-success' : 'bg-danger' }}">
                                            {{ $attendance->attended ? 'Present' : 'Absent' }}
                                        </span>
                                    </p>
                                    @if($attendance->check_in_time)
                                        <p><strong>Check-in Time:</strong> {{ $attendance->check_in_time->format('M d, Y g:i A') }}</p>
                                    @endif
                                    @if($attendance->check_out_time)
                                        <p><strong>Check-out Time:</strong> {{ $attendance->check_out_time->format('M d, Y g:i A') }}</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    @if($attendance->duration)
                                        <p><strong>Duration:</strong> {{ $attendance->duration }}</p>
                                    @endif
                                    @if($attendance->notes)
                                        <p><strong>Notes:</strong> {{ $attendance->notes }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Actions Sidebar -->
            <div class="col-md-4">
                <!-- QR Code -->
                @if($registration->qr_code)
                    <div class="card">
                        <div class="card-header">
                            <h6><i class="fas fa-qrcode"></i> QR Code</h6>
                        </div>
                        <div class="card-body text-center">
                            <div id="qrCodeContainer"></div>
                            <p class="text-muted mt-2">Scan this code for attendance</p>
                        </div>
                    </div>
                @endif

                <!-- Actions -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6><i class="fas fa-cogs"></i> Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if($registration->status === 'pending')
                                <form method="POST" action="{{ route('registrations.confirm', $registration) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-check"></i> Confirm Registration
                                    </button>
                                </form>
                            @endif

                            @if($registration->status === 'confirmed' && (!$registration->attendance || !$registration->attendance->attended))
                                <form method="POST" action="{{ route('events.attendance.mark', $registration->event) }}">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $registration->user_id }}">
                                    <input type="hidden" name="attended" value="1">
                                    <button type="submit" class="btn btn-info w-100">
                                        <i class="fas fa-user-check"></i> Mark as Present
                                    </button>
                                </form>
                            @endif

                            @if($registration->user_id === auth()->id())
                                <a href="{{ route('registrations.qr-code', $registration) }}"
                                   class="btn btn-outline-info w-100">
                                    <i class="fas fa-qrcode"></i> Download QR Code
                                </a>
                            @endif

                            <hr>

                            <form method="POST" action="{{ route('registrations.admin-cancel', $registration) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100"
                                        onclick="return confirm('Are you sure you want to cancel this registration?')">
                                    <i class="fas fa-times"></i> Cancel Registration
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Registration Timeline -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6><i class="fas fa-history"></i> Timeline</h6>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <i class="fas fa-user-plus text-primary"></i>
                                <div class="timeline-content">
                                    <h6>Registration Created</h6>
                                    <small class="text-muted">{{ $registration->created_at->format('M d, Y g:i A') }}</small>
                                </div>
                            </div>

                            @if($registration->payment_date)
                                <div class="timeline-item">
                                    <i class="fas fa-credit-card text-success"></i>
                                    <div class="timeline-content">
                                        <h6>Payment Completed</h6>
                                        <small class="text-muted">{{ $registration->payment_date->format('M d, Y g:i A') }}</small>
                                    </div>
                                </div>
                            @endif

                            @if($registration->status === 'confirmed')
                                <div class="timeline-item">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <div class="timeline-content">
                                        <h6>Registration Confirmed</h6>
                                        <small class="text-muted">{{ $registration->updated_at->format('M d, Y g:i A') }}</small>
                                    </div>
                                </div>
                            @endif

                            @if($attendance && $attendance->check_in_time)
                                <div class="timeline-item">
                                    <i class="fas fa-sign-in-alt text-info"></i>
                                    <div class="timeline-content">
                                        <h6>Checked In</h6>
                                        <small class="text-muted">{{ $attendance->check_in_time->format('M d, Y g:i A') }}</small>
                                    </div>
                                </div>
                            @endif

                            @if($attendance && $attendance->check_out_time)
                                <div class="timeline-item">
                                    <i class="fas fa-sign-out-alt text-warning"></i>
                                    <div class="timeline-content">
                                        <h6>Checked Out</h6>
                                        <small class="text-muted">{{ $attendance->check_out_time->format('M d, Y g:i A') }}</small>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <script>
        // Generate QR Code
        @if($registration->qr_code)
            QRCode.toCanvas(document.getElementById('qrCodeContainer'), '{{ $registration->qr_code }}', {
                width: 200,
                margin: 2
            }, function (error) {
                if (error) console.error(error);
            });
        @endif
    </script>

    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-item i {
            position: absolute;
            left: -30px;
            top: 0;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: white;
            border: 2px solid currentColor;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
        }

        .timeline-item:not(:last-child)::before {
            content: '';
            position: absolute;
            left: -21px;
            top: 20px;
            width: 2px;
            height: calc(100% + 10px);
            background: #dee2e6;
        }

        .timeline-content h6 {
            margin-bottom: 2px;
            font-size: 14px;
        }
    </style>
</body>
</html>
