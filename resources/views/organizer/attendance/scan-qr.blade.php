@extends('layouts.app')

@section('title', 'QR Code Scanner - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-qrcode" style="color: #333333;"></i> QR Code Scanner
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Scan participant QR codes to mark attendance</p>
        </div>
        <div>
            <a href="{{ route('organizer.attendance') }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back to Attendance
            </a>
            <button class="btn btn-gold ms-2" onclick="toggleCamera()">
                <i class="fas fa-camera" id="cameraIcon"></i> <span id="cameraText">Start Camera</span>
            </button>
        </div>
    </div>

    <!-- Event Selection -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-body">
                    <form id="eventSelectionForm" class="row g-3">
                        <div class="col-md-6">
                            <label for="event_id" class="form-label font-gilroy">Select Event</label>
                            <select class="form-control form-control-custom" id="event_id" name="event_id" required onchange="loadEventDetails()">
                                <option value="">Choose an event...</option>
                                @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ request('event') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }} - {{ $event->event_date->format('M d, Y') }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="scan_mode" class="form-label font-gilroy">Scan Mode</label>
                            <select class="form-control form-control-custom" id="scan_mode" name="scan_mode">
                                <option value="attendance">Mark Attendance</option>
                                <option value="checkout">Check Out</option>
                                <option value="verify">Verify Only</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label font-gilroy">&nbsp;</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="auto_scan" checked>
                                <label class="form-check-label font-gilroy" for="auto_scan">
                                    Continuous Scanning
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scanner Interface -->
    <div class="row">
        <!-- QR Scanner -->
        <div class="col-lg-8 mb-4">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-camera" style="color: #333333;"></i> QR Code Scanner
                    </h5>
                </div>
                <div class="card-body text-center">
                    <!-- Camera Preview -->
                    <div id="scanner-container" class="position-relative">
                        <video id="preview" class="rounded" style="width: 100%; max-width: 500px; height: 400px; background: #000;"></video>
                        <div id="scanner-overlay" class="position-absolute top-50 start-50 translate-middle" style="width: 250px; height: 250px; border: 3px solid #333333; border-radius: 15px; display: none;">
                            <div class="position-absolute" style="top: -3px; left: -3px; width: 30px; height: 30px; border-top: 6px solid #333333; border-left: 6px solid #333333;"></div>
                            <div class="position-absolute" style="top: -3px; right: -3px; width: 30px; height: 30px; border-top: 6px solid #333333; border-right: 6px solid #333333;"></div>
                            <div class="position-absolute" style="bottom: -3px; left: -3px; width: 30px; height: 30px; border-bottom: 6px solid #333333; border-left: 6px solid #333333;"></div>
                            <div class="position-absolute" style="bottom: -3px; right: -3px; width: 30px; height: 30px; border-bottom: 6px solid #333333; border-right: 6px solid #333333;"></div>
                        </div>
                    </div>
                    
                    <!-- Scanner Status -->
                    <div id="scanner-status" class="mt-3">
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle"></i> Click "Start Camera" to begin scanning QR codes
                            <br><small><strong>Note:</strong> Camera access requires HTTPS or localhost. If camera doesn't work, try accessing via HTTPS.</small>
                        </div>
                    </div>

                    <!-- Manual Entry -->
                    <div class="mt-4">
                        <h6 class="font-futura" style="color: #000000;">Manual Entry</h6>
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-custom" id="manual_code" placeholder="Enter registration code manually">
                                    <button class="btn btn-gold" type="button" onclick="processManualCode()">
                                        <i class="fas fa-check"></i> Process
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scan Results & Event Info -->
        <div class="col-lg-4">
            <!-- Event Information -->
            <div class="dashboard-card mb-4" id="event-info" style="display: none;">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-info-circle" style="color: #333333;"></i> Event Information
                    </h5>
                </div>
                <div class="card-body" id="event-details">
                    <!-- Event details will be loaded here -->
                </div>
            </div>

            <!-- Recent Scans -->
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-history" style="color: #333333;"></i> Recent Scans
                    </h5>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    <div id="recent-scans">
                        <p class="text-muted font-gilroy">No scans yet</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scan Statistics -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-chart-bar" style="color: #333333;"></i> Scan Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="stat-item">
                                <h3 class="font-futura" style="color: #000000;" id="total-scans">0</h3>
                                <p class="font-gilroy text-muted">Total Scans</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-item">
                                <h3 class="font-futura" style="color: #28a745;" id="successful-scans">0</h3>
                                <p class="font-gilroy text-muted">Successful</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-item">
                                <h3 class="font-futura" style="color: #dc3545;" id="failed-scans">0</h3>
                                <p class="font-gilroy text-muted">Failed</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-item">
                                <h3 class="font-futura" style="color: #ffc107;" id="duplicate-scans">0</h3>
                                <p class="font-gilroy text-muted">Duplicates</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title font-futura">
                    <i class="fas fa-check-circle"></i> Attendance Marked
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="success-content">
                <!-- Success details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">Continue Scanning</button>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-futura">
                    <i class="fas fa-exclamation-triangle"></i> Scan Error
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="error-content">
                <!-- Error details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Try Again</button>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/instascan@1.0.0/instascan.min.js"></script>
<script>
let scanner = null;
let isScanning = false;
let scanStats = {
    total: 0,
    successful: 0,
    failed: 0,
    duplicates: 0
};

function toggleCamera() {
    if (isScanning) {
        stopScanner();
    } else {
        startScanner();
    }
}

function startScanner() {
    const preview = document.getElementById('preview');
    const overlay = document.getElementById('scanner-overlay');
    const status = document.getElementById('scanner-status');
    const cameraIcon = document.getElementById('cameraIcon');
    const cameraText = document.getElementById('cameraText');

    // Check if browser supports getUserMedia
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        status.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Camera not supported in this browser</div>';
        return;
    }

    // Request camera permission first
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(function(stream) {
            // Stop the stream immediately, we just needed permission
            stream.getTracks().forEach(track => track.stop());

            // Now initialize Instascan
            if (typeof Instascan === 'undefined') {
                status.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> QR Scanner library not loaded</div>';
                return;
            }

            scanner = new Instascan.Scanner({
                video: preview,
                scanPeriod: 5,
                mirror: false
            });

            scanner.addListener('scan', function (content) {
                processQRCode(content);
            });

            Instascan.Camera.getCameras().then(function (cameras) {
                if (cameras.length > 0) {
                    // Try to use back camera first (better for QR scanning)
                    let selectedCamera = cameras[0];
                    for (let camera of cameras) {
                        if (camera.name.toLowerCase().includes('back') || camera.name.toLowerCase().includes('rear')) {
                            selectedCamera = camera;
                            break;
                        }
                    }

                    scanner.start(selectedCamera);
                    isScanning = true;
                    overlay.style.display = 'block';
                    status.innerHTML = '<div class="alert alert-success"><i class="fas fa-camera"></i> Camera active - Point QR code at the scanner</div>';
                    cameraIcon.className = 'fas fa-stop';
                    cameraText.textContent = 'Stop Camera';
                } else {
                    status.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> No cameras found</div>';
                }
            }).catch(function (e) {
                console.error('Camera error:', e);
                status.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Error accessing camera: ' + e.message + '</div>';
            });
        })
        .catch(function(err) {
            console.error('Permission error:', err);
            let errorMessage = 'Camera access denied';
            if (err.name === 'NotAllowedError') {
                errorMessage = 'Camera permission denied. Please allow camera access and try again.';
            } else if (err.name === 'NotFoundError') {
                errorMessage = 'No camera found on this device.';
            } else if (err.name === 'NotSupportedError') {
                errorMessage = 'Camera not supported in this browser.';
            }
            status.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> ' + errorMessage + '</div>';
        });
}

function stopScanner() {
    if (scanner) {
        scanner.stop();
        scanner = null;
        isScanning = false;
        
        const overlay = document.getElementById('scanner-overlay');
        const status = document.getElementById('scanner-status');
        const cameraIcon = document.getElementById('cameraIcon');
        const cameraText = document.getElementById('cameraText');
        
        overlay.style.display = 'none';
        status.innerHTML = '<div class="alert alert-info"><i class="fas fa-info-circle"></i> Camera stopped</div>';
        cameraIcon.className = 'fas fa-camera';
        cameraText.textContent = 'Start Camera';
    }
}

function processQRCode(content) {
    const eventId = document.getElementById('event_id').value;
    const scanMode = document.getElementById('scan_mode').value;
    
    if (!eventId) {
        showError('Please select an event first');
        return;
    }

    // Update stats
    scanStats.total++;
    updateStats();

    // Process the QR code
    fetch('{{ route("organizer.attendance.process-qr") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            qr_content: content,
            event_id: eventId,
            scan_mode: scanMode
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            scanStats.successful++;
            showSuccess(data);
            addRecentScan(data, 'success');
        } else {
            if (data.duplicate) {
                scanStats.duplicates++;
            } else {
                scanStats.failed++;
            }
            showError(data.message);
            addRecentScan(data, 'error');
        }
        updateStats();
    })
    .catch(error => {
        scanStats.failed++;
        updateStats();
        showError('Network error occurred');
    });

    // Auto-continue scanning if enabled
    if (!document.getElementById('auto_scan').checked) {
        stopScanner();
    }
}

function processManualCode() {
    const code = document.getElementById('manual_code').value.trim();
    if (code) {
        processQRCode(code);
        document.getElementById('manual_code').value = '';
    }
}

function loadEventDetails() {
    const eventId = document.getElementById('event_id').value;
    if (!eventId) {
        document.getElementById('event-info').style.display = 'none';
        return;
    }

    fetch(`{{ route('organizer.attendance.event-details', '') }}/${eventId}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('event-details').innerHTML = `
                <h6 class="font-futura" style="color: #000000;">${data.event.title}</h6>
                <p class="font-gilroy" style="color: #666666;">${data.event.description}</p>
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted">Date:</small><br>
                        <span class="font-gilroy">${data.event.date}</span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Venue:</small><br>
                        <span class="font-gilroy">${data.event.venue}</span>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-6">
                        <small class="text-muted">Registered:</small><br>
                        <span class="font-gilroy">${data.event.registrations}</span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Attended:</small><br>
                        <span class="font-gilroy">${data.event.attended}</span>
                    </div>
                </div>
            `;
            document.getElementById('event-info').style.display = 'block';
        }
    });
}

function showSuccess(data) {
    document.getElementById('success-content').innerHTML = `
        <div class="text-center">
            <div class="mb-3">
                <i class="fas fa-user-check fa-3x text-success"></i>
            </div>
            <h5 class="font-futura">${data.participant.name}</h5>
            <p class="font-gilroy">${data.participant.email}</p>
            <div class="alert alert-success">
                <i class="fas fa-check"></i> ${data.message}
            </div>
            <small class="text-muted">Scanned at ${new Date().toLocaleTimeString()}</small>
        </div>
    `;
    new bootstrap.Modal(document.getElementById('successModal')).show();
}

function showError(message) {
    document.getElementById('error-content').innerHTML = `
        <div class="text-center">
            <div class="mb-3">
                <i class="fas fa-exclamation-triangle fa-3x text-danger"></i>
            </div>
            <div class="alert alert-danger">
                <i class="fas fa-times"></i> ${message}
            </div>
        </div>
    `;
    new bootstrap.Modal(document.getElementById('errorModal')).show();
}

function addRecentScan(data, type) {
    const recentScans = document.getElementById('recent-scans');
    const scanItem = document.createElement('div');
    scanItem.className = `d-flex align-items-center mb-2 p-2 rounded ${type === 'success' ? 'bg-success bg-opacity-10' : 'bg-danger bg-opacity-10'}`;
    scanItem.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : 'times'} text-${type === 'success' ? 'success' : 'danger'} me-2"></i>
        <div class="flex-grow-1">
            <small class="font-gilroy">${data.participant ? data.participant.name : 'Unknown'}</small><br>
            <small class="text-muted">${new Date().toLocaleTimeString()}</small>
        </div>
    `;
    
    if (recentScans.firstChild && recentScans.firstChild.textContent.includes('No scans yet')) {
        recentScans.innerHTML = '';
    }
    
    recentScans.insertBefore(scanItem, recentScans.firstChild);
    
    // Keep only last 10 scans
    while (recentScans.children.length > 10) {
        recentScans.removeChild(recentScans.lastChild);
    }
}

function updateStats() {
    document.getElementById('total-scans').textContent = scanStats.total;
    document.getElementById('successful-scans').textContent = scanStats.successful;
    document.getElementById('failed-scans').textContent = scanStats.failed;
    document.getElementById('duplicate-scans').textContent = scanStats.duplicates;
}

// Load event details on page load if event is selected
document.addEventListener('DOMContentLoaded', function() {
    loadEventDetails();
    
    // Handle manual code input
    document.getElementById('manual_code').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            processManualCode();
        }
    });
});

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    if (scanner) {
        scanner.stop();
    }
});
</script>
@endsection
