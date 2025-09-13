<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventSphere - College Event Information System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        .feature-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        .stats-section {
            background: #f8f9fa;
            padding: 60px 0;
        }
        .cta-section {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
            padding: 80px 0;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-calendar-alt"></i> EventSphere
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav me-auto">
                    <a class="nav-link" href="{{ route('events.index') }}">Events</a>
                    <a class="nav-link" href="#features">Features</a>
                    <a class="nav-link" href="#about">About</a>
                </div>
                
                <div class="navbar-nav">
                    @auth
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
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
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Welcome to EventSphere</h1>
                    <p class="lead mb-4">Your comprehensive college event management system. Discover, register, and participate in exciting campus events.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('events.index') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-calendar"></i> Browse Events
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-user-plus"></i> Join Now
                            </a>
                        @endguest
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <i class="fas fa-calendar-alt" style="font-size: 200px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold">Why Choose EventSphere?</h2>
                    <p class="lead text-muted">Everything you need for seamless event management</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Easy Registration</h5>
                            <p class="card-text">Quick and simple event registration with QR code generation for seamless check-ins.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-users fa-3x text-success mb-3"></i>
                            <h5 class="card-title">Event Management</h5>
                            <p class="card-text">Comprehensive tools for organizers to create, manage, and track events efficiently.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-certificate fa-3x text-warning mb-3"></i>
                            <h5 class="card-title">Digital Certificates</h5>
                            <p class="card-text">Automatic certificate generation and distribution for event participants.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-qrcode fa-3x text-info mb-3"></i>
                            <h5 class="card-title">QR Code Attendance</h5>
                            <p class="card-text">Modern QR code-based attendance tracking for accurate event participation records.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-images fa-3x text-danger mb-3"></i>
                            <h5 class="card-title">Media Gallery</h5>
                            <p class="card-text">Share and manage event photos, videos, and documents in organized galleries.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-chart-bar fa-3x text-secondary mb-3"></i>
                            <h5 class="card-title">Analytics & Reports</h5>
                            <p class="card-text">Detailed analytics and reporting tools to track event performance and engagement.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="mb-3">
                        <i class="fas fa-calendar fa-3x text-primary"></i>
                    </div>
                    <h3 class="fw-bold">500+</h3>
                    <p class="text-muted">Events Organized</p>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <i class="fas fa-users fa-3x text-success"></i>
                    </div>
                    <h3 class="fw-bold">10,000+</h3>
                    <p class="text-muted">Active Students</p>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <i class="fas fa-university fa-3x text-warning"></i>
                    </div>
                    <h3 class="fw-bold">50+</h3>
                    <p class="text-muted">Departments</p>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <i class="fas fa-certificate fa-3x text-info"></i>
                    </div>
                    <h3 class="fw-bold">25,000+</h3>
                    <p class="text-muted">Certificates Issued</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4">About EventSphere</h2>
                    <p class="lead">EventSphere is a comprehensive college event management system designed to streamline the entire event lifecycle from creation to completion.</p>
                    <p>Our platform empowers students, organizers, and administrators with powerful tools to discover, manage, and participate in campus events seamlessly.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Role-based access control</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Real-time notifications</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Mobile-responsive design</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Comprehensive reporting</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <i class="fas fa-graduation-cap" style="font-size: 150px; color: #667eea; opacity: 0.7;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4">Ready to Get Started?</h2>
            <p class="lead mb-4">Join thousands of students and organizers using EventSphere for their campus events.</p>
            <div class="d-flex justify-content-center gap-3">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-user-plus"></i> Create Account
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-calendar-alt"></i> EventSphere</h5>
                    <p class="text-muted">Your comprehensive college event management system.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted mb-0">&copy; {{ date('Y') }} EventSphere. All rights reserved.</p>
                    <small class="text-muted">Laravel v{{ Illuminate\Foundation\Application::VERSION }}</small>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
