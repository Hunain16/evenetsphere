@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;"><i class="fas fa-user-edit" style="color: #333333;"></i> Edit Profile</h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Update your personal information and settings</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('profile.index') }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back to Profile
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> Please fix the following errors:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Profile Information Form -->
        <div class="col-md-8">
            <div class="card bg-dark border-gold shadow">
                <div class="card-header bg-dark border-gold">
                    <h6 class="m-0 font-weight-bold text-gold">
                        <i class="fas fa-user"></i> Personal Information
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label text-white">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label text-white">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="mobile" class="form-label text-white">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('mobile') is-invalid @enderror" 
                                       id="mobile" name="mobile" value="{{ old('mobile', $user->mobile) }}" required>
                                @error('mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="department" class="form-label text-white">Department <span class="text-danger">*</span></label>
                                <select class="form-control @error('department') is-invalid @enderror" id="department" name="department" required>
                                    <option value="">Select Department</option>
                                    <option value="Computer Science" {{ old('department', $user->department) == 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                    <option value="Information Technology" {{ old('department', $user->department) == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                                    <option value="Electronics" {{ old('department', $user->department) == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                                    <option value="Mechanical" {{ old('department', $user->department) == 'Mechanical' ? 'selected' : '' }}>Mechanical</option>
                                    <option value="Civil" {{ old('department', $user->department) == 'Civil' ? 'selected' : '' }}>Civil</option>
                                    <option value="Electrical" {{ old('department', $user->department) == 'Electrical' ? 'selected' : '' }}>Electrical</option>
                                    <option value="Chemical" {{ old('department', $user->department) == 'Chemical' ? 'selected' : '' }}>Chemical</option>
                                    <option value="Other" {{ old('department', $user->department) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('department')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="enrollment_no" class="form-label text-white">Enrollment Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('enrollment_no') is-invalid @enderror" 
                                       id="enrollment_no" name="enrollment_no" value="{{ old('enrollment_no', $user->enrollment_no) }}" required>
                                @error('enrollment_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="role" class="form-label text-white">Role</label>
                                <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" readonly>
                                <small class="text-muted">Contact admin to change your role</small>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gold">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                            <a href="{{ route('profile.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Change Password Form -->
        <div class="col-md-4">
            <div class="card bg-dark border-gold shadow">
                <div class="card-header bg-dark border-gold">
                    <h6 class="m-0 font-weight-bold text-gold">
                        <i class="fas fa-lock"></i> Change Password
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.change-password') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label text-white">Current Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                   id="current_password" name="current_password" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label text-white">New Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label text-white">Confirm New Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" 
                                   id="password_confirmation" name="password_confirmation" required>
                        </div>

                        <button type="submit" class="btn btn-warning w-100">
                            <i class="fas fa-key"></i> Change Password
                        </button>
                    </form>
                </div>
            </div>

            <!-- Account Information -->
            <div class="card bg-dark border-gold shadow mt-4">
                <div class="card-header bg-dark border-gold">
                    <h6 class="m-0 font-weight-bold text-gold">
                        <i class="fas fa-info-circle"></i> Account Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <small class="text-muted">Account Status:</small><br>
                        <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    
                    <div class="mb-2">
                        <small class="text-muted">Member Since:</small><br>
                        <span class="text-white">{{ $user->created_at->format('F d, Y') }}</span>
                    </div>
                    
                    @if($user->email_verified_at)
                    <div class="mb-2">
                        <small class="text-muted">Email Verified:</small><br>
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> Verified
                        </span>
                    </div>
                    @else
                    <div class="mb-2">
                        <small class="text-muted">Email Status:</small><br>
                        <span class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i> Not Verified
                        </span>
                    </div>
                    @endif
                    
                    @if($user->last_login_at)
                    <div class="mb-2">
                        <small class="text-muted">Last Login:</small><br>
                        <span class="text-white">{{ $user->last_login_at->format('M d, Y h:i A') }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation feedback
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            }
        });
    });
});
</script>
@endpush
