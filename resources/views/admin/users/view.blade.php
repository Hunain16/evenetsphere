@extends('layouts.app')

@section('title', 'View All Users - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-users" style="color: #333333;"></i> View All Users
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Manage and monitor all system users</p>
        </div>
        <div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-gold">
                <i class="fas fa-user-plus"></i> Add New User
            </a>
            <button class="btn btn-outline-gold ms-2" onclick="exportUsers()">
                <i class="fas fa-download"></i> Export
            </button>
        </div>
    </div>

    <!-- Filter and Search -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.users.view') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label font-gilroy">Search Users</label>
                            <input type="text" class="form-control form-control-custom" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Name, email, enrollment...">
                        </div>
                        <div class="col-md-2">
                            <label for="role" class="form-label font-gilroy">Role</label>
                            <select class="form-control form-control-custom" id="role" name="role">
                                <option value="">All Roles</option>
                                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="organizer" {{ request('role') == 'organizer' ? 'selected' : '' }}>Organizer</option>
                                <option value="participant" {{ request('role') == 'participant' ? 'selected' : '' }}>Participant</option>
                                <option value="visitor" {{ request('role') == 'visitor' ? 'selected' : '' }}>Visitor</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label font-gilroy">Status</label>
                            <select class="form-control form-control-custom" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="department" class="form-label font-gilroy">Department</label>
                            <select class="form-control form-control-custom" id="department" name="department">
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label font-gilroy">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-gold">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                                <a href="{{ route('admin.users.view') }}" class="btn btn-outline-gold">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header d-flex justify-content-between align-items-center" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-list" style="color: #333333;"></i> Users List ({{ $users->total() }} total)
                    </h5>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-gold" onclick="selectAll()">
                            <i class="fas fa-check-square"></i> Select All
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="bulkAction('suspend')" id="bulkSuspendBtn" style="display: none;">
                            <i class="fas fa-ban"></i> Suspend Selected
                        </button>
                        <button class="btn btn-sm btn-outline-success" onclick="bulkAction('activate')" id="bulkActivateBtn" style="display: none;">
                            <i class="fas fa-check"></i> Activate Selected
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()">
                                    </th>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Department</th>
                                    <th>Status</th>
                                    <th>Last Login</th>
                                    <th>Joined</th>
                                    <th width="200">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="user-checkbox" value="{{ $user->id }}" onchange="updateBulkButtons()">
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-3">
                                                <div class="avatar-circle">
                                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="font-gilroy fw-bold" style="color: #000000;">{{ $user->name }}</div>
                                                <div class="text-muted small">{{ $user->email }}</div>
                                                @if($user->enrollment_no)
                                                <div class="text-muted small">{{ $user->enrollment_no }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'organizer' ? 'warning' : 'primary') }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td class="font-gilroy">{{ $user->department ?? 'N/A' }}</td>
                                    <td>
                                        @if($user->suspended_at)
                                            <span class="badge bg-danger">Suspended</span>
                                        @elseif($user->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="font-gilroy">
                                        {{ $user->last_login_at ? $user->last_login_at->format('M d, Y H:i') : 'Never' }}
                                    </td>
                                    <td class="font-gilroy">{{ $user->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-gold" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Edit User">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($user->id !== auth()->id())
                                            <button class="btn btn-sm btn-outline-warning" onclick="toggleUserStatus({{ $user->id }})" title="Toggle Status">
                                                <i class="fas fa-{{ $user->is_active ? 'ban' : 'check' }}"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteUser({{ $user->id }})" title="Delete User">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-users fa-3x mb-3"></i>
                                            <p class="font-gilroy">No users found matching your criteria</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($users->hasPages())
                <div class="card-footer" style="background: #F8F0EB !important;">
                    {{ $users->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.user-avatar .avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #333333;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}
</style>

<script>
function selectAll() {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = !selectAllCheckbox.checked;
    });
    
    selectAllCheckbox.checked = !selectAllCheckbox.checked;
    updateBulkButtons();
}

function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const checkboxes = document.querySelectorAll('.user-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
    
    updateBulkButtons();
}

function updateBulkButtons() {
    const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
    const bulkSuspendBtn = document.getElementById('bulkSuspendBtn');
    const bulkActivateBtn = document.getElementById('bulkActivateBtn');
    
    if (checkedBoxes.length > 0) {
        bulkSuspendBtn.style.display = 'inline-block';
        bulkActivateBtn.style.display = 'inline-block';
    } else {
        bulkSuspendBtn.style.display = 'none';
        bulkActivateBtn.style.display = 'none';
    }
}

function bulkAction(action) {
    const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
    const userIds = Array.from(checkedBoxes).map(cb => cb.value);
    
    if (userIds.length === 0) {
        alert('Please select users first');
        return;
    }
    
    if (confirm(`Are you sure you want to ${action} ${userIds.length} user(s)?`)) {
        fetch('{{ route("admin.users.bulk-action") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                action: action,
                user_ids: userIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
}

function toggleUserStatus(userId) {
    if (confirm('Are you sure you want to toggle this user\'s status?')) {
        fetch(`{{ route('admin.users.toggle-status', '') }}/${userId}`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
}

function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        fetch(`{{ route('admin.users.destroy', '') }}/${userId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
}

function exportUsers() {
    const params = new URLSearchParams(window.location.search);
    window.open(`{{ route('admin.users.export') }}?${params.toString()}`, '_blank');
}
</script>
@endsection
