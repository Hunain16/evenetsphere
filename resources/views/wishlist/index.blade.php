@extends('layouts.app')

@section('title', 'My Wishlist - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                    <i class="fas fa-bookmark" style="color: #333333;"></i> Saved Media / Wishlist
                </h1>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-gold">
                        <i class="fas fa-share-alt"></i> Share Wishlist
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if($wishlistedEvents->count() > 0)
        <!-- Wishlist Items -->
        <div class="row">
            @foreach($wishlistedEvents as $event)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card bg-dark border-gold shadow h-100">
                        @if($event->banner_image)
                            <img src="{{ Storage::url($event->banner_image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-calendar-alt fa-3x text-muted"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary">{{ ucfirst($event->category) }}</span>
                                <button class="btn btn-sm btn-outline-danger remove-from-wishlist" data-event-id="{{ $event->id }}">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>

                            <h5 class="card-title text-white">{{ $event->title }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($event->description, 100) }}</p>

                            <div class="mt-auto">
                                <div class="row text-center mb-3">
                                    <div class="col-4">
                                        <small class="text-muted">Date</small><br>
                                        <span class="text-white">{{ $event->event_date->format('M d') }}</span>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">Time</small><br>
                                        <span class="text-white">{{ $event->start_time->format('H:i') }}</span>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted">Fee</small><br>
                                        <span class="text-white">₹{{ $event->registration_fee }}</span>
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    <a href="{{ route('events.show', $event) }}" class="btn btn-gold">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>

                                    @if($event->isRegistrationOpen())
                                        @if(!$event->registrations()->where('user_id', auth()->id())->exists())
                                            <form method="POST" action="{{ route('events.register', $event) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-success w-100">
                                                    <i class="fas fa-user-plus"></i> Register Now
                                                </button>
                                            </form>
                                        @else
                                            <span class="btn btn-outline-success w-100 disabled">
                                                <i class="fas fa-check"></i> Already Registered
                                            </span>
                                        @endif
                                    @else
                                        <span class="btn btn-outline-secondary w-100 disabled">
                                            <i class="fas fa-times"></i> Registration Closed
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($wishlistedEvents->hasPages())
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        {{ $wishlistedEvents->links() }}
                    </div>
                </div>
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark border-gold">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-heart-broken fa-3x text-muted mb-3"></i>
                        <h5 class="text-white">Your Wishlist is Empty</h5>
                        <p class="text-muted">Start adding events to your wishlist to keep track of events you're interested in.</p>
                        <a href="{{ route('events.index') }}" class="btn btn-gold">
                            <i class="fas fa-search"></i> Browse Events
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
.border-gold {
    border: 1px solid var(--gold) !important;
}

.card:hover {
    transform: translateY(-5px);
    transition: all 0.3s ease;
}

.remove-from-wishlist {
    border: none !important;
    background: transparent !important;
    color: #dc3545 !important;
}

.remove-from-wishlist:hover {
    background: #dc3545 !important;
    color: white !important;
}
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove from wishlist functionality
    document.querySelectorAll('.remove-from-wishlist').forEach(button => {
        button.addEventListener('click', function() {
            const eventId = this.dataset.eventId;
            const card = this.closest('.col-md-6');

            if (confirm('Are you sure you want to remove this event from your wishlist?')) {
                fetch('{{ route("wishlist.toggle") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        event_id: eventId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the card with animation
                        card.style.transition = 'all 0.3s ease';
                        card.style.transform = 'scale(0)';
                        card.style.opacity = '0';

                        setTimeout(() => {
                            card.remove();

                            // Check if wishlist is now empty
                            const remainingCards = document.querySelectorAll('.col-md-6').length;
                            if (remainingCards === 0) {
                                location.reload(); // Reload to show empty state
                            }
                        }, 300);

                        // Show success message
                        showAlert('success', data.message);
                    } else {
                        showAlert('error', data.message || 'Failed to remove from wishlist');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('error', 'An error occurred while removing from wishlist');
                });
            }
        });
    });

    // Share wishlist functionality
    document.querySelector('.btn-gold').addEventListener('click', function() {
        if (this.innerHTML.includes('Share Wishlist')) {
            fetch('{{ route("wishlist.share") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Copy to clipboard
                    navigator.clipboard.writeText(data.share_url).then(() => {
                        showAlert('success', 'Wishlist link copied to clipboard!');
                    });
                } else {
                    showAlert('error', 'Failed to generate share link');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('error', 'An error occurred while sharing wishlist');
            });
        }
    });
});

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

    // Insert alert at the top of the container
    const container = document.querySelector('.container-fluid');
    container.insertAdjacentHTML('afterbegin', alertHtml);

    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        const alert = container.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 5000);
}
</script>
@endpush

@endsection
