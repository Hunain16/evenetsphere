<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sample Certificate - EventSphere</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Open+Sans:wght@300;400;600&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .certificate-container {
            background: white;
            width: 800px;
            height: 600px;
            position: relative;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .certificate-border {
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            border: 3px solid #333333;
            border-radius: 8px;
        }

        .certificate-inner-border {
            position: absolute;
            top: 35px;
            left: 35px;
            right: 35px;
            bottom: 35px;
            border: 1px solid #666666;
            border-radius: 5px;
        }

        .certificate-header {
            text-align: center;
            padding: 40px 60px 20px;
            position: relative;
        }

        .logo-container {
            margin-bottom: 20px;
        }

        .logo {
            width: 80px;
            height: 80px;
            background: #333333;
            border-radius: 50%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .organization-name {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            color: #333333;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .certificate-title {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 700;
            color: #333333;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .certificate-body {
            text-align: center;
            padding: 0 60px;
            line-height: 1.8;
        }

        .certificate-text {
            font-size: 18px;
            color: #444444;
            margin-bottom: 30px;
        }

        .participant-name {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: #333333;
            margin: 20px 0;
            text-decoration: underline;
            text-decoration-color: #333333;
            text-underline-offset: 8px;
        }

        .event-details {
            font-size: 16px;
            color: #555555;
            margin: 20px 0;
        }

        .event-name {
            font-weight: 600;
            color: #333333;
            font-size: 20px;
        }

        .certificate-footer {
            position: absolute;
            bottom: 60px;
            left: 60px;
            right: 60px;
            display: flex;
            justify-content: space-between;
            align-items: end;
        }

        .signature-section {
            text-align: center;
            flex: 1;
        }

        .signature-line {
            width: 150px;
            height: 2px;
            background: #333333;
            margin: 0 auto 10px;
        }

        .signature-title {
            font-size: 12px;
            color: #666666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .signature-name {
            font-size: 14px;
            color: #333333;
            font-weight: 600;
            margin-top: 5px;
        }

        .certificate-date {
            text-align: center;
            flex: 1;
        }

        .date-label {
            font-size: 12px;
            color: #666666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .date-value {
            font-size: 14px;
            color: #333333;
            font-weight: 600;
            margin-top: 5px;
        }

        .verification-section {
            position: absolute;
            bottom: 20px;
            right: 60px;
            text-align: right;
        }

        .verification-code {
            font-size: 10px;
            color: #888888;
            font-family: 'Courier New', monospace;
        }

        .qr-code {
            width: 60px;
            height: 60px;
            margin-left: auto;
            margin-top: 5px;
            border: 1px solid #333333;
            border-radius: 4px;
            overflow: hidden;
        }

        .qr-code img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .decorative-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
        }

        .corner-decoration {
            position: absolute;
            width: 60px;
            height: 60px;
            border: 2px solid #333333;
        }

        .corner-decoration.top-left {
            top: 50px;
            left: 50px;
            border-right: none;
            border-bottom: none;
        }

        .corner-decoration.top-right {
            top: 50px;
            right: 50px;
            border-left: none;
            border-bottom: none;
        }

        .corner-decoration.bottom-left {
            bottom: 50px;
            left: 50px;
            border-right: none;
            border-top: none;
        }

        .corner-decoration.bottom-right {
            bottom: 50px;
            right: 50px;
            border-left: none;
            border-top: none;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            color: rgba(51, 51, 51, 0.03);
            font-weight: bold;
            z-index: 0;
        }

        .certificate-content {
            position: relative;
            z-index: 1;
        }

        .controls {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 1000;
        }

        .btn {
            padding: 10px 20px;
            background: #333333;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            background: #555555;
        }

        .btn-secondary {
            background: #666666;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .controls {
                display: none;
            }
            
            .certificate-container {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="controls">
        <button class="btn" onclick="window.print()">
            <i class="fas fa-print"></i> Print Certificate
        </button>
        <button class="btn btn-secondary" onclick="downloadPDF()">
            <i class="fas fa-download"></i> Download PDF
        </button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="certificate-container">
        <!-- Decorative Elements -->
        <div class="decorative-elements">
            <div class="corner-decoration top-left"></div>
            <div class="corner-decoration top-right"></div>
            <div class="corner-decoration bottom-left"></div>
            <div class="corner-decoration bottom-right"></div>
            <div class="watermark">EVENTSPHERE</div>
        </div>

        <!-- Certificate Borders -->
        <div class="certificate-border"></div>
        <div class="certificate-inner-border"></div>

        <!-- Certificate Content -->
        <div class="certificate-content">
            <!-- Header -->
            <div class="certificate-header">
                <div class="logo-container">
                    <div class="logo">
                        ES
                    </div>
                </div>
                <div class="organization-name">EventSphere</div>
                <div class="certificate-title">Certificate of Participation</div>
            </div>

            <!-- Body -->
            <div class="certificate-body">
                <div class="certificate-text">
                    This is to certify that
                </div>
                
                <div class="participant-name">
                    John Doe
                </div>
                
                <div class="certificate-text">
                    has successfully participated in
                </div>
                
                <div class="event-name">
                    Annual Tech Workshop 2024
                </div>
                
                <div class="event-details">
                    held on December 15, 2024<br>
                    at University Auditorium
                </div>
            </div>

            <!-- Footer -->
            <div class="certificate-footer">
                <div class="signature-section">
                    <div class="signature-line"></div>
                    <div class="signature-title">Organizer</div>
                    <div class="signature-name">Dr. Jane Smith</div>
                </div>
                
                <div class="certificate-date">
                    <div class="date-label">Date Issued</div>
                    <div class="date-value">{{ date('M d, Y') }}</div>
                </div>
                
                <div class="signature-section">
                    <div class="signature-line"></div>
                    <div class="signature-title">Director</div>
                    <div class="signature-name">Prof. Mike Johnson</div>
                </div>
            </div>

            <!-- Verification -->
            <div class="verification-section">
                @php
                    $verificationCode = 'ES-2024-' . strtoupper(Str::random(8));
                    $verificationUrl = route('certificates.verify', $verificationCode);
                    $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($verificationUrl);
                @endphp
                <div class="verification-code">
                    Verification Code: {{ $verificationCode }}
                </div>
                <div class="qr-code">
                    <img src="{{ $qrCodeUrl }}" alt="QR Code for Certificate Verification" title="Scan to verify certificate">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        function downloadPDF() {
            // In a real implementation, this would generate and download a PDF
            alert('PDF download functionality would be implemented here using libraries like jsPDF or server-side PDF generation.');
        }

        // Show QR code information when clicked
        document.addEventListener('DOMContentLoaded', function() {
            const qrCode = document.querySelector('.qr-code');
            const verificationCode = document.querySelector('.verification-code').textContent;

            qrCode.addEventListener('click', function() {
                alert('📱 QR Code Instructions:\n\n' +
                      '1. Open your mobile camera or QR scanner app\n' +
                      '2. Point camera at the QR code\n' +
                      '3. Tap the notification to open verification link\n' +
                      '4. View certificate verification details\n\n' +
                      'This QR code contains the verification URL for this certificate.');
            });

            // Add hover effect for QR code
            qrCode.style.cursor = 'pointer';
            qrCode.title = 'Click for QR code scanning instructions';
        });
    </script>
</body>
</html>
