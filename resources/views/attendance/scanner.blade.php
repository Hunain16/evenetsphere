<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Scanner - {{ $event->title }} - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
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
                        <h2><i class="fas fa-qrcode"></i> QR Code Scanner</h2>
                        <p class="text-muted mb-0">{{ $event->title }} - {{ $event->formatted_date }}</p>
                    </div>
                    <div>
                        <a href="{{ route('events.attendance', $event) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Attendance
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <!-- Scanner Card -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-camera"></i> Camera Scanner</h5>
                    </div>
                    <div class="card-body">
                        <div id="qr-reader" style="width: 100%; max-width: 600px; margin: 0 auto;"></div>
                        
                        <div class="text-center mt-3">
                            <button id="start-scanner" class="btn btn-success me-2">
                                <i class="fas fa-play"></i> Start Scanner
                            </button>
                            <button id="stop-scanner" class="btn btn-danger" style="display: none;">
                                <i class="fas fa-stop"></i> Stop Scanner
                            </button>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle"></i>
                            <strong>Instructions:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Click "Start Scanner" to activate the camera</li>
                                <li>Point the camera at the participant's QR code</li>
                                <li>The system will automatically process the attendance</li>
                                <li>Make sure the QR code is clearly visible and well-lit</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Manual Entry Card -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-keyboard"></i> Manual QR Code Entry</h5>
                    </div>
                    <div class="card-body">
                        <form id="manual-qr-form">
                            <div class="mb-3">
                                <label for="manual-qr-input" class="form-label">QR Code Data</label>
                                <textarea class="form-control" id="manual-qr-input" rows="3" 
                                          placeholder="Paste QR code data here..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Process QR Code
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Scan Results -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-list"></i> Scan Results</h5>
                    </div>
                    <div class="card-body">
                        <div id="scan-results">
                            <p class="text-muted text-center">
                                <i class="fas fa-qrcode fa-2x mb-2"></i><br>
                                No scans yet. Start scanning QR codes to see results here.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar"></i> Quick Stats</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <h4 id="scanned-count" class="text-success">0</h4>
                                <small class="text-muted">Scanned Today</small>
                            </div>
                            <div class="col-6">
                                <h4 id="total-registered" class="text-primary">{{ $event->registered_count }}</h4>
                                <small class="text-muted">Total Registered</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Scans -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-clock"></i> Recent Scans</h5>
                    </div>
                    <div class="card-body">
                        <div id="recent-scans">
                            <p class="text-muted text-center">No recent scans</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let html5QrcodeScanner = null;
        let scannedCount = 0;
        let recentScans = [];

        // Initialize scanner
        function initializeScanner() {
            html5QrcodeScanner = new Html5Qrcode("qr-reader");
        }

        // Start scanner
        document.getElementById('start-scanner').addEventListener('click', function() {
            if (!html5QrcodeScanner) {
                initializeScanner();
            }

            const config = { 
                fps: 10, 
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0
            };

            html5QrcodeScanner.start(
                { facingMode: "environment" },
                config,
                onScanSuccess,
                onScanFailure
            ).then(() => {
                document.getElementById('start-scanner').style.display = 'none';
                document.getElementById('stop-scanner').style.display = 'inline-block';
            }).catch(err => {
                console.error('Error starting scanner:', err);
                alert('Error starting camera. Please check permissions and try again.');
            });
        });

        // Stop scanner
        document.getElementById('stop-scanner').addEventListener('click', function() {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.stop().then(() => {
                    document.getElementById('start-scanner').style.display = 'inline-block';
                    document.getElementById('stop-scanner').style.display = 'none';
                }).catch(err => {
                    console.error('Error stopping scanner:', err);
                });
            }
        });

        // Handle successful scan
        function onScanSuccess(decodedText, decodedResult) {
            processQRCode(decodedText);
        }

        // Handle scan failure (optional)
        function onScanFailure(error) {
            // Handle scan failure, usually better to ignore
        }

        // Process QR code
        function processQRCode(qrData) {
            fetch('{{ route("events.attendance.scan", $event) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    qr_data: qrData
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showScanResult(data, 'success');
                    updateStats();
                } else {
                    showScanResult(data, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showScanResult({
                    message: 'Network error. Please try again.',
                    user: 'Unknown'
                }, 'error');
            });
        }

        // Show scan result
        function showScanResult(data, type) {
            const resultHtml = `
                <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                    <strong>${data.user || 'Unknown'}:</strong> ${data.message}
                    ${data.time ? `<br><small>Time: ${data.time}</small>` : ''}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;

            const resultsContainer = document.getElementById('scan-results');
            if (resultsContainer.querySelector('.text-muted')) {
                resultsContainer.innerHTML = '';
            }
            resultsContainer.insertAdjacentHTML('afterbegin', resultHtml);

            // Add to recent scans
            if (type === 'success') {
                recentScans.unshift({
                    user: data.user,
                    time: data.time || new Date().toLocaleTimeString(),
                    status: data.status
                });
                
                if (recentScans.length > 5) {
                    recentScans = recentScans.slice(0, 5);
                }
                
                updateRecentScans();
                scannedCount++;
                document.getElementById('scanned-count').textContent = scannedCount;
            }
        }

        // Update recent scans display
        function updateRecentScans() {
            const recentScansContainer = document.getElementById('recent-scans');
            
            if (recentScans.length === 0) {
                recentScansContainer.innerHTML = '<p class="text-muted text-center">No recent scans</p>';
                return;
            }

            const scansHtml = recentScans.map(scan => `
                <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                    <div>
                        <strong>${scan.user}</strong><br>
                        <small class="text-muted">${scan.time}</small>
                    </div>
                    <span class="badge bg-success">${scan.status}</span>
                </div>
            `).join('');

            recentScansContainer.innerHTML = scansHtml;
        }

        // Update stats
        function updateStats() {
            // You can fetch updated stats from the server if needed
        }

        // Manual QR form
        document.getElementById('manual-qr-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const qrData = document.getElementById('manual-qr-input').value.trim();
            
            if (qrData) {
                processQRCode(qrData);
                document.getElementById('manual-qr-input').value = '';
            } else {
                alert('Please enter QR code data');
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeScanner();
        });
    </script>
</body>
</html>
