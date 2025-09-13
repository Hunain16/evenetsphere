@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 font-futura" style="color: #000000;">
            <i class="fas fa-user" style="color: #333333;"></i> My Profile
        </h1>
        <div class="d-flex gap-2">
            <a href="{{ route('profile.edit') }}" class="btn btn-gold">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Profile Information -->
        <div class="col-md-4">
            <div class="card bg-dark border-gold shadow">
                <div class="card-header bg-dark border-gold">
                    <h6 class="m-0 font-weight-bold text-gold">Profile Information</h6>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="avatar-circle mx-auto mb-3" style="width: 100px; height: 100px; background: linear-gradient(135deg, #FFD700, #B8860B); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user fa-3x text-dark"></i>
                        </div>
                        <h5 class="text-white">{{ auth()->user()->name }}</h5>
                        <span class="badge 
                            @if(auth()->user()->role === 'admin') bg-danger
                            @elseif(auth()->user()->role === 'organizer') bg-warning
                            @elseif(auth()->user()->role === 'participant') bg-success
                            @else bg-secondary
                            @endif">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                    
                    <div class="text-start">
                        <p class="mb-2"><strong class="text-gold">Email:</strong> <span class="text-white">{{ auth()->user()->email }}</span></p>
                        @if(auth()->user()->mobile)
                        <p class="mb-2"><strong class="text-gold">Mobile:</strong> <span class="text-white">{{ auth()->user()->mobile }}</span></p>
                        @endif
                        @if(auth()->user()->department)
                        <p class="mb-2"><strong class="text-gold">Department:</strong> <span class="text-white">{{ auth()->user()->department }}</span></p>
                        @endif
                        @if(auth()->user()->enrollment_no)
                        <p class="mb-2"><strong class="text-gold">Enrollment No:</strong> <span class="text-white">{{ auth()->user()->enrollment_no }}</span></p>
                        @endif
                        <p class="mb-2"><strong class="text-gold">Member Since:</strong> <span class="text-white">{{ auth()->user()->created_at ? auth()->user()->created_at->format('M d, Y') : 'Unknown' }}</span></p>
                        @if(auth()->user()->last_login_at)
                        <p class="mb-0"><strong class="text-gold">Last Login:</strong> <span class="text-white">{{ auth()->user()->last_login_at->diffForHumans() }}</span></p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="col-md-8">
            <div class="row mb-4">
                @if(auth()->user()->canOrganizeEvents())
                <!-- Organizer/Admin Stats -->
                <div class="col-md-3 mb-3">
                    <div class="card bg-dark border-gold shadow h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar fa-2x text-gold mb-2"></i>
                            <h4 class="text-white">{{ auth()->user()->organizedEvents->count() }}</h4>
                            <p class="text-muted mb-0">Events Organized</p>
                        </div>
                    </div>
                </div>
                @endif
                
                <div class="col-md-3 mb-3">
                    <div class="card bg-dark border-gold shadow h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                            <h4 class="text-white">{{ auth()->user()->registrations->count() }}</h4>
                            <p class="text-muted mb-0">Events Registered</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card bg-dark border-gold shadow h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-certificate fa-2x text-warning mb-2"></i>
                            <h4 class="text-white">{{ auth()->user()->certificates->count() }}</h4>
                            <p class="text-muted mb-0">Certificates Earned</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card bg-dark border-gold shadow h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-heart fa-2x text-danger mb-2"></i>
                            <h4 class="text-white">{{ auth()->user()->wishlists->count() }}</h4>
                            <p class="text-muted mb-0">Wishlist Items</p>
                        </div>
                    </div>
                </div>
            </div>

            @if(auth()->user()->role === 'participant')
            <!-- Activity Overview for Students -->
            <div class="dashboard-card mb-4">
                <div class="card-header py-3" style="background: #000000; border-radius: 12px 12px 0 0;">
                    <h5 class="font-futura text-white mb-0"><i class="fas fa-chart-line"></i> Activity Overview</h5>
                </div>
                <div class="card-body">
                    <!-- Event History Timeline -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="font-futura mb-3" style="color: #000000;">Event History Timeline</h6>
                            <div class="timeline">
                                @forelse(auth()->user()->registrations()->with('event')->latest()->take(5)->get() as $registration)
                                <div class="timeline-item mb-3">
                                    <div class="d-flex align-items-start">
                                        <div class="timeline-marker me-3">
                                            @if($registration->status === 'confirmed')
                                                <i class="fas fa-check-circle text-success fa-lg"></i>
                                            @elseif($registration->status === 'pending')
                                                <i class="fas fa-clock text-warning fa-lg"></i>
                                            @else
                                                <i class="fas fa-times-circle text-danger fa-lg"></i>
                                            @endif
                                        </div>
                                        <div class="timeline-content flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="font-futura mb-1" style="color: #000000;">{{ $registration->event->title }}</h6>
                                                    <p class="mb-1 font-gilroy" style="color: #666666;">
                                                        <i class="fas fa-calendar"></i> {{ $registration->event->event_date ? $registration->event->event_date->format('M d, Y') : 'No date set' }}
                                                        <span class="ms-2"><i class="fas fa-map-marker-alt"></i> {{ $registration->event->venue }}</span>
                                                    </p>
                                                    <span class="badge
                                                        @if($registration->status === 'confirmed') bg-success
                                                        @elseif($registration->status === 'pending') bg-warning
                                                        @else bg-danger
                                                        @endif">
                                                        {{ ucfirst($registration->status) }}
                                                    </span>
                                                </div>
                                                <small class="text-muted">{{ $registration->created_at ? $registration->created_at->diffForHumans() : 'Unknown' }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-calendar-times fa-3x mb-3" style="color: #cccccc;"></i>
                                    <p class="font-gilroy" style="color: #666666;">No event history found</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Certificates & Awards -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="font-futura mb-3" style="color: #000000;">Certificates & Awards</h6>
                            <div class="row">
                                @forelse(auth()->user()->certificates()->latest()->take(4)->get() as $certificate)
                                <div class="col-md-6 mb-3">
                                    <div class="certificate-card p-3" style="border: 1px solid #d3d3d3; border-radius: 8px; background: #ffffff;">
                                        <div class="d-flex align-items-center">
                                            <div class="certificate-icon me-3">
                                                <i class="fas fa-certificate fa-2x text-warning"></i>
                                            </div>
                                            <div class="certificate-info">
                                                <h6 class="font-futura mb-1" style="color: #000000;">{{ $certificate->event->title }}</h6>
                                                <p class="mb-1 font-gilroy" style="color: #666666; font-size: 0.9rem;">
                                                    Certificate of Participation
                                                </p>
                                                <small class="text-muted">Issued: {{ $certificate->created_at ? $certificate->created_at->format('M d, Y') : 'Unknown' }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12 text-center py-4">
                                    <i class="fas fa-award fa-3x mb-3" style="color: #cccccc;"></i>
                                    <p class="font-gilroy" style="color: #666666;">No certificates earned yet</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Statistics -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="stat-card text-center p-3" style="border: 1px solid #d3d3d3; border-radius: 8px;">
                                <i class="fas fa-calendar-check fa-2x mb-2" style="color: #27ae60;"></i>
                                <h4 class="font-futura" style="color: #000000;">{{ auth()->user()->attendance()->where('attended', true)->count() }}</h4>
                                <p class="font-gilroy mb-0" style="color: #666666;">Events Attended</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="stat-card text-center p-3" style="border: 1px solid #d3d3d3; border-radius: 8px;">
                                <i class="fas fa-percentage fa-2x mb-2" style="color: #3498db;"></i>
                                <h4 class="font-futura" style="color: #000000;">
                                    {{ auth()->user()->registrations()->count() > 0 ? round((auth()->user()->attendance()->where('attended', true)->count() / auth()->user()->registrations()->count()) * 100) : 0 }}%
                                </h4>
                                <p class="font-gilroy mb-0" style="color: #666666;">Attendance Rate</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="stat-card text-center p-3" style="border: 1px solid #d3d3d3; border-radius: 8px;">
                                <i class="fas fa-star fa-2x mb-2" style="color: #f39c12;"></i>
                                <h4 class="font-futura" style="color: #000000;">{{ auth()->user()->certificates()->count() }}</h4>
                                <p class="font-gilroy mb-0" style="color: #666666;">Certificates Earned</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Recent Activity -->
            <div class="dashboard-card">
                <div class="card-header bg-dark border-gold">
                    <h6 class="m-0 font-weight-bold text-gold">Recent Activity</h6>
                </div>
                <div class="card-body">
                    @if(auth()->user()->canOrganizeEvents())
                    <!-- Recent Events Organized -->
                    <h6 class="text-white mb-3">Recent Events Organized</h6>
                    @forelse(auth()->user()->organizedEvents()->latest()->take(3)->get() as $event)
                    <div class="d-flex align-items-center mb-3 p-3 bg-secondary rounded">
                        <div class="me-3">
                            <i class="fas fa-calendar text-gold fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-white mb-1">{{ $event->title }}</h6>
                            <p class="text-muted mb-0">{{ $event->event_date ? $event->event_date->format('M d, Y') : 'No date' }} • {{ $event->registrations->count() }} registrations</p>
                        </div>
                        <div>
                            <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-gold">View</a>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted">No events organized yet.</p>
                    @endforelse
                    @endif

                    <!-- Recent Registrations -->
                    <h6 class="text-white mb-3 mt-4">Recent Registrations</h6>
                    @forelse(auth()->user()->registrations()->with('event')->latest()->take(3)->get() as $registration)
                    <div class="d-flex align-items-center mb-3 p-3 bg-secondary rounded">
                        <div class="me-3">
                            <i class="fas fa-user-check text-success fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="text-white mb-1">{{ $registration->event->title }}</h6>
                            <p class="text-muted mb-0">Registered {{ $registration->created_at ? $registration->created_at->diffForHumans() : 'Unknown' }} • Status: {{ ucfirst($registration->status) }}</p>
                        </div>
                        <div>
                            <a href="{{ route('events.show', $registration->event) }}" class="btn btn-sm btn-outline-gold">View</a>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted">No registrations yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
