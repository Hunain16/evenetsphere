@extends('layouts.app')

@section('title', 'Feedback Queue - EventSphere')

@push('styles')
<style>
/* Fix dashboard text colors to match theme */
.dashboard-card {
    background: #FFFFFF !important;
    border: 1px solid #e3e6f0 !important;
    color: #000000 !important;
}

.dashboard-card .card-body {
    color: #000000 !important;
}

.dashboard-card .card-header {
    background: #F8F0EB !important;
    border-bottom: 2px solid #333333 !important;
    color: #000000 !important;
}

.dashboard-card h1, .dashboard-card h2, .dashboard-card h3, .dashboard-card h4, .dashboard-card h5, .dashboard-card h6 {
    color: #000000 !important;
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

.btn-gold {
    background-color: #333333;
    border-color: #333333;
    color: #F8F0EB;
}

.btn-gold:hover {
    background-color: #555555;
    border-color: #555555;
    color: #F8F0EB;
}

.btn-outline-gold {
    border-color: #333333;
    color: #333333;
}

.btn-outline-gold:hover {
    background-color: #333333;
    border-color: #333333;
    color: #F8F0EB;
}
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-comments" style="color: #333333;"></i> Feedback Moderation Queue
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Review and moderate user feedback submissions</p>
        </div>
        <div>
            <button class="btn btn-outline-gold" onclick="refreshQueue()">
                <i class="fas fa-sync"></i> Refresh
            </button>
            <div class="btn-group ms-2" role="group">
                <button type="button" class="btn btn-gold dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="?status=pending">Pending Review</a></li>
                    <li><a class="dropdown-item" href="?status=flagged">Flagged Content</a></li>
                    <li><a class="dropdown-item" href="?rating=1">1 Star Reviews</a></li>
                    <li><a class="dropdown-item" href="?rating=2">2 Star Reviews</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="?">All Feedback</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ $stats['pending'] ?? 0 }}</h3>
                    <p class="font-gilroy text-muted">Pending Review</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-flag fa-2x text-danger mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ $stats['flagged'] ?? 0 }}</h3>
                    <p class="font-gilroy text-muted">Flagged Content</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-check fa-2x text-success mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ $stats['approved'] ?? 0 }}</h3>
                    <p class="font-gilroy text-muted">Approved Today</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-times fa-2x text-danger mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ $stats['rejected'] ?? 0 }}</h3>
                    <p class="font-gilroy text-muted">Rejected Today</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback Queue -->
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="font-futura" style="color: #000000; margin: 0;">
                            <i class="fas fa-list" style="color: #333333;"></i> Feedback Queue
                        </h5>
                        <div>
                            <button class="btn btn-outline-gold btn-sm" onclick="selectAll()">
                                <i class="fas fa-check-square"></i> Select All
                            </button>
                            <button class="btn btn-success btn-sm ms-1" onclick="bulkApprove()">
                                <i class="fas fa-check"></i> Bulk Approve
                            </button>
                            <button class="btn btn-danger btn-sm ms-1" onclick="bulkReject()">
                                <i class="fas fa-times"></i> Bulk Reject
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(isset($feedback) && $feedback->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAllCheckbox"></th>
                                    <th>Event</th>
                                    <th>User</th>
                                    <th>Rating</th>
                                    <th>Feedback</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($feedback as $item)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="feedback-checkbox" value="{{ $item->id }}">
                                    </td>
                                    <td>
                                        <strong style="color: #000000;">{{ $item->event->title ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $item->event->category ?? 'General' }}</small>
                                    </td>
                                    <td>
                                        <strong style="color: #000000;">{{ $item->user->name ?? 'Anonymous' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $item->user->email ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <div class="rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= ($item->rating ?? 0) ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                            <br>
                                            <small class="text-muted">{{ $item->rating ?? 0 }}/5</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="max-width: 300px;">
                                            <p style="color: #000000;">{{ Str::limit($item->comment ?? 'No comment', 100) }}</p>
                                            @if(strlen($item->comment ?? '') > 100)
                                            <button class="btn btn-link btn-sm p-0" onclick="showFullFeedback({{ $item->id }})">
                                                Read more...
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($item->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($item->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($item->status ?? 'Unknown') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small style="color: #000000;">{{ $item->created_at->format('M d, Y') }}</small>
                                        <br>
                                        <small class="text-muted">{{ $item->created_at->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button class="btn btn-outline-primary btn-sm" onclick="viewFeedback({{ $item->id }})">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @if($item->status == 'pending')
                                            <button class="btn btn-outline-success btn-sm" onclick="approveFeedback({{ $item->id }})">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm" onclick="rejectFeedback({{ $item->id }})">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($feedback->hasPages())
                    <div class="mt-3">
                        {{ $feedback->links() }}
                    </div>
                    @endif
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                        <h4 class="font-futura" style="color: #000000;">No Feedback in Queue</h4>
                        <p class="font-gilroy text-muted">All feedback has been reviewed or no feedback has been submitted yet.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Feedback Detail Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-futura">Feedback Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="feedbackContent">
                <!-- Feedback details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success" id="approveBtn">
                    <i class="fas fa-check"></i> Approve
                </button>
                <button type="button" class="btn btn-danger" id="rejectBtn">
                    <i class="fas fa-times"></i> Reject
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function refreshQueue() {
    window.location.reload();
}

function selectAll() {
    const checkboxes = document.querySelectorAll('.feedback-checkbox');
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
}

function bulkApprove() {
    const selected = getSelectedFeedback();
    if (selected.length === 0) {
        alert('Please select feedback items to approve.');
        return;
    }
    
    if (confirm(`Are you sure you want to approve ${selected.length} feedback items?`)) {
        // Implement bulk approve logic
        console.log('Bulk approve:', selected);
    }
}

function bulkReject() {
    const selected = getSelectedFeedback();
    if (selected.length === 0) {
        alert('Please select feedback items to reject.');
        return;
    }
    
    if (confirm(`Are you sure you want to reject ${selected.length} feedback items?`)) {
        // Implement bulk reject logic
        console.log('Bulk reject:', selected);
    }
}

function getSelectedFeedback() {
    const checkboxes = document.querySelectorAll('.feedback-checkbox:checked');
    return Array.from(checkboxes).map(cb => cb.value);
}

function viewFeedback(feedbackId) {
    fetch(`/moderation/feedback/${feedbackId}/view`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('feedbackContent').innerHTML = data.html;
            document.getElementById('approveBtn').onclick = () => approveFeedback(feedbackId);
            document.getElementById('rejectBtn').onclick = () => rejectFeedback(feedbackId);
            
            new bootstrap.Modal(document.getElementById('feedbackModal')).show();
        }
    });
}

function approveFeedback(feedbackId) {
    if (confirm('Are you sure you want to approve this feedback?')) {
        fetch(`/moderation/feedback/${feedbackId}/approve`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error approving feedback: ' + data.message);
            }
        });
    }
}

function rejectFeedback(feedbackId) {
    if (confirm('Are you sure you want to reject this feedback?')) {
        fetch(`/moderation/feedback/${feedbackId}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error rejecting feedback: ' + data.message);
            }
        });
    }
}

function showFullFeedback(feedbackId) {
    viewFeedback(feedbackId);
}

// Initialize select all functionality
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', selectAll);
    }
});
</script>
@endsection
