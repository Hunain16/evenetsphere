@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                    <i class="fas fa-user-edit" style="color: #333333;"></i> Edit User: {{ $user->name }}
                </h1>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-info">
                        <i class="fas fa-eye"></i> View User
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Users
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mobile" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('mobile') is-invalid @enderror" 
                                           id="mobile" name="mobile" value="{{ old('mobile', $user->mobile) }}" required>
                                    @error('mobile')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="enrollment_no" class="form-label">Enrollment Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('enrollment_no') is-invalid @enderror" 
                                           id="enrollment_no" name="enrollment_no" value="{{ old('enrollment_no', $user->enrollment_no) }}" required>
                                    @error('enrollment_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                                    <select class="form-select @error('department') is-invalid @enderror" 
                                            id="department" name="department" required>
                                        <option value="">Select Department</option>
                                        <option value="Computer Science" {{ old('department', $user->department) === 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                        <option value="Engineering" {{ old('department', $user->department) === 'Engineering' ? 'selected' : '' }}>Engineering</option>
                                        <option value="Business" {{ old('department', $user->department) === 'Business' ? 'selected' : '' }}>Business</option>
                                        <option value="Arts" {{ old('department', $user->department) === 'Arts' ? 'selected' : '' }}>Arts</option>
                                        <option value="Science" {{ old('department', $user->department) === 'Science' ? 'selected' : '' }}>Science</option>
                                        <option value="Mathematics" {{ old('department', $user->department) === 'Mathematics' ? 'selected' : '' }}>Mathematics</option>
                                        <option value="Other" {{ old('department', $user->department) === 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('department')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                                    <select class="form-select @error('role') is-invalid @enderror" 
                                            id="role" name="role" required {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                        <option value="">Select Role</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role }}" {{ old('role', $user->role) === $role ? 'selected' : '' }}>
                                                {{ ucfirst($role) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if($user->id === auth()->id())
                                        <input type="hidden" name="role" value="{{ $user->role }}">
                                        <div class="form-text text-warning">You cannot change your own role.</div>
                                    @endif
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                               {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}
                                               {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Active User
                                        </label>
                                        @if($user->id === auth()->id())
                                            <input type="hidden" name="is_active" value="1">
                                            <div class="form-text text-warning">You cannot deactivate your own account.</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Note:</strong> To change the password, use the separate password reset functionality or ask the user to reset their password.
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update User
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Role Management</h6>
                            <form method="POST" action="{{ route('users.assign-role', $user) }}" class="d-inline">
                                @csrf
                                <div class="input-group mb-3">
                                    <select class="form-select" name="role" required>
                                        @foreach($roles as $role)
                                            <option value="{{ $role }}" {{ $user->role === $role ? 'selected' : '' }}>
                                                {{ ucfirst($role) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="fas fa-user-tag"></i> Assign Role
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <h6>Account Status</h6>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.toggle-status', $user) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn {{ ($user->is_active ?? true) ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                    <i class="fas {{ ($user->is_active ?? true) ? 'fa-ban' : 'fa-check' }}"></i>
                                    {{ ($user->is_active ?? true) ? 'Deactivate Account' : 'Activate Account' }}
                                </button>
                            </form>
                            @else
                            <p class="text-muted">You cannot change your own account status.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    
    if (!name) {
        e.preventDefault();
        alert('Name is required!');
        return false;
    }
    
    if (!email) {
        e.preventDefault();
        alert('Email is required!');
        return false;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        e.preventDefault();
        alert('Please enter a valid email address!');
        return false;
    }
});
</script>
@endpush
@endsection
