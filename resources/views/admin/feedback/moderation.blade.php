@extends('layouts.app')

@section('title', 'Feedback Moderation - EventSphere')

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
                <i class="fas fa-comments" style="color: #333333;"></i> Feedback Moderation
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Review and moderate user feedback</p>
        </div>
        <div>
            <button class="btn btn-outline-gold" onclick="refreshQueue()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
            <div class="btn-group ms-2" role="group">
                <button type="button" class="btn btn-gold dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="?status=pending">Pending Review</a></li>
                    <li><a class="dropdown-item" href="?status=approved">Approved</a></li>
                    <li><a class="dropdown-item" href="?status=rejected">Rejected</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="?rating=5">5 Star Reviews</a></li>
                    <li><a class="dropdown-item" href="?rating=1">1 Star Reviews</a></li>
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
                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ $stats['approved'] ?? 0 }}</h3>
                    <p class="font-gilroy text-muted">Approved</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-star fa-2x text-info mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ number_format($stats['avg_rating'] ?? 0, 1) }}</h3>
                    <p class="font-gilroy text-muted">Average Rating</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-comments fa-2x text-primary mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ $stats['total'] ?? 0 }}</h3>
                    <p class="font-gilroy text-muted">Total Feedback</p>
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
                        <div class="d-flex align-items-center">
                            <span class="font-gilroy me-3" style="color: #666666;">{{ $feedback->total() }} items</span>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-gold" onclick="selectAll()">
                                    <i class="fas fa-check-square"></i> Select All
                                </button>
                                <button type="button" class="btn btn-outline-success" onclick="bulkApprove()" disabled id="bulkApproveBtn">
                                    <i class="fas fa-check"></i> Bulk Approve
                                </button>
                                <button type="button" class="btn btn-outline-danger" onclick="bulkReject()" disabled id="bulkRejectBtn">
                                    <i class="fas fa-times"></i> Bulk Reject
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($feedback->count() > 0)
                    <div class="feedback-list">
                        @foreach($feedback as $item)
                        <div class="feedback-item border-bottom p-4" id="feedback-{{ $item->id }}">
                            <div class="row">
                                <div class="col-md-1">
                                    <input type="checkbox" class="feedback-checkbox" value="{{ $item->id }}" onchange="updateBulkButtons()">
                                </div>
                                <div class="col-md-8">
                                    <div class="feedback-content">
                                        <!-- Event & User Info -->
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="font-futura mb-1" style="color: #000000;">
                                                    @if($item->event)
                                                        {{ $item->event->title }}
                                                    @else
                                                        General Feedback
                                                    @endif
                                                </h6>
                                                <div class="d-flex align-items-center">
                                                    <div class="user-avatar me-2">
                                                        <div class="avatar-sm">{{ strtoupper(substr($item->user->name ?? 'A', 0, 1)) }}</div>
                                                    </div>
                                                    <div>
                                                        <span class="font-gilroy" style="color: #000000;">{{ $item->user->name ?? 'Anonymous' }}</span>
                                                        <small class="text-muted d-block">{{ $item->created_at->format('M d, Y H:i') }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <!-- Rating Stars -->
                                                <div class="rating mb-1">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="fas fa-star {{ $i <= ($item->rating ?? 0) ? 'text-warning' : 'text-muted' }}"></i>
                                                    @endfor
                                                    <span class="ms-1 font-gilroy">{{ $item->rating ?? 0 }}/5</span>
                                                </div>
                                                <span class="badge bg-{{ $item->status == 'pending' ? 'warning' : ($item->status == 'approved' ? 'success' : 'danger') }}">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Feedback Content -->
                                        <div class="feedback-text">
                                            <p class="font-gilroy" style="color: #000000;">{{ $item->comment }}</p>
                                            
                                            @if($item->suggestions)
                                            <div class="suggestions mt-2">
                                                <strong class="font-gilroy" style="color: #666666;">Suggestions:</strong>
                                                <p class="font-gilroy" style="color: #000000;">{{ $item->suggestions }}</p>
                                            </div>
                                            @endif
                                        </div>

                                        <!-- Sentiment Analysis -->
                                        @if(isset($item->sentiment))
                                        <div class="sentiment-analysis mt-2">
                                            <small class="text-muted">
                                                Sentiment: 
                                                <span class="badge bg-{{ $item->sentiment == 'positive' ? 'success' : ($item->sentiment == 'negative' ? 'danger' : 'secondary') }}">
                                                    {{ ucfirst($item->sentiment) }}
                                                </span>
                                            </small>
                                        </div>
                                        @endif

                                        <!-- Moderation Notes -->
                                        @if($item->moderation_notes)
                                        <div class="moderation-notes mt-2 p-2 bg-light rounded">
                                            <small class="text-muted">
                                                <strong>Moderation Notes:</strong> {{ $item->moderation_notes }}
                                            </small>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="feedback-actions">
                                        @if($item->status == 'pending')
                                        <div class="d-grid gap-2">
                                            <button class="btn btn-success btn-sm" onclick="approveFeedback({{ $item->id }})">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="rejectFeedback({{ $item->id }})">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                            <button class="btn btn-outline-primary btn-sm" onclick="viewFeedback({{ $item->id }})">
                                                <i class="fas fa-eye"></i> View Details
                                            </button>
                                        </div>
                                        @else
                                        <div class="d-grid gap-2">
                                            <button class="btn btn-outline-primary btn-sm" onclick="viewFeedback({{ $item->id }})">
                                                <i class="fas fa-eye"></i> View Details
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm" onclick="deleteFeedback({{ $item->id }})">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                        <h4 class="font-futura" style="color: #000000;">No Feedback Found</h4>
                        <p class="font-gilroy text-muted">No feedback items match your current filter criteria.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($feedback->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            {{ $feedback->links() }}
        </div>
    </div>
    @endif
</div>

<!-- Feedback Details Modal -->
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
                <button type="button" class="btn btn-success" id="modalApproveBtn" onclick="approveFromModal()">
                    <i class="fas fa-check"></i> Approve
                </button>
                <button type="button" class="btn btn-danger" id="modalRejectBtn" onclick="rejectFromModal()">
                    <i class="fas fa-times"></i> Reject
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Rejection Reason Modal -->
<div class="modal fade" id="rejectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-futura">Rejection Reason</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rejectionForm">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label font-gilroy">Reason for Rejection</label>
                        <select class="form-control form-control-custom" id="rejection_reason" name="rejection_reason" required>
                            <option value="">Select a reason</option>
                            <option value="inappropriate_language">Inappropriate Language</option>
                            <option value="spam">Spam</option>
                            <option value="false_information">False Information</option>
                            <option value="irrelevant">Irrelevant Content</option>
                            <option value="personal_attack">Personal Attack</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="rejection_notes" class="form-label font-gilroy">Additional Notes</label>
                        <textarea class="form-control form-control-custom" id="rejection_notes" name="rejection_notes" rows="3" 
                                  placeholder="Provide additional details..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmRejection()">
                    <i class="fas fa-times"></i> Reject Feedback
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.user-avatar .avatar-sm {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #333333;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 12px;
}

.feedback-item:hover {
    background-color: #f8f9fa;
}

.rating .fa-star {
    font-size: 14px;
}
</style>

<script>
let selectedFeedback = [];
let currentFeedbackId = null;

function refreshQueue() {
    window.location.reload();
}

function selectAll() {
    const checkboxes = document.querySelectorAll('.feedback-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
    updateBulkButtons();
}

function updateBulkButtons() {
    const checkboxes = document.querySelectorAll('.feedback-checkbox:checked');
    const bulkApproveBtn = document.getElementById('bulkApproveBtn');
    const bulkRejectBtn = document.getElementById('bulkRejectBtn');
    
    const hasSelection = checkboxes.length > 0;
    bulkApproveBtn.disabled = !hasSelection;
    bulkRejectBtn.disabled = !hasSelection;
    
    selectedFeedback = Array.from(checkboxes).map(cb => cb.value);
}

function viewFeedback(feedbackId) {
    currentFeedbackId = feedbackId;
    
    fetch(`{{ route('admin.feedback.view', '') }}/${feedbackId}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('feedbackContent').innerHTML = data.html;
            
            // Update modal buttons based on status
            const approveBtn = document.getElementById('modalApproveBtn');
            const rejectBtn = document.getElementById('modalRejectBtn');
            
            if (data.feedback.status === 'pending') {
                approveBtn.style.display = 'inline-block';
                rejectBtn.style.display = 'inline-block';
            } else {
                approveBtn.style.display = 'none';
                rejectBtn.style.display = 'none';
            }
            
            new bootstrap.Modal(document.getElementById('feedbackModal')).show();
        }
    });
}

function approveFeedback(feedbackId) {
    if (confirm('Approve this feedback?')) {
        processFeedbackAction(feedbackId, 'approve');
    }
}

function rejectFeedback(feedbackId) {
    currentFeedbackId = feedbackId;
    new bootstrap.Modal(document.getElementById('rejectionModal')).show();
}

function deleteFeedback(feedbackId) {
    if (confirm('Permanently delete this feedback? This action cannot be undone.')) {
        processFeedbackAction(feedbackId, 'delete');
    }
}

function processFeedbackAction(feedbackId, action, data = {}) {
    const url = action === 'delete' 
        ? `{{ route('admin.feedback.delete', '') }}/${feedbackId}`
        : `{{ route('admin.feedback.' + action, '') }}/${feedbackId}`;
    
    const method = action === 'delete' ? 'DELETE' : 'POST';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const feedbackItem = document.getElementById(`feedback-${feedbackId}`);
            if (action === 'delete') {
                feedbackItem.remove();
            } else {
                // Update status badge and actions
                location.reload(); // Simple reload for now
            }
            
            // Close any open modals
            const modals = document.querySelectorAll('.modal.show');
            modals.forEach(modal => {
                bootstrap.Modal.getInstance(modal).hide();
            });
            
            showToast('Success', data.message, 'success');
        } else {
            showToast('Error', data.message, 'error');
        }
    });
}

function approveFromModal() {
    if (currentFeedbackId) {
        approveFeedback(currentFeedbackId);
    }
}

function rejectFromModal() {
    if (currentFeedbackId) {
        rejectFeedback(currentFeedbackId);
    }
}

function confirmRejection() {
    const reason = document.getElementById('rejection_reason').value;
    const notes = document.getElementById('rejection_notes').value;
    
    if (!reason) {
        alert('Please select a rejection reason');
        return;
    }
    
    processFeedbackAction(currentFeedbackId, 'reject', {
        reason: reason,
        notes: notes
    });
}

function bulkApprove() {
    if (selectedFeedback.length === 0) return;
    
    if (confirm(`Approve ${selectedFeedback.length} selected feedback items?`)) {
        processBulkAction('approve');
    }
}

function bulkReject() {
    if (selectedFeedback.length === 0) return;
    
    if (confirm(`Reject ${selectedFeedback.length} selected feedback items?`)) {
        processBulkAction('reject', { reason: 'bulk_moderation' });
    }
}

function processBulkAction(action, data = {}) {
    fetch(`{{ route('admin.feedback.bulk-action') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            feedback_ids: selectedFeedback,
            action: action,
            ...data
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            showToast('Error', data.message, 'error');
        }
    });
}

function showToast(title, message, type) {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `<strong>${title}:</strong> ${message}`;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>
@endsection
