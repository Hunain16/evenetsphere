<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Feedback - {{ $event->title }} - EventSphere</title>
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
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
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

        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2><i class="fas fa-star"></i> Event Feedback</h2>
                        <p class="text-muted mb-0">{{ $event->title }} - {{ $event->formatted_date }}</p>
                    </div>
                    <div>
                        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Back to Event
                        </a>
                        @if($canLeaveFeedback)
                            <a href="{{ route('feedback.create', $event) }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Leave Feedback
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Rating Overview -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h1 class="display-4 text-warning">{{ $stats['average_rating'] ?: 'N/A' }}</h1>
                        <div class="mb-2">
                            @if($stats['average_rating'])
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $stats['average_rating'])
                                        <i class="fas fa-star text-warning"></i>
                                    @else
                                        <i class="far fa-star text-muted"></i>
                                    @endif
                                @endfor
                            @endif
                        </div>
                        <p class="text-muted">Average Rating</p>
                        <small class="text-muted">Based on {{ $stats['total'] }} reviews</small>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h6>Rating Distribution</h6>
                        @for($i = 5; $i >= 1; $i--)
                            <div class="d-flex align-items-center mb-2">
                                <span class="me-2">{{ $i }} <i class="fas fa-star text-warning"></i></span>
                                <div class="progress flex-grow-1 me-2" style="height: 20px;">
                                    @php
                                        $percentage = $stats['total'] > 0 ? ($stats['rating_distribution'][$i] / $stats['total']) * 100 : 0;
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

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('feedback.index', $event) }}">
                            <div class="row">
                                <div class="col-md-4">
                                    <select class="form-control" name="rating">
                                        <option value="">All Ratings</option>
                                        <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Stars</option>
                                        <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 Stars</option>
                                        <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 Stars</option>
                                        <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 Stars</option>
                                        <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 Star</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="with_comments" 
                                               value="1" id="with_comments" {{ request('with_comments') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="with_comments">
                                            Only show reviews with comments
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-outline-primary me-2">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    <a href="{{ route('feedback.index', $event) }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i> Clear
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- User's Existing Feedback -->
        @if($existingFeedback)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> Your Feedback</h6>
                        <div class="d-flex align-items-center mb-2">
                            <div class="me-3">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $existingFeedback->rating)
                                        <i class="fas fa-star text-warning"></i>
                                    @else
                                        <i class="far fa-star text-muted"></i>
                                    @endif
                                @endfor
                            </div>
                            <span class="badge {{ $existingFeedback->status_badge }}">
                                {{ ucfirst($existingFeedback->status) }}
                            </span>
                        </div>
                        @if($existingFeedback->comment)
                            <p class="mb-0">{{ $existingFeedback->comment }}</p>
                        @endif
                        <small class="text-muted">Submitted on {{ $existingFeedback->created_at->format('M d, Y g:i A') }}</small>
                    </div>
                </div>
            </div>
        @endif

        <!-- Feedback List -->
        <div class="row">
            @forelse($feedback as $review)
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle fa-2x text-muted me-3"></i>
                                    <div>
                                        <h6 class="mb-1">{{ $review->display_name }}</h6>
                                        <div class="mb-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    <i class="fas fa-star text-warning"></i>
                                                @else
                                                    <i class="far fa-star text-muted"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                                    </div>
                                </div>
                            </div>
                            
                            @if($review->comment)
                                <p class="mb-0">{{ $review->comment }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-star fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No feedback found</h4>
                        <p class="text-muted">No feedback has been submitted for this event yet.</p>
                        @if($canLeaveFeedback)
                            <a href="{{ route('feedback.create', $event) }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Be the First to Leave Feedback
                            </a>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($feedback->hasPages())
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        {{ $feedback->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
