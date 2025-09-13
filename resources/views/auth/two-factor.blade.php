@extends('layouts.public')

@section('title', 'Two-Factor Authentication')

@push('styles')
<style>
    .security-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }
    
    .security-header {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        padding: 30px;
        text-align: center;
    }
    
    .security-status {
        display: inline-flex;
        align-items: center;
        background: rgba(255,255,255,0.2);
        padding: 8px 15px;
        border-radius: 20px;
        margin-top: 10px;
    }
    
    .qr-code-container {
        text-align: center;
        padding: 30px;
        background: #f8f9fa;
        border-radius: 10px;
        margin: 20px 0;
    }
    
    .qr-code {
        max-width: 200px;
        height: auto;
        border: 3px solid white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .setup-steps {
        counter-reset: step-counter;
    }
    
    .setup-step {
        counter-increment: step-counter;
        position: relative;
        padding: 20px;
        margin-bottom: 20px;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        transition: border-color 0.3s ease;
    }
    
    .setup-step:hover {
        border-color: #007bff;
    }
    
    .setup-step::before {
        content: counter(step-counter);
        position: absolute;
        top: -15px;
        left: 20px;
        background: #007bff;
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
    }
    
    .recovery-codes {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
    }
    
    .recovery-code {
        font-family: 'Courier New', monospace;
        background: white;
        padding: 8px 12px;
        border-radius: 5px;
        margin: 5px;
        display: inline-block;
        border: 1px solid #ddd;
    }
    
    .form-2fa {
        max-width: 400px;
        margin: 0 auto;
    }
    
    .btn-security {
        border-radius: 25px;
        padding: 12px 30px;
        font-weight: 600;
        transition: transform 0.3s ease;
    }
    
    .btn-security:hover {
        transform: translateY(-2px);
    }
    
    .alert-security {
        border-left: 4px solid #dc3545;
        background: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
    }
</style>
@endpush

@section('content')
<div class="container mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Two-Factor Authentication</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Security Status Card -->
            <div class="security-card">
                <div class="security-header">
                    <h2><i class="fas fa-shield-alt"></i> Two-Factor Authentication</h2>
                    <p class="mb-2">Add an extra layer of security to your account</p>
                    <div class="security-status">
                        @if($user->two_factor_enabled)
                            <i class="fas fa-check-circle me-2"></i>
                            <span>2FA is ENABLED</span>
                        @else
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <span>2FA is DISABLED</span>
                        @endif
                    </div>
                </div>

                <div class="p-4">
                    @if(!$user->two_factor_enabled)
                        <!-- Setup 2FA -->
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> Why enable Two-Factor Authentication?</h6>
                            <ul class="mb-0">
                                <li>Protects your account even if your password is compromised</li>
                                <li>Required for admin users to access sensitive features</li>
                                <li>Uses industry-standard TOTP (Time-based One-Time Password)</li>
                                <li>Works with popular apps like Google Authenticator, Authy, etc.</li>
                            </ul>
                        </div>

                        <div class="setup-steps">
                            <div class="setup-step">
                                <h6>Download an Authenticator App</h6>
                                <p class="mb-2">Install one of these apps on your mobile device:</p>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge bg-primary">Google Authenticator</span>
                                    <span class="badge bg-success">Microsoft Authenticator</span>
                                    <span class="badge bg-info">Authy</span>
                                    <span class="badge bg-warning">1Password</span>
                                </div>
                            </div>

                            <div class="setup-step">
                                <h6>Scan the QR Code</h6>
                                <p>Open your authenticator app and scan this QR code:</p>
                                <div class="qr-code-container">
                                    <img src="{{ $qrCodeUrl }}" alt="2FA QR Code" class="qr-code">
                                    <div class="mt-3">
                                        <small class="text-muted">
                                            Can't scan? Enter this code manually:<br>
                                            <code>{{ $user->two_factor_secret }}</code>
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="setup-step">
                                <h6>Verify and Enable</h6>
                                <p>Enter the 6-digit code from your authenticator app to enable 2FA:</p>
                                
                                <form action="{{ route('two-factor.enable') }}" method="POST" class="form-2fa">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="code" class="form-label">Authentication Code</label>
                                        <input type="text" class="form-control text-center" id="code" name="code" 
                                               placeholder="123456" maxlength="6" required>
                                        @error('code')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="form-group mb-3">
                                        <label for="password" class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" id="password" name="password" 
                                               placeholder="Enter your password" required>
                                        @error('password')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <button type="submit" class="btn btn-success btn-security w-100">
                                        <i class="fas fa-shield-alt me-2"></i>
                                        Enable Two-Factor Authentication
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <!-- 2FA Enabled -->
                        <div class="alert alert-success">
                            <h6><i class="fas fa-check-circle"></i> Two-Factor Authentication is Active</h6>
                            <p class="mb-0">Your account is protected with 2FA. You'll need to enter a code from your authenticator app when logging in.</p>
                        </div>

                        <!-- Recovery Codes -->
                        @if($backupCodes && count($backupCodes) > 0)
                        <div class="recovery-codes">
                            <h6><i class="fas fa-key"></i> Recovery Codes</h6>
                            <p class="mb-3">Save these recovery codes in a safe place. You can use them to access your account if you lose your authenticator device.</p>
                            
                            <div class="mb-3">
                                @foreach($backupCodes as $code)
                                    <span class="recovery-code">{{ $code }}</span>
                                @endforeach
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-warning btn-sm" onclick="printRecoveryCodes()">
                                    <i class="fas fa-print"></i> Print Codes
                                </button>
                                <button class="btn btn-outline-info btn-sm" onclick="copyRecoveryCodes()">
                                    <i class="fas fa-copy"></i> Copy Codes
                                </button>
                            </div>
                        </div>
                        @endif

                        <!-- Management Actions -->
                        <div class="row">
                            <div class="col-md-6">
                                <form action="{{ route('two-factor.recovery-codes') }}" method="POST">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="regen_password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="regen_password" name="password" 
                                               placeholder="Enter your password" required>
                                    </div>
                                    <button type="submit" class="btn btn-warning btn-security w-100">
                                        <i class="fas fa-sync-alt me-2"></i>
                                        Regenerate Recovery Codes
                                    </button>
                                </form>
                            </div>
                            
                            <div class="col-md-6">
                                <form action="{{ route('two-factor.disable') }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to disable 2FA? This will make your account less secure.')">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="disable_password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="disable_password" name="password" 
                                               placeholder="Enter your password" required>
                                    </div>
                                    <button type="submit" class="btn btn-danger btn-security w-100">
                                        <i class="fas fa-shield-alt me-2"></i>
                                        Disable 2FA
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="alert alert-security mt-4">
                            <h6><i class="fas fa-exclamation-triangle"></i> Important Security Notes</h6>
                            <ul class="mb-0">
                                <li>Keep your recovery codes in a safe, offline location</li>
                                <li>Don't share your authenticator app or recovery codes with anyone</li>
                                <li>If you lose access to your authenticator, use a recovery code immediately</li>
                                <li>Contact support if you lose both your authenticator and recovery codes</li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function printRecoveryCodes() {
    const codes = @json($backupCodes ?? []);
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>EventSphere - 2FA Recovery Codes</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 20px; }
                    .header { text-align: center; margin-bottom: 30px; }
                    .codes { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
                    .code { font-family: monospace; padding: 10px; border: 1px solid #ddd; }
                    .warning { background: #fff3cd; padding: 15px; margin-top: 20px; border-radius: 5px; }
                </style>
            </head>
            <body>
                <div class="header">
                    <h2>EventSphere - Two-Factor Authentication</h2>
                    <h3>Recovery Codes</h3>
                    <p>Account: {{ auth()->user()->email }}</p>
                    <p>Generated: ${new Date().toLocaleString()}</p>
                </div>
                <div class="codes">
                    ${codes.map(code => `<div class="code">${code}</div>`).join('')}
                </div>
                <div class="warning">
                    <strong>Important:</strong> Store these codes in a safe place. Each code can only be used once.
                </div>
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

function copyRecoveryCodes() {
    const codes = @json($backupCodes ?? []);
    const text = 'EventSphere 2FA Recovery Codes\n' + 
                 'Account: {{ auth()->user()->email }}\n' +
                 'Generated: ' + new Date().toLocaleString() + '\n\n' +
                 codes.join('\n') + '\n\n' +
                 'Important: Store these codes in a safe place. Each code can only be used once.';
    
    navigator.clipboard.writeText(text).then(() => {
        alert('Recovery codes copied to clipboard!');
    }).catch(() => {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        alert('Recovery codes copied to clipboard!');
    });
}

// Auto-format 6-digit code input
document.getElementById('code')?.addEventListener('input', function(e) {
    e.target.value = e.target.value.replace(/[^0-9]/g, '').substring(0, 6);
});
</script>
@endpush
@endsection
