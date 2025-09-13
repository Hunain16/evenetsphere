@extends('layouts.app')

@section('title', 'Student Dashboard - EventSphere')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/twogood.css') }}">
<link rel="stylesheet" href="{{ asset('css/custom-fonts.css') }}">
<style>
    body {
        background: #F8F0EB !important;
        color: #000000 !important;
        font-family: 'Gilroy', sans-serif;
    }

    /* Sidebar Styles */
    .sidebar {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        min-height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        width: 250px;
        z-index: 1000;
        transition: all 0.3s ease;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }

    .sidebar-header {
        padding: 20px;
        background: rgba(0,0,0,0.1);
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-header h4 {
        color: #fff;
        margin: 0;
        font-family: 'Futura', sans-serif;
        font-size: 1.2rem;
    }

    .sidebar-menu {
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .sidebar-menu li {
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-menu a {
        display: block;
        padding: 15px 20px;
        color: #ecf0f1;
        text-decoration: none;
        transition: all 0.3s ease;
        font-family: 'Gilroy', sans-serif;
    }

    .sidebar-menu a:hover {
        background: rgba(255,255,255,0.1);
        color: #fff;
        padding-left: 30px;
    }

    .sidebar-menu a.active {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        color: #fff;
        border-left: 4px solid #fff;
    }

    .sidebar-menu i {
        width: 20px;
        margin-right: 10px;
        text-align: center;
    }

    /* Main Content */
    .main-content {
        margin-left: 250px;
        padding: 20px;
        min-height: 100vh;
        background: #F8F0EB;
    }

    .dashboard-card {
        background: #fff !important;
        border: 1px solid #e3e6f0;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        color: #000000 !important;
    }

    .dashboard-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    .dashboard-card .card-body {
        background: #fff !important;
        color: #000000 !important;
    }

    .dashboard-card h4, .dashboard-card h5, .dashboard-card h6 {
        color: #000000 !important;
        font-family: 'Futura', sans-serif;
    }

    .stat-card .stat-number {
        color: #000000 !important;
        font-weight: bold;
        font-size: 2rem;
    }

    .stat-card .stat-label {
        color: #666666 !important;
        font-size: 0.9rem;
    }

    .dashboard-card p, .dashboard-card span, .dashboard-card div {
        color: #000000 !important;
    }

    .dashboard-card .text-muted {
        color: #666666 !important;
    }

    .table-custom {
        color: #000000 !important;
    }

    .table-custom th {
        color: #000000 !important;
        background-color: #F8F0EB !important;
    }

    .table-custom td {
        color: #000000 !important;
    }
    .dashboard-card p, .dashboard-card .text-muted {
        color: #666666 !important;
    }
    .btn-gold {
        background: #333333;
        color: #F8F0EB;
        border: none;
        border-radius: 25px;
        padding: 10px 20px;
        font-family: 'Gilroy', sans-serif;
        font-weight: 500;
    }
    .btn-gold:hover {
        background: #000000;
        color: #F8F0EB;
    }
    .btn-outline-gold {
        background: transparent;
        color: #333333;
        border: 2px solid #333333;
        border-radius: 25px;
        padding: 10px 20px;
        font-family: 'Gilroy', sans-serif;
        font-weight: 500;
    }
    .btn-outline-gold:hover {
        background: #333333;
        color: #F8F0EB;
    }
</style>
@endpush

@section('content')
<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <h4><i class="fas fa-graduation-cap"></i> Student Panel</h4>
        <small style="color: #bdc3c7;">{{ auth()->user()->name }}</small>
    </div>
    <ul class="sidebar-menu">
        <li><a href="{{ route('participant.dashboard') }}" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="{{ route('events.index') }}"><i class="fas fa-calendar"></i> Browse Events</a></li>
        <li><a href="{{ route('registrations.my-registrations') }}"><i class="fas fa-clipboard-list"></i> My Registrations</a></li>
        <li><a href="{{ route('certificates.my') }}"><i class="fas fa-certificate"></i> My Certificates</a></li>
        <li><a href="{{ route('gallery.index') }}"><i class="fas fa-images"></i> Gallery</a></li>
        <li><a href="{{ route('media.saved') }}"><i class="fas fa-heart"></i> Saved Media</a></li>
        <li><a href="{{ route('participant.feedback') }}"><i class="fas fa-comments"></i> My Feedback</a></li>
        <li><a href="{{ route('profile.show') }}"><i class="fas fa-user"></i> Profile</a></li>
        <li><a href="{{ route('notifications.index') }}"><i class="fas fa-bell"></i> Notifications</a></li>
        <li><a href="{{ route('help.index') }}"><i class="fas fa-question-circle"></i> Help & Support</a></li>
        <li>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0" style="color: #000000; font-family: 'Futura', sans-serif;">
                <i class="fas fa-graduation-cap" style="color: #333333;"></i> Student Dashboard
            </h1>
            <p class="mb-0" style="color: #666666; font-family: 'Gilroy', sans-serif;">
                Welcome back, {{ auth()->user()->name }}! Here's your academic journey overview.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('events.index') }}" class="btn btn-gold">
                <i class="fas fa-search"></i> Browse Events
            </a>
            <a href="{{ route('registrations.my-registrations') }}" class="btn btn-outline-gold">
                <i class="fas fa-plus"></i> My Registrations
            </a>
        </div>
    </div>

    <!-- Stats Cards Row -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-clipboard-list fa-2x mb-2" style="color: #333333;"></i>
                    <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['total_registrations'] ?? 0 }}</h4>
                    <p style="color: #666666 !important;">My Registrations</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-2x mb-2" style="color: #28a745;"></i>
                    <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['attended_events'] ?? 0 }}</h4>
                    <p style="color: #666666 !important;">Events Attended</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-certificate fa-2x mb-2" style="color: #ffc107;"></i>
                    <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['certificates_earned'] ?? 0 }}</h4>
                    <p style="color: #666666 !important;">Certificates Earned</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-heart fa-2x mb-2" style="color: #dc3545;"></i>
                    <h4 style="color: #000000 !important; font-family: 'Futura', sans-serif;">{{ $stats['wishlist_count'] ?? 0 }}</h4>
                    <p style="color: #666666 !important;">Wishlist Items</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- My Registered Events -->
        <div class="col-lg-8 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 style="color: #000000 !important; font-family: 'Futura', sans-serif; margin: 0;">
                            <i class="fas fa-calendar-check" style="color: #333333;"></i> My Registered Events
                        </h5>
                        <a href="{{ route('events.index') }}" class="btn btn-gold btn-sm">Browse All Events</a>
                    </div>
                </div>
                <div class="card-body">
                    @if($registrations && $registrations->count() > 0)
                        <div class="row">
                            @foreach($registrations->take(4) as $registration)
                            <div class="col-md-6 mb-3">
                                <div class="dashboard-card" style="border-left: 4px solid #333333;">
                                    <div class="card-body">
                                        <h6 style="color: #000000 !important; font-family: 'Futura', sans-serif;">
                                            <a href="{{ route('events.show', $registration->event) }}" style="color: #000000; text-decoration: none;">
                                                {{ Str::limit($registration->event->title, 40) }}
                                            </a>
                                        </h6>
                                        <p style="color: #666666 !important; font-size: 0.9rem; margin-bottom: 0.5rem;">
                                            <i class="fas fa-calendar" style="color: #333333;"></i> {{ $registration->event->event_date ? $registration->event->event_date->format('M d, Y') : 'TBD' }}<br>
                                            <i class="fas fa-clock" style="color: #333333;"></i> {{ $registration->event->start_time ? $registration->event->start_time->format('g:i A') : 'TBD' }}<br>
                                            <i class="fas fa-map-marker-alt" style="color: #333333;"></i> {{ $registration->event->venue }}
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge-custom">{{ ucfirst($registration->event->status) }}</span>
                                            <a href="{{ route('events.show', $registration->event) }}" class="btn btn-outline-gold btn-sm">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @if($registrations->count() > 4)
                            <div class="text-center mt-3">
                                <a href="{{ route('registrations.my-registrations') }}" class="btn btn-outline-gold">
                                    View All My Registrations ({{ $registrations->count() }})
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x mb-3" style="color: #666666;"></i>
                            <p style="color: #666666;">You haven't registered for any events yet.</p>
                            <a href="{{ route('events.index') }}" class="btn btn-gold">Browse Events</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Activity & Achievements -->
        <div class="col-lg-4 mb-4">
            <!-- Recent Activity -->
            <div class="dashboard-card mb-4">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 style="color: #000000 !important; font-family: 'Futura', sans-serif; margin: 0;">
                        <i class="fas fa-clock" style="color: #333333;"></i> Recent Activity
                    </h5>
                </div>
                <div class="card-body">
                    @if($attendanceHistory && $attendanceHistory->count() > 0)
                        <div class="activity-timeline">
                            @foreach($attendanceHistory->take(5) as $attendance)
                            <div class="activity-item mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="activity-icon me-3">
                                        <i class="fas fa-check-circle" style="color: #28a745;"></i>
                                    </div>
                                    <div class="activity-content">
                                        <h6 style="color: #000000 !important; font-family: 'Futura', sans-serif; margin-bottom: 0.25rem;">
                                            {{ Str::limit($attendance->event->title, 30) }}
                                        </h6>
                                        <p style="color: #666666 !important; font-size: 0.85rem; margin: 0;">
                                            Attended on {{ $attendance->created_at ? $attendance->created_at->format('M d, Y') : 'Unknown date' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-history fa-2x mb-2" style="color: #666666;"></i>
                            <p style="color: #666666;">No recent activity found.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Certificates -->
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 style="color: #000000 !important; font-family: 'Futura', sans-serif; margin: 0;">
                            <i class="fas fa-certificate" style="color: #ffc107;"></i> My Certificates
                        </h5>
                        <a href="{{ route('certificates.my') }}" class="btn btn-outline-gold btn-sm">View All</a>
                    </div>
                </div>
                <div class="card-body">
                    @if($recentCertificates && $recentCertificates->count() > 0)
                        <div class="certificates-list">
                            @foreach($recentCertificates->take(3) as $certificate)
                            <div class="certificate-item mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="certificate-icon me-3">
                                        <i class="fas fa-award" style="color: #ffc107;"></i>
                                    </div>
                                    <div class="certificate-content flex-grow-1">
                                        <h6 style="color: #000000 !important; font-family: 'Futura', sans-serif; margin-bottom: 0.25rem;">
                                            {{ Str::limit($certificate->event->title, 25) }}
                                        </h6>
                                        <p style="color: #666666 !important; font-size: 0.85rem; margin-bottom: 0.5rem;">
                                            Issued: {{ $certificate->issued_date ? $certificate->issued_date->format('M d, Y') : 'Unknown date' }}
                                        </p>
                                        <a href="{{ route('certificates.download', $certificate) }}" class="btn btn-outline-gold btn-sm">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-certificate fa-2x mb-2" style="color: #666666;"></i>
                            <p style="color: #666666;">No certificates earned yet.</p>
                            <small style="color: #666666;">Complete events to earn certificates!</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Announcements -->
    @if($announcements->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-bullhorn"></i> Recent Announcements
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($announcements->take(3) as $announcement)
                        <div class="col-md-4 mb-3">
                            <div class="card border-left-info">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $announcement->title }}</h6>
                                    <p class="card-text">{{ Str::limit($announcement->content, 100) }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> {{ $announcement->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Images from My Events -->
    @if($recentImages->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-images"></i> Recent Images from My Events
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($recentImages->take(4) as $image)
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card border-0 shadow-sm">
                                <div style="height: 200px; overflow: hidden; border-radius: 8px;">
                                    <img src="{{ $image->file_url }}"
                                         alt="{{ $image->caption ?? $image->event->title }}"
                                         class="img-fluid w-100 h-100"
                                         style="object-fit: cover; transition: transform 0.3s ease;"
                                         onmouseover="this.style.transform='scale(1.05)'"
                                         onmouseout="this.style.transform='scale(1)'">
                                </div>
                                <div class="card-body p-2">
                                    <h6 class="card-title mb-1" style="font-size: 0.9rem; color: #000;">
                                        {{ $image->event->title }}
                                    </h6>
                                    <p class="card-text mb-1" style="font-size: 0.8rem; color: #666;">
                                        {{ Str::limit($image->caption ?? 'Event photo', 50) }}
                                    </p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> {{ $image->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('public.gallery') }}" class="btn btn-outline-success">
                            <i class="fas fa-images me-2"></i>View All Gallery
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Featured Images -->
    @if($featuredImages->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-star"></i> Featured Event Images
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($featuredImages->take(3) as $image)
                        <div class="col-md-4 mb-3">
                            <div class="card border-0 shadow">
                                <div style="height: 250px; overflow: hidden; border-radius: 8px;">
                                    <img src="{{ $image->file_url }}"
                                         alt="{{ $image->caption ?? $image->event->title }}"
                                         class="img-fluid w-100 h-100"
                                         style="object-fit: cover; transition: transform 0.3s ease;"
                                         onmouseover="this.style.transform='scale(1.05)'"
                                         onmouseout="this.style.transform='scale(1)'">
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title" style="color: #000;">
                                        <i class="fas fa-star text-warning me-1"></i>
                                        {{ $image->event->title }}
                                    </h6>
                                    <p class="card-text" style="color: #666;">
                                        {{ Str::limit($image->caption ?? $image->description ?? 'Featured event photo', 80) }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-user"></i> {{ $image->uploadedBy->name ?? 'Unknown' }}
                                        </small>
                                        <a href="{{ route('gallery.detail', $image) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('events.index') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-search me-2"></i>Browse Events
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('registrations.my-registrations') }}" class="btn btn-success btn-block">
                                <i class="fas fa-list me-2"></i>My Registrations
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('certificates.my') }}" class="btn btn-warning btn-block">
                                <i class="fas fa-certificate me-2"></i>My Certificates
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('wishlist.index') }}" class="btn btn-info btn-block">
                                <i class="fas fa-heart me-2"></i>My Wishlist
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> <!-- End main-content -->
@endsection
