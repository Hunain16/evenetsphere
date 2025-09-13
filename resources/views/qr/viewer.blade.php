@extends('layouts.app')

@section('title', 'QR Code Viewer - Go Good Co')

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

.qr-display {
    border: 3px solid #333333;
    border-radius: 15px;
    padding: 20px;
    background: #FFFFFF;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.scanner-container {
    border: 2px dashed #333333;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    background: #F8F0EB;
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
</style>
@endpush

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-qrcode" style="color: #333333;"></i> QR Code Viewer & Generator
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">View, generate, and scan QR codes for Go Good Co events</p>
        </div>
        <div>
            <a href="{{ url()->previous() }}" class="btn btn-outline-gold">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <!-- QR Code Generator -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-plus-circle" style="color: #333333;"></i> Generate QR Code
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="qr_text" class="form-label">Text to Encode</label>
                        <textarea class="form-control" id="qr_text" rows="3" placeholder="Enter text, URL, or data to generate QR code"></textarea>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="qr_size" class="form-label">Size</label>
                            <select class="form-select" id="qr_size">
                                <option value="200">Small (200x200)</option>
                                <option value="300" selected>Medium (300x300)</option>
                                <option value="400">Large (400x400)</option>
                                <option value="500">Extra Large (500x500)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="qr_color" class="form-label">Color</label>
                            <select class="form-select" id="qr_color">
                                <option value="#000000" selected>Black</option>
                                <option value="#333333">Dark Gray</option>
                                <option value="#0066cc">Blue</option>
                                <option value="#cc0000">Red</option>
                                <option value="#006600">Green</option>
                            </select>
                        </div>
                    </div>

                    <button class="btn btn-gold" onclick="generateQR()">
                        <i class="fas fa-magic"></i> Generate QR Code
                    </button>
                    <button class="btn btn-outline-gold ms-2" onclick="clearQR()">
                        <i class="fas fa-trash"></i> Clear
                    </button>

                    <!-- Generated QR Code Display -->
                    <div id="generated_qr" class="mt-4" style="display: none;">
                        <div class="qr-display text-center">
                            <canvas id="qr_canvas"></canvas>
                            <div class="mt-3">
                                <button class="btn btn-outline-gold btn-sm" onclick="downloadQR()">
                                    <i class="fas fa-download"></i> Download PNG
                                </button>
                                <button class="btn btn-outline-gold btn-sm ms-2" onclick="copyQRData()">
                                    <i class="fas fa-copy"></i> Copy Data
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- QR Code Scanner -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-camera" style="color: #333333;"></i> QR Code Scanner
                    </h5>
                </div>
                <div class="card-body">
                    <div class="scanner-container mb-3">
                        <video id="scanner_video" style="width: 100%; max-width: 300px; height: 200px; background: #000; border-radius: 10px; display: none;"></video>
                        <div id="scanner_placeholder">
                            <i class="fas fa-camera fa-3x" style="color: #333333; margin-bottom: 15px;"></i>
                            <p style="color: #666666;">Click "Start Scanner" to begin scanning QR codes</p>
                        </div>
                    </div>

                    <div class="text-center mb-3">
                        <button class="btn btn-gold" id="start_scanner" onclick="startScanner()">
                            <i class="fas fa-play"></i> Start Scanner
                        </button>
                        <button class="btn btn-outline-gold" id="stop_scanner" onclick="stopScanner()" style="display: none;">
                            <i class="fas fa-stop"></i> Stop Scanner
                        </button>
                    </div>

                    <!-- Manual Input -->
                    <div class="mb-3">
                        <label for="manual_qr" class="form-label">Or Enter QR Data Manually</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="manual_qr" placeholder="Paste QR code data here">
                            <button class="btn btn-outline-gold" onclick="processManualQR()">
                                <i class="fas fa-search"></i> Process
                            </button>
                        </div>
                    </div>

                    <!-- Scan Results -->
                    <div id="scan_results" style="display: none;">
                        <div class="alert alert-success">
                            <h6><i class="fas fa-check-circle"></i> QR Code Scanned Successfully!</h6>
                            <div id="scan_data" style="word-break: break-all;"></div>
                            <div class="mt-2">
                                <button class="btn btn-outline-success btn-sm" onclick="copyScannedData()">
                                    <i class="fas fa-copy"></i> Copy Data
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- My Registrations QR Codes -->
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="font-futura mb-0" style="color: #000000;">
                        <i class="fas fa-ticket-alt" style="color: #333333;"></i> My Event Registration QR Codes
                    </h5>
                </div>
                <div class="card-body">
                    <div id="my_registrations">
                        <div class="text-center">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2" style="color: #666666;">Loading your registrations...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include QR Code Library -->
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
let html5QrcodeScanner = null;
let currentQRData = '';
let scannedData = '';

// Generate QR Code
function generateQR() {
    const text = document.getElementById('qr_text').value.trim();
    if (!text) {
        alert('Please enter text to generate QR code');
        return;
    }

    const size = parseInt(document.getElementById('qr_size').value);
    const color = document.getElementById('qr_color').value;
    const canvas = document.getElementById('qr_canvas');

    QRCode.toCanvas(canvas, text, {
        width: size,
        margin: 2,
        color: {
            dark: color,
            light: '#FFFFFF'
        }
    }, function (error) {
        if (error) {
            console.error(error);
            alert('Error generating QR code');
        } else {
            currentQRData = text;
            document.getElementById('generated_qr').style.display = 'block';
        }
    });
}

// Clear QR Code
function clearQR() {
    document.getElementById('qr_text').value = '';
    document.getElementById('generated_qr').style.display = 'none';
    currentQRData = '';
}

// Download QR Code
function downloadQR() {
    if (!currentQRData) {
        alert('No QR code to download');
        return;
    }

    const canvas = document.getElementById('qr_canvas');
    const link = document.createElement('a');
    link.download = 'qr-code-' + Date.now() + '.png';
    link.href = canvas.toDataURL();
    link.click();
}

// Copy QR Data
function copyQRData() {
    if (!currentQRData) {
        alert('No QR data to copy');
        return;
    }

    navigator.clipboard.writeText(currentQRData).then(() => {
        alert('QR data copied to clipboard!');
    });
}

// Start Scanner
function startScanner() {
    const video = document.getElementById('scanner_video');
    const placeholder = document.getElementById('scanner_placeholder');
    
    html5QrcodeScanner = new Html5Qrcode("scanner_video");
    
    html5QrcodeScanner.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: { width: 250, height: 250 }
        },
        (decodedText, decodedResult) => {
            processScannedQR(decodedText);
        },
        (errorMessage) => {
            // Handle scan errors silently
        }
    ).then(() => {
        video.style.display = 'block';
        placeholder.style.display = 'none';
        document.getElementById('start_scanner').style.display = 'none';
        document.getElementById('stop_scanner').style.display = 'inline-block';
    }).catch(err => {
        console.error('Error starting scanner:', err);
        alert('Error starting camera. Please check permissions and try again.');
    });
}

// Stop Scanner
function stopScanner() {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.stop().then(() => {
            const video = document.getElementById('scanner_video');
            const placeholder = document.getElementById('scanner_placeholder');
            
            video.style.display = 'none';
            placeholder.style.display = 'block';
            document.getElementById('start_scanner').style.display = 'inline-block';
            document.getElementById('stop_scanner').style.display = 'none';
        });
    }
}

// Process Manual QR
function processManualQR() {
    const data = document.getElementById('manual_qr').value.trim();
    if (data) {
        processScannedQR(data);
    }
}

// Process Scanned QR
function processScannedQR(data) {
    scannedData = data;
    document.getElementById('scan_data').textContent = data;
    document.getElementById('scan_results').style.display = 'block';
    
    // Auto-stop scanner after successful scan
    stopScanner();
}

// Copy Scanned Data
function copyScannedData() {
    if (!scannedData) {
        alert('No scanned data to copy');
        return;
    }

    navigator.clipboard.writeText(scannedData).then(() => {
        alert('Scanned data copied to clipboard!');
    });
}

// Load My Registrations
function loadMyRegistrations() {
    fetch('/api/my-registrations-qr')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('my_registrations');
            
            if (data.registrations && data.registrations.length > 0) {
                let html = '<div class="row">';
                data.registrations.forEach(registration => {
                    html += `
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h6>${registration.event_title}</h6>
                                    <canvas id="reg_qr_${registration.id}" width="150" height="150"></canvas>
                                    <div class="mt-2">
                                        <small class="text-muted">Registration ID: ${registration.id}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                container.innerHTML = html;
                
                // Generate QR codes for each registration
                data.registrations.forEach(registration => {
                    if (registration.qr_data) {
                        QRCode.toCanvas(document.getElementById(`reg_qr_${registration.id}`), registration.qr_data, {
                            width: 150,
                            margin: 1
                        });
                    }
                });
            } else {
                container.innerHTML = '<p class="text-center text-muted">No registrations found</p>';
            }
        })
        .catch(error => {
            console.error('Error loading registrations:', error);
            document.getElementById('my_registrations').innerHTML = '<p class="text-center text-danger">Error loading registrations</p>';
        });
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadMyRegistrations();
});
</script>
@endsection
