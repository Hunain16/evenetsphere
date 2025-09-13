<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate of Participation</title>
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }
        
        body {
            font-family: 'Times New Roman', serif;
            margin: 0;
            padding: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            height: 100vh;
            box-sizing: border-box;
        }
        
        .certificate {
            background: white;
            border: 20px solid #2c3e50;
            border-radius: 20px;
            padding: 60px;
            text-align: center;
            height: calc(100% - 40px);
            box-sizing: border-box;
            position: relative;
            box-shadow: 0 0 30px rgba(0,0,0,0.3);
        }
        
        .certificate::before {
            content: '';
            position: absolute;
            top: 40px;
            left: 40px;
            right: 40px;
            bottom: 40px;
            border: 3px solid #3498db;
            border-radius: 10px;
        }
        
        .header {
            margin-bottom: 40px;
        }
        
        .logo {
            font-size: 48px;
            color: #3498db;
            margin-bottom: 20px;
        }
        
        .title {
            font-size: 48px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
        
        .subtitle {
            font-size: 24px;
            color: #7f8c8d;
            margin-bottom: 40px;
        }
        
        .content {
            margin: 60px 0;
        }
        
        .presented-to {
            font-size: 20px;
            color: #7f8c8d;
            margin-bottom: 20px;
        }
        
        .recipient-name {
            font-size: 42px;
            font-weight: bold;
            color: #2c3e50;
            margin: 20px 0;
            border-bottom: 3px solid #3498db;
            display: inline-block;
            padding-bottom: 10px;
        }
        
        .achievement {
            font-size: 18px;
            color: #555;
            margin: 30px 0;
            line-height: 1.6;
        }
        
        .event-name {
            font-size: 28px;
            font-weight: bold;
            color: #e74c3c;
            margin: 20px 0;
        }
        
        .event-details {
            font-size: 16px;
            color: #7f8c8d;
            margin: 20px 0;
        }
        
        .footer {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
            align-items: end;
        }
        
        .signature-section {
            text-align: center;
            flex: 1;
        }
        
        .signature-line {
            border-top: 2px solid #2c3e50;
            width: 200px;
            margin: 0 auto 10px;
        }
        
        .signature-label {
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .certificate-info {
            position: absolute;
            bottom: 20px;
            right: 20px;
            font-size: 10px;
            color: #bdc3c7;
        }
        
        .verification-code {
            position: absolute;
            bottom: 20px;
            left: 20px;
            font-size: 10px;
            color: #bdc3c7;
        }
        
        .decorative-element {
            position: absolute;
            font-size: 100px;
            color: rgba(52, 152, 219, 0.1);
            z-index: 0;
        }
        
        .decorative-element.top-left {
            top: 20px;
            left: 20px;
            transform: rotate(-15deg);
        }
        
        .decorative-element.top-right {
            top: 20px;
            right: 20px;
            transform: rotate(15deg);
        }
        
        .decorative-element.bottom-left {
            bottom: 20px;
            left: 20px;
            transform: rotate(15deg);
        }
        
        .decorative-element.bottom-right {
            bottom: 20px;
            right: 20px;
            transform: rotate(-15deg);
        }
        
        .main-content {
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <!-- Decorative Elements -->
        <div class="decorative-element top-left">★</div>
        <div class="decorative-element top-right">★</div>
        <div class="decorative-element bottom-left">★</div>
        <div class="decorative-element bottom-right">★</div>
        
        <div class="main-content">
            <div class="header">
                <div class="logo">🎓</div>
                <div class="title">Certificate</div>
                <div class="subtitle">of Participation</div>
            </div>
            
            <div class="content">
                <div class="presented-to">This certificate is proudly presented to</div>
                
                <div class="recipient-name">{{ $user->name }}</div>
                
                <div class="achievement">
                    for successfully participating in
                </div>
                
                <div class="event-name">{{ $event->title }}</div>
                
                <div class="event-details">
                    Held on {{ $event->formatted_date }} at {{ $event->venue }}<br>
                    Organized by {{ $event->organizer->name }}
                </div>
                
                <div class="achievement">
                    This certificate acknowledges your commitment to learning and professional development.
                </div>
            </div>
            
            <div class="footer">
                <div class="signature-section">
                    <div class="signature-line"></div>
                    <div class="signature-label">Event Organizer</div>
                </div>
                
                <div class="signature-section">
                    <div class="signature-line"></div>
                    <div class="signature-label">Date: {{ $issued_date }}</div>
                </div>
            </div>
        </div>
        
        <div class="verification-code">
            Verification Code: {{ $certificate->verification_code }}
        </div>
        
        <div class="certificate-info">
            Certificate No: {{ $certificate->certificate_number }}<br>
            Verify at: {{ $verification_url }}
        </div>
    </div>
</body>
</html>
