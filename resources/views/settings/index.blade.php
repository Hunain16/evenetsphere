@extends('layouts.app')

@section('title', 'System Settings - EventSphere')

@section('content')
<div class="container-fluid" style="background: #F8F0EB !important; color: #000000 !important; min-height: 100vh;">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-futura" style="color: #000000;">
                <i class="fas fa-cogs" style="color: #333333;"></i> System Settings
            </h1>
            <p class="mb-0 font-gilroy" style="color: #666666;">Configure system-wide settings and preferences</p>
        </div>
        <div>
            <button class="btn btn-outline-gold" onclick="location.reload()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Settings Navigation Tabs -->
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <ul class="nav nav-tabs card-header-tabs" id="settingsTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">
                                <i class="fas fa-globe"></i> General
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">
                                <i class="fas fa-shield-alt"></i> Security
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="email-tab" data-bs-toggle="tab" data-bs-target="#email" type="button" role="tab">
                                <i class="fas fa-envelope"></i> Email
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="system-tab" data-bs-toggle="tab" data-bs-target="#system" type="button" role="tab">
                                <i class="fas fa-server"></i> System
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="settingsTabContent">
                        <!-- General Settings -->
                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                            <form action="{{ route('settings.update-general') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="site_name" class="form-label font-gilroy">Site Name</label>
                                            <input type="text" class="form-control form-control-custom" id="site_name" name="site_name" 
                                                   value="{{ $settings['general']['site_name'] ?? 'EventSphere' }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="site_description" class="form-label font-gilroy">Site Description</label>
                                            <input type="text" class="form-control form-control-custom" id="site_description" name="site_description" 
                                                   value="{{ $settings['general']['site_description'] ?? 'College Event Management System' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="contact_email" class="form-label font-gilroy">Contact Email</label>
                                            <input type="email" class="form-control form-control-custom" id="contact_email" name="contact_email" 
                                                   value="{{ $settings['general']['contact_email'] ?? 'admin@eventsphere.edu' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="timezone" class="form-label font-gilroy">Timezone</label>
                                            <select class="form-control form-control-custom" id="timezone" name="timezone">
                                                <option value="UTC" {{ ($settings['general']['timezone'] ?? 'UTC') == 'UTC' ? 'selected' : '' }}>UTC</option>
                                                <option value="America/New_York" {{ ($settings['general']['timezone'] ?? '') == 'America/New_York' ? 'selected' : '' }}>Eastern Time</option>
                                                <option value="America/Chicago" {{ ($settings['general']['timezone'] ?? '') == 'America/Chicago' ? 'selected' : '' }}>Central Time</option>
                                                <option value="America/Denver" {{ ($settings['general']['timezone'] ?? '') == 'America/Denver' ? 'selected' : '' }}>Mountain Time</option>
                                                <option value="America/Los_Angeles" {{ ($settings['general']['timezone'] ?? '') == 'America/Los_Angeles' ? 'selected' : '' }}>Pacific Time</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-gold">
                                        <i class="fas fa-save"></i> Save General Settings
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Security Settings -->
                        <div class="tab-pane fade" id="security" role="tabpanel">
                            <form action="{{ route('settings.update-security') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label font-gilroy">Two-Factor Authentication</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="require_2fa" name="require_2fa" 
                                                       {{ ($settings['security']['require_2fa'] ?? false) ? 'checked' : '' }}>
                                                <label class="form-check-label font-gilroy" for="require_2fa">
                                                    Require 2FA for all admin users
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="session_timeout" class="form-label font-gilroy">Session Timeout (minutes)</label>
                                            <input type="number" class="form-control form-control-custom" id="session_timeout" name="session_timeout" 
                                                   value="{{ $settings['security']['session_timeout'] ?? 120 }}" min="15" max="1440">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-gold">
                                        <i class="fas fa-save"></i> Save Security Settings
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Email Settings -->
                        <div class="tab-pane fade" id="email" role="tabpanel">
                            <form action="{{ route('settings.update-email') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="mail_driver" class="form-label font-gilroy">Mail Driver</label>
                                            <select class="form-control form-control-custom" id="mail_driver" name="mail_driver">
                                                <option value="smtp" {{ ($settings['email']['mail_driver'] ?? 'smtp') == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                                <option value="mailgun" {{ ($settings['email']['mail_driver'] ?? '') == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                                <option value="ses" {{ ($settings['email']['mail_driver'] ?? '') == 'ses' ? 'selected' : '' }}>Amazon SES</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="mail_from_address" class="form-label font-gilroy">From Address</label>
                                            <input type="email" class="form-control form-control-custom" id="mail_from_address" name="mail_from_address" 
                                                   value="{{ $settings['email']['mail_from_address'] ?? 'noreply@eventsphere.edu' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-gold me-2">
                                        <i class="fas fa-save"></i> Save Email Settings
                                    </button>
                                    <button type="button" class="btn btn-outline-gold" onclick="testEmail()">
                                        <i class="fas fa-paper-plane"></i> Send Test Email
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- System Settings -->
                        <div class="tab-pane fade" id="system" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="dashboard-card mb-3">
                                        <div class="card-header">
                                            <h5 class="font-futura" style="color: #000000; margin: 0;">Cache Management</h5>
                                        </div>
                                        <div class="card-body">
                                            <p class="font-gilroy" style="color: #666666;">Clear application cache to improve performance</p>
                                            <form action="{{ route('settings.clear-cache') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-gold">
                                                    <i class="fas fa-trash"></i> Clear Cache
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="dashboard-card mb-3">
                                        <div class="card-header">
                                            <h5 class="font-futura" style="color: #000000; margin: 0;">Database Backup</h5>
                                        </div>
                                        <div class="card-body">
                                            <p class="font-gilroy" style="color: #666666;">Create a backup of the database</p>
                                            <form action="{{ route('settings.backup-database') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-gold">
                                                    <i class="fas fa-download"></i> Create Backup
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Changes -->
    @if(isset($recentChanges) && $recentChanges->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header" style="background: #F8F0EB !important; border-bottom: 2px solid #333333;">
                    <h5 class="font-futura" style="color: #000000; margin: 0;">
                        <i class="fas fa-history" style="color: #333333;"></i> Recent Changes
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Setting</th>
                                    <th>Old Value</th>
                                    <th>New Value</th>
                                    <th>Changed By</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentChanges as $change)
                                <tr>
                                    <td class="font-gilroy">{{ $change->setting_key }}</td>
                                    <td class="font-gilroy">{{ Str::limit($change->old_value, 30) }}</td>
                                    <td class="font-gilroy">{{ Str::limit($change->new_value, 30) }}</td>
                                    <td class="font-gilroy">{{ $change->changedBy->name ?? 'System' }}</td>
                                    <td class="font-gilroy">{{ $change->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
function testEmail() {
    fetch('{{ route("settings.test-email") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Test email sent successfully!');
        } else {
            alert('Failed to send test email: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error sending test email');
    });
}
</script>
@endsection
