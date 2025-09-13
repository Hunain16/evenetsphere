<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - {{ $event->title }} - EventSphere</title>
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

    <div class="container mt-4" style="background: #F8F0EB !important; color: #000000 !important;">
        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h2 mb-1">Edit Event</h1>
                        <p class="text-muted">Update event details and notify participants of changes</p>
                    </div>
                    <div>
                        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-eye"></i> View Event
                        </a>
                        <a href="{{ route('events.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Back to Events
                        </a>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="font-futura" style="color: #000000;"><i class="fas fa-edit" style="color: #333333;"></i> Edit Event</h2>
                    <div>
                        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-eye"></i> View Event
                        </a>
                        <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Events
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-edit"></i> Event Details</h5>
                    </div>
                    <div class="card-body">
                        <!-- Alert for major changes -->
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle"></i>
                            <strong>Note:</strong> Changes to date, time, venue, or status will automatically notify all registered participants via email.
                        </div>

                        <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data" id="eventEditForm">
                            @csrf
                            @method('PUT')
                            
                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Event Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title', $event->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="4" required>{{ old('description', $event->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Date and Time -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="event_date" class="form-label">Event Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('event_date') is-invalid @enderror"
                                               id="event_date" name="event_date"
                                               value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required>
                                        @error('event_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="registration_deadline" class="form-label">Registration Deadline</label>
                                        <input type="datetime-local" class="form-control @error('registration_deadline') is-invalid @enderror"
                                               id="registration_deadline" name="registration_deadline"
                                               value="{{ old('registration_deadline', $event->registration_deadline?->format('Y-m-d\TH:i')) }}">
                                        @error('registration_deadline')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                                        <input type="time" class="form-control @error('start_time') is-invalid @enderror" 
                                               id="start_time" name="start_time" 
                                               value="{{ old('start_time', $event->start_time) }}" required>
                                        @error('start_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="end_time" class="form-label">End Time</label>
                                        <input type="time" class="form-control @error('end_time') is-invalid @enderror" 
                                               id="end_time" name="end_time" 
                                               value="{{ old('end_time', $event->end_time) }}">
                                        @error('end_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Venue -->
                            <div class="mb-3">
                                <label for="venue" class="form-label">Venue <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('venue') is-invalid @enderror" 
                                       id="venue" name="venue" value="{{ old('venue', $event->venue) }}" required>
                                @error('venue')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Category and Capacity -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                        <select class="form-control @error('category') is-invalid @enderror" 
                                                id="category" name="category" required>
                                            <option value="">Select Category</option>
                                            <option value="workshop" {{ old('category', $event->category) == 'workshop' ? 'selected' : '' }}>Workshop</option>
                                            <option value="seminar" {{ old('category', $event->category) == 'seminar' ? 'selected' : '' }}>Seminar</option>
                                            <option value="conference" {{ old('category', $event->category) == 'conference' ? 'selected' : '' }}>Conference</option>
                                            <option value="competition" {{ old('category', $event->category) == 'competition' ? 'selected' : '' }}>Competition</option>
                                            <option value="cultural" {{ old('category', $event->category) == 'cultural' ? 'selected' : '' }}>Cultural</option>
                                            <option value="sports" {{ old('category', $event->category) == 'sports' ? 'selected' : '' }}>Sports</option>
                                            <option value="other" {{ old('category', $event->category) == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="max_participants" class="form-label">Maximum Participants</label>
                                        <input type="number" class="form-control @error('max_participants') is-invalid @enderror" 
                                               id="max_participants" name="max_participants" min="1" 
                                               value="{{ old('max_participants', $event->max_participants) }}">
                                        @error('max_participants')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Registration Fee and Deadline -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="registration_fee" class="form-label">Registration Fee</label>
                                        <input type="number" class="form-control @error('registration_fee') is-invalid @enderror" 
                                               id="registration_fee" name="registration_fee" min="0" step="0.01" 
                                               value="{{ old('registration_fee', $event->registration_fee) }}">
                                        @error('registration_fee')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="registration_deadline" class="form-label">Registration Deadline</label>
                                        <input type="date" class="form-control @error('registration_deadline') is-invalid @enderror" 
                                               id="registration_deadline" name="registration_deadline" 
                                               value="{{ old('registration_deadline', $event->registration_deadline?->format('Y-m-d')) }}">
                                        @error('registration_deadline')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Banner Image -->
                            <div class="mb-3">
                                <label for="banner_image" class="form-label">Banner Image</label>
                                @if($event->banner_image)
                                    <div class="mb-2">
                                        <img src="{{ Storage::url($event->banner_image) }}" alt="Current Banner" 
                                             class="img-thumbnail" style="max-height: 100px;">
                                        <small class="text-muted d-block">Current banner image</small>
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('banner_image') is-invalid @enderror" 
                                       id="banner_image" name="banner_image" accept="image/*">
                                <small class="form-text text-muted">Leave empty to keep current image</small>
                                @error('banner_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Requirements -->
                            <div class="mb-3">
                                <label for="requirements" class="form-label">Requirements</label>
                                <textarea class="form-control @error('requirements') is-invalid @enderror"
                                          id="requirements" name="requirements" rows="3"
                                          placeholder="Any special requirements or prerequisites for participants">{{ old('requirements', $event->requirements) }}</textarea>
                                @error('requirements')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tags -->
                            <div class="mb-3">
                                <label for="tags" class="form-label">Tags</label>
                                <input type="text" class="form-control @error('tags') is-invalid @enderror"
                                       id="tags" name="tags"
                                       value="{{ old('tags', is_array($event->tags) ? implode(', ', $event->tags) : $event->tags) }}"
                                       placeholder="Enter tags separated by commas (e.g., technology, workshop, beginner)">
                                <small class="form-text text-muted">Separate multiple tags with commas</small>
                                @error('tags')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="draft" {{ old('status', $event->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status', $event->status) == 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="cancelled" {{ old('status', $event->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="completed" {{ old('status', $event->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit Buttons -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('events.show', $event) }}" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Event
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Event Info & Edit History -->
            <div class="col-md-4">
                <!-- Event Information -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-info-circle"></i> Event Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="border-end">
                                    <h5 class="text-primary mb-0">{{ $event->registrations()->count() }}</h5>
                                    <small class="text-muted">Registered</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <h5 class="text-success mb-0">{{ $event->attendance()->where('status', 'present')->count() }}</h5>
                                <small class="text-muted">Attended</small>
                            </div>
                        </div>

                        <hr>

                        <p class="mb-2"><strong>Created:</strong><br><small>{{ $event->created_at->format('M d, Y g:i A') }}</small></p>
                        <p class="mb-2"><strong>Last Updated:</strong><br><small>{{ $event->updated_at->format('M d, Y g:i A') }}</small></p>
                        <p class="mb-0"><strong>Status:</strong>
                            <span class="badge bg-{{ $event->status === 'published' ? 'success' : ($event->status === 'cancelled' ? 'danger' : 'warning') }}">
                                {{ ucfirst($event->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0"><i class="fas fa-tools"></i> Quick Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('events.registrations', $event) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-users"></i> Manage Registrations
                            </a>
                            <a href="{{ route('events.attendance', $event) }}" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-qrcode"></i> Attendance
                            </a>
                            <a href="{{ route('media.index', $event) }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-images"></i> Media Gallery
                            </a>
                            <a href="{{ route('certificates.index', $event) }}" class="btn btn-outline-warning btn-sm">
                                <i class="fas fa-certificate"></i> Certificates
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Edit History -->
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0"><i class="fas fa-history"></i> Edit History</h6>
                    </div>
                    <div class="card-body">
                        @if(isset($editHistory) && $editHistory->count() > 0)
                            <div class="timeline">
                                @foreach($editHistory as $edit)
                                    <div class="timeline-item mb-3">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                                    <i class="fas fa-edit text-white" style="font-size: 12px;"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="d-flex justify-content-between">
                                                    <h6 class="mb-1">{{ $edit->user->name }}</h6>
                                                    <small class="text-muted">{{ $edit->edited_at->diffForHumans() }}</small>
                                                </div>
                                                <div class="changes">
                                                    @foreach(json_decode($edit->changes, true) as $field => $change)
                                                        <small class="d-block text-muted">
                                                            <strong>{{ ucfirst(str_replace('_', ' ', $field)) }}:</strong>
                                                            <span class="text-danger">{{ Str::limit($change['old'], 20) }}</span> →
                                                            <span class="text-success">{{ Str::limit($change['new'], 20) }}</span>
                                                        </small>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted mb-0">No edit history available.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
