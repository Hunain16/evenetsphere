<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Media - {{ $event->title }} - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .upload-area:hover {
            border-color: #007bff;
            background-color: #f8f9fa;
        }
        .upload-area.dragover {
            border-color: #007bff;
            background-color: #e3f2fd;
        }
        .preview-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .preview-item {
            position: relative;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }
        .preview-item img {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }
        .preview-item .remove-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(220, 53, 69, 0.8);
            color: white;
            border: none;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            font-size: 12px;
            cursor: pointer;
        }
        .file-info {
            padding: 8px;
            font-size: 12px;
            background: #f8f9fa;
        }
    </style>
</head>
<body>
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
                        <h2><i class="fas fa-cloud-upload-alt"></i> Upload Media</h2>
                        <p class="text-muted mb-0">{{ $event->title }} - {{ $event->formatted_date }}</p>
                    </div>
                    <a href="{{ route('media.index', $event) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Gallery
                    </a>
                </div>
            </div>
        </div>

        <!-- Upload Form -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-upload"></i> Upload Files</h5>
                    </div>
                    <div class="card-body">
                        <form id="uploadForm" method="POST" action="{{ route('media.store', $event) }}" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Upload Area -->
                            <div class="upload-area" id="uploadArea">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                <h5>Drag & Drop Files Here</h5>
                                <p class="text-muted">or click to browse files</p>
                                <input type="file" id="fileInput" name="files[]" multiple 
                                       accept="image/*,video/*" style="display: none;">
                                <button type="button" class="btn btn-primary" onclick="document.getElementById('fileInput').click()">
                                    <i class="fas fa-folder-open"></i> Browse Files
                                </button>
                            </div>

                            <!-- File Preview -->
                            <div id="previewContainer" class="preview-container"></div>

                            <!-- Upload Options -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Category</label>
                                        <select class="form-control @error('category') is-invalid @enderror" 
                                                id="category" name="category" required>
                                            <option value="">Select Category</option>
                                            <option value="photos" {{ old('category') == 'photos' ? 'selected' : '' }}>Photos</option>
                                            <option value="videos" {{ old('category') == 'videos' ? 'selected' : '' }}>Videos</option>
                                            <option value="presentations" {{ old('category') == 'presentations' ? 'selected' : '' }}>Presentations</option>
                                            <option value="documents" {{ old('category') == 'documents' ? 'selected' : '' }}>Documents</option>
                                            <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="visibility" class="form-label">Visibility</label>
                                        <select class="form-control @error('visibility') is-invalid @enderror" 
                                                id="visibility" name="visibility" required>
                                            <option value="public" {{ old('visibility') == 'public' ? 'selected' : '' }}>Public</option>
                                            <option value="participants" {{ old('visibility') == 'participants' ? 'selected' : '' }}>Participants Only</option>
                                            <option value="organizers" {{ old('visibility') == 'organizers' ? 'selected' : '' }}>Organizers Only</option>
                                        </select>
                                        @error('visibility')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description (Optional)</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3" 
                                          placeholder="Add a description for these files...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Upload Progress -->
                            <div id="uploadProgress" class="mb-3" style="display: none;">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                </div>
                                <small class="text-muted">Uploading files...</small>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary me-md-2" onclick="clearFiles()">
                                    <i class="fas fa-times"></i> Clear All
                                </button>
                                <button type="submit" class="btn btn-primary" id="uploadBtn" disabled>
                                    <i class="fas fa-upload"></i> Upload Files
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Upload Guidelines -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="fas fa-info-circle"></i> Upload Guidelines</h6>
                    </div>
                    <div class="card-body">
                        <h6>Supported File Types:</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-image text-primary"></i> Images: JPG, PNG, GIF, WebP</li>
                            <li><i class="fas fa-video text-danger"></i> Videos: MP4, AVI, MOV, WebM</li>
                            <li><i class="fas fa-file-pdf text-warning"></i> Documents: PDF, DOC, DOCX</li>
                        </ul>

                        <h6 class="mt-3">File Size Limits:</h6>
                        <ul class="list-unstyled">
                            <li>Images: Max 10MB each</li>
                            <li>Videos: Max 100MB each</li>
                            <li>Documents: Max 25MB each</li>
                        </ul>

                        <h6 class="mt-3">Tips:</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success"></i> Use descriptive filenames</li>
                            <li><i class="fas fa-check text-success"></i> Compress large files before upload</li>
                            <li><i class="fas fa-check text-success"></i> Group related files together</li>
                        </ul>
                    </div>
                </div>

                <!-- Recent Uploads -->
                @if($recentUploads->count() > 0)
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6><i class="fas fa-clock"></i> Recent Uploads</h6>
                        </div>
                        <div class="card-body">
                            @foreach($recentUploads as $upload)
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-{{ $upload->type_icon }} text-muted me-2"></i>
                                    <div class="flex-grow-1">
                                        <small class="d-block">{{ Str::limit($upload->original_name, 20) }}</small>
                                        <small class="text-muted">{{ $upload->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let selectedFiles = [];

        // File input change handler
        document.getElementById('fileInput').addEventListener('change', function(e) {
            handleFiles(e.target.files);
        });

        // Drag and drop handlers
        const uploadArea = document.getElementById('uploadArea');
        
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            handleFiles(e.dataTransfer.files);
        });

        uploadArea.addEventListener('click', function() {
            document.getElementById('fileInput').click();
        });

        function handleFiles(files) {
            for (let file of files) {
                if (validateFile(file)) {
                    selectedFiles.push(file);
                    createPreview(file, selectedFiles.length - 1);
                }
            }
            updateUploadButton();
        }

        function validateFile(file) {
            const maxSizes = {
                'image': 10 * 1024 * 1024, // 10MB
                'video': 100 * 1024 * 1024, // 100MB
                'application': 25 * 1024 * 1024 // 25MB
            };

            const fileType = file.type.split('/')[0];
            const maxSize = maxSizes[fileType] || 10 * 1024 * 1024;

            if (file.size > maxSize) {
                alert(`File "${file.name}" is too large. Maximum size is ${maxSize / (1024 * 1024)}MB.`);
                return false;
            }

            return true;
        }

        function createPreview(file, index) {
            const previewContainer = document.getElementById('previewContainer');
            const previewItem = document.createElement('div');
            previewItem.className = 'preview-item';
            previewItem.dataset.index = index;

            let content = '';
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewItem.innerHTML = `
                        <img src="${e.target.result}" alt="${file.name}">
                        <div class="file-info">
                            <div class="fw-bold">${file.name}</div>
                            <div class="text-muted">${formatFileSize(file.size)}</div>
                        </div>
                        <button type="button" class="remove-btn" onclick="removeFile(${index})">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                const icon = getFileIcon(file.type);
                previewItem.innerHTML = `
                    <div class="d-flex align-items-center justify-content-center" style="height: 120px; background: #f8f9fa;">
                        <i class="fas fa-${icon} fa-3x text-muted"></i>
                    </div>
                    <div class="file-info">
                        <div class="fw-bold">${file.name}</div>
                        <div class="text-muted">${formatFileSize(file.size)}</div>
                    </div>
                    <button type="button" class="remove-btn" onclick="removeFile(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                `;
            }

            previewContainer.appendChild(previewItem);
        }

        function removeFile(index) {
            selectedFiles.splice(index, 1);
            updatePreviews();
            updateUploadButton();
        }

        function clearFiles() {
            selectedFiles = [];
            document.getElementById('previewContainer').innerHTML = '';
            document.getElementById('fileInput').value = '';
            updateUploadButton();
        }

        function updatePreviews() {
            const previewContainer = document.getElementById('previewContainer');
            previewContainer.innerHTML = '';
            selectedFiles.forEach((file, index) => {
                createPreview(file, index);
            });
        }

        function updateUploadButton() {
            const uploadBtn = document.getElementById('uploadBtn');
            uploadBtn.disabled = selectedFiles.length === 0;
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function getFileIcon(mimeType) {
            if (mimeType.startsWith('image/')) return 'image';
            if (mimeType.startsWith('video/')) return 'video';
            if (mimeType.includes('pdf')) return 'file-pdf';
            if (mimeType.includes('word')) return 'file-word';
            if (mimeType.includes('excel')) return 'file-excel';
            if (mimeType.includes('powerpoint')) return 'file-powerpoint';
            return 'file';
        }

        // Form submission with progress
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (selectedFiles.length === 0) {
                alert('Please select files to upload.');
                return;
            }

            const formData = new FormData(this);
            
            // Add selected files to form data
            selectedFiles.forEach((file, index) => {
                formData.append('files[]', file);
            });

            const progressContainer = document.getElementById('uploadProgress');
            const progressBar = progressContainer.querySelector('.progress-bar');
            const uploadBtn = document.getElementById('uploadBtn');

            progressContainer.style.display = 'block';
            uploadBtn.disabled = true;

            const xhr = new XMLHttpRequest();
            
            xhr.upload.addEventListener('progress', function(e) {
                if (e.lengthComputable) {
                    const percentComplete = (e.loaded / e.total) * 100;
                    progressBar.style.width = percentComplete + '%';
                    progressBar.textContent = Math.round(percentComplete) + '%';
                }
            });

            xhr.addEventListener('load', function() {
                if (xhr.status === 200) {
                    window.location.href = "{{ route('media.index', $event) }}";
                } else {
                    alert('Upload failed. Please try again.');
                    progressContainer.style.display = 'none';
                    uploadBtn.disabled = false;
                }
            });

            xhr.addEventListener('error', function() {
                alert('Upload failed. Please try again.');
                progressContainer.style.display = 'none';
                uploadBtn.disabled = false;
            });

            xhr.open('POST', this.action);
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            xhr.send(formData);
        });
    </script>
</body>
</html>
