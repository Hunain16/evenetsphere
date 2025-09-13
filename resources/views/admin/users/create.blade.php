@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;"">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                    <i class="fas fa-user-plus" style="color: #333333;"></i> Create New User
                </h1>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-gold">
                    <i class="fas fa-arrow-left"></i> Back to Users
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="card-header py-3" style="background: #000000; border-radius: 12px 12px 0 0; border-bottom: 1px solid #e0e0e0;">
                    <h6 class="m-0 font-futura text-white">User Information</h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.users.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label font-gilroy" style="color: #000000;">Full Name <span style="color: #dc3545;">*</span></label>
                                    <input type="text" class="form-control-custom @error('name') is-invalid @enderror"
                                           id="name" name="name" value="{{ old('name') }}" required placeholder="Enter full name">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label font-gilroy" style="color: #000000;">Email Address <span style="color: #dc3545;">*</span></label>
                                    <input type="email" class="form-control-custom @error('email') is-invalid @enderror"
                                           id="email" name="email" value="{{ old('email') }}" required placeholder="Enter email address">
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
                                           id="mobile" name="mobile" value="{{ old('mobile') }}" required>
                                    @error('mobile')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="enrollment_no" class="form-label">Enrollment Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('enrollment_no') is-invalid @enderror" 
                                           id="enrollment_no" name="enrollment_no" value="{{ old('enrollment_no') }}" required>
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
                                        <option value="Computer Science" {{ old('department') === 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                        <option value="Engineering" {{ old('department') === 'Engineering' ? 'selected' : '' }}>Engineering</option>
                                        <option value="Business" {{ old('department') === 'Business' ? 'selected' : '' }}>Business</option>
                                        <option value="Arts" {{ old('department') === 'Arts' ? 'selected' : '' }}>Arts</option>
                                        <option value="Science" {{ old('department') === 'Science' ? 'selected' : '' }}>Science</option>
                                        <option value="Mathematics" {{ old('department') === 'Mathematics' ? 'selected' : '' }}>Mathematics</option>
                                        <option value="Other" {{ old('department') === 'Other' ? 'selected' : '' }}>Other</option>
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
                                            id="role" name="role" required>
                                        <option value="">Select Role</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>
                                                {{ ucfirst($role) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Minimum 8 characters required.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                        <label class="form-check-label" for="is_active">
                                            Active User
                                        </label>
                                    </div>
                                    <div class="form-text">Uncheck to create an inactive user account.</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Role-based field visibility
document.getElementById('role').addEventListener('change', function() {
    const role = this.value;
    const enrollmentField = document.getElementById('enrollment_no').closest('.mb-3');
    const departmentField = document.getElementById('department').closest('.mb-3');
    
    if (role === 'admin') {
        // Admins might not need enrollment numbers
        enrollmentField.style.display = 'block';
        departmentField.style.display = 'block';
    } else {
        enrollmentField.style.display = 'block';
        departmentField.style.display = 'block';
    }
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('password_confirmation').value;
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match!');
        return false;
    }
    
    if (password.length < 8) {
        e.preventDefault();
        alert('Password must be at least 8 characters long!');
        return false;
    }
});
</script>
@endpush
@endsection
