<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - {{ $certificate->certificate_number }}</title>
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }
        
        body {
            font-family: 'Times New Roman', serif;
            margin: 0;
            padding: 40px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #333;
            position: relative;
            height: 100vh;
            box-sizing: border-box;
        }
        
        .certificate-container {
            width: 100%;
            height: 100%;
            border: 8px solid #007bff;
            border-radius: 20px;
            padding: 40px;
            background: white;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-sizing: border-box;
        }
        
        .certificate-container::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            border: 3px solid #28a745;
            border-radius: 15px;
            pointer-events: none;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo {
            max-width: 120px;
            max-height: 120px;
            margin-bottom: 20px;
        }
        
        .certificate-title {
            font-size: 3rem;
            font-weight: bold;
            color: #007bff;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .certificate-subtitle {
            font-size: 1.2rem;
            color: #666;
            font-style: italic;
        }
        
        .content {
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 20px 0;
        }
        
        .certificate-text {
            font-size: 1.4rem;
            line-height: 1.8;
            margin-bottom: 30px;
            color: #333;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .participant-name {
            font-size: 2.5rem;
            font-weight: bold;
            color: #28a745;
            margin: 20px 0;
            text-decoration: underline;
            text-decoration-color: #007bff;
            text-underline-offset: 10px;
        }
        
        .event-details {
            font-size: 1.3rem;
            color: #007bff;
            font-weight: 600;
            margin: 20px 0;
        }
        
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin-top: 40px;
        }
        
        .signature-section {
            text-align: center;
            flex: 1;
        }
        
        .signature-line {
            border-top: 2px solid #333;
            width: 200px;
            margin: 30px auto 10px;
        }
        
        .signature-name {
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .signature-title {
            font-size: 0.9rem;
            color: #666;
            font-style: italic;
        }
        
        .certificate-info {
            text-align: center;
            flex: 1;
        }
        
        .certificate-number {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 5px;
        }
        
        .issue-date {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 10px;
        }
        
        .verification-code {
            font-size: 0.8rem;
            color: #999;
            font-family: 'Courier New', monospace;
        }
        
        .decorative-border {
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 2px solid #ffd700;
            border-radius: 15px;
            pointer-events: none;
        }
        
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 6rem;
            color: rgba(0, 123, 255, 0.05);
            font-weight: bold;
            z-index: 0;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="decorative-border"></div>
        <div class="watermark">CERTIFIED</div>
        
        <div class="header">
            @if(isset($custom['logo_path']) && $custom['logo_path'])
                <img src="{{ public_path('storage/' . $custom['logo_path']) }}" alt="Logo" class="logo">
            @endif
            
            <div class="certificate-title">{{ $custom['title'] ?? 'Certificate of Participation' }}</div>
            <div class="certificate-subtitle">This is to certify that</div>
        </div>
        
        <div class="content">
            <div class="participant-name">{{ $user->name }}</div>
            
            <div class="certificate-text">
                @php
                    $text = $custom['text'] ?? 'has successfully participated in the event';
                    $text = str_replace('[PARTICIPANT_NAME]', $user->name, $text);
                    $text = str_replace('[EVENT_NAME]', $event->title, $text);
                    $text = str_replace('[EVENT_DATE]', $event->event_date->format('F d, Y'), $text);
                @endphp
                {!! nl2br(e($text)) !!}
            </div>
            
            <div class="event-details">
                <strong>{{ $event->title }}</strong><br>
                {{ $event->event_date->format('F d, Y') }} | {{ $event->venue }}
            </div>
        </div>
        
        <div class="footer">
            <div class="certificate-info">
                <div class="certificate-number">Certificate No: {{ $certificate->certificate_number }}</div>
                <div class="issue-date">Issued on: {{ $issued_date }}</div>
                <div class="verification-code">Verification: {{ $certificate->verification_code }}</div>
            </div>
            
            <div class="signature-section">
                <div class="signature-line"></div>
                <div class="signature-name">{{ $custom['signature_name'] ?? auth()->user()->name }}</div>
                <div class="signature-title">{{ $custom['signature_title'] ?? 'Event Organizer' }}</div>
            </div>
        </div>
    </div>
</body>
</html>
