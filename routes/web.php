<?php

use Illuminate\Support\Facades\Route;

// Authentication Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TwoFactorController;

// Core Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicController;

// Event Management Controllers
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\MediaGalleryController;
use App\Http\Controllers\EventMediaController;

// Communication Controllers
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\NotificationController;

// Administrative Controllers
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\SettingsController;

// Feature Controllers
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\SocialShareController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SitemapController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (No Authentication Required)
|--------------------------------------------------------------------------
*/

// Main Website Pages
Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('/about', function () {
    return view('public.about');
})->name('public.about');

Route::get('/contact', function () {
    return view('public.contact');
})->name('public.contact');

Route::get('/privacy', function () {
    return view('public.privacy');
})->name('privacy');

Route::get('/terms', function () {
    return view('public.terms');
})->name('terms');

Route::get('/browse-events', function () {
    return view('public.events');
})->name('public.events');



Route::get('/menu', function () {
    return view('public.menu');
})->name('public.menu');

// Public Events (Browse without login)
Route::get('/events', [EventController::class, 'publicIndex'])->name('events.index');
Route::get('/events/search', [EventController::class, 'search'])->name('events.search');
Route::get('/events/calendar', [EventController::class, 'calendar'])->name('events.calendar');
Route::get('/events/{event}', [EventController::class, 'publicShow'])->name('events.show');

// Public Announcements
Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');

// Public Feedback
Route::get('/feedback/public', [FeedbackController::class, 'publicIndex'])->name('feedback.public');

// Sitemap & SEO
Route::get('/sitemap', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap.xml', [SitemapController::class, 'xml'])->name('sitemap.xml');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots.txt');

// Certificate Verification (Public)
Route::get('/certificates/verify/{verificationCode}', [CertificateController::class, 'verify'])->name('certificates.verify');

// Sample Certificate (Public)
Route::get('/certificates/sample', function () {
    return view('certificates.sample-pdf');
})->name('certificates.sample');

// QR Code Test (Public)
Route::get('/certificates/qr-test', function () {
    return view('certificates.qr-test');
})->name('certificates.qr-test');

// Fix organizer account (temporary)
Route::get('/fix-organizer', function () {
    $user = App\Models\User::where('email', 'organizer@eventsphere.com')->first();

    if (!$user) {
        // Create organizer if doesn't exist
        $user = App\Models\User::create([
            'name' => 'Event Organizer',
            'email' => 'organizer@eventsphere.com',
            'password' => bcrypt('password123'),
            'role' => 'organizer',
            'is_active' => true,
            'department' => 'Event Management',
            'mobile' => '1234567890',
        ]);
        return response()->json(['message' => 'Organizer account created', 'user' => $user]);
    } else {
        // Update existing organizer
        $user->update([
            'role' => 'organizer',
            'is_active' => true,
            'password' => bcrypt('password123'),
        ]);
        return response()->json(['message' => 'Organizer account updated', 'user' => $user]);
    }
});

// Test event create form access
Route::get('/test-create-form', function () {
    if (!auth()->check()) {
        return response()->json(['error' => 'Not logged in', 'redirect' => '/login']);
    }

    $user = auth()->user();
    return response()->json([
        'user' => $user->name,
        'role' => $user->role,
        'can_organize' => $user->canOrganizeEvents(),
        'is_active' => $user->is_active,
        'create_form_url' => route('events.create')
    ]);
});

// Test MySQL connection and create database
Route::get('/setup-mysql', function () {
    try {
        // Test MySQL server connection
        $host = '127.0.0.1';
        $port = 3306;
        $username = 'root';
        $password = '';

        $pdo = new PDO("mysql:host={$host};port={$port}", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Check if database exists
        $stmt = $pdo->query("SHOW DATABASES LIKE 'eventsphere'");
        $dbExists = $stmt->rowCount() > 0;

        if (!$dbExists) {
            // Create database
            $pdo->exec("CREATE DATABASE eventsphere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $message = "Database 'eventsphere' created successfully!";
        } else {
            $message = "Database 'eventsphere' already exists.";
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'next_step' => 'Run: php artisan migrate:fresh'
        ]);

    } catch (PDOException $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'solution' => 'Please ensure MySQL server is running (start XAMPP/WAMP MySQL service)'
        ]);
    }
});

// Verify MySQL migration success
Route::get('/verify-migration', function () {
    try {
        $results = [
            'database' => 'MySQL',
            'connection' => 'Connected',
            'tables' => [],
            'data' => []
        ];

        // Check tables
        $tables = DB::select('SHOW TABLES');
        $results['tables'] = array_map(function($table) {
            return array_values((array)$table)[0];
        }, $tables);

        // Check data counts
        $results['data'] = [
            'users' => DB::table('users')->count(),
            'events' => DB::table('events')->count(),
            'registrations' => DB::table('registrations')->count(),
            'roles' => DB::table('roles')->count(),
        ];

        // Check organizer account
        $organizer = DB::table('users')->where('email', 'organizer@eventsphere.com')->first();
        $results['organizer_account'] = $organizer ? 'Exists' : 'Missing';

        return response()->json($results);

    } catch (Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'database' => 'Connection Failed'
        ]);
    }
});

// Public Sharing
Route::get('/shared-wishlist/{token}', [WishlistController::class, 'publicView'])->name('wishlist.public');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/

// Guest Routes (Login/Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Two-Factor Challenge (Guest accessible during login)
Route::get('/two-factor/challenge', [TwoFactorController::class, 'challenge'])->name('two-factor.challenge');
Route::post('/two-factor/challenge', [TwoFactorController::class, 'verify'])->name('two-factor.verify');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Dashboard route
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Event routes
Route::resource('events', EventController::class);

// Registration routes
Route::middleware('auth')->group(function () {
    Route::post('/events/{event}/register', [RegistrationController::class, 'register'])->name('events.register');
    Route::delete('/events/{event}/cancel', [RegistrationController::class, 'cancel'])->name('events.cancel');
    Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations'])->name('registrations.my-registrations');
    Route::get('/registrations/{registration}/payment', [RegistrationController::class, 'showPayment'])->name('registrations.payment');
    Route::post('/registrations/{registration}/payment', [RegistrationController::class, 'processPayment'])->name('registrations.payment.process');
    Route::get('/registrations/{registration}/qr-code', [RegistrationController::class, 'downloadQrCode'])->name('registrations.qr-code');

    // Wishlist routes (for all authenticated users)
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('/wishlist/share', [WishlistController::class, 'share'])->name('wishlist.share');
    Route::delete('/wishlist/{event}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // Gallery routes (authenticated users only)
    Route::get('/gallery', [MediaGalleryController::class, 'publicGallery'])->name('public.gallery');
    Route::get('/gallery/cards', [MediaGalleryController::class, 'galleryCards'])->name('gallery.index');
    Route::get('/gallery/media/{media}', [MediaGalleryController::class, 'showDetail'])->name('gallery.detail');

    // Saved Media routes
    Route::post('/media/{media}/save', [MediaGalleryController::class, 'saveMedia'])->name('media.save');
    Route::delete('/media/{media}/unsave', [MediaGalleryController::class, 'unsaveMedia'])->name('media.unsave');
    Route::get('/saved-media', [MediaGalleryController::class, 'savedMedia'])->name('media.saved');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/show', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update-put');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');

    // Notification routes (for all authenticated users)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/recent', [NotificationController::class, 'getRecent'])->name('notifications.recent');

    // Two-Factor Authentication routes (for authenticated users)
    Route::get('/two-factor', [TwoFactorController::class, 'show'])->name('two-factor.show');
    Route::post('/two-factor/enable', [TwoFactorController::class, 'enable'])->name('two-factor.enable');
    Route::post('/two-factor/disable', [TwoFactorController::class, 'disable'])->name('two-factor.disable');

    // Help & Support routes
    Route::get('/help', function () {
        return view('help.index');
    })->name('help.index');
    Route::get('/help/faq', function () {
        return view('help.faq');
    })->name('help.faq');
    Route::get('/help/contact', function () {
        return view('help.contact');
    })->name('help.contact');

    // Sitemap route
    Route::get('/sitemap', function () {
        return view('sitemap.sitemap');
    })->name('sitemap.index');
    Route::post('/two-factor/recovery-codes', [TwoFactorController::class, 'regenerateRecoveryCodes'])->name('two-factor.recovery-codes');

    // Calendar Integration routes
    Route::get('/events/{event}/calendar', [CalendarController::class, 'show'])->name('calendar.show');
    Route::get('/events/{event}/calendar/ics', [CalendarController::class, 'generateIcs'])->name('calendar.ics');
    Route::get('/events/{event}/calendar/urls', [CalendarController::class, 'getCalendarUrls'])->name('calendar.urls');

    // Social Media Sharing routes
    Route::get('/events/{event}/share/urls', [SocialShareController::class, 'getShareUrls'])->name('social.share-urls');
    Route::get('/events/{event}/share/content', [SocialShareController::class, 'generateShareContent'])->name('social.share-content');
    Route::post('/events/{event}/share/track', [SocialShareController::class, 'trackShare'])->name('social.track-share');

    // Payment Interface routes
    Route::get('/events/{event}/payment', [PaymentController::class, 'showEventPayment'])->name('payments.event');
    Route::get('/events/{event}/certificate/payment', [PaymentController::class, 'showCertificatePayment'])->name('payments.certificate');
    Route::post('/payments/process', [PaymentController::class, 'processPaymentDetails'])->name('payments.process');
    Route::get('/payments/{paymentRecord}/success', [PaymentController::class, 'showSuccess'])->name('payments.success');
    Route::get('/payments/history', [PaymentController::class, 'showHistory'])->name('payments.history');
});

// Attendance routes (for organizers and admins)
Route::middleware(['auth', 'role:organizer,admin'])->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'organizerIndex'])->name('attendance.index');
    Route::get('/events/{event}/attendance', [AttendanceController::class, 'index'])->name('events.attendance');
    Route::get('/events/{event}/attendance/scanner', [AttendanceController::class, 'scanner'])->name('events.attendance.scanner');
    Route::post('/events/{event}/attendance/scan', [AttendanceController::class, 'scan'])->name('events.attendance.scan');
    Route::post('/events/{event}/attendance/mark', [AttendanceController::class, 'markAttendance'])->name('events.attendance.mark');
    Route::post('/events/{event}/attendance/{attendance}/checkout', [AttendanceController::class, 'checkOut'])->name('events.attendance.checkout');
    Route::get('/events/{event}/attendance/export', [AttendanceController::class, 'export'])->name('events.attendance.export');
    Route::get('/events/{event}/attendance/stats', [AttendanceController::class, 'getStats'])->name('events.attendance.stats');
});

// Certificate routes
Route::middleware(['auth', 'role:organizer,admin'])->group(function () {
    Route::get('/certificates', [CertificateController::class, 'organizerIndex'])->name('certificates.index');
    Route::get('/events/{event}/certificates', [CertificateController::class, 'index'])->name('events.certificates.index');
    Route::get('/events/{event}/certificates/customize', [CertificateController::class, 'customize'])->name('events.certificates.customize');
    Route::post('/events/{event}/certificates/generate-custom', [CertificateController::class, 'generateCustom'])->name('events.certificates.generate-custom');
    Route::post('/events/{event}/certificates/generate-all', [CertificateController::class, 'generateAll'])->name('certificates.generate-all');
    Route::post('/events/{event}/certificates/generate/{user}', [CertificateController::class, 'generate'])->name('certificates.generate');
    Route::delete('/certificates/{certificate}', [CertificateController::class, 'destroy'])->name('certificates.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/my-certificates', [CertificateController::class, 'myCertificates'])->name('certificates.my');
    Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');
});

// Download History routes
Route::middleware('auth')->group(function () {
    Route::get('/downloads', [DownloadController::class, 'index'])->name('downloads.index');
    Route::get('/downloads/certificate/{certificate}', [DownloadController::class, 'certificate'])->name('downloads.certificate');
    Route::get('/downloads/invoice/{event}', [DownloadController::class, 'invoice'])->name('downloads.invoice');
    Route::get('/downloads/report/{event}', [DownloadController::class, 'eventReport'])->name('downloads.report');
    Route::get('/downloads/redownload/{download}', [DownloadController::class, 'redownload'])->name('downloads.redownload');
});



// Media Gallery routes
Route::middleware('auth')->group(function () {
    Route::get('/media/gallery', [MediaGalleryController::class, 'gallery'])->name('media.gallery');
    Route::get('/media/{media}/view', [MediaGalleryController::class, 'view'])->name('media.view');
    Route::get('/media/{media}/download', [MediaGalleryController::class, 'download'])->name('media.download');
    Route::get('/events/{event}/media', [MediaGalleryController::class, 'index'])->name('media.index');
    Route::get('/events/{event}/media/{media}/download', [MediaGalleryController::class, 'download'])->name('media.download');
});

Route::middleware(['auth', 'role:organizer,admin'])->group(function () {
    Route::get('/events/{event}/media/create', [MediaGalleryController::class, 'create'])->name('media.create');
    Route::post('/events/{event}/media', [MediaGalleryController::class, 'store'])->name('media.store');
    Route::put('/events/{event}/media/{media}', [MediaGalleryController::class, 'update'])->name('media.update');
    Route::delete('/events/{event}/media/{media}', [MediaGalleryController::class, 'destroy'])->name('media.destroy');
    Route::post('/events/{event}/media/{media}/toggle-featured', [MediaGalleryController::class, 'toggleFeatured'])->name('media.toggle-featured');
    Route::post('/events/{event}/media/bulk-action', [MediaGalleryController::class, 'bulkAction'])->name('media.bulk-action');
    Route::get('/media/upload', [MediaGalleryController::class, 'showUploadForm'])->name('media.upload.form');
    Route::post('/media/upload', [MediaGalleryController::class, 'upload'])->name('media.upload');
});

// Event Media Upload routes (Enhanced Media Management)
Route::middleware(['auth', 'role:organizer,admin'])->group(function () {
    Route::get('/events/{event}/media-upload', [App\Http\Controllers\EventMediaController::class, 'index'])->name('events.media.index');
    Route::post('/events/{event}/media-upload', [App\Http\Controllers\EventMediaController::class, 'upload'])->name('events.media.upload');
    Route::delete('/events/{event}/media-upload/{media}', [App\Http\Controllers\EventMediaController::class, 'destroy'])->name('events.media.destroy');
});

// Admin-only media moderation routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::patch('/events/{event}/media-upload/{media}/approve', [App\Http\Controllers\EventMediaController::class, 'approve'])->name('events.media.approve');
    Route::patch('/events/{event}/media-upload/{media}/reject', [App\Http\Controllers\EventMediaController::class, 'reject'])->name('events.media.reject');
});

// Debug route to check user role
Route::middleware(['auth'])->get('/debug-user', function() {
    $user = auth()->user();
    return response()->json([
        'user_id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'role' => $user->role,
        'is_active' => $user->is_active,
        'is_admin' => $user->isAdmin(),
    ]);
});

// Temporary route to make current user admin (for testing)
Route::middleware(['auth'])->get('/make-me-admin', function() {
    $user = auth()->user();
    $user->update(['role' => 'admin']);
    return response()->json([
        'message' => 'User role updated to admin',
        'user' => $user->name,
        'new_role' => $user->role
    ]);
});

// Test admin middleware
Route::middleware(['auth', 'role:admin'])->get('/test-admin', function() {
    return response()->json([
        'message' => 'Admin middleware working!',
        'user' => auth()->user()->name,
        'role' => auth()->user()->role
    ]);
});

// Force update user to admin and redirect to announcements
Route::middleware(['auth'])->get('/force-admin-and-test', function() {
    $user = auth()->user();
    $user->update(['role' => 'admin', 'is_active' => true]);

    // Clear any cached user data
    auth()->setUser($user->fresh());

    return redirect('/announcements-manage')->with('success', 'Role updated to admin, redirecting...');
});

// Test announcements manage without middleware (temporary)
Route::middleware(['auth'])->get('/test-announcements', function() {
    $user = auth()->user();

    // Force admin role for this session
    $user->update(['role' => 'admin', 'is_active' => true]);

    // Get announcements data
    $announcements = \App\Models\Announcement::with(['event', 'createdBy'])
        ->orderBy('created_at', 'desc')
        ->paginate(15);

    $stats = [
        'total' => \App\Models\Announcement::count(),
        'active' => \App\Models\Announcement::where('is_active', true)->count(),
        'scheduled' => \App\Models\Announcement::where('published_at', '>', now())->count(),
        'expired' => \App\Models\Announcement::where('expires_at', '<', now())->count(),
    ];

    return view('announcements.manage', compact('announcements', 'stats'));
});

// Clear session and force fresh admin login
Route::get('/fresh-admin-login', function() {
    // Logout current user
    auth()->logout();
    session()->flush();

    return redirect('/login')->with('message', 'Please login again. Your account will be set to admin after login.');
});

// QR Code Viewer Route
Route::middleware(['auth'])->get('/view-qr', function() {
    return view('qr.viewer');
})->name('qr.viewer');

// API route for QR viewer to load user registrations
Route::middleware(['auth'])->get('/api/my-registrations-qr', function() {
    $registrations = \App\Models\Registration::where('user_id', auth()->id())
        ->with('event:id,title')
        ->get()
        ->map(function($registration) {
            return [
                'id' => $registration->id,
                'event_title' => $registration->event->title ?? 'Unknown Event',
                'qr_data' => $registration->qr_code ? 'REG-' . $registration->id . '-' . $registration->verification_code : null,
                'status' => $registration->status,
            ];
        });

    return response()->json(['registrations' => $registrations]);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/announcements-manage', [AnnouncementController::class, 'manage'])->name('announcements.manage');
    Route::get('/announcements-create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    Route::post('/announcements/{announcement}/toggle-status', [AnnouncementController::class, 'toggleStatus'])->name('announcements.toggle-status');
});

// Feedback routes
Route::middleware('auth')->group(function () {
    Route::get('/feedback', [FeedbackController::class, 'organizerIndex'])->name('feedback.index');
    Route::get('/events/{event}/feedback', [FeedbackController::class, 'index'])->name('events.feedback.index');
    Route::get('/events/{event}/feedback/create', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/events/{event}/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
});

Route::middleware(['auth', 'role:organizer,admin'])->group(function () {
    Route::get('/events/{event}/feedback/manage', [FeedbackController::class, 'manage'])->name('feedback.manage');
    Route::post('/events/{event}/feedback/{feedback}/approve', [FeedbackController::class, 'approve'])->name('feedback.approve');
    Route::post('/events/{event}/feedback/{feedback}/reject', [FeedbackController::class, 'reject'])->name('feedback.reject');
    Route::delete('/events/{event}/feedback/{feedback}', [FeedbackController::class, 'destroy'])->name('feedback.destroy');
    Route::post('/events/{event}/feedback/bulk-moderate', [FeedbackController::class, 'bulkModerate'])->name('feedback.bulk-moderate');
});

// Admin routes
// Registration and Reports routes (for organizers and admins)
Route::middleware(['auth', 'role:organizer,admin'])->group(function () {
    // Registration management routes
    Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/{registration}', [RegistrationController::class, 'show'])->name('registrations.show');
    Route::post('/registrations/{registration}/confirm', [RegistrationController::class, 'confirm'])->name('registrations.confirm');
    Route::post('/registrations/{registration}/cancel', [RegistrationController::class, 'adminCancel'])->name('registrations.admin-cancel');
    Route::post('/registrations/bulk-action', [RegistrationController::class, 'bulkAction'])->name('registrations.bulk-action');
    Route::get('/registrations/export/{format}', [RegistrationController::class, 'export'])->name('registrations.export');

    // Reports and Analytics routes (for organizers and admins)
    Route::get('/reports', [App\Http\Controllers\ReportsController::class, 'index'])->name('reports.index');
    Route::get('/reports/events/{event}', [App\Http\Controllers\ReportsController::class, 'show'])->name('reports.show');
    Route::get('/reports/export/{format}', [App\Http\Controllers\ReportsController::class, 'export'])->name('reports.export');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('/users/{user}/assign-role', [UserController::class, 'assignRole'])->name('users.assign-role');
    Route::get('/users/{user}/events', [UserController::class, 'userEvents'])->name('users.events');
    Route::get('/users/{user}/registrations', [UserController::class, 'userRegistrations'])->name('users.registrations');
    Route::delete('/users/{user}/force-delete', [UserController::class, 'forceDelete'])->name('users.force-delete');
});

// Admin Dashboard Routes (Separate from Public Website)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Admin Dashboard Home
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');

    // User management routes
    Route::resource('users', UserController::class)->names([
        'index' => 'admin.users.index',
        'show' => 'admin.users.show',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('admin.users.toggle-status');

    // Event Management (Admin)
    Route::resource('events', EventController::class)->names([
        'index' => 'admin.events.index',
        'show' => 'admin.events.show',
        'create' => 'admin.events.create',
        'store' => 'admin.events.store',
        'edit' => 'admin.events.edit',
        'update' => 'admin.events.update',
        'destroy' => 'admin.events.destroy',
    ]);
    Route::get('/events/export/{format}', [EventController::class, 'export'])->name('admin.events.export');

    // Attendance Management (Admin)
    Route::get('/attendance', [AttendanceController::class, 'adminIndex'])->name('admin.attendance.index');
    Route::get('/attendance/{event}', [AttendanceController::class, 'adminShow'])->name('admin.attendance.show');
    Route::post('/attendance/{registration}/mark', [AttendanceController::class, 'adminMarkAttendance'])->name('admin.attendance.mark');

    // Reports & Analytics (Admin)
    Route::get('/reports', [ReportsController::class, 'adminIndex'])->name('admin.reports.index');
    Route::get('/reports/organizers', [ReportsController::class, 'organizerReports'])->name('admin.reports.organizers');
    Route::get('/reports/events', [ReportsController::class, 'eventReports'])->name('admin.reports.events');

    // Registration Management (Admin)
    Route::get('/registrations', [RegistrationController::class, 'adminIndex'])->name('admin.registrations.index');
    Route::get('/registrations/{registration}', [RegistrationController::class, 'adminShow'])->name('admin.registrations.show');
    Route::get('/registrations/export/{format}', [RegistrationController::class, 'export'])->name('admin.registrations.export');
    Route::post('/registrations/{registration}/cancel', [RegistrationController::class, 'cancelRegistration'])->name('admin.registrations.cancel');
    Route::post('/registrations/{registration}/notify', [RegistrationController::class, 'sendNotification'])->name('admin.registrations.notify');

    // Additional Reports
    Route::get('/reports/registrations', [ReportsController::class, 'registrationReports'])->name('admin.reports.registrations');
    Route::get('/reports/export/{type}', [ReportsController::class, 'exportReport'])->name('admin.reports.export');

    // System Check
    Route::get('/system-check', [App\Http\Controllers\SystemCheckController::class, 'index'])->name('admin.system-check');
    Route::get('/system-info', [App\Http\Controllers\SystemCheckController::class, 'getSystemInfo'])->name('admin.system-info');

    // Organizer Management
    Route::get('/organizers', [UserController::class, 'organizers'])->name('admin.organizers.index');
    Route::get('/organizers/{id}', [UserController::class, 'showOrganizer'])->name('admin.organizers.show');
});

// Content Moderation routes (Admin only)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/moderation', [ModerationController::class, 'index'])->name('moderation.index');
    Route::get('/moderation/media-queue', [ModerationController::class, 'mediaQueue'])->name('moderation.media-queue');
    Route::get('/moderation/feedback-queue', [ModerationController::class, 'feedbackQueue'])->name('moderation.feedback-queue');
    Route::post('/moderation/media/{media}/approve', [ModerationController::class, 'approveMedia'])->name('moderation.approve-media');
    Route::post('/moderation/media/{media}/reject', [ModerationController::class, 'rejectMedia'])->name('moderation.reject-media');
    Route::post('/moderation/feedback/{feedback}/approve', [ModerationController::class, 'approveFeedback'])->name('moderation.approve-feedback');
    Route::post('/moderation/feedback/{feedback}/reject', [ModerationController::class, 'rejectFeedback'])->name('moderation.reject-feedback');
    Route::post('/moderation/media/bulk-approve', [ModerationController::class, 'bulkApproveMedia'])->name('moderation.bulk-approve-media');
    Route::post('/moderation/media/bulk-reject', [ModerationController::class, 'bulkRejectMedia'])->name('moderation.bulk-reject-media');
    Route::get('/moderation/history', [ModerationController::class, 'history'])->name('moderation.history');
});

// Role Management routes (Admin only)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/role-management', [RoleManagementController::class, 'index'])->name('role-management.index');
    Route::get('/role-management/{user}', [RoleManagementController::class, 'show'])->name('role-management.show');
    Route::patch('/role-management/{user}/role', [RoleManagementController::class, 'updateRole'])->name('role-management.update-role');
    Route::post('/role-management/{user}/suspend', [RoleManagementController::class, 'suspend'])->name('role-management.suspend');
    Route::post('/role-management/{user}/unsuspend', [RoleManagementController::class, 'unsuspend'])->name('role-management.unsuspend');
    Route::delete('/role-management/{user}', [RoleManagementController::class, 'destroy'])->name('role-management.destroy');
    Route::post('/role-management/bulk-update', [RoleManagementController::class, 'bulkUpdate'])->name('role-management.bulk-update');
    Route::get('/role-management/export', [RoleManagementController::class, 'export'])->name('role-management.export');
});

// Enhanced Announcement routes
Route::middleware(['auth'])->group(function () {
    Route::get('/announcements/{announcement}/send-test', [AnnouncementController::class, 'sendTestNotification'])->name('announcements.send-test');
    Route::post('/announcements/{announcement}/schedule', [AnnouncementController::class, 'schedule'])->name('announcements.schedule');
    Route::post('/announcements/{announcement}/publish', [AnnouncementController::class, 'publish'])->name('announcements.publish');
    Route::post('/announcements/bulk-action', [AnnouncementController::class, 'bulkAction'])->name('announcements.bulk-action');
});

// Export Reports routes
Route::middleware(['auth'])->group(function () {
    Route::get('/reports/export-dashboard', [ReportsController::class, 'exportDashboard'])->name('reports.export-dashboard');
    Route::post('/reports/export', [ReportsController::class, 'exportReport'])->name('reports.export');
});

// Settings routes (Admin only)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/general', [SettingsController::class, 'updateGeneral'])->name('settings.update-general');
    Route::post('/settings/security', [SettingsController::class, 'updateSecurity'])->name('settings.update-security');
    Route::post('/settings/email', [SettingsController::class, 'updateEmail'])->name('settings.update-email');
    Route::post('/settings/email/test', [SettingsController::class, 'testEmail'])->name('settings.test-email');
    Route::post('/settings/sms', [SettingsController::class, 'updateSms'])->name('settings.update-sms');
    Route::post('/settings/cache/clear', [SettingsController::class, 'clearCache'])->name('settings.clear-cache');
    Route::post('/settings/database/backup', [SettingsController::class, 'backupDatabase'])->name('settings.backup-database');
});

// Additional Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Analytics and Reports
    Route::get('/analytics', [DashboardController::class, 'analytics'])->name('admin.analytics');
    Route::get('/analytics/export', [DashboardController::class, 'exportAnalytics'])->name('admin.analytics.export');

    // User Management
    Route::get('/users/view', [UserController::class, 'viewAll'])->name('admin.users.view');
    Route::get('/users/{user}/delete', [UserController::class, 'showDelete'])->name('admin.users.delete');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('admin.users.toggle-status');
    Route::post('/users/bulk-action', [UserController::class, 'bulkAction'])->name('admin.users.bulk-action');
    Route::get('/users/export', [UserController::class, 'export'])->name('admin.users.export');

    // Event Management
    Route::get('/events/{event}/approve', [EventController::class, 'showApproval'])->name('admin.events.approve');
    Route::post('/events/{event}/approve', [EventController::class, 'processApproval'])->name('admin.events.approve');
    Route::get('/events/{event}/reject', [EventController::class, 'showRejection'])->name('admin.events.reject');
    Route::post('/events/{event}/reject', [EventController::class, 'processRejection'])->name('admin.events.reject');
    Route::get('/events/{event}/request-changes', [EventController::class, 'showRequestChanges'])->name('admin.events.request-changes');
    Route::post('/events/{event}/request-changes', [EventController::class, 'processRequestChanges'])->name('admin.events.request-changes');
    Route::get('/events/{event}/view-details', [EventController::class, 'viewDetails'])->name('admin.events.view-details');

    // Media Moderation
    Route::get('/media/moderation', [ModerationController::class, 'mediaModeration'])->name('admin.media.moderation');
    Route::get('/media/{media}/view', [ModerationController::class, 'viewMedia'])->name('admin.media.view');
    Route::post('/media/{media}/{action}', [ModerationController::class, 'processMediaAction'])->name('admin.media.action');
    Route::post('/media/bulk-action', [ModerationController::class, 'bulkMediaAction'])->name('admin.media.bulk-action');

    // Feedback Moderation
    Route::get('/feedback/moderation', [ModerationController::class, 'feedbackModeration'])->name('admin.feedback.moderation');
    Route::post('/feedback/{feedback}/approve', [ModerationController::class, 'approveFeedback'])->name('admin.feedback.approve');
    Route::post('/feedback/{feedback}/reject', [ModerationController::class, 'rejectFeedback'])->name('admin.feedback.reject');
    Route::delete('/feedback/{feedback}', [ModerationController::class, 'deleteFeedback'])->name('admin.feedback.delete');
    Route::get('/feedback/{feedback}/view', [ModerationController::class, 'viewFeedback'])->name('admin.feedback.view');

    // Announcements Management
    Route::get('/announcements', [AnnouncementController::class, 'adminIndex'])->name('admin.announcements');
    Route::get('/announcements/create', [AnnouncementController::class, 'adminCreate'])->name('admin.announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'adminStore'])->name('admin.announcements.store');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'adminEdit'])->name('admin.announcements.edit');
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'adminUpdate'])->name('admin.announcements.update');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'adminDestroy'])->name('admin.announcements.destroy');
    Route::get('/announcements/view', [AnnouncementController::class, 'adminView'])->name('admin.announcements.view');

    // Additional Reports Routes
    Route::post('/reports/generate', [ReportsController::class, 'adminGenerate'])->name('admin.reports.generate');
    Route::get('/reports/export/pdf', [ReportsController::class, 'adminExportPDF'])->name('admin.reports.export-pdf');
    Route::get('/reports/export/excel', [ReportsController::class, 'adminExportExcel'])->name('admin.reports.export-excel');

    // System Settings & Configuration
    Route::get('/system-settings', [SettingsController::class, 'systemSettings'])->name('admin.system-settings');
    Route::get('/role-assignment', [UserController::class, 'roleAssignment'])->name('admin.role-assignment');
    Route::post('/role-assignment', [UserController::class, 'updateRoles'])->name('admin.role-assignment.update');
    Route::post('/config-update', [SettingsController::class, 'updateConfig'])->name('admin.config-update');
    Route::get('/view-website', function() { return redirect('/'); })->name('admin.view-website');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'adminIndex'])->name('admin.notifications');
    Route::post('/notifications', [NotificationController::class, 'adminCreate'])->name('admin.notifications.create');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'adminDelete'])->name('admin.notifications.delete');
    Route::get('/notifications/view', [NotificationController::class, 'adminView'])->name('admin.notifications.view');

    // Wishlist & Saved Media
    Route::get('/wishlist', [WishlistController::class, 'adminIndex'])->name('admin.wishlist');
    Route::get('/saved-media/view', [WishlistController::class, 'adminViewSavedMedia'])->name('admin.saved-media.view');
    Route::delete('/saved-media/{media}', [WishlistController::class, 'adminDeleteSavedMedia'])->name('admin.saved-media.delete');
});

// Organizer Routes
Route::middleware(['auth', 'role:organizer,admin'])->prefix('organizer')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'organizerDashboardPage'])->name('organizer.dashboard');
    Route::get('/analytics', [DashboardController::class, 'organizerAnalytics'])->name('organizer.analytics');

    // Event Management
    Route::get('/events/manage', [EventController::class, 'organizerManage'])->name('organizer.events.manage');
    Route::post('/events/{event}/cancel', [EventController::class, 'cancelEvent'])->name('organizer.events.cancel');
    Route::get('/events/{event}/reschedule', [EventController::class, 'showReschedule'])->name('organizer.events.reschedule');
    Route::post('/events/{event}/reschedule', [EventController::class, 'processReschedule'])->name('organizer.events.reschedule');
    Route::get('/events/export', [EventController::class, 'exportEvents'])->name('organizer.events.export');

    // Registrations
    Route::get('/registrations', [RegistrationController::class, 'organizerIndex'])->name('organizer.registrations');
    Route::post('/registrations/{registration}/approve', [RegistrationController::class, 'approve'])->name('organizer.registrations.approve');
    Route::post('/registrations/{registration}/reject', [RegistrationController::class, 'reject'])->name('organizer.registrations.reject');
    Route::get('/registrations/participants', [RegistrationController::class, 'viewParticipants'])->name('organizer.registrations.participants');

    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'organizerIndex'])->name('organizer.attendance');
    Route::get('/attendance/scan', [AttendanceController::class, 'scanQR'])->name('organizer.attendance.scan');
    Route::post('/attendance/process-qr', [AttendanceController::class, 'processQR'])->name('organizer.attendance.process-qr');
    Route::get('/attendance/event-details/{event}', [AttendanceController::class, 'getEventDetails'])->name('organizer.attendance.event-details');
    Route::get('/attendance/report/{event}', [AttendanceController::class, 'generateReport'])->name('organizer.attendance.report');

    // Certificates
    Route::get('/certificates', [CertificateController::class, 'organizerIndex'])->name('organizer.certificates');
    Route::post('/certificates/upload', [CertificateController::class, 'uploadTemplate'])->name('organizer.certificates.upload');
    Route::get('/certificates/{certificate}/edit', [CertificateController::class, 'editCertificate'])->name('organizer.certificates.edit');
    Route::delete('/certificates/{certificate}', [CertificateController::class, 'deleteCertificate'])->name('organizer.certificates.delete');
    Route::get('/certificates/view', [CertificateController::class, 'viewCertificates'])->name('organizer.certificates.view');

    // Media Upload
    Route::get('/media-upload', [MediaGalleryController::class, 'organizerIndex'])->name('organizer.media-upload');
    Route::post('/media-upload', [MediaGalleryController::class, 'organizerUpload'])->name('organizer.media-upload.store');
    Route::delete('/media/{media}', [MediaGalleryController::class, 'organizerDelete'])->name('organizer.media.delete');
    Route::get('/media/uploaded', [MediaGalleryController::class, 'viewUploaded'])->name('organizer.media.uploaded');

    // Announcements
    Route::get('/announcements', [AnnouncementController::class, 'organizerIndex'])->name('organizer.announcements');
    Route::post('/announcements', [AnnouncementController::class, 'organizerStore'])->name('organizer.announcements.store');
    Route::get('/announcements/create', [AnnouncementController::class, 'organizerCreate'])->name('organizer.announcements.create');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'organizerEdit'])->name('organizer.announcements.edit');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'organizerDelete'])->name('organizer.announcements.delete');
    Route::get('/announcements/view', [AnnouncementController::class, 'organizerView'])->name('organizer.announcements.view');

    // Reports
    Route::get('/reports', [ReportsController::class, 'organizerIndex'])->name('organizer.reports');
    Route::post('/reports/generate', [ReportsController::class, 'organizerGenerate'])->name('organizer.reports.generate');
    Route::get('/reports/export/pdf', [ReportsController::class, 'organizerExportPDF'])->name('organizer.reports.export-pdf');
    Route::get('/reports/export/excel', [ReportsController::class, 'organizerExportExcel'])->name('organizer.reports.export-excel');

    // Additional routes for navigation
    Route::get('/media', [MediaGalleryController::class, 'organizerIndex'])->name('organizer.media');
    Route::get('/notifications', [NotificationController::class, 'organizerIndex'])->name('organizer.notifications');
    Route::get('/wishlist', [WishlistController::class, 'organizerIndex'])->name('organizer.wishlist');

    // Announcements with proper index route
    Route::get('/announcements/index', [AnnouncementController::class, 'organizerIndex'])->name('organizer.announcements.index');
    Route::resource('announcements', AnnouncementController::class, [
        'names' => [
            'show' => 'organizer.announcements.show',
            'edit' => 'organizer.announcements.edit',
            'destroy' => 'organizer.announcements.destroy',
            'create' => 'organizer.announcements.create',
            'store' => 'organizer.announcements.store',
        ]
    ])->except(['index']);
});

// Participant Routes
Route::middleware(['auth', 'role:participant,organizer,admin'])->prefix('participant')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'participantDashboardPage'])->name('participant.dashboard');

    // Browse Events
    Route::get('/browse-events', [EventController::class, 'participantBrowse'])->name('participant.browse-events');
    Route::get('/events/{event}/details', [EventController::class, 'participantViewDetails'])->name('participant.events.details');
    Route::post('/events/{event}/register', [RegistrationController::class, 'participantRegister'])->name('participant.events.register');

    // My Registrations
    Route::get('/my-registrations', [RegistrationController::class, 'participantRegistrations'])->name('participant.registrations');
    Route::post('/registrations/{registration}/cancel', [RegistrationController::class, 'participantCancel'])->name('participant.registrations.cancel');
    Route::get('/registrations/{registration}/details', [RegistrationController::class, 'participantViewDetails'])->name('participant.registrations.details');

    // Certificates
    Route::get('/certificates', [CertificateController::class, 'participantIndex'])->name('participant.certificates');
    Route::get('/certificates/{certificate}/download', [CertificateController::class, 'participantDownload'])->name('participant.certificates.download');
    Route::get('/certificates/view', [CertificateController::class, 'participantView'])->name('participant.certificates.view');

    // Feedback
    Route::get('/feedback', [FeedbackController::class, 'participantIndex'])->name('participant.feedback');
    Route::post('/feedback', [FeedbackController::class, 'participantSubmit'])->name('participant.feedback.submit');
    Route::get('/feedback/{feedback}/edit', [FeedbackController::class, 'participantEdit'])->name('participant.feedback.edit');
    Route::delete('/feedback/{feedback}', [FeedbackController::class, 'participantDelete'])->name('participant.feedback.delete');

    // Event History
    Route::get('/history', [EventController::class, 'participantHistory'])->name('participant.history');
    Route::get('/history/past-events', [EventController::class, 'participantPastEvents'])->name('participant.history.past-events');

    // Bookmarks (Saved Events)
    Route::get('/bookmarks', [WishlistController::class, 'participantBookmarks'])->name('participant.bookmarks');
    Route::post('/bookmarks/{event}', [WishlistController::class, 'participantAddBookmark'])->name('participant.bookmarks.add');
    Route::delete('/bookmarks/{event}', [WishlistController::class, 'participantDeleteBookmark'])->name('participant.bookmarks.delete');
    Route::get('/bookmarks/view', [WishlistController::class, 'participantViewBookmarks'])->name('participant.bookmarks.view');

    // Saved Media
    Route::get('/saved-media', [WishlistController::class, 'participantSavedMedia'])->name('participant.saved-media');
    Route::get('/saved-media/view', [WishlistController::class, 'participantViewSavedMedia'])->name('participant.saved-media.view');
    Route::delete('/saved-media/{media}', [WishlistController::class, 'participantDeleteSavedMedia'])->name('participant.saved-media.delete');
});


