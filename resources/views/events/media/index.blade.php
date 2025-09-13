@extends('layouts.public')

@section('title', 'Event Media - ' . $event->title)

@push('styles')
<style>
    .media-upload-area {
        border: 2px dashed #ddd;
        border-radius: 10px;
        padding: 40px;
        text-align: center;
        background: #f8f9fa;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .media-upload-area:hover {
        border-color: #007bff;
        background: #e3f2fd;
    }
    
    .media-upload-area.dragover {
        border-color: #28a745;
        background: #d4edda;
    }
    
    .media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .media-item {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    
    .media-item:hover {
        transform: translateY(-5px);
    }
    
    .media-preview {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    .media-info {
        padding: 15px;
    }
    
    .status-badge {
        font-size: 0.8rem;
        padding: 4px 8px;
        border-radius: 15px;
    }
    
    .status-pending {
        background: #fff3cd;
        color: #856404;
    }
    
    .status-approved {
        background: #d4edda;
        color: #155724;
    }
    
    .status-rejected {
        background: #f8d7da;
        color: #721c24;
    }
</style>
@endpush

@section('content')
<div class="container mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Event Media</h1>
            <p class="text-muted">{{ $event->title }}</p>
        </div>
        <div>
            <a href="{{ route('events.edit', $event) }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Back to Edit
            </a>
            <a href="{{ route('events.show', $event) }}" class="btn btn-outline-primary">
                <i class="fas fa-eye"></i> View Event
            </a>
        </div>
    </div>

    <!-- Upload Section -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-cloud-upload-alt"></i> Upload Media</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle"></i>
                <strong>Note:</strong> Uploaded media will be reviewed by administrators before being published. 
                Supported formats: JPG, PNG, GIF, MP4, MOV, AVI (Max: 10MB per file)
            </div>

            <form action="{{ route('events.media.upload', $event) }}" method="POST" enctype="multipart/form-data" id="mediaUploadForm">
                @csrf
                
                <div class="media-upload-area" id="uploadArea">
                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                    <h5>Drag & Drop Files Here</h5>
                    <p class="text-muted">or click to browse files</p>
                    <input type="file" name="media[]" id="mediaFiles" multiple accept="image/*,video/*" class="d-none">
                </div>

                <div id="selectedFiles" class="mt-3"></div>

                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary" id="uploadBtn" disabled>
                        <i class="fas fa-upload"></i> Upload Media
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Media Gallery -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="fas fa-images"></i> Media Gallery ({{ $media->total() }} items)</h5>
        </div>
        <div class="card-body">
            @if($media->count() > 0)
                <div class="media-grid">
                    @foreach($media as $item)
                        <div class="media-item">
                            @if($item->file_type === 'image')
                                <img src="{{ Storage::url($item->file_path) }}" alt="{{ $item->description }}" class="media-preview">
                            @else
                                <video class="media-preview" controls>
                                    <source src="{{ Storage::url($item->file_path) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @endif
                            
                            <div class="media-info">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0">{{ Str::limit($item->file_name, 20) }}</h6>
                                    <span class="status-badge status-{{ $item->status }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </div>
                                
                                @if($item->description)
                                    <p class="text-muted small mb-2">{{ $item->description }}</p>
                                @endif
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        {{ number_format($item->file_size / 1024, 1) }} KB
                                    </small>
                                    
                                    <div class="btn-group" role="group">
                                        @if(auth()->user()->role === 'admin')
                                            @if($item->status === 'pending')
                                                <form action="{{ route('events.media.approve', [$event, $item]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-success btn-sm" title="Approve">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $item->id }}" title="Reject">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif
                                        @endif
                                        
                                        <form action="{{ route('events.media.destroy', [$event, $item]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this media?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                
                                @if($item->status === 'rejected' && $item->rejection_reason)
                                    <div class="alert alert-danger mt-2 p-2">
                                        <small><strong>Rejected:</strong> {{ $item->rejection_reason }}</small>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Reject Modal -->
                        @if(auth()->user()->role === 'admin' && $item->status === 'pending')
                            <div class="modal fade" id="rejectModal{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Reject Media</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('events.media.reject', [$event, $item]) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="rejection_reason" class="form-label">Reason for Rejection</label>
                                                    <textarea class="form-control" name="rejection_reason" rows="3" required placeholder="Please provide a reason for rejecting this media..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger">Reject Media</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $media->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-images fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No media uploaded yet</h5>
                    <p class="text-muted">Upload some photos or videos to get started!</p>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('mediaFiles');
    const selectedFiles = document.getElementById('selectedFiles');
    const uploadBtn = document.getElementById('uploadBtn');

    // Click to browse files
    uploadArea.addEventListener('click', () => fileInput.click());

    // Drag and drop functionality
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        fileInput.files = e.dataTransfer.files;
        displaySelectedFiles();
    });

    // File input change
    fileInput.addEventListener('change', displaySelectedFiles);

    function displaySelectedFiles() {
        const files = fileInput.files;
        selectedFiles.innerHTML = '';
        
        if (files.length > 0) {
            uploadBtn.disabled = false;
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const fileDiv = document.createElement('div');
                fileDiv.className = 'alert alert-info d-flex justify-content-between align-items-center';
                fileDiv.innerHTML = `
                    <div>
                        <i class="fas fa-${file.type.startsWith('image/') ? 'image' : 'video'} me-2"></i>
                        <strong>${file.name}</strong> (${(file.size / 1024).toFixed(1)} KB)
                    </div>
                    <div>
                        <input type="text" name="description[]" class="form-control form-control-sm" placeholder="Description (optional)" style="width: 200px;">
                    </div>
                `;
                selectedFiles.appendChild(fileDiv);
            }
        } else {
            uploadBtn.disabled = true;
        }
    }
});
</script>
@endpush
@endsection
