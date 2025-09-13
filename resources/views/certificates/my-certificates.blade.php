@extends('layouts.app')

@section('title', 'My Certificates')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-white">
                <i class="fas fa-certificate text-gold"></i> My Certificates
            </h1>
            <p class="text-muted mb-0">View and download your earned certificates</p>
        </div>
        <div>
            <a href="{{ route('events.index') }}" class="btn btn-gold">
                <i class="fas fa-search"></i> Browse Events
            </a>
        </div>
    </div>
    <!-- Certificates Grid -->
    <div class="row">
        @forelse($certificates as $certificate)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card bg-dark border-gold h-100 shadow-lg">
                    <div class="card-header bg-gold text-dark text-center">
                        <i class="fas fa-certificate fa-2x mb-2"></i>
                        <h6 class="mb-0 fw-bold">Certificate of Participation</h6>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-center mb-3 text-white">{{ $certificate->event->title }}</h5>

                        <div class="mb-3">
                            <div class="row text-center">
                                <div class="col-6">
                                    <small class="text-light">
                                        <i class="fas fa-calendar text-gold"></i> Event Date
                                    </small>
                                    <div class="fw-bold text-white">{{ $certificate->event->formatted_date ?? $certificate->event->event_date->format('M d, Y') }}</div>
                                </div>
                                <div class="col-6">
                                    <small class="text-light">
                                        <i class="fas fa-certificate text-gold"></i> Issued Date
                                    </small>
                                    <div class="fw-bold text-white">{{ $certificate->issued_date->format('M d, Y') }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="row text-center">
                                <div class="col-12">
                                    <small class="text-light">
                                        <i class="fas fa-map-marker-alt text-gold"></i> Venue
                                    </small>
                                    <div class="fw-bold text-white">{{ $certificate->event->venue }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="text-center">
                                <small class="text-light">Certificate Number</small>
                                <div class="fw-bold">
                                    <code class="bg-secondary text-gold px-2 py-1 rounded">{{ $certificate->certificate_number }}</code>
                                </div>
                                </div>
                        </div>

                        <div class="mt-auto">
                            <div class="d-grid gap-2">
                                <a href="{{ route('certificates.download', $certificate) }}"
                                   class="btn btn-gold">
                                    <i class="fas fa-download"></i> Download Certificate
                                </a>

                                <a href="{{ route('certificates.verify', $certificate->verification_code) }}"
                                   class="btn btn-outline-gold" target="_blank">
                                    <i class="fas fa-check-circle"></i> Verify Certificate
                                </a>

                                <a href="{{ route('events.show', $certificate->event) }}"
                                   class="btn btn-outline-light">
                                    <i class="fas fa-eye"></i> View Event
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-secondary text-center">
                        <small class="text-light">
                            <i class="fas fa-user text-gold"></i> Organized by {{ $certificate->event->organizer->name ?? 'EventSphere' }}
                        </small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card bg-dark border-gold">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-certificate fa-3x text-gold mb-3"></i>
                        <h4 class="text-white">No certificates found</h4>
                        <p class="text-light">You haven't earned any certificates yet. Participate in events to earn certificates!</p>
                        <a href="{{ route('events.index') }}" class="btn btn-gold">
                            <i class="fas fa-search"></i> Browse Events
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(isset($certificates) && method_exists($certificates, 'hasPages') && $certificates->hasPages())
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $certificates->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
