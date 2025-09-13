@extends('layouts.app')

@section('title', 'My Registrations')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-white">
                <i class="fas fa-list text-gold"></i> My Registrations
            </h1>
            <p class="text-muted mb-0">View and manage your event registrations</p>
        </div>
        <div>
            <a href="{{ route('events.index') }}" class="btn btn-gold">
                <i class="fas fa-search"></i> Browse Events
            </a>
        </div>
    </div>
    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Registrations List -->
    <div class="row">
        @forelse($registrations as $registration)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card bg-dark border-gold h-100 shadow-lg">
                    @if($registration->event->banner_image)
                        <img src="{{ Storage::url($registration->event->banner_image) }}" class="card-img-top" alt="{{ $registration->event->title }}" style="height: 150px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 150px;">
                            <i class="{{ $registration->event->category_icon ?? 'fas fa-calendar' }} fa-2x text-gold"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-gold text-dark">{{ ucfirst($registration->status ?? 'registered') }}</span>
                            <span class="badge bg-success">{{ ucfirst($registration->payment_status ?? 'paid') }}</span>
                        </div>

                        <h5 class="card-title text-white">{{ $registration->event->title }}</h5>
                        <p class="card-text text-light small">{{ Str::limit($registration->event->description, 80) }}</p>
                            
                        <div class="mt-auto">
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <small class="text-light">
                                        <i class="fas fa-calendar text-gold"></i> {{ $registration->event->formatted_date ?? $registration->event->event_date->format('M d, Y') }}
                                    </small>
                                </div>
                                <div class="col-6">
                                    <small class="text-light">
                                        <i class="fas fa-clock text-gold"></i> {{ $registration->event->formatted_time ?? $registration->event->start_time }}
                                    </small>
                                </div>
                            </div>

                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <small class="text-light">
                                        <i class="fas fa-map-marker-alt text-gold"></i> {{ $registration->event->venue }}
                                    </small>
                                </div>
                                <div class="col-6">
                                    <small class="text-light">
                                        <i class="fas fa-calendar-plus text-gold"></i> {{ $registration->created_at->format('M d') }}
                                    </small>
                                </div>
                            </div>

                            @if(isset($registration->amount_paid) && $registration->amount_paid > 0)
                                <div class="text-center mb-2">
                                    <span class="badge bg-gold text-dark">
                                        <i class="fas fa-rupee-sign"></i> {{ number_format($registration->amount_paid, 2) }}
                                    </span>
                                </div>
                            @endif

                            <div class="d-grid gap-2">
                                <a href="{{ route('events.show', $registration->event) }}" class="btn btn-outline-gold btn-sm">
                                    <i class="fas fa-eye"></i> View Event
                                </a>

                                @if(method_exists($registration, 'isConfirmed') && $registration->isConfirmed() && isset($registration->qr_code))
                                    <a href="{{ route('registrations.qr-code', $registration) }}" class="btn btn-gold btn-sm">
                                        <i class="fas fa-qrcode"></i> Download QR Code
                                    </a>
                                @endif

                                @if(method_exists($registration, 'isPending') && $registration->isPending() && $registration->event->registration_fee > 0)
                                    <a href="{{ route('registrations.payment', $registration) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-credit-card"></i> Complete Payment
                                    </a>
                                @endif

                                @if(method_exists($registration, 'isConfirmed') && $registration->isConfirmed() && method_exists($registration->event, 'isUpcoming') && $registration->event->isUpcoming() && $registration->event->event_date > now()->addDays(1))
                                    <form method="POST" action="{{ route('events.cancel', $registration->event) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm w-100"
                                                onclick="return confirm('Are you sure you want to cancel your registration?')">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card bg-dark border-gold">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-ticket-alt fa-3x text-gold mb-3"></i>
                        <h4 class="text-white">No registrations found</h4>
                        <p class="text-light">You haven't registered for any events yet.</p>
                        <a href="{{ route('events.index') }}" class="btn btn-gold">
                            <i class="fas fa-search"></i> Browse Events
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(isset($registrations) && method_exists($registrations, 'hasPages') && $registrations->hasPages())
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $registrations->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
