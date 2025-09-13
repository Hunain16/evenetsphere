<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Two Good Co Theme -->
    <link rel="stylesheet" href="{{ asset('css/twogood.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom-fonts.css') }}">
    <style>
        body {
            background: #F8F0EB !important;
            color: #000000 !important;
            font-family: 'Gilroy', sans-serif;
        }
        .dashboard-card {
            background: #F8F0EB !important;
            border: 1px solid #d3d3d3;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            color: #000000 !important;
        }
        .dashboard-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }
        .dashboard-card .card-body {
            background: #F8F0EB !important;
            color: #000000 !important;
        }
        .dashboard-card h4, .dashboard-card h5, .dashboard-card h6 {
            color: #000000 !important;
            font-family: 'Futura', sans-serif;
        }
        .dashboard-card p, .dashboard-card .text-muted {
            color: #666666 !important;
        }
        .stat-card {
            background: #F8F0EB !important;
            color: #000000 !important;
            border: 2px solid #333333;
        }
        .quick-action-btn {
            border-radius: 50px;
            padding: 10px 20px;
            background: #333333;
            color: #F8F0EB;
            border: none;
        }
        .quick-action-btn:hover {
            background: #000000;
            color: #F8F0EB;
        }
        .navbar-dark .navbar-brand, .navbar-dark .nav-link {
            color: #F8F0EB !important;
        }
        .bg-primary {
            background-color: #333333 !important;
        }
        .text-primary {
            color: #333333 !important;
        }
        .text-success {
            color: #28a745 !important;
        }
        .text-warning {
            color: #ffc107 !important;
        }
        .text-info {
            color: #17a2b8 !important;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-calendar-alt"></i> EventSphere
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.users.index') }}">Manage Users</a>
                        </li>
                    @endif
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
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
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="row">
            <div class="col-12">
                <div class="dashboard-card mb-4" style="background: #F8F0EB !important; border: 2px solid #333333;">
                    <div class="card-body" style="background: #F8F0EB !important;">
                        <h2 style="color: #000000 !important; font-family: 'Futura', sans-serif;"><i class="fas fa-tachometer-alt" style="color: #333333;"></i> Welcome, {{ $user->name }}!</h2>
                        <p class="mb-0" style="color: #000000 !important;">Role: <span class="badge" style="background: #333333; color: #F8F0EB;">{{ ucfirst($user->role) }}</span></p>
                        <p class="mb-0" style="color: #000000 !important;">Department: {{ $user->department }}</p>
                        <p class="mb-0" style="color: #000000 !important;">Last Login: {{ $user->last_login_at ? $user->last_login_at->format('M d, Y h:i A') : 'Never' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            @if($user->isParticipant())
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-calendar-check fa-2x mb-2" style="color: #333333;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['registered_events'] }}</h4>
                            <p style="color: #666666 !important;">Registered Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-check-circle fa-2x mb-2" style="color: #28a745;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['attended_events'] }}</h4>
                            <p style="color: #666666 !important;">Attended Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-certificate fa-2x mb-2" style="color: #ffc107;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['certificates'] }}</h4>
                            <p style="color: #666666 !important;">Certificates</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-images fa-2x mb-2" style="color: #17a2b8;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['saved_media'] }}</h4>
                            <p style="color: #666666 !important;">Saved Media</p>
                        </div>
                    </div>
                </div>
            @elseif($user->isOrganizer())
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-calendar-plus fa-2x mb-2" style="color: #333333;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['organized_events'] }}</h4>
                            <p style="color: #666666 !important;">Organized Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-users fa-2x mb-2" style="color: #28a745;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['total_registrations'] }}</h4>
                            <p style="color: #666666 !important;">Total Registrations</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-play-circle fa-2x mb-2" style="color: #ffc107;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['active_events'] }}</h4>
                            <p style="color: #666666 !important;">Active Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-check-double fa-2x mb-2" style="color: #17a2b8;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['completed_events'] }}</h4>
                            <p style="color: #666666 !important;">Completed Events</p>
                        </div>
                    </div>
                </div>
            @elseif($user->isAdmin())
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-users fa-2x mb-2" style="color: #333333;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['total_users'] }}</h4>
                            <p style="color: #666666 !important;">Total Users</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-calendar fa-2x mb-2" style="color: #28a745;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['total_events'] }}</h4>
                            <p style="color: #666666 !important;">Total Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-user-check fa-2x mb-2" style="color: #ffc107;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['total_registrations'] }}</h4>
                            <p style="color: #666666 !important;">Total Registrations</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="dashboard-card text-center">
                        <div class="card-body">
                            <i class="fas fa-broadcast-tower fa-2x mb-2" style="color: #17a2b8;"></i>
                            <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['active_events'] }}</h4>
                            <p style="color: #666666 !important;">Active Events</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="dashboard-card">
                    <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                        <h5 style="color: #000000 !important; font-family: 'Futura', sans-serif;"><i class="fas fa-bolt" style="color: #333333;"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if($user->isAdmin())
                                <div class="col-md-3 mb-2">
                                    <a href="{{ route('admin.users.index') }}" class="btn quick-action-btn w-100">
                                        <i class="fas fa-users"></i> Manage Users
                                    </a>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <a href="{{ route('admin.users.create') }}" class="btn quick-action-btn w-100">
                                        <i class="fas fa-user-plus"></i> Add User
                                    </a>
                                </div>
                            @endif
                            <div class="col-md-3 mb-2">
                                <a href="{{ route('profile.show') }}" class="btn quick-action-btn w-100">
                                    <i class="fas fa-user-circle"></i> View Profile
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="{{ route('profile.edit') }}" class="btn quick-action-btn w-100">
                                    <i class="fas fa-edit"></i> Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
