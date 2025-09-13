<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
                <a class="nav-link active" href="{{ route('announcements.index') }}">Announcements</a>
                @auth
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                @endauth
            </div>
            
            <div class="navbar-nav">
                @auth
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}">
                                <i class="fas fa-user-circle"></i> Profile
                            </a></li>
                            @if(auth()->user()->canOrganizeEvents())
                                <li><a class="dropdown-item" href="{{ route('announcements.manage') }}">
                                    <i class="fas fa-cog"></i> Manage Announcements
                                </a></li>
                            @endif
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
                @else
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-bullhorn"></i> Announcements</h2>
                    @if(auth()->check() && auth()->user()->canOrganizeEvents())
                        <a href="{{ route('announcements.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Announcement
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('announcements.index') }}">
                            <div class="row">
                                <div class="col-md-4">
                                    <select class="form-control" name="type">
                                        <option value="">All Types</option>
                                        <option value="general" {{ request('type') == 'general' ? 'selected' : '' }}>General</option>
                                        <option value="event" {{ request('type') == 'event' ? 'selected' : '' }}>Event</option>
                                        <option value="system" {{ request('type') == 'system' ? 'selected' : '' }}>System</option>
                                        <option value="emergency" {{ request('type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-control" name="priority">
                                        <option value="">All Priorities</option>
                                        <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                                        <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-outline-primary me-2">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    <a href="{{ route('announcements.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i> Clear
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Announcements List -->
        <div class="row">
            @forelse($announcements as $announcement)
                <div class="col-12 mb-4">
                    <div class="card {{ $announcement->priority === 'urgent' ? 'border-danger' : ($announcement->priority === 'high' ? 'border-warning' : '') }}">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <h5 class="mb-0 me-3">{{ $announcement->title }}</h5>
                                <span class="badge {{ $announcement->type_badge }} me-2">
                                    {{ ucfirst($announcement->type) }}
                                </span>
                                <span class="badge {{ $announcement->priority_badge }}">
                                    {{ ucfirst($announcement->priority) }}
                                </span>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-clock"></i> {{ $announcement->published_at->format('M d, Y g:i A') }}
                            </small>
                        </div>
                        
                        <div class="card-body">
                            <p class="card-text">{{ Str::limit($announcement->content, 200) }}</p>
                            
                            @if($announcement->event)
                                <div class="alert alert-info mb-3">
                                    <i class="fas fa-calendar"></i>
                                    <strong>Related Event:</strong> 
                                    <a href="{{ route('events.show', $announcement->event) }}" class="alert-link">
                                        {{ $announcement->event->title }}
                                    </a>
                                </div>
                            @endif
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        <i class="fas fa-user"></i> By {{ $announcement->createdBy->name }}
                                        @if($announcement->expires_at)
                                            | <i class="fas fa-hourglass-end"></i> Expires {{ $announcement->expires_at->format('M d, Y') }}
                                        @endif
                                    </small>
                                </div>
                                <a href="{{ route('announcements.show', $announcement) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-eye"></i> Read More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No announcements found</h4>
                        <p class="text-muted">There are no active announcements at the moment.</p>
                        @if(auth()->check() && auth()->user()->canOrganizeEvents())
                            <a href="{{ route('announcements.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create First Announcement
                            </a>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($announcements->hasPages())
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        {{ $announcements->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
