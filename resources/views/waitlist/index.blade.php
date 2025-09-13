<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Waitlist - {{ $event->title }} - EventSphere</title>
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
                        <h2><i class="fas fa-clock"></i> Event Waitlist</h2>
                        <p class="text-muted mb-0">{{ $event->title }} - {{ $event->formatted_date }}</p>
                    </div>
                    <div>
                        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Back to Event
                        </a>
                        <a href="{{ route('events.registrations', $event) }}" class="btn btn-outline-primary">
                            <i class="fas fa-users"></i> View Registrations
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Event Status -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <h4 class="text-primary">{{ $stats['confirmed_registrations'] }}</h4>
                                <p class="text-muted mb-0">Confirmed Registrations</p>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-warning">{{ $stats['waitlist_count'] }}</h4>
                                <p class="text-muted mb-0">On Waitlist</p>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-info">{{ $event->max_participants ?? 'Unlimited' }}</h4>
                                <p class="text-muted mb-0">Maximum Capacity</p>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-success">{{ $stats['available_spots'] }}</h4>
                                <p class="text-muted mb-0">Available Spots</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Waitlist Management -->
        @if($waitlist->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5><i class="fas fa-list"></i> Waitlist Management</h5>
                            <div>
                                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#promoteModal">
                                    <i class="fas fa-arrow-up"></i> Promote to Registration
                                </button>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#bulkActionModal">
                                    <i class="fas fa-tasks"></i> Bulk Actions
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="selectAll">
                                            </th>
                                            <th>Position</th>
                                            <th>Participant</th>
                                            <th>Joined Waitlist</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($waitlist as $index => $waitlistEntry)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" class="waitlist-checkbox" 
                                                           value="{{ $waitlistEntry->id }}">
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary">#{{ $index + 1 }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-user-circle fa-lg text-muted me-2"></i>
                                                        <div>
                                                            <strong>{{ $waitlistEntry->user->name }}</strong><br>
                                                            <small class="text-muted">{{ $waitlistEntry->user->email }}</small><br>
                                                            <small class="text-muted">{{ $waitlistEntry->user->department }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $waitlistEntry->created_at ? $waitlistEntry->created_at->format('M d, Y g:i A') : 'Unknown' }}</td>
                                                <td>
                                                    <span class="badge {{ $waitlistEntry->status_badge }}">
                                                        {{ ucfirst($waitlistEntry->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        @if($waitlistEntry->status === 'waiting' && $stats['available_spots'] > 0)
                                                            <form method="POST" action="{{ route('waitlist.promote', [$event, $waitlistEntry]) }}" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-success" 
                                                                        title="Promote to Registration">
                                                                    <i class="fas fa-arrow-up"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                        
                                                        <form method="POST" action="{{ route('waitlist.notify', [$event, $waitlistEntry]) }}" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-primary" 
                                                                    title="Send Notification">
                                                                <i class="fas fa-envelope"></i>
                                                            </button>
                                                        </form>
                                                        
                                                        <form method="POST" action="{{ route('waitlist.remove', [$event, $waitlistEntry]) }}" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                                    title="Remove from Waitlist"
                                                                    onclick="return confirm('Remove from waitlist?')">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No one on waitlist</h4>
                        <p class="text-muted">The waitlist is currently empty.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Promote Modal -->
    <div class="modal fade" id="promoteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Promote from Waitlist</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('waitlist.promote-multiple', $event) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Number of people to promote:</label>
                            <input type="number" class="form-control" name="count" 
                                   min="1" max="{{ min($stats['waitlist_count'], $stats['available_spots']) }}" 
                                   value="1" required>
                            <small class="form-text text-muted">
                                Available spots: {{ $stats['available_spots'] }}
                            </small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="send_notification" 
                                       value="1" id="sendNotification" checked>
                                <label class="form-check-label" for="sendNotification">
                                    Send notification email to promoted participants
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Promote Participants</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Action Modal -->
    <div class="modal fade" id="bulkActionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bulk Actions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('waitlist.bulk-action', $event) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Select Action:</label>
                            <select class="form-control" name="action" required>
                                <option value="">Choose action...</option>
                                <option value="promote">Promote Selected</option>
                                <option value="notify">Send Notification</option>
                                <option value="remove">Remove from Waitlist</option>
                            </select>
                        </div>
                        <input type="hidden" name="waitlist_ids" id="selectedWaitlist">
                        <p class="text-muted">Selected entries: <span id="selectedCount">0</span></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Execute Action</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Select all functionality
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.waitlist-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelectedCount();
        });

        // Update selected count
        document.querySelectorAll('.waitlist-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectedCount);
        });

        function updateSelectedCount() {
            const selected = document.querySelectorAll('.waitlist-checkbox:checked');
            document.getElementById('selectedCount').textContent = selected.length;
            
            const ids = Array.from(selected).map(cb => cb.value);
            document.getElementById('selectedWaitlist').value = ids.join(',');
        }
    </script>
</body>
</html>
