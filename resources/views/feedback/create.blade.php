<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Feedback - {{ $event->title }} - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .rating-stars {
            font-size: 2rem;
            cursor: pointer;
        }
        .rating-stars .star {
            color: #ddd;
            transition: color 0.2s;
        }
        .rating-stars .star.active,
        .rating-stars .star:hover {
            color: #ffc107;
        }
    </style>
</head>
<body style="background: #F8F0EB !important; color: #000000 !important;">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-calendar-alt"></i> EventSphere
            </a>
            
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('events.index') }}">Events</a>
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
            </div>
            
            <div class="navbar-nav">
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
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2><i class="fas fa-star"></i> Leave Feedback</h2>
                        <p class="text-muted mb-0">{{ $event->title }} - {{ $event->formatted_date }}</p>
                    </div>
                    <a href="{{ route('feedback.index', $event) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Feedback
                    </a>
                </div>
            </div>
        </div>

        <!-- Enhanced Feedback Form -->
        <div class="row">
            <div class="col-12">
                <div class="dashboard-card">
                    <div class="card-header py-3" style="background: #000000; border-radius: 12px 12px 0 0;">
                        <h5 class="font-futura text-white mb-0"><i class="fas fa-star"></i> Event Feedback & Review</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('feedback.store', $event) }}">
                            @csrf

                            <!-- User Type Selection -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label font-gilroy" style="color: #000000;">User Type <span style="color: #dc3545;">*</span></label>
                                    <select class="form-control-custom" name="user_type" required>
                                        <option value="">Select your role</option>
                                        <option value="student" {{ old('user_type') == 'student' ? 'selected' : '' }}>Student</option>
                                        <option value="organizer" {{ old('user_type') == 'organizer' ? 'selected' : '' }}>Organizer</option>
                                        <option value="guest" {{ old('user_type') == 'guest' ? 'selected' : '' }}>Guest</option>
                                        <option value="faculty" {{ old('user_type') == 'faculty' ? 'selected' : '' }}>Faculty</option>
                                        <option value="industry_professional" {{ old('user_type') == 'industry_professional' ? 'selected' : '' }}>Industry Professional</option>
                                    </select>
                                    @error('user_type')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label font-gilroy" style="color: #000000;">Overall Rating <span style="color: #dc3545;">*</span></label>
                                    <div class="rating-stars" id="overallRating">
                                        <span class="star" data-rating="1"><i class="fas fa-star"></i></span>
                                        <span class="star" data-rating="2"><i class="fas fa-star"></i></span>
                                        <span class="star" data-rating="3"><i class="fas fa-star"></i></span>
                                        <span class="star" data-rating="4"><i class="fas fa-star"></i></span>
                                        <span class="star" data-rating="5"><i class="fas fa-star"></i></span>
                                    </div>
                                    <input type="hidden" name="overall_rating" id="overallRatingInput" value="{{ old('overall_rating') }}">
                                    <small class="form-text" style="color: #666666;">Click stars to rate overall experience</small>
                                @error('overall_rating')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                                </div>
                            </div>

                            <!-- Rate Event Components -->
                            <div class="mb-4">
                                <h6 class="font-futura mb-3" style="color: #000000;">Rate Event Components</h6>
                                <div class="row">
                                    <!-- Venue Rating -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label font-gilroy" style="color: #000000;">Venue</label>
                                        <div class="rating-stars component-rating" data-component="venue">
                                            <span class="star" data-rating="1"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="2"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="3"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="4"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="5"><i class="fas fa-star"></i></span>
                                        </div>
                                        <input type="hidden" name="venue_rating" class="component-rating-input">
                                    </div>

                                    <!-- Coordination Rating -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label font-gilroy" style="color: #000000;">Coordination</label>
                                        <div class="rating-stars component-rating" data-component="coordination">
                                            <span class="star" data-rating="1"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="2"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="3"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="4"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="5"><i class="fas fa-star"></i></span>
                                        </div>
                                        <input type="hidden" name="coordination_rating" class="component-rating-input">
                                    </div>

                                    <!-- Technical Arrangements Rating -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label font-gilroy" style="color: #000000;">Technical Arrangements</label>
                                        <div class="rating-stars component-rating" data-component="technical">
                                            <span class="star" data-rating="1"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="2"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="3"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="4"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="5"><i class="fas fa-star"></i></span>
                                        </div>
                                        <input type="hidden" name="technical_rating" class="component-rating-input">
                                    </div>

                                    <!-- Hospitality Rating -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label font-gilroy" style="color: #000000;">Hospitality</label>
                                        <div class="rating-stars component-rating" data-component="hospitality">
                                            <span class="star" data-rating="1"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="2"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="3"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="4"><i class="fas fa-star"></i></span>
                                            <span class="star" data-rating="5"><i class="fas fa-star"></i></span>
                                        </div>
                                        <input type="hidden" name="hospitality_rating" class="component-rating-input">
                                    </div>
                                </div>
                            </div>

                            <!-- Detailed Comments -->
                            <div class="mb-4">
                                <label for="comment" class="form-label font-gilroy" style="color: #000000;">Detailed Feedback & Suggestions</label>
                                <textarea class="form-control-custom @error('comment') is-invalid @enderror"
                                          id="comment" name="comment" rows="5"
                                          placeholder="Share your detailed experience, suggestions for improvement, and any other feedback...">{{ old('comment') }}</textarea>
                                @error('comment')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Anonymous Option -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_anonymous" 
                                           value="1" id="is_anonymous" {{ old('is_anonymous') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_anonymous">
                                        Submit feedback anonymously
                                    </label>
                                    <small class="form-text text-muted d-block">
                                        Your name will not be displayed with this feedback
                                    </small>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('feedback.index', $event) }}" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                    <i class="fas fa-paper-plane"></i> Submit Feedback
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guidelines -->
        <div class="row justify-content-center mt-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="fas fa-info-circle"></i> Feedback Guidelines</h6>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <li>Please provide honest and constructive feedback</li>
                            <li>Your feedback helps us improve future events</li>
                            <li>All feedback is moderated before being published</li>
                            <li>Be respectful and professional in your comments</li>
                            <li>You can only submit one feedback per event</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Enhanced Rating System for Multiple Components
        let ratings = {
            overall: {{ old('overall_rating', 0) }},
            venue: {{ old('venue_rating', 0) }},
            coordination: {{ old('coordination_rating', 0) }},
            technical: {{ old('technical_rating', 0) }},
            hospitality: {{ old('hospitality_rating', 0) }}
        };

        const submitBtn = document.getElementById('submitBtn');

        // Initialize all rating systems
        function initializeRatings() {
            // Overall rating
            initializeRatingSystem('overallRating', 'overallRatingInput', 'overall');

            // Component ratings
            document.querySelectorAll('.component-rating').forEach(ratingContainer => {
                const component = ratingContainer.dataset.component;
                const inputName = component + '_rating';
                initializeRatingSystem(ratingContainer, inputName, component);
            });

            updateSubmitButton();
        }

        function initializeRatingSystem(containerId, inputName, ratingType) {
            const container = typeof containerId === 'string' ? document.getElementById(containerId) : containerId;
            const stars = container.querySelectorAll('.star');
            const input = typeof inputName === 'string' ?
                document.querySelector(`input[name="${inputName}"]`) :
                container.parentElement.querySelector('.component-rating-input');

            if (input) {
                input.name = inputName;
            }

            let currentRating = ratings[ratingType] || 0;

            // Initialize with existing value
            if (currentRating > 0) {
                updateStars(stars, currentRating);
                if (input) input.value = currentRating;
            }

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    currentRating = parseInt(this.dataset.rating);
                    ratings[ratingType] = currentRating;
                    if (input) input.value = currentRating;
                    updateStars(stars, currentRating);
                    updateSubmitButton();
                });

                star.addEventListener('mouseover', function() {
                    const hoverRating = parseInt(this.dataset.rating);
                    updateStars(stars, hoverRating);
                });
            });

            container.addEventListener('mouseleave', function() {
                updateStars(stars, currentRating);
            });
        }

        function updateStars(stars, rating) {
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });
        }

        function updateSubmitButton() {
            // Enable submit button if overall rating is provided
            submitBtn.disabled = ratings.overall === 0;
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initializeRatings();
        });
    </script>
</body>
</html>
