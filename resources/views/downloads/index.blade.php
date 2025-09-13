@extends('layouts.public')

@section('title', 'Download History')

@push('styles')
<style>
    .download-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .download-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .stats-card {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        margin-bottom: 20px;
    }
    
    .stats-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .stats-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }
    
    .filter-card {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .download-item {
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        background: white;
        transition: all 0.3s ease;
    }
    
    .download-item:hover {
        border-color: #007bff;
        box-shadow: 0 5px 15px rgba(0,123,255,0.1);
    }
    
    .file-icon {
        font-size: 2.5rem;
        margin-right: 15px;
    }
    
    .download-meta {
        font-size: 0.9rem;
        color: #666;
    }
    
    .download-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    
    .file-status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .file-available {
        background: #d4edda;
        color: #155724;
    }
    
    .file-missing {
        background: #f8d7da;
        color: #721c24;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #666;
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        color: #ddd;
    }
</style>
@endpush

@section('content')
<div class="container mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Download History</h1>
            <p class="text-muted">Access your previously downloaded certificates, invoices, and reports</p>
        </div>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="stats-card">
                <div class="stats-number">{{ $stats['total_downloads'] }}</div>
                <div class="stats-label">Total Downloads</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stats-card" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
                <div class="stats-number">{{ $stats['certificates_downloaded'] }}</div>
                <div class="stats-label">Certificates</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stats-card" style="background: linear-gradient(135deg, #17a2b8 0%, #117a8b 100%);">
                <div class="stats-number">{{ $stats['invoices_downloaded'] }}</div>
                <div class="stats-label">Invoices</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stats-card" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);">
                <div class="stats-number">{{ $stats['reports_downloaded'] }}</div>
                <div class="stats-label">Reports</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stats-card" style="background: linear-gradient(135deg, #6f42c1 0%, #59359a 100%);">
                <div class="stats-number">{{ $stats['this_month'] }}</div>
                <div class="stats-label">This Month</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-card">
        <form method="GET" action="{{ route('downloads.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="year" class="form-label">Year</label>
                <select class="form-select" name="year" id="year">
                    <option value="">All Years</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-3">
                <label for="event_id" class="form-label">Event</label>
                <select class="form-select" name="event_id" id="event_id">
                    <option value="">All Events</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-2">
                <label for="type" class="form-label">File Type</label>
                <select class="form-select" name="type" id="type">
                    <option value="">All Types</option>
                    @foreach($fileTypes as $type)
                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-3">
                <label for="search" class="form-label">Search Events</label>
                <input type="text" class="form-control" name="search" id="search" 
                       value="{{ request('search') }}" placeholder="Search by event name...">
            </div>
            
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="{{ route('downloads.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Download History -->
    <div class="download-card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-download"></i> Your Downloads</h5>
        </div>
        <div class="card-body">
            @if($downloads->count() > 0)
                @foreach($downloads as $download)
                    <div class="download-item">
                        <div class="row align-items-center">
                            <div class="col-md-1">
                                <i class="{{ $download->file_type_icon }} file-icon"></i>
                            </div>
                            
                            <div class="col-md-6">
                                <h6 class="mb-1">{{ $download->file_type_label }}</h6>
                                <p class="mb-1"><strong>{{ $download->event->title }}</strong></p>
                                <div class="download-meta">
                                    <i class="fas fa-calendar"></i> Downloaded: {{ $download->downloaded_at->format('M d, Y \a\t g:i A') }}
                                    <br>
                                    <i class="fas fa-hdd"></i> Size: {{ $download->file_size }}
                                    @if($download->certificate)
                                        <br>
                                        <i class="fas fa-certificate"></i> Certificate: {{ $download->certificate->certificate_number }}
                                    @endif
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <span class="file-status {{ $download->file_exists ? 'file-available' : 'file-missing' }}">
                                    @if($download->file_exists)
                                        <i class="fas fa-check"></i> Available
                                    @else
                                        <i class="fas fa-exclamation-triangle"></i> Missing
                                    @endif
                                </span>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="download-actions">
                                    @if($download->file_exists)
                                        <a href="{{ route('downloads.redownload', $download) }}" 
                                           class="btn btn-success btn-sm">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    @else
                                        <span class="text-muted small">File no longer available</span>
                                    @endif
                                    
                                    @if($download->file_type === 'certificate' && $download->certificate)
                                        <a href="{{ route('certificates.verify', $download->certificate->verification_code) }}" 
                                           class="btn btn-outline-info btn-sm" target="_blank">
                                            <i class="fas fa-shield-alt"></i> Verify
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $downloads->appends(request()->query())->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-download"></i>
                    <h4>No Downloads Yet</h4>
                    <p>You haven't downloaded any files yet. When you download certificates, invoices, or reports, they'll appear here.</p>
                    <a href="{{ route('events.index') }}" class="btn btn-primary">
                        <i class="fas fa-calendar"></i> Browse Events
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Help Section -->
    <div class="download-card">
        <div class="card-header bg-info text-white">
            <h6 class="mb-0"><i class="fas fa-question-circle"></i> Need Help?</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <h6><i class="fas fa-certificate text-success"></i> Certificates</h6>
                    <p class="small text-muted">Download your event participation certificates. Available after event completion.</p>
                </div>
                <div class="col-md-4">
                    <h6><i class="fas fa-file-invoice text-primary"></i> Invoices</h6>
                    <p class="small text-muted">Download payment receipts for paid events. Available after successful registration.</p>
                </div>
                <div class="col-md-4">
                    <h6><i class="fas fa-chart-bar text-info"></i> Reports</h6>
                    <p class="small text-muted">Download event reports and analytics. Available for organizers and participants.</p>
                </div>
            </div>
            <hr>
            <p class="small text-muted mb-0">
                <i class="fas fa-info-circle"></i> 
                Files are kept for 1 year. If a file is missing, you may need to regenerate it from the original source.
            </p>
        </div>
    </div>
</div>
@endsection
