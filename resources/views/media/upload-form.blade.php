@extends('layouts.app')

@section('title', 'Upload Media - Event Sphere')

@push('styles')
<style>
/* Dashboard text color fixes */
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

.form-control, .form-select {
    color: #000000 !important;
    background-color: #FFFFFF !important;
    border-color: #e3e6f0 !important;
}

.form-label {
    color: #000000 !important;
    font-weight: 500;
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

.upload-area {
    border: 2px dashed #333333;
    border-radius: 10px;
    padding: 40px;
    text-align: center;
    background: #F8F0EB;
    transition: all 0.3s ease;
}

.upload-area:hover {
    border-color: #555555;
    background: #F0E8E2;
}

.upload-area.dragover {
    border-color: #333333;
    background: #E8E0DA;
}
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-upload" style="color: #333333;"></i> Upload Media
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Upload photos and videos for events</p>
        </div>
        <div>
            <a href="{{ url()->previous() }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Upload Form -->
        <div class="col-lg-8 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-cloud-upload-alt" style="color: #333333;"></i> Upload Files
                    </h5>
                </div>
                <div class="card-body">
                    <form id="uploadForm" action="{{ route('media.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="event_id" class="form-label">Select Event *</label>
                            <select class="form-select @error('event_id') is-invalid @enderror" id="event_id" name="event_id" required>
                                <option value="">Choose an event...</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->title }} - {{ $event->event_date ? $event->event_date->format('M d, Y') : 'No date' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">Media Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload File *</label>
                            <div class="upload-area" id="uploadArea">
                                <i class="fas fa-cloud-upload-alt fa-3x" style="color: #333333; margin-bottom: 15px;"></i>
                                <h5 style="color: #000000;">Drag & Drop your file here</h5>
                                <p style="color: #666666;">or click to browse</p>
                                <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                       id="file" name="file" accept="image/*,video/*" required style="display: none;">
                                <small class="text-muted">Supported formats: JPG, PNG, GIF, MP4, MOV, AVI (Max: 20MB)</small>
                            </div>
                            @error('file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="filePreview" style="display: none;" class="mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div id="previewContent"></div>
                                        <div class="ms-3">
                                            <h6 id="fileName" style="color: #000000;"></h6>
                                            <small id="fileSize" style="color: #666666;"></small>
                                        </div>
                                        <button type="button" class="btn btn-outline-danger btn-sm ms-auto" onclick="removeFile()">
                                            <i class="fas fa-times"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-gold" id="uploadBtn">
                                <i class="fas fa-upload"></i> Upload Media
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Upload Guidelines -->
        <div class="col-lg-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-info-circle" style="color: #333333;"></i> Upload Guidelines
                    </h5>
                </div>
                <div class="card-body">
                    <h6 style="color: #000000;">Supported Formats:</h6>
                    <ul style="color: #666666;">
                        <li>Images: JPG, JPEG, PNG, GIF</li>
                        <li>Videos: MP4, MOV, AVI</li>
                    </ul>

                    <h6 style="color: #000000;" class="mt-3">File Size Limits:</h6>
                    <ul style="color: #666666;">
                        <li>Maximum file size: 20MB</li>
                        <li>Recommended image size: 1920x1080px</li>
                        <li>Recommended video length: Under 5 minutes</li>
                    </ul>

                    <h6 style="color: #000000;" class="mt-3">Best Practices:</h6>
                    <ul style="color: #666666;">
                        <li>Use descriptive titles</li>
                        <li>Add relevant descriptions</li>
                        <li>Ensure good image/video quality</li>
                        <li>Respect privacy and permissions</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// File upload handling
const uploadArea = document.getElementById('uploadArea');
const fileInput = document.getElementById('file');
const filePreview = document.getElementById('filePreview');
const uploadBtn = document.getElementById('uploadBtn');

// Click to upload
uploadArea.addEventListener('click', () => {
    fileInput.click();
});

// Drag and drop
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
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        fileInput.files = files;
        handleFileSelect(files[0]);
    }
});

// File input change
fileInput.addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
        handleFileSelect(e.target.files[0]);
    }
});

function handleFileSelect(file) {
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const previewContent = document.getElementById('previewContent');
    
    fileName.textContent = file.name;
    fileSize.textContent = formatFileSize(file.size);
    
    // Show preview
    if (file.type.startsWith('image/')) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.style.width = '60px';
        img.style.height = '60px';
        img.style.objectFit = 'cover';
        img.style.borderRadius = '5px';
        previewContent.innerHTML = '';
        previewContent.appendChild(img);
    } else if (file.type.startsWith('video/')) {
        const video = document.createElement('video');
        video.src = URL.createObjectURL(file);
        video.style.width = '60px';
        video.style.height = '60px';
        video.style.objectFit = 'cover';
        video.style.borderRadius = '5px';
        previewContent.innerHTML = '';
        previewContent.appendChild(video);
    } else {
        previewContent.innerHTML = '<i class="fas fa-file fa-3x" style="color: #333333;"></i>';
    }
    
    filePreview.style.display = 'block';
    uploadArea.style.display = 'none';
}

function removeFile() {
    fileInput.value = '';
    filePreview.style.display = 'none';
    uploadArea.style.display = 'block';
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Form submission
document.getElementById('uploadForm').addEventListener('submit', function() {
    uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
    uploadBtn.disabled = true;
});
</script>
@endsection
