@extends('layouts.app')

@section('title', 'Media Moderation - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-shield-alt" style="color: #333333;"></i> Media Moderation
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Review and moderate uploaded media content</p>
        </div>
        <div>
            <button class="btn btn-outline-gold" onclick="refreshQueue()">
                <i class="fas fa-sync-alt"></i> Refresh Queue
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
                    <li><a class="dropdown-item" href="?">All Media</a></li>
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
                    <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ $stats['rejected'] ?? 0 }}</h3>
                    <p class="font-gilroy text-muted">Rejected</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <div class="card-body">
                    <i class="fas fa-images fa-2x text-info mb-2"></i>
                    <h3 class="font-futura" style="color: #000000;">{{ $stats['total'] ?? 0 }}</h3>
                    <p class="font-gilroy text-muted">Total Media</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Media Queue -->
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="font-futura" style="color: #000000; margin: 0;">
                            <i class="fas fa-list" style="color: #333333;"></i> Media Queue
                        </h5>
                        <div class="d-flex align-items-center">
                            <span class="font-gilroy me-3" style="color: #666666;">{{ $media->total() }} items</span>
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
                    @if($media->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()">
                                    </th>
                                    <th>Media</th>
                                    <th>Event</th>
                                    <th>Uploaded By</th>
                                    <th>Upload Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($media as $item)
                                <tr id="media-row-{{ $item->id }}">
                                    <td>
                                        <input type="checkbox" class="media-checkbox" value="{{ $item->id }}" onchange="updateBulkButtons()">
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="media-thumbnail me-3">
                                                @if(in_array(strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                                    <img src="{{ Storage::url($item->file_path) }}" alt="Media" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                                @elseif(in_array(strtolower(pathinfo($item->file_path, PATHINFO_EXTENSION)), ['mp4', 'avi', 'mov', 'wmv']))
                                                    <div class="video-thumbnail d-flex align-items-center justify-content-center bg-dark text-white" style="width: 60px; height: 60px;">
                                                        <i class="fas fa-play"></i>
                                                    </div>
                                                @else
                                                    <div class="file-thumbnail d-flex align-items-center justify-content-center bg-secondary text-white" style="width: 60px; height: 60px;">
                                                        <i class="fas fa-file"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="font-futura mb-1" style="color: #000000;">{{ $item->title ?? 'Untitled' }}</h6>
                                                <small class="text-muted">{{ $item->file_name }}</small><br>
                                                <small class="text-muted">{{ formatBytes($item->file_size ?? 0) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->event)
                                        <div>
                                            <span class="font-gilroy" style="color: #000000;">{{ $item->event->title }}</span><br>
                                            <small class="text-muted">{{ $item->event->event_date->format('M d, Y') }}</small>
                                        </div>
                                        @else
                                        <span class="text-muted">No Event</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-2">
                                                <div class="avatar-sm">{{ strtoupper(substr($item->uploader->name ?? 'U', 0, 1)) }}</div>
                                            </div>
                                            <div>
                                                <span class="font-gilroy" style="color: #000000;">{{ $item->uploader->name ?? 'Unknown' }}</span><br>
                                                <small class="text-muted">{{ $item->uploader->role ?? 'User' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-gilroy">
                                        {{ $item->created_at->format('M d, Y') }}<br>
                                        <small class="text-muted">{{ $item->created_at->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        @if($item->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($item->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($item->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-secondary">Unknown</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button class="btn btn-outline-primary" onclick="viewMedia({{ $item->id }})" title="View">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @if($item->status == 'pending')
                                            <button class="btn btn-outline-success" onclick="approveMedia({{ $item->id }})" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="btn btn-outline-danger" onclick="rejectMedia({{ $item->id }})" title="Reject">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            @endif
                                            <button class="btn btn-outline-danger" onclick="deleteMedia({{ $item->id }})" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-images fa-4x text-muted mb-3"></i>
                        <h4 class="font-futura" style="color: #000000;">No Media Found</h4>
                        <p class="font-gilroy text-muted">No media items match your current filter criteria.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($media->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            {{ $media->links() }}
        </div>
    </div>
    @endif
</div>

<!-- Media View Modal -->
<div class="modal fade" id="mediaViewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-futura">Media Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="mediaViewContent">
                <!-- Media content will be loaded here -->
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
                            <option value="inappropriate_content">Inappropriate Content</option>
                            <option value="poor_quality">Poor Quality</option>
                            <option value="copyright_violation">Copyright Violation</option>
                            <option value="spam">Spam</option>
                            <option value="irrelevant">Irrelevant to Event</option>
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
                    <i class="fas fa-times"></i> Reject Media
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

.media-thumbnail {
    border-radius: 8px;
    overflow: hidden;
}
</style>

<script>
let selectedMedia = [];
let currentMediaId = null;

function refreshQueue() {
    window.location.reload();
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAllCheckbox');
    const checkboxes = document.querySelectorAll('.media-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateBulkButtons();
}

function selectAll() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    selectAllCheckbox.checked = true;
    toggleSelectAll();
}

function updateBulkButtons() {
    const checkboxes = document.querySelectorAll('.media-checkbox:checked');
    const bulkApproveBtn = document.getElementById('bulkApproveBtn');
    const bulkRejectBtn = document.getElementById('bulkRejectBtn');
    
    const hasSelection = checkboxes.length > 0;
    bulkApproveBtn.disabled = !hasSelection;
    bulkRejectBtn.disabled = !hasSelection;
    
    selectedMedia = Array.from(checkboxes).map(cb => cb.value);
}

function viewMedia(mediaId) {
    currentMediaId = mediaId;
    
    fetch(`{{ route('admin.media.view', '') }}/${mediaId}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('mediaViewContent').innerHTML = data.html;
            
            // Update modal buttons based on status
            const approveBtn = document.getElementById('modalApproveBtn');
            const rejectBtn = document.getElementById('modalRejectBtn');
            
            if (data.media.status === 'pending') {
                approveBtn.style.display = 'inline-block';
                rejectBtn.style.display = 'inline-block';
            } else {
                approveBtn.style.display = 'none';
                rejectBtn.style.display = 'none';
            }
            
            new bootstrap.Modal(document.getElementById('mediaViewModal')).show();
        }
    });
}

function approveMedia(mediaId) {
    if (confirm('Approve this media item?')) {
        processMediaAction(mediaId, 'approve');
    }
}

function rejectMedia(mediaId) {
    currentMediaId = mediaId;
    new bootstrap.Modal(document.getElementById('rejectionModal')).show();
}

function deleteMedia(mediaId) {
    if (confirm('Permanently delete this media item? This action cannot be undone.')) {
        processMediaAction(mediaId, 'delete');
    }
}

function processMediaAction(mediaId, action, data = {}) {
    fetch(`{{ route('admin.media.action', '') }}/${mediaId}/${action}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the row or remove it
            const row = document.getElementById(`media-row-${mediaId}`);
            if (action === 'delete') {
                row.remove();
            } else {
                // Update status badge
                const statusCell = row.querySelector('td:nth-child(6)');
                if (action === 'approve') {
                    statusCell.innerHTML = '<span class="badge bg-success">Approved</span>';
                } else if (action === 'reject') {
                    statusCell.innerHTML = '<span class="badge bg-danger">Rejected</span>';
                }
                
                // Update action buttons
                const actionsCell = row.querySelector('td:nth-child(7)');
                const approveBtn = actionsCell.querySelector('.btn-outline-success');
                const rejectBtn = actionsCell.querySelector('.btn-outline-danger:not([title="Delete"])');
                
                if (approveBtn) approveBtn.remove();
                if (rejectBtn) rejectBtn.remove();
            }
            
            // Close any open modals
            const modals = document.querySelectorAll('.modal.show');
            modals.forEach(modal => {
                bootstrap.Modal.getInstance(modal).hide();
            });
            
            // Show success message
            showToast('Success', data.message, 'success');
        } else {
            showToast('Error', data.message, 'error');
        }
    })
    .catch(error => {
        showToast('Error', 'An error occurred while processing the request', 'error');
    });
}

function approveFromModal() {
    if (currentMediaId) {
        approveMedia(currentMediaId);
    }
}

function rejectFromModal() {
    if (currentMediaId) {
        rejectMedia(currentMediaId);
    }
}

function confirmRejection() {
    const reason = document.getElementById('rejection_reason').value;
    const notes = document.getElementById('rejection_notes').value;
    
    if (!reason) {
        alert('Please select a rejection reason');
        return;
    }
    
    processMediaAction(currentMediaId, 'reject', {
        reason: reason,
        notes: notes
    });
}

function bulkApprove() {
    if (selectedMedia.length === 0) return;
    
    if (confirm(`Approve ${selectedMedia.length} selected media items?`)) {
        processBulkAction('approve');
    }
}

function bulkReject() {
    if (selectedMedia.length === 0) return;
    
    if (confirm(`Reject ${selectedMedia.length} selected media items?`)) {
        // For bulk rejection, use a default reason
        processBulkAction('reject', { reason: 'bulk_moderation' });
    }
}

function processBulkAction(action, data = {}) {
    fetch(`{{ route('admin.media.bulk-action') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            media_ids: selectedMedia,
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
    // Simple toast implementation
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `<strong>${title}:</strong> ${message}`;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}

// Helper function for file size formatting
function formatBytes(bytes, decimals = 2) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const dm = decimals < 0 ? 0 : decimals;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
}
</script>
@endsection
