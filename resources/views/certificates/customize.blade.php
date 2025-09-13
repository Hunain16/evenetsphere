@extends('layouts.public')

@section('title', 'Certificate Customization - ' . $event->title)

@push('styles')
<style>
    .certificate-preview {
        border: 2px solid #ddd;
        border-radius: 10px;
        padding: 40px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        text-align: center;
        min-height: 400px;
        position: relative;
        overflow: hidden;
    }
    
    .certificate-preview::before {
        content: '';
        position: absolute;
        top: 10px;
        left: 10px;
        right: 10px;
        bottom: 10px;
        border: 3px solid #007bff;
        border-radius: 8px;
        pointer-events: none;
    }
    
    .certificate-logo {
        max-width: 100px;
        max-height: 100px;
        margin-bottom: 20px;
    }
    
    .certificate-title {
        font-size: 2.5rem;
        font-weight: bold;
        color: #007bff;
        margin-bottom: 20px;
        text-transform: uppercase;
    }
    
    .certificate-text {
        font-size: 1.2rem;
        line-height: 1.6;
        margin-bottom: 30px;
        color: #333;
    }
    
    .certificate-signature {
        margin-top: 40px;
        display: flex;
        justify-content: space-around;
    }
    
    .signature-block {
        text-align: center;
    }
    
    .signature-line {
        border-top: 2px solid #333;
        width: 200px;
        margin: 20px auto 10px;
    }
    
    .participant-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
        background: white;
        transition: all 0.3s ease;
    }
    
    .participant-card:hover {
        border-color: #007bff;
        box-shadow: 0 2px 10px rgba(0,123,255,0.1);
    }
    
    .participant-card.selected {
        border-color: #28a745;
        background: #f8fff9;
    }
</style>
@endpush

@section('content')
<div class="container mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Certificate Customization</h1>
            <p class="text-muted">{{ $event->title }}</p>
        </div>
        <div>
            <a href="{{ route('events.certificates.index', $event) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Certificates
            </a>
        </div>
    </div>

    <form action="{{ route('events.certificates.generate-custom', $event) }}" method="POST" enctype="multipart/form-data" id="certificateForm">
        @csrf
        
        <div class="row">
            <!-- Customization Form -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-palette"></i> Certificate Design</h5>
                    </div>
                    <div class="card-body">
                        <!-- Logo Upload -->
                        <div class="mb-3">
                            <label for="template_logo" class="form-label">Organization Logo</label>
                            <input type="file" class="form-control @error('template_logo') is-invalid @enderror" 
                                   id="template_logo" name="template_logo" accept="image/*" onchange="previewLogo(this)">
                            <small class="form-text text-muted">Optional. Supported formats: JPG, PNG (Max: 2MB)</small>
                            @error('template_logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Certificate Title -->
                        <div class="mb-3">
                            <label for="certificate_title" class="form-label">Certificate Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('certificate_title') is-invalid @enderror" 
                                   id="certificate_title" name="certificate_title" 
                                   value="{{ old('certificate_title', 'Certificate of Participation') }}" 
                                   required onchange="updatePreview()">
                            @error('certificate_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Certificate Text -->
                        <div class="mb-3">
                            <label for="certificate_text" class="form-label">Certificate Text <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('certificate_text') is-invalid @enderror" 
                                      id="certificate_text" name="certificate_text" rows="4" 
                                      required onchange="updatePreview()"
                                      placeholder="This is to certify that [PARTICIPANT_NAME] has successfully participated in [EVENT_NAME] held on [EVENT_DATE]">{{ old('certificate_text', 'This is to certify that [PARTICIPANT_NAME] has successfully participated in [EVENT_NAME] held on [EVENT_DATE]') }}</textarea>
                            <small class="form-text text-muted">
                                Use placeholders: [PARTICIPANT_NAME], [EVENT_NAME], [EVENT_DATE]
                            </small>
                            @error('certificate_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Signature Details -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="signature_name" class="form-label">Signature Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('signature_name') is-invalid @enderror" 
                                           id="signature_name" name="signature_name" 
                                           value="{{ old('signature_name', auth()->user()->name) }}" 
                                           required onchange="updatePreview()">
                                    @error('signature_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="signature_title" class="form-label">Signature Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('signature_title') is-invalid @enderror" 
                                           id="signature_title" name="signature_title" 
                                           value="{{ old('signature_title', 'Event Organizer') }}" 
                                           required onchange="updatePreview()">
                                    @error('signature_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Participant Selection -->
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-users"></i> Select Participants</h5>
                    </div>
                    <div class="card-body">
                        @if($availableParticipants->count() > 0)
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll" onchange="toggleAllParticipants()">
                                    <label class="form-check-label" for="selectAll">
                                        <strong>Select All ({{ $availableParticipants->count() }} participants)</strong>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="participant-list" style="max-height: 300px; overflow-y: auto;">
                                @foreach($availableParticipants as $attendance)
                                    <div class="participant-card">
                                        <div class="form-check">
                                            <input class="form-check-input participant-checkbox" type="checkbox" 
                                                   name="participants[]" value="{{ $attendance->user->id }}" 
                                                   id="participant_{{ $attendance->user->id }}">
                                            <label class="form-check-label" for="participant_{{ $attendance->user->id }}">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>{{ $attendance->user->name }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $attendance->user->email }}</small>
                                                        @if($attendance->user->department)
                                                            <br>
                                                            <small class="text-muted">{{ $attendance->user->department }}</small>
                                                        @endif
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="badge bg-success">Attended</span>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            @error('participants')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                No participants available for certificate generation. All eligible participants already have certificates.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Live Preview -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-eye"></i> Live Preview</h5>
                    </div>
                    <div class="card-body">
                        <div class="certificate-preview" id="certificatePreview">
                            <img id="previewLogo" src="" alt="Logo" class="certificate-logo" style="display: none;">
                            
                            <div class="certificate-title" id="previewTitle">
                                Certificate of Participation
                            </div>
                            
                            <div class="certificate-text" id="previewText">
                                This is to certify that <strong>John Doe</strong> has successfully participated in 
                                <strong>{{ $event->title }}</strong> held on <strong>{{ $event->event_date->format('F d, Y') }}</strong>
                            </div>
                            
                            <div class="certificate-signature">
                                <div class="signature-block">
                                    <div class="signature-line"></div>
                                    <div><strong id="previewSignatureName">{{ auth()->user()->name }}</strong></div>
                                    <div><small id="previewSignatureTitle">Event Organizer</small></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        @if($availableParticipants->count() > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-lg" id="generateBtn" disabled>
                            <i class="fas fa-certificate"></i> Generate Certificates
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    updatePreview();
    
    // Enable/disable generate button based on participant selection
    const participantCheckboxes = document.querySelectorAll('.participant-checkbox');
    const generateBtn = document.getElementById('generateBtn');
    
    participantCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkedBoxes = document.querySelectorAll('.participant-checkbox:checked');
            generateBtn.disabled = checkedBoxes.length === 0;
        });
    });
});

function previewLogo(input) {
    const preview = document.getElementById('previewLogo');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

function updatePreview() {
    const title = document.getElementById('certificate_title').value;
    const text = document.getElementById('certificate_text').value;
    const signatureName = document.getElementById('signature_name').value;
    const signatureTitle = document.getElementById('signature_title').value;
    
    document.getElementById('previewTitle').textContent = title;
    
    // Replace placeholders in text
    let previewText = text
        .replace(/\[PARTICIPANT_NAME\]/g, '<strong>John Doe</strong>')
        .replace(/\[EVENT_NAME\]/g, '<strong>{{ $event->title }}</strong>')
        .replace(/\[EVENT_DATE\]/g, '<strong>{{ $event->event_date ? $event->event_date->format("F d, Y") : "TBD" }}</strong>');
    
    document.getElementById('previewText').innerHTML = previewText;
    document.getElementById('previewSignatureName').textContent = signatureName;
    document.getElementById('previewSignatureTitle').textContent = signatureTitle;
}

function toggleAllParticipants() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.participant-checkbox');
    const generateBtn = document.getElementById('generateBtn');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
        const card = checkbox.closest('.participant-card');
        if (selectAll.checked) {
            card.classList.add('selected');
        } else {
            card.classList.remove('selected');
        }
    });
    
    generateBtn.disabled = !selectAll.checked;
}

// Add visual feedback for selected participants
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('participant-checkbox')) {
        const card = e.target.closest('.participant-card');
        if (e.target.checked) {
            card.classList.add('selected');
        } else {
            card.classList.remove('selected');
        }
    }
});
</script>
@endpush
@endsection
