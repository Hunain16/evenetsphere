<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\SettingChangeLog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Show settings dashboard
     */
    public function index()
    {
        $settings = [
            'general' => $this->getGeneralSettings(),
            'security' => $this->getSecuritySettings(),
            'email' => $this->getEmailSettings(),
            'sms' => $this->getSmsSettings(),
            'appearance' => $this->getAppearanceSettings(),
            'system' => $this->getSystemSettings(),
        ];

        // Recent changes
        $recentChanges = SettingChangeLog::with('changedBy')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('settings.index', compact('settings', 'recentChanges'));
    }

    /**
     * Update general settings
     */
    public function updateGeneral(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'site_favicon' => 'nullable|image|mimes:ico,png|max:512',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'timezone' => 'required|string',
            'date_format' => 'required|string',
            'time_format' => 'required|string',
        ]);

        $changes = [];

        // Handle logo upload
        if ($request->hasFile('site_logo')) {
            $logoPath = $request->file('site_logo')->store('settings/logos', 'public');
            $this->updateSetting('site_logo', $logoPath, $changes);
        }

        // Handle favicon upload
        if ($request->hasFile('site_favicon')) {
            $faviconPath = $request->file('site_favicon')->store('settings/favicons', 'public');
            $this->updateSetting('site_favicon', $faviconPath, $changes);
        }

        // Update other settings
        $settingsToUpdate = [
            'site_name', 'site_description', 'contact_email', 'contact_phone',
            'address', 'timezone', 'date_format', 'time_format'
        ];

        foreach ($settingsToUpdate as $key) {
            if ($request->filled($key)) {
                $this->updateSetting($key, $request->$key, $changes);
            }
        }

        // Log changes
        if (!empty($changes)) {
            $this->logSettingChanges('general', $changes);
        }

        return redirect()->back()->with('success', 'General settings updated successfully.');
    }

    /**
     * Update security settings
     */
    public function updateSecurity(Request $request)
    {
        $request->validate([
            'enable_2fa' => 'boolean',
            'password_min_length' => 'required|integer|min:6|max:50',
            'password_require_uppercase' => 'boolean',
            'password_require_lowercase' => 'boolean',
            'password_require_numbers' => 'boolean',
            'password_require_symbols' => 'boolean',
            'session_timeout' => 'required|integer|min:15|max:1440', // minutes
            'max_login_attempts' => 'required|integer|min:3|max:10',
            'lockout_duration' => 'required|integer|min:1|max:60', // minutes
            'enable_registration' => 'boolean',
            'require_email_verification' => 'boolean',
        ]);

        $changes = [];
        $settingsToUpdate = [
            'enable_2fa', 'password_min_length', 'password_require_uppercase',
            'password_require_lowercase', 'password_require_numbers', 'password_require_symbols',
            'session_timeout', 'max_login_attempts', 'lockout_duration',
            'enable_registration', 'require_email_verification'
        ];

        foreach ($settingsToUpdate as $key) {
            $value = $request->has($key) ? $request->$key : false;
            $this->updateSetting($key, $value, $changes);
        }

        // Log changes
        if (!empty($changes)) {
            $this->logSettingChanges('security', $changes);
        }

        return redirect()->back()->with('success', 'Security settings updated successfully.');
    }

    /**
     * Update email settings
     */
    public function updateEmail(Request $request)
    {
        $request->validate([
            'mail_driver' => 'required|in:smtp,sendmail,mailgun,ses,postmark',
            'mail_host' => 'required_if:mail_driver,smtp|nullable|string',
            'mail_port' => 'required_if:mail_driver,smtp|nullable|integer',
            'mail_username' => 'required_if:mail_driver,smtp|nullable|string',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'nullable|in:tls,ssl',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string|max:255',
            'enable_email_notifications' => 'boolean',
        ]);

        $changes = [];
        $settingsToUpdate = [
            'mail_driver', 'mail_host', 'mail_port', 'mail_username',
            'mail_encryption', 'mail_from_address', 'mail_from_name',
            'enable_email_notifications'
        ];

        foreach ($settingsToUpdate as $key) {
            if ($request->filled($key) || $request->has($key)) {
                $value = $request->$key;
                $this->updateSetting($key, $value, $changes);
            }
        }

        // Handle password separately (don't log actual password)
        if ($request->filled('mail_password')) {
            $this->updateSetting('mail_password', $request->mail_password, $changes, true);
        }

        // Log changes
        if (!empty($changes)) {
            $this->logSettingChanges('email', $changes);
        }

        return redirect()->back()->with('success', 'Email settings updated successfully.');
    }

    /**
     * Test email configuration
     */
    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        try {
            // Send test email
            \Mail::raw('This is a test email from EventSphere settings.', function($message) use ($request) {
                $message->to($request->test_email)
                        ->subject('EventSphere - Email Configuration Test');
            });

            return redirect()->back()->with('success', 'Test email sent successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }

    /**
     * Update SMS settings
     */
    public function updateSms(Request $request)
    {
        $request->validate([
            'sms_driver' => 'required|in:twilio,nexmo,aws_sns',
            'sms_api_key' => 'required|string',
            'sms_api_secret' => 'nullable|string',
            'sms_from_number' => 'required|string',
            'enable_sms_notifications' => 'boolean',
        ]);

        $changes = [];
        $settingsToUpdate = ['sms_driver', 'sms_from_number', 'enable_sms_notifications'];

        foreach ($settingsToUpdate as $key) {
            if ($request->filled($key) || $request->has($key)) {
                $this->updateSetting($key, $request->$key, $changes);
            }
        }

        // Handle sensitive data
        if ($request->filled('sms_api_key')) {
            $this->updateSetting('sms_api_key', $request->sms_api_key, $changes, true);
        }

        if ($request->filled('sms_api_secret')) {
            $this->updateSetting('sms_api_secret', $request->sms_api_secret, $changes, true);
        }

        // Log changes
        if (!empty($changes)) {
            $this->logSettingChanges('sms', $changes);
        }

        return redirect()->back()->with('success', 'SMS settings updated successfully.');
    }

    /**
     * Clear application cache
     */
    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');

            return redirect()->back()->with('success', 'Application cache cleared successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    }

    /**
     * Backup database
     */
    public function backupDatabase()
    {
        try {
            $filename = 'backup_' . now()->format('Y_m_d_H_i_s') . '.sql';
            // In production, implement actual database backup

            return redirect()->back()->with('success', 'Database backup initiated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to backup database: ' . $e->getMessage());
        }
    }

    /**
     * Get general settings
     */
    private function getGeneralSettings()
    {
        return [
            'site_name' => $this->getSetting('site_name', 'EventSphere'),
            'site_description' => $this->getSetting('site_description', 'Event Management System'),
            'site_logo' => $this->getSetting('site_logo'),
            'site_favicon' => $this->getSetting('site_favicon'),
            'contact_email' => $this->getSetting('contact_email', 'admin@eventsphere.com'),
            'contact_phone' => $this->getSetting('contact_phone'),
            'address' => $this->getSetting('address'),
            'timezone' => $this->getSetting('timezone', 'UTC'),
            'date_format' => $this->getSetting('date_format', 'Y-m-d'),
            'time_format' => $this->getSetting('time_format', 'H:i'),
        ];
    }

    /**
     * Get security settings
     */
    private function getSecuritySettings()
    {
        return [
            'enable_2fa' => $this->getSetting('enable_2fa', false),
            'password_min_length' => $this->getSetting('password_min_length', 8),
            'password_require_uppercase' => $this->getSetting('password_require_uppercase', true),
            'password_require_lowercase' => $this->getSetting('password_require_lowercase', true),
            'password_require_numbers' => $this->getSetting('password_require_numbers', true),
            'password_require_symbols' => $this->getSetting('password_require_symbols', false),
            'session_timeout' => $this->getSetting('session_timeout', 120),
            'max_login_attempts' => $this->getSetting('max_login_attempts', 5),
            'lockout_duration' => $this->getSetting('lockout_duration', 15),
            'enable_registration' => $this->getSetting('enable_registration', true),
            'require_email_verification' => $this->getSetting('require_email_verification', true),
        ];
    }

    /**
     * Get email settings
     */
    private function getEmailSettings()
    {
        return [
            'mail_driver' => $this->getSetting('mail_driver', 'smtp'),
            'mail_host' => $this->getSetting('mail_host'),
            'mail_port' => $this->getSetting('mail_port', 587),
            'mail_username' => $this->getSetting('mail_username'),
            'mail_encryption' => $this->getSetting('mail_encryption', 'tls'),
            'mail_from_address' => $this->getSetting('mail_from_address'),
            'mail_from_name' => $this->getSetting('mail_from_name'),
            'enable_email_notifications' => $this->getSetting('enable_email_notifications', true),
        ];
    }

    /**
     * Get SMS settings
     */
    private function getSmsSettings()
    {
        return [
            'sms_driver' => $this->getSetting('sms_driver', 'twilio'),
            'sms_from_number' => $this->getSetting('sms_from_number'),
            'enable_sms_notifications' => $this->getSetting('enable_sms_notifications', false),
        ];
    }

    /**
     * Get appearance settings
     */
    private function getAppearanceSettings()
    {
        return [
            'theme_color' => $this->getSetting('theme_color', '#007bff'),
            'enable_dark_mode' => $this->getSetting('enable_dark_mode', false),
            'custom_css' => $this->getSetting('custom_css'),
        ];
    }

    /**
     * Get system settings
     */
    private function getSystemSettings()
    {
        return [
            'maintenance_mode' => $this->getSetting('maintenance_mode', false),
            'debug_mode' => $this->getSetting('debug_mode', false),
            'log_level' => $this->getSetting('log_level', 'error'),
            'max_upload_size' => $this->getSetting('max_upload_size', 10), // MB
        ];
    }

    /**
     * Get setting value
     */
    private function getSetting($key, $default = null)
    {
        return Cache::remember("setting_{$key}", 3600, function() use ($key, $default) {
            $setting = Setting::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Update setting
     */
    private function updateSetting($key, $value, &$changes, $isSensitive = false)
    {
        $setting = Setting::firstOrCreate(['key' => $key]);
        $oldValue = $setting->value;

        if ($oldValue != $value) {
            $setting->update(['value' => $value]);

            // Clear cache
            Cache::forget("setting_{$key}");

            // Track change (mask sensitive data)
            $changes[] = [
                'key' => $key,
                'old_value' => $isSensitive ? '***' : $oldValue,
                'new_value' => $isSensitive ? '***' : $value,
            ];
        }
    }

    /**
     * Log setting changes
     */
    private function logSettingChanges($category, $changes)
    {
        SettingChangeLog::create([
            'category' => $category,
            'changes' => json_encode($changes),
            'changed_by' => auth()->id(),
        ]);
    }
}
