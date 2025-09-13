@extends('layouts.app')

@section('title', 'System Check')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-white"><i class="fas fa-cogs text-gold"></i> System Requirements Check</h1>
            <p class="mb-0 text-muted">Verify that your system meets all requirements for EventSphere</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="location.reload()" class="btn btn-gold">
                <i class="fas fa-sync-alt"></i> Refresh Check
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        @php
            $totalChecks = count($checks);
            $passedChecks = collect($checks)->where('status', 'pass')->count();
            $failedChecks = collect($checks)->where('status', 'fail')->count();
            $warningChecks = collect($checks)->where('status', 'warning')->count();
        @endphp
        
        <div class="col-md-3">
            <div class="card bg-dark border-success shadow">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                    <h4 class="text-white">{{ $passedChecks }}</h4>
                    <p class="text-muted mb-0">Passed</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-dark border-danger shadow">
                <div class="card-body text-center">
                    <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                    <h4 class="text-white">{{ $failedChecks }}</h4>
                    <p class="text-muted mb-0">Failed</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-dark border-warning shadow">
                <div class="card-body text-center">
                    <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                    <h4 class="text-white">{{ $warningChecks }}</h4>
                    <p class="text-muted mb-0">Warnings</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-dark border-info shadow">
                <div class="card-body text-center">
                    <i class="fas fa-list fa-2x text-info mb-2"></i>
                    <h4 class="text-white">{{ $totalChecks }}</h4>
                    <p class="text-muted mb-0">Total Checks</p>
                </div>
            </div>
        </div>
    </div>

    <!-- System Requirements Table -->
    <div class="card bg-dark border-gold shadow">
        <div class="card-header bg-dark border-gold">
            <h6 class="m-0 font-weight-bold text-gold">
                <i class="fas fa-clipboard-check"></i> System Requirements
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>Requirement</th>
                            <th>Required</th>
                            <th>Current</th>
                            <th>Status</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($checks as $check)
                        <tr>
                            <td class="text-white">{{ $check['name'] }}</td>
                            <td class="text-muted">{{ $check['required'] }}</td>
                            <td class="text-white">{{ $check['current'] }}</td>
                            <td>
                                @if($check['status'] === 'pass')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check"></i> Pass
                                    </span>
                                @elseif($check['status'] === 'fail')
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times"></i> Fail
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-exclamation-triangle"></i> Warning
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $check['description'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- GD Extension Fix Instructions -->
    @if(collect($checks)->where('name', 'PHP Extension: gd')->first()['status'] === 'fail')
    <div class="card bg-dark border-warning shadow mt-4">
        <div class="card-header bg-dark border-warning">
            <h6 class="m-0 font-weight-bold text-warning">
                <i class="fas fa-wrench"></i> How to Enable GD Extension
            </h6>
        </div>
        <div class="card-body">
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>GD Extension Not Found!</strong> This extension is required for image processing and QR code generation.
            </div>
            
            <h6 class="text-white mb-3">Installation Instructions:</h6>
            
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-gold">Windows (XAMPP/WAMP):</h6>
                    <ol class="text-white">
                        <li>Open <code>php.ini</code> file</li>
                        <li>Find the line <code>;extension=gd</code></li>
                        <li>Remove the semicolon: <code>extension=gd</code></li>
                        <li>Restart Apache/Web Server</li>
                    </ol>
                </div>
                
                <div class="col-md-6">
                    <h6 class="text-gold">Linux (Ubuntu/Debian):</h6>
                    <div class="bg-secondary p-3 rounded">
                        <code class="text-white">
                            sudo apt-get update<br>
                            sudo apt-get install php-gd<br>
                            sudo systemctl restart apache2
                        </code>
                    </div>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-6">
                    <h6 class="text-gold">CentOS/RHEL:</h6>
                    <div class="bg-secondary p-3 rounded">
                        <code class="text-white">
                            sudo yum install php-gd<br>
                            sudo systemctl restart httpd
                        </code>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h6 class="text-gold">macOS (Homebrew):</h6>
                    <div class="bg-secondary p-3 rounded">
                        <code class="text-white">
                            brew install php<br>
                            brew services restart php
                        </code>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info mt-3">
                <i class="fas fa-info-circle"></i>
                <strong>Note:</strong> After enabling GD extension, the system will automatically use it for QR code generation and image processing. Until then, fallback methods will be used.
            </div>
        </div>
    </div>
    @endif

    <!-- Additional System Information -->
    <div class="card bg-dark border-gold shadow mt-4">
        <div class="card-header bg-dark border-gold">
            <h6 class="m-0 font-weight-bold text-gold">
                <i class="fas fa-info-circle"></i> System Information
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-dark table-sm">
                        <tr>
                            <td><strong>PHP Version:</strong></td>
                            <td>{{ PHP_VERSION }}</td>
                        </tr>
                        <tr>
                            <td><strong>Laravel Version:</strong></td>
                            <td>{{ app()->version() }}</td>
                        </tr>
                        <tr>
                            <td><strong>Server Software:</strong></td>
                            <td>{{ $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Memory Limit:</strong></td>
                            <td>{{ ini_get('memory_limit') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-dark table-sm">
                        <tr>
                            <td><strong>Max Execution Time:</strong></td>
                            <td>{{ ini_get('max_execution_time') }}s</td>
                        </tr>
                        <tr>
                            <td><strong>Upload Max Filesize:</strong></td>
                            <td>{{ ini_get('upload_max_filesize') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Post Max Size:</strong></td>
                            <td>{{ ini_get('post_max_size') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Timezone:</strong></td>
                            <td>{{ config('app.timezone') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-refresh every 30 seconds if there are failed checks
    const failedChecks = {{ $failedChecks }};
    if (failedChecks > 0) {
        setTimeout(() => {
            location.reload();
        }, 30000);
    }
});
</script>
@endpush
