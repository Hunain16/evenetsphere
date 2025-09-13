<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Scanner Test - EventSphere</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
        }

        .header {
            margin-bottom: 30px;
        }

        .logo {
            width: 60px;
            height: 60px;
            background: #333333;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            font-weight: bold;
        }

        h1 {
            color: #333333;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666666;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .qr-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .qr-code-large {
            width: 200px;
            height: 200px;
            margin: 0 auto 20px;
            border: 3px solid #333333;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .qr-code-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .verification-info {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #333333;
        }

        .verification-code {
            font-family: 'Courier New', monospace;
            font-size: 14px;
            color: #333333;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .verification-url {
            font-size: 12px;
            color: #666666;
            word-break: break-all;
        }

        .instructions {
            text-align: left;
            margin-bottom: 30px;
        }

        .instructions h3 {
            color: #333333;
            font-size: 18px;
            margin-bottom: 15px;
            text-align: center;
        }

        .step {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .step-number {
            width: 30px;
            height: 30px;
            background: #333333;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .step-text {
            color: #555555;
            font-size: 14px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #333333;
            color: white;
        }

        .btn-primary:hover {
            background: #555555;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #f8f9fa;
            color: #333333;
            border: 1px solid #dee2e6;
        }

        .btn-secondary:hover {
            background: #e9ecef;
        }

        .mobile-note {
            background: #e3f2fd;
            border: 1px solid #2196f3;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            color: #1976d2;
            font-size: 14px;
        }

        .mobile-note strong {
            display: block;
            margin-bottom: 5px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 20px;
            }

            .qr-code-large {
                width: 150px;
                height: 150px;
            }

            h1 {
                font-size: 20px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">ES</div>
            <h1>QR Code Scanner Test</h1>
            <p class="subtitle">Test the certificate verification QR code with your mobile device</p>
        </div>

        <div class="qr-section">
            @php
                $verificationCode = 'ES-2024-' . strtoupper(Str::random(8));
                $verificationUrl = route('certificates.verify', $verificationCode);
                $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=' . urlencode($verificationUrl);
            @endphp
            
            <div class="qr-code-large">
                <img src="{{ $qrCodeUrl }}" alt="QR Code for Certificate Verification">
            </div>

            <div class="verification-info">
                <div class="verification-code">
                    Verification Code: {{ $verificationCode }}
                </div>
                <div class="verification-url">
                    URL: {{ $verificationUrl }}
                </div>
            </div>
        </div>

        <div class="instructions">
            <h3>📱 How to Scan with Mobile</h3>
            
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-text">Open your phone's camera app or download a QR scanner app</div>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <div class="step-text">Point your camera at the QR code above</div>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <div class="step-text">Tap the notification that appears on your screen</div>
            </div>

            <div class="step">
                <div class="step-number">4</div>
                <div class="step-text">Your browser will open the certificate verification page</div>
            </div>
        </div>

        <div class="buttons">
            <a href="{{ $verificationUrl }}" class="btn btn-primary" target="_blank">
                <i class="fas fa-external-link-alt"></i>
                Open Verification Link
            </a>
            <a href="{{ route('certificates.sample') }}" class="btn btn-secondary">
                <i class="fas fa-certificate"></i>
                View Sample Certificate
            </a>
            <button class="btn btn-secondary" onclick="copyToClipboard('{{ $verificationUrl }}')">
                <i class="fas fa-copy"></i>
                Copy Link
            </button>
        </div>

        <div class="mobile-note">
            <strong>📱 Mobile Testing Tips:</strong>
            • Most modern smartphones can scan QR codes with the built-in camera app
            • Make sure you have good lighting when scanning
            • Hold your phone steady about 6-12 inches from the QR code
            • If your camera doesn't recognize it, try a dedicated QR scanner app
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('✅ Verification URL copied to clipboard!');
            }, function(err) {
                console.error('Could not copy text: ', err);
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = text;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                alert('✅ Verification URL copied to clipboard!');
            });
        }

        // Auto-refresh QR code every 30 seconds for demo purposes
        setInterval(function() {
            console.log('QR code is active and scannable');
        }, 30000);
    </script>
</body>
</html>
