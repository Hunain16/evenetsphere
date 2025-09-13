<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Verification - EventSphere</title>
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

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header text-center bg-primary text-white">
                        <h3><i class="fas fa-shield-alt"></i> Certificate Verification</h3>
                    </div>
                    <div class="card-body">
                        @if($certificate)
                            <!-- Valid Certificate -->
                            <div class="text-center mb-4">
                                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                <h4 class="text-success">Certificate Verified Successfully!</h4>
                                <p class="text-muted">This certificate is authentic and has been verified.</p>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <h6><i class="fas fa-user"></i> Participant Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <p><strong>Name:</strong> {{ $certificate->user->name }}</p>
                                            <p><strong>Email:</strong> {{ $certificate->user->email }}</p>
                                            <p><strong>Department:</strong> {{ $certificate->user->department }}</p>
                                            <p class="mb-0"><strong>Enrollment No:</strong> {{ $certificate->user->enrollment_no }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <h6><i class="fas fa-calendar"></i> Event Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <p><strong>Event:</strong> {{ $certificate->event->title }}</p>
                                            <p><strong>Date:</strong> {{ $certificate->event->formatted_date }}</p>
                                            <p><strong>Venue:</strong> {{ $certificate->event->venue }}</p>
                                            <p class="mb-0"><strong>Organizer:</strong> {{ $certificate->event->organizer->name }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <h6><i class="fas fa-certificate"></i> Certificate Details</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Certificate Number:</strong> 
                                                        <code>{{ $certificate->certificate_number }}</code>
                                                    </p>
                                                    <p><strong>Issue Date:</strong> {{ $certificate->issued_date->format('F d, Y') }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Status:</strong> 
                                                        <span class="badge {{ $certificate->status_badge }}">
                                                            {{ ucfirst($certificate->status) }}
                                                        </span>
                                                    </p>
                                                    <p><strong>Issued By:</strong> {{ $certificate->issuedBy->name ?? 'System' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>Verification Complete:</strong> This certificate has been verified as authentic and was issued by EventSphere.
                                </div>
                                
                                @auth
                                    @if(auth()->id() === $certificate->user_id)
                                        <a href="{{ route('certificates.download', $certificate) }}" class="btn btn-primary me-2">
                                            <i class="fas fa-download"></i> Download Certificate
                                        </a>
                                    @endif
                                @endauth
                                
                                <a href="{{ route('events.show', $certificate->event) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-eye"></i> View Event Details
                                </a>
                            </div>
                        @else
                            <!-- Invalid Certificate -->
                            <div class="text-center mb-4">
                                <i class="fas fa-times-circle fa-4x text-danger mb-3"></i>
                                <h4 class="text-danger">Certificate Not Found</h4>
                                <p class="text-muted">The verification code you provided is invalid or the certificate does not exist.</p>
                            </div>

                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Verification Failed:</strong> 
                                <ul class="mb-0 mt-2">
                                    <li>The verification code may be incorrect</li>
                                    <li>The certificate may have been revoked</li>
                                    <li>The certificate may not exist in our system</li>
                                </ul>
                            </div>

                            <div class="text-center">
                                <p class="text-muted">Please check the verification code and try again, or contact the event organizer for assistance.</p>
                                <a href="{{ route('events.index') }}" class="btn btn-primary">
                                    <i class="fas fa-arrow-left"></i> Back to Events
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Verification Instructions -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6><i class="fas fa-question-circle"></i> How to Verify a Certificate</h6>
                    </div>
                    <div class="card-body">
                        <ol>
                            <li>Locate the verification code on the certificate (usually at the bottom)</li>
                            <li>Visit this verification page</li>
                            <li>Enter or scan the verification code</li>
                            <li>View the verification results</li>
                        </ol>
                        <p class="text-muted mb-0">
                            <i class="fas fa-shield-alt"></i>
                            All certificates issued through EventSphere are digitally verifiable and tamper-proof.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
