@extends('layouts.public')

@section('title', 'Register - EventSphere College')

@section('content')
<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-6 col-md-8">
                <div class="auth-card">
                    <div class="auth-header text-center mb-4">
                        <h2 class="auth-title">Join EventSphere</h2>
                        <p class="auth-subtitle">Create your account to access college events</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" class="auth-form">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">
                                        <i class="fas fa-user me-2"></i>Full Name
                                    </label>
                                    <input id="name" type="text" 
                                           class="form-control auth-input @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name') }}" 
                                           required autocomplete="name" autofocus
                                           placeholder="Enter your full name">
                                    @error('name')
                                        <div class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope me-2"></i>Email Address
                                    </label>
                                    <input id="email" type="email" 
                                           class="form-control auth-input @error('email') is-invalid @enderror" 
                                           name="email" value="{{ old('email') }}" 
                                           required autocomplete="email"
                                           placeholder="Enter your email">
                                    @error('email')
                                        <div class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="mobile" class="form-label">
                                        <i class="fas fa-phone me-2"></i>Mobile Number
                                    </label>
                                    <input id="mobile" type="text" 
                                           class="form-control auth-input @error('mobile') is-invalid @enderror" 
                                           name="mobile" value="{{ old('mobile') }}" 
                                           required
                                           placeholder="Enter your mobile number">
                                    @error('mobile')
                                        <div class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="department" class="form-label">
                                        <i class="fas fa-building me-2"></i>Department
                                    </label>
                                    <input id="department" type="text" 
                                           class="form-control auth-input @error('department') is-invalid @enderror" 
                                           name="department" value="{{ old('department') }}" 
                                           required
                                           placeholder="Enter your department">
                                    @error('department')
                                        <div class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="enrollment_no" class="form-label">
                                <i class="fas fa-id-card me-2"></i>Enrollment Number
                            </label>
                            <input id="enrollment_no" type="text" 
                                   class="form-control auth-input @error('enrollment_no') is-invalid @enderror" 
                                   name="enrollment_no" value="{{ old('enrollment_no') }}" 
                                   required
                                   placeholder="Enter your enrollment number">
                            @error('enrollment_no')
                                <div class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock me-2"></i>Password
                                    </label>
                                    <input id="password" type="password" 
                                           class="form-control auth-input @error('password') is-invalid @enderror" 
                                           name="password" required autocomplete="new-password"
                                           placeholder="Enter your password">
                                    @error('password')
                                        <div class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label for="password_confirmation" class="form-label">
                                        <i class="fas fa-lock me-2"></i>Confirm Password
                                    </label>
                                    <input id="password_confirmation" type="password" 
                                           class="form-control auth-input" 
                                           name="password_confirmation" required autocomplete="new-password"
                                           placeholder="Confirm your password">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <button type="submit" class="btn btn-gold w-100 py-3">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="text-white mb-0">Already have an account? 
                                <a href="{{ route('login') }}" class="text-gold text-decoration-none fw-bold">Sign In</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.auth-container {
    background: linear-gradient(135deg, var(--black) 0%, var(--soft-black) 50%, var(--dark-black) 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.auth-card {
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid var(--gold);
    border-radius: 20px;
    padding: 3rem;
    box-shadow: 0 20px 40px rgba(255, 215, 0, 0.1);
}

.auth-title {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--gold);
    margin-bottom: 0.5rem;
}

.auth-subtitle {
    color: var(--white);
    opacity: 0.8;
    font-size: 1.1rem;
}

.form-label {
    color: var(--gold);
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.auth-input {
    background: rgba(255, 255, 255, 0.1);
    border: 2px solid rgba(255, 215, 0, 0.3);
    border-radius: 10px;
    color: var(--white);
    padding: 1rem;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.auth-input:focus {
    background: rgba(255, 255, 255, 0.15);
    border-color: var(--gold);
    box-shadow: 0 0 20px rgba(255, 215, 0, 0.2);
    color: var(--white);
}

.auth-input::placeholder {
    color: rgba(255, 255, 255, 0.5);
}
</style>
@endsection
