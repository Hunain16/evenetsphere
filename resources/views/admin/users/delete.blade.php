@extends('layouts.app')

@section('title', 'Delete User - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-user-times" style="color: #dc3545;"></i> Delete User
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Permanently remove user: {{ $user->name }}</p>
        </div>
        <div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back to Users
            </a>
        </div>
    </div>

    <!-- Warning Alert -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-danger dashboard-card" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                    <div>
                        <h5 class="alert-heading font-futura mb-1">⚠️ DANGER ZONE</h5>
                        <p class="mb-0 font-gilroy">This action will permanently delete the user and cannot be undone. All associated data will be removed.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- User Information -->
        <div class="col-lg-8">
            <div class="dashboard-card mb-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-user" style="color: #333333;"></i> User Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="user-info">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="user-avatar me-3">
                                        <div class="avatar-circle">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="font-futura mb-1" style="color: #000000;">{{ $user->name }}</h4>
                                        <p class="font-gilroy mb-0" style="color: #666666;">{{ $user->email }}</p>
                                    </div>
                                </div>
                                
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="font-gilroy fw-bold" style="color: #666666;">Role:</td>
                                        <td><span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'organizer' ? 'warning' : 'primary') }}">{{ ucfirst($user->role) }}</span></td>
                                    </tr>
                                    <tr>
                                        <td class="font-gilroy fw-bold" style="color: #666666;">Department:</td>
                                        <td class="font-gilroy" style="color: #000000;">{{ $user->department ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-gilroy fw-bold" style="color: #666666;">Enrollment No:</td>
                                        <td class="font-gilroy" style="color: #000000;">{{ $user->enrollment_no ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-gilroy fw-bold" style="color: #666666;">Mobile:</td>
                                        <td class="font-gilroy" style="color: #000000;">{{ $user->mobile ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-gilroy fw-bold" style="color: #666666;">Status:</td>
                                        <td>
                                            @if($user->suspended_at)
                                                <span class="badge bg-danger">Suspended</span>
                                            @elseif($user->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-gilroy fw-bold" style="color: #666666;">Joined:</td>
                                        <td class="font-gilroy" style="color: #000000;">{{ $user->created_at->format('M d, Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-gilroy fw-bold" style="color: #666666;">Last Login:</td>
                                        <td class="font-gilroy" style="color: #000000;">{{ $user->last_login_at ? $user->last_login_at->format('M d, Y H:i') : 'Never' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!-- User Statistics -->
                            <h6 class="font-futura" style="color: #000000;">User Activity</h6>
                            <div class="stats-grid">
                                <div class="stat-item text-center mb-3">
                                    <h4 class="font-futura" style="color: #000000;">{{ $user->organizedEvents->count() ?? 0 }}</h4>
                                    <p class="font-gilroy text-muted">Events Organized</p>
                                </div>
                                <div class="stat-item text-center mb-3">
                                    <h4 class="font-futura" style="color: #000000;">{{ $user->registrations->count() ?? 0 }}</h4>
                                    <p class="font-gilroy text-muted">Event Registrations</p>
                                </div>
                                <div class="stat-item text-center mb-3">
                                    <h4 class="font-futura" style="color: #000000;">{{ $user->attendances->count() ?? 0 }}</h4>
                                    <p class="font-gilroy text-muted">Events Attended</p>
                                </div>
                                <div class="stat-item text-center mb-3">
                                    <h4 class="font-futura" style="color: #000000;">{{ $user->feedback->count() ?? 0 }}</h4>
                                    <p class="font-gilroy text-muted">Feedback Given</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Impact Analysis -->
            <div class="dashboard-card">
                <div class="card-header" style="background: #fff3cd !important; border-bottom: 2px solid #ffc107;">
                    <h5 class="font-futura" style="color: #856404; margin: 0;">
                        <i class="fas fa-database" style="color: #ffc107;"></i> Data Impact Analysis
                    </h5>
                </div>
                <div class="card-body" style="background: #fff3cd !important;">
                    <p class="font-gilroy" style="color: #856404;">The following data will be affected by deleting this user:</p>
                    <ul class="list-unstyled">
                        @if($user->organizedEvents->count() > 0)
                        <li class="font-gilroy mb-2" style="color: #856404;">
                            <i class="fas fa-calendar text-warning me-2"></i>
                            <strong>{{ $user->organizedEvents->count() }} organized events</strong> will be transferred to system admin
                        </li>
                        @endif
                        @if($user->registrations->count() > 0)
                        <li class="font-gilroy mb-2" style="color: #856404;">
                            <i class="fas fa-ticket-alt text-warning me-2"></i>
                            <strong>{{ $user->registrations->count() }} event registrations</strong> will be cancelled
                        </li>
                        @endif
                        @if($user->attendances->count() > 0)
                        <li class="font-gilroy mb-2" style="color: #856404;">
                            <i class="fas fa-check text-warning me-2"></i>
                            <strong>{{ $user->attendances->count() }} attendance records</strong> will be preserved for reporting
                        </li>
                        @endif
                        @if($user->feedback->count() > 0)
                        <li class="font-gilroy mb-2" style="color: #856404;">
                            <i class="fas fa-comment text-warning me-2"></i>
                            <strong>{{ $user->feedback->count() }} feedback entries</strong> will be anonymized
                        </li>
                        @endif
                        <li class="font-gilroy mb-2" style="color: #856404;">
                            <i class="fas fa-user text-warning me-2"></i>
                            <strong>User profile and personal data</strong> will be permanently deleted
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Deletion Form -->
        <div class="col-lg-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #f8d7da !important; border-bottom: 2px solid #dc3545;">
                    <h5 class="font-futura" style="color: #721c24; margin: 0;">
                        <i class="fas fa-trash" style="color: #dc3545;"></i> Confirm Deletion
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" id="deleteForm">
                        @csrf
                        @method('DELETE')
                        
                        <div class="mb-3">
                            <label for="deletion_reason" class="form-label font-gilroy">Reason for Deletion *</label>
                            <select class="form-control form-control-custom" id="deletion_reason" name="deletion_reason" required>
                                <option value="">Select a reason</option>
                                <option value="policy_violation">Policy Violation</option>
                                <option value="inactive_account">Inactive Account</option>
                                <option value="duplicate_account">Duplicate Account</option>
                                <option value="user_request">User Request</option>
                                <option value="data_cleanup">Data Cleanup</option>
                                <option value="security_breach">Security Breach</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="mb-3" id="customReasonField" style="display: none;">
                            <label for="custom_reason" class="form-label font-gilroy">Custom Reason *</label>
                            <input type="text" class="form-control form-control-custom" id="custom_reason" name="custom_reason" 
                                   placeholder="Enter custom reason">
                        </div>

                        <div class="mb-3">
                            <label for="admin_notes" class="form-label font-gilroy">Admin Notes</label>
                            <textarea class="form-control form-control-custom" id="admin_notes" name="admin_notes" rows="3" 
                                      placeholder="Additional notes for audit trail..."></textarea>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="transfer_events" name="transfer_events" checked>
                                <label class="form-check-label font-gilroy" for="transfer_events">
                                    Transfer organized events to system admin
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="anonymize_feedback" name="anonymize_feedback" checked>
                                <label class="form-check-label font-gilroy" for="anonymize_feedback">
                                    Anonymize feedback instead of deleting
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="notify_affected" name="notify_affected">
                                <label class="form-check-label font-gilroy" for="notify_affected">
                                    Notify affected event participants
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="confirmation_text" class="form-label font-gilroy">Type "DELETE" to confirm *</label>
                            <input type="text" class="form-control form-control-custom" id="confirmation_text" name="confirmation_text" 
                                   placeholder="Type DELETE" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger" id="deleteBtn" disabled>
                                <i class="fas fa-trash"></i> Permanently Delete User
                            </button>
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-gold">
                                <i class="fas fa-arrow-left"></i> Cancel & Go Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Alternative Actions -->
            <div class="dashboard-card mt-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h6 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-lightbulb" style="color: #333333;"></i> Alternative Actions
                    </h6>
                </div>
                <div class="card-body">
                    <p class="font-gilroy" style="color: #666666;">Consider these alternatives before deletion:</p>
                    <div class="d-grid gap-2">
                        @if($user->is_active)
                        <button class="btn btn-outline-warning btn-sm" onclick="suspendUser()">
                            <i class="fas fa-ban"></i> Suspend User Instead
                        </button>
                        @endif
                        <button class="btn btn-outline-secondary btn-sm" onclick="deactivateUser()">
                            <i class="fas fa-user-slash"></i> Deactivate Account
                        </button>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit User Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.user-avatar .avatar-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #333333;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 24px;
}
</style>

<script>
// Handle custom reason field
document.getElementById('deletion_reason').addEventListener('change', function() {
    const customField = document.getElementById('customReasonField');
    const customInput = document.getElementById('custom_reason');
    
    if (this.value === 'other') {
        customField.style.display = 'block';
        customInput.required = true;
    } else {
        customField.style.display = 'none';
        customInput.required = false;
        customInput.value = '';
    }
});

// Handle confirmation text
document.getElementById('confirmation_text').addEventListener('input', function() {
    const deleteBtn = document.getElementById('deleteBtn');
    deleteBtn.disabled = this.value.toUpperCase() !== 'DELETE';
});

// Form validation
document.getElementById('deleteForm').addEventListener('submit', function(e) {
    const reason = document.getElementById('deletion_reason').value;
    const customReason = document.getElementById('custom_reason').value;
    const confirmation = document.getElementById('confirmation_text').value;
    
    if (!reason) {
        e.preventDefault();
        alert('Please select a deletion reason');
        return false;
    }
    
    if (reason === 'other' && !customReason.trim()) {
        e.preventDefault();
        alert('Please provide a custom reason');
        return false;
    }
    
    if (confirmation.toUpperCase() !== 'DELETE') {
        e.preventDefault();
        alert('Please type "DELETE" to confirm');
        return false;
    }
    
    if (!confirm('Are you absolutely sure you want to delete this user? This action cannot be undone and will permanently remove all user data.')) {
        e.preventDefault();
        return false;
    }
});

function suspendUser() {
    if (confirm('Suspend this user instead of deleting?')) {
        fetch('{{ route("admin.users.toggle-status", $user) }}', {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '{{ route("admin.users.show", $user) }}';
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
}

function deactivateUser() {
    if (confirm('Deactivate this user account?')) {
        // Implementation for deactivation
        alert('Deactivation feature will be implemented');
    }
}
</script>
@endsection
