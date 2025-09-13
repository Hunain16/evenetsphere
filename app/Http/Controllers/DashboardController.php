<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\Feedback;
use App\Models\Announcement;
use App\Models\MediaGallery;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->canOrganizeEvents()) {
            return redirect()->route('organizer.dashboard');
        } else {
            return redirect()->route('participant.dashboard');
        }
    }

    private function participantDashboard()
    {
        $user = auth()->user();

        // Debug: Log user information
        \Log::info('Participant Dashboard - User ID: ' . $user->id . ', Role: ' . $user->role);

        // Initialize all variables with empty collections to prevent errors
        $registrations = collect();
        $upcomingEvents = collect();
        $attendanceHistory = collect();
        $recentCertificates = collect();
        $announcements = collect();
        $recentImages = collect();
        $featuredImages = collect();

        $stats = [
            'total_registrations' => 0,
            'upcoming_events' => 0,
            'attended_events' => 0,
            'certificates_earned' => 0,
            'wishlist_count' => 0,
        ];

        // For now, let's use a very simple approach to avoid the null reference error
        // We'll build this up gradually once we identify the issue

        try {
            // Simple direct queries without relationships for now
            $stats = [
                'total_registrations' => DB::table('registrations')->where('user_id', $user->id)->count(),
                'upcoming_events' => 0,
                'attended_events' => DB::table('attendance')->where('user_id', $user->id)->where('attended', true)->count(),
                'certificates_earned' => DB::table('certificates')->where('user_id', $user->id)->whereNotNull('issued_at')->count(),
                'wishlist_count' => DB::table('wishlists')->where('user_id', $user->id)->count(),
            ];

            \Log::info('Participant Dashboard Stats: ', $stats);

        } catch (\Exception $e) {
            \Log::error('Database query error: ' . $e->getMessage());
            // Keep default empty stats
        }

        // Get recent gallery images from events user is registered for
        try {
            $userEventIds = DB::table('registrations')
                ->where('user_id', $user->id)
                ->where('status', 'approved')
                ->pluck('event_id');

            $recentImages = MediaGallery::whereIn('event_id', $userEventIds)
                ->where('status', 'approved')
                ->where('file_type', 'like', 'image%')
                ->with(['event', 'uploadedBy'])
                ->latest()
                ->limit(8)
                ->get();
        } catch (\Exception $e) {
            \Log::error('Error fetching recent images: ' . $e->getMessage());
        }

        // Get featured images from all events
        try {
            $featuredImages = MediaGallery::where('status', 'approved')
                ->where('is_featured', true)
                ->where('file_type', 'like', 'image%')
                ->with(['event', 'uploadedBy'])
                ->latest()
                ->limit(6)
                ->get();
        } catch (\Exception $e) {
            \Log::error('Error fetching featured images: ' . $e->getMessage());
        }

        return view('dashboard.participant', compact(
            'registrations', 'upcomingEvents', 'attendanceHistory',
            'recentCertificates', 'announcements', 'stats', 'recentImages', 'featuredImages'
        ));
    }



    /**
     * Organizer dashboard for /organizer/dashboard route
     */
    public function organizerDashboardPage()
    {
        $user = auth()->user();

        // Ensure user can organize events
        if (!$user->canOrganizeEvents()) {
            abort(403, 'Access denied. You do not have permission to access the organizer dashboard.');
        }

        try {
            // Get organizer's events categorized by status
            $upcomingEvents = Event::where('organizer_id', $user->id)
                ->where('event_date', '>', now())
                ->where('status', 'published')
                ->orderBy('event_date', 'asc')
                ->get();

            $ongoingEvents = Event::where('organizer_id', $user->id)
                ->where('event_date', '=', now()->toDateString())
                ->where('status', 'published')
                ->orderBy('event_date', 'desc')
                ->get();

            $completedEvents = Event::where('organizer_id', $user->id)
                ->where('event_date', '<', now()->toDateString())
                ->where('status', 'published')
                ->orderBy('event_date', 'desc')
                ->get();

            // Get all events for backward compatibility
            $myEvents = Event::where('organizer_id', $user->id)
                ->orderBy('event_date', 'desc')
                ->take(5)
                ->get();

            // Get recent registrations for organizer's events
            $recentRegistrations = Registration::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })
                ->with(['user', 'event'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // Get recent activity (combine different activities)
            $recentActivity = collect();

            // Add recent registrations as activities
            foreach ($recentRegistrations as $registration) {
                $recentActivity->push((object) [
                    'icon' => 'user-plus',
                    'title' => 'New Registration',
                    'description' => $registration->user->name . ' registered for ' . $registration->event->title,
                    'time' => $registration->created_at,
                    'type' => 'registration'
                ]);
            }

            // Add recent events as activities
            foreach ($myEvents->take(3) as $event) {
                $recentActivity->push((object) [
                    'icon' => 'calendar-plus',
                    'title' => 'Event Created',
                    'description' => 'Created event: ' . $event->title,
                    'time' => $event->created_at,
                    'type' => 'event'
                ]);
            }

            // Sort by time and take latest 10
            $recentActivity = $recentActivity->sortByDesc('time')->take(10);

            // Generate chart data for the last 6 months
            $chartData = $this->generateOrganizerChartData($user);

            $stats = [
                'my_events' => Event::where('organizer_id', $user->id)->count(),
                'total_events' => Event::where('organizer_id', $user->id)->count(),
                'upcoming_events' => $upcomingEvents->count(),
                'ongoing_events' => $ongoingEvents->count(),
                'completed_events' => $completedEvents->count(),
                'total_registrations' => Registration::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })->count(),
                'avg_rating' => round(Feedback::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })->avg('rating') ?? 0, 1),
                'total_feedback' => Feedback::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })->count(),
                'certificates_issued' => Certificate::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })->whereNotNull('issued_at')->count(),
            ];

            // Get recent images from organizer's events
            $recentImages = MediaGallery::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })
                ->where('status', 'approved')
                ->where('file_type', 'like', 'image%')
                ->with(['event', 'uploadedBy'])
                ->latest()
                ->limit(8)
                ->get();

            // Get featured images from organizer's events
            $featuredImages = MediaGallery::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })
                ->where('status', 'approved')
                ->where('is_featured', true)
                ->where('file_type', 'like', 'image%')
                ->with(['event', 'uploadedBy'])
                ->latest()
                ->limit(6)
                ->get();

            // Get media statistics for organizer
            $mediaStats = [
                'total_media' => MediaGallery::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })->count(),
                'approved_media' => MediaGallery::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })->where('status', 'approved')->count(),
                'pending_media' => MediaGallery::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })->where('status', 'pending')->count(),
                'featured_media' => MediaGallery::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })->where('is_featured', true)->count(),
            ];

            return view('organizer.dashboard', compact(
                'myEvents', 'upcomingEvents', 'ongoingEvents', 'completedEvents',
                'recentRegistrations', 'stats', 'recentActivity', 'chartData',
                'recentImages', 'featuredImages', 'mediaStats'
            ));
        } catch (\Exception $e) {
            \Log::error('Organizer Dashboard Error: ' . $e->getMessage());
            return redirect()->route('dashboard')->with('error', 'Unable to load organizer dashboard.');
        }
    }

    /**
     * Generate chart data for organizer dashboard
     */
    private function generateOrganizerChartData($user)
    {
        $months = [];
        $registrations = [];
        $events = [];
        $attendance = [];

        // Get data for the last 6 months
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();

            $months[] = $date->format('M Y');

            // Count events created in this month
            $eventCount = Event::where('organizer_id', $user->id)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();
            $events[] = $eventCount;

            // Count registrations for organizer's events in this month
            $registrationCount = Registration::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();
            $registrations[] = $registrationCount;

            // Count attendance using the attendance table
            $attendanceCount = Attendance::whereHas('event', function ($query) use ($user, $monthStart, $monthEnd) {
                    $query->where('organizer_id', $user->id)
                          ->whereBetween('event_date', [$monthStart, $monthEnd]);
                })
                ->where('attended', true)
                ->count();
            $attendance[] = $attendanceCount;
        }

        return [
            'labels' => $months,
            'events' => $events,
            'registrations' => $registrations,
            'attendance' => $attendance,
        ];
    }

    public function adminDashboard()
    {
        $user = auth()->user();

        // Ensure user is admin
        if (!$user->isAdmin()) {
            abort(403, 'Access denied. You do not have permission to access the admin dashboard.');
        }

        // Overall system statistics
        $stats = [
            'total_users' => User::count(),
            'total_events' => Event::count(),
            'total_registrations' => Registration::count(),
            'total_certificates' => Certificate::count(),
            'active_events' => Event::where('status', 'published')
                ->where('event_date', '>', now())
                ->count(),
            'upcoming_events' => Event::where('event_date', '>=', now())
                ->where('event_date', '<=', now()->addDays(7))
                ->count(),
        ];

        // Recent activities
        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();
        $recentEvents = Event::with('organizer')->orderBy('created_at', 'desc')->take(5)->get();
        $recentRegistrations = Registration::with(['user', 'event'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Monthly registration trends (last 6 months)
        $registrationTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $registrationTrends[] = [
                'month' => $month->format('M Y'),
                'count' => Registration::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count()
            ];
        }

        // Event status distribution
        $eventStats = [
            'draft' => Event::where('status', 'draft')->count(),
            'published' => Event::where('status', 'published')->count(),
            'cancelled' => Event::where('status', 'cancelled')->count(),
            'completed' => Event::where('status', 'completed')->count(),
        ];

        // Pending items requiring attention
        $pendingItems = [
            'events' => Event::where('status', 'draft')->count(), // Pending/draft events
            'certificates' => Certificate::whereNull('issued_at')->count(), // Pending certificates (not yet issued)
            'feedback' => Feedback::pending()->count(), // Pending feedback
            'recent_registrations' => Registration::where('created_at', '>=', now()->subDays(7))->count(),
            'upcoming_events' => Event::where('event_date', '>=', now())
                ->where('event_date', '<=', now()->addDays(7))
                ->count(),
        ];

        return view('dashboard.admin', compact(
            'stats', 'recentUsers', 'recentEvents', 'recentRegistrations',
            'registrationTrends', 'eventStats', 'pendingItems'
        ));
    }

    /**
     * Participant dashboard for /participant/dashboard route
     */
    public function participantDashboardPage()
    {
        return $this->participantDashboard();
    }
}
