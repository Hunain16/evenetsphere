@extends('layouts.app')

@section('title', 'Public Feedback - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB; min-height: 100vh; padding: 20px;">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-3" style="color: #333; font-family: 'Futura', sans-serif;">
                <i class="fas fa-comments" style="color: #007bff;"></i> Public Feedback
            </h1>
            <p class="lead" style="color: #666;">See what participants are saying about our events</p>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px; padding: 20px; text-align: center;">
                <div style="font-size: 2rem; font-weight: bold;">{{ $stats['total_feedback'] }}</div>
                <div>Total Reviews</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 15px; padding: 20px; text-align: center;">
                <div style="font-size: 2rem; font-weight: bold;">{{ $stats['average_rating'] }}/5</div>
                <div>Average Rating</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border-radius: 15px; padding: 20px; text-align: center;">
                <div style="font-size: 2rem; font-weight: bold;">{{ $stats['five_star_count'] }}</div>
                <div>5-Star Reviews</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border-radius: 15px; padding: 20px; text-align: center;">
                <div style="font-size: 2rem; font-weight: bold;">{{ $stats['recent_count'] }}</div>
                <div>This Month</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); padding: 20px;">
                <form method="GET" action="{{ route('feedback.public') }}">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Search feedback..." 
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-select">
                                <option value="">All Ratings</option>
                                <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Stars</option>
                                <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 Stars</option>
                                <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 Stars</option>
                                <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 Stars</option>
                                <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 Star</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                        {{ ucfirst($category) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <a href="{{ route('feedback.public') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Feedback Cards -->
    <div class="row">
        @forelse($feedback as $review)
            <div class="col-lg-6 mb-4">
                <div style="background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); padding: 25px; height: 100%;">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 style="color: #333; margin-bottom: 5px;">{{ $review->event->title }}</h6>
                            <small class="text-muted">{{ $review->user->name }}</small>
                        </div>
                        <div class="text-end">
                            <div class="mb-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star" style="color: {{ $i <= $review->rating ? '#ffc107' : '#e9ecef' }};"></i>
                                @endfor
                            </div>
                            <small class="text-muted">{{ $review->approved_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    
                    <!-- Comment -->
                    <div class="mb-3">
                        <p style="color: #555; line-height: 1.6; margin-bottom: 0;">{{ $review->comment }}</p>
                    </div>
                    
                    <!-- Footer -->
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-primary">{{ ucfirst($review->event->category) }}</span>
                        <a href="{{ route('events.show', $review->event) }}" class="btn btn-outline-primary btn-sm">
                            View Event
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No feedback found</h4>
                    <p class="text-muted">Try adjusting your search criteria</p>
                    <a href="{{ route('events.index') }}" class="btn btn-primary">
                        Browse Events
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($feedback->hasPages())
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $feedback->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
