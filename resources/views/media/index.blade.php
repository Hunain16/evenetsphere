<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Media Gallery - {{ $event->title }} - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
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
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2><i class="fas fa-images"></i> Media Gallery</h2>
                        <p class="text-muted mb-0">{{ $event->title }} - {{ $event->formatted_date }}</p>
                    </div>
                    <div>
                        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Back to Event
                        </a>
                        @if(auth()->user()->canOrganizeEvents() && (auth()->user()->isAdmin() || $event->organizer_id === auth()->id()))
                            <a href="{{ route('media.create', $event) }}" class="btn btn-primary">
                                <i class="fas fa-upload"></i> Upload Media
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-file fa-2x text-primary mb-2"></i>
                        <h4>{{ $stats['total'] }}</h4>
                        <p class="text-muted mb-0">Total Files</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-image fa-2x text-success mb-2"></i>
                        <h4>{{ $stats['images'] }}</h4>
                        <p class="text-muted mb-0">Images</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-video fa-2x text-info mb-2"></i>
                        <h4>{{ $stats['videos'] }}</h4>
                        <p class="text-muted mb-0">Videos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-star fa-2x text-warning mb-2"></i>
                        <h4>{{ $stats['featured'] }}</h4>
                        <p class="text-muted mb-0">Featured</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('media.index', $event) }}">
                            <div class="row">
                                <div class="col-md-3">
                                    <select class="form-control" name="type">
                                        <option value="">All Types</option>
                                        <option value="image" {{ request('type') == 'image' ? 'selected' : '' }}>Images</option>
                                        <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>Videos</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" name="featured">
                                        <option value="">All Items</option>
                                        <option value="1" {{ request('featured') == '1' ? 'selected' : '' }}>Featured Only</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-outline-primary me-2">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    <a href="{{ route('media.index', $event) }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i> Clear
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Media Grid -->
        <div class="row">
            @forelse($media as $item)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="position-relative">
                            @if($item->isImage())
                                <a href="{{ $item->file_url }}" data-lightbox="gallery" data-title="{{ $item->caption }}">
                                    <img src="{{ $item->file_url }}" class="card-img-top" alt="{{ $item->caption }}" 
                                         style="height: 200px; object-fit: cover;">
                                </a>
                            @elseif($item->isVideo())
                                <video class="card-img-top" style="height: 200px; object-fit: cover;" controls>
                                    <source src="{{ $item->file_url }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                     style="height: 200px;">
                                    <i class="{{ $item->file_icon }} fa-3x text-muted"></i>
                                </div>
                            @endif
                            
                            @if($item->is_featured)
                                <span class="position-absolute top-0 end-0 badge bg-warning m-2">
                                    <i class="fas fa-star"></i> Featured
                                </span>
                            @endif
                        </div>
                        
                        <div class="card-body">
                            @if($item->caption)
                                <p class="card-text">{{ $item->caption }}</p>
                            @endif
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="{{ $item->file_icon }}"></i> {{ $item->file_size_formatted }}
                                </small>
                                <small class="text-muted">
                                    {{ $item->created_at->format('M d, Y') }}
                                </small>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">
                                    By {{ $item->uploadedBy->name }}
                                </small>
                                
                                @if(auth()->user()->canOrganizeEvents() && (auth()->user()->isAdmin() || $event->organizer_id === auth()->id()))
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-warning" 
                                                onclick="toggleFeatured({{ $item->id }})">
                                            <i class="fas fa-star"></i>
                                        </button>
                                        <a href="{{ route('media.download', [$event, $item]) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <form method="POST" action="{{ route('media.destroy', [$event, $item]) }}" 
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Delete this media?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <a href="{{ route('media.download', [$event, $item]) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-images fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No media found</h4>
                        <p class="text-muted">No media has been uploaded for this event yet.</p>
                        @if(auth()->user()->canOrganizeEvents() && (auth()->user()->isAdmin() || $event->organizer_id === auth()->id()))
                            <a href="{{ route('media.create', $event) }}" class="btn btn-primary">
                                <i class="fas fa-upload"></i> Upload First Media
                            </a>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($media->hasPages())
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        {{ $media->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script>
        function toggleFeatured(mediaId) {
            fetch('/events/{{ $event->id }}/media/' + mediaId + '/toggle-featured', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    </script>
</body>
</html>
