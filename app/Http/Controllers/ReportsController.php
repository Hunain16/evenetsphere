<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\User;
use App\Models\Registration;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\Feedback;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Apply role middleware only to non-admin methods
        $this->middleware('role:organizer,admin')->except(['adminReports', 'adminIndex', 'organizerReports', 'eventReports', 'registrationReports', 'exportReport']);
    }

    /**
     * Display organizer reports dashboard
     */
    public function organizerIndex(Request $request)
    {
        $user = auth()->user();
        $dateRange = $request->get('date_range', '30'); // Default 30 days
        $startDate = now()->subDays($dateRange);

        // Get organizer's events data
        $events = Event::where('organizer_id', $user->id)
            ->with(['registrations', 'attendance'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate statistics
        $stats = [
            'total_events' => $events->count(),
            'published_events' => $events->where('status', 'published')->count(),
            'total_registrations' => $events->sum(function($event) {
                return $event->registrations->count();
            }),
            'total_attendance' => $events->sum(function($event) {
                return $event->attendance->where('attended', true)->count();
            }),
            'avg_attendance_rate' => $events->count() > 0 ?
                $events->avg(function($event) {
                    $registered = $event->registrations->count();
                    $attended = $event->attendance->where('attended', true)->count();
                    return $registered > 0 ? ($attended / $registered) * 100 : 0;
                }) : 0,
        ];

        // Recent events performance
        $recentEvents = $events->take(10);

        return view('organizer.reports.index', compact('stats', 'recentEvents', 'dateRange'));
    }

    /**
     * Display analytics dashboard
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $dateRange = $request->get('date_range', '30'); // Default 30 days
        $startDate = now()->subDays($dateRange);
        
        // Build base queries based on user role
        $eventQuery = Event::query();
        $registrationQuery = Registration::query();
        $attendanceQuery = Attendance::query();
        
        if (!$user->isAdmin()) {
            $eventQuery->where('organizer_id', $user->id);
            $registrationQuery->whereHas('event', function($q) use ($user) {
                $q->where('organizer_id', $user->id);
            });
            $attendanceQuery->whereHas('event', function($q) use ($user) {
                $q->where('organizer_id', $user->id);
            });
        }

        // Key Performance Indicators
        $kpis = [
            'total_events' => $eventQuery->count(),
            'active_events' => $eventQuery->where('status', 'published')->count(),
            'total_registrations' => $registrationQuery->count(),
            'total_attendance' => $attendanceQuery->where('attended', true)->count(),
            'total_certificates' => Certificate::whereHas('event', function($q) use ($user) {
                if (!$user->isAdmin()) {
                    $q->where('organizer_id', $user->id);
                }
            })->where('status', 'issued')->count(),
            'avg_attendance_rate' => $this->calculateAttendanceRate($user),
        ];

        // Registration trends (last 30 days)
        $registrationTrends = $this->getRegistrationTrends($user, $startDate);
        
        // Event performance
        $eventPerformance = $this->getEventPerformance($user);
        
        // Category distribution
        $categoryStats = $this->getCategoryStats($user);
        
        // Recent activity
        $recentActivity = $this->getRecentActivity($user);
        
        // Top performing events
        $topEvents = $this->getTopEvents($user);

        return view('reports.index', compact(
            'kpis', 'registrationTrends', 'eventPerformance', 
            'categoryStats', 'recentActivity', 'topEvents', 'dateRange'
        ));
    }

    /**
     * Show detailed event report
     */
    public function show(Event $event)
    {
        $user = auth()->user();
        
        // Check permissions
        if (!$user->isAdmin() && $event->organizer_id !== $user->id) {
            abort(403);
        }

        // Event statistics
        $stats = [
            'total_registrations' => $event->registrations()->count(),
            'confirmed_registrations' => $event->registrations()->where('status', 'registered')->count(),
            'total_attendance' => $event->attendance()->where('attended', true)->count(),
            'certificates_issued' => $event->certificates()->where('status', 'issued')->count(),
            'average_rating' => $event->feedback()->approved()->avg('rating') ?? 0,
            'total_feedback' => $event->feedback()->approved()->count(),
        ];

        // Calculate rates
        $stats['attendance_rate'] = $stats['confirmed_registrations'] > 0 
            ? round(($stats['total_attendance'] / $stats['confirmed_registrations']) * 100, 1) 
            : 0;
        
        $stats['certificate_rate'] = $stats['total_attendance'] > 0 
            ? round(($stats['certificates_issued'] / $stats['total_attendance']) * 100, 1) 
            : 0;

        // Registration timeline
        $registrationTimeline = $event->registrations()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Department breakdown
        $departmentStats = $event->registrations()
            ->join('users', 'registrations.user_id', '=', 'users.id')
            ->selectRaw('users.department, COUNT(*) as count')
            ->groupBy('users.department')
            ->get();

        // Feedback summary
        $feedbackStats = $event->feedback()
            ->approved()
            ->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->get();

        return view('reports.show', compact(
            'event', 'stats', 'registrationTimeline', 
            'departmentStats', 'feedbackStats'
        ));
    }

    /**
     * Export report data
     */
    public function export(Request $request, $format = 'csv')
    {
        $user = auth()->user();
        $type = $request->get('type', 'events'); // events, registrations, attendance
        
        switch ($type) {
            case 'events':
                return $this->exportEvents($user, $format);
            case 'registrations':
                return $this->exportRegistrations($user, $format);
            case 'attendance':
                return $this->exportAttendance($user, $format);
            default:
                abort(400, 'Invalid export type');
        }
    }

    // Private helper methods

    private function calculateAttendanceRate($user)
    {
        $query = Registration::query();
        if (!$user->isAdmin()) {
            $query->whereHas('event', function($q) use ($user) {
                $q->where('organizer_id', $user->id);
            });
        }
        
        $totalRegistrations = $query->where('status', 'registered')->count();
        $totalAttendance = Attendance::whereHas('event', function($q) use ($user) {
            if (!$user->isAdmin()) {
                $q->where('organizer_id', $user->id);
            }
        })->where('attended', true)->count();
        
        return $totalRegistrations > 0 ? round(($totalAttendance / $totalRegistrations) * 100, 1) : 0;
    }

    private function getRegistrationTrends($user, $startDate)
    {
        $query = Registration::query();
        if (!$user->isAdmin()) {
            $query->whereHas('event', function($q) use ($user) {
                $q->where('organizer_id', $user->id);
            });
        }
        
        return $query->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    private function getEventPerformance($user)
    {
        $query = Event::with(['registrations', 'attendance']);
        if (!$user->isAdmin()) {
            $query->where('organizer_id', $user->id);
        }
        
        return $query->get()->map(function($event) {
            $registrations = $event->registrations()->where('status', 'registered')->count();
            $attendance = $event->attendance()->where('attended', true)->count();
            
            return [
                'id' => $event->id,
                'title' => $event->title,
                'date' => $event->event_date,
                'registrations' => $registrations,
                'attendance' => $attendance,
                'attendance_rate' => $registrations > 0 ? round(($attendance / $registrations) * 100, 1) : 0,
                'capacity_utilization' => round(($registrations / $event->max_participants) * 100, 1),
            ];
        })->sortByDesc('attendance_rate')->take(10);
    }

    private function getCategoryStats($user)
    {
        $query = Event::query();
        if (!$user->isAdmin()) {
            $query->where('organizer_id', $user->id);
        }
        
        return $query->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->get();
    }

    private function getRecentActivity($user)
    {
        $activities = collect();
        
        // Recent registrations
        $registrations = Registration::with(['user', 'event'])
            ->whereHas('event', function($q) use ($user) {
                if (!$user->isAdmin()) {
                    $q->where('organizer_id', $user->id);
                }
            })
            ->latest()
            ->take(5)
            ->get()
            ->map(function($reg) {
                return [
                    'type' => 'registration',
                    'message' => "{$reg->user->name} registered for {$reg->event->title}",
                    'time' => $reg->created_at,
                ];
            });
        
        // Recent attendance
        $attendance = Attendance::with(['user', 'event'])
            ->whereHas('event', function($q) use ($user) {
                if (!$user->isAdmin()) {
                    $q->where('organizer_id', $user->id);
                }
            })
            ->latest()
            ->take(5)
            ->get()
            ->map(function($att) {
                return [
                    'type' => 'attendance',
                    'message' => "{$att->user->name} attended {$att->event->title}",
                    'time' => $att->check_in_time,
                ];
            });
        
        return $activities->merge($registrations)
            ->merge($attendance)
            ->sortByDesc('time')
            ->take(10);
    }

    private function getTopEvents($user)
    {
        $query = Event::withCount(['registrations', 'attendance']);
        if (!$user->isAdmin()) {
            $query->where('organizer_id', $user->id);
        }
        
        return $query->orderByDesc('registrations_count')
            ->take(5)
            ->get();
    }

    private function exportEvents($user, $format)
    {
        $query = Event::with(['organizer', 'registrations', 'attendance']);
        if (!$user->isAdmin()) {
            $query->where('organizer_id', $user->id);
        }
        
        $events = $query->get();
        
        if ($format === 'csv') {
            $filename = 'events_report_' . now()->format('Y-m-d_H-i-s') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];
            
            $callback = function() use ($events) {
                $file = fopen('php://output', 'w');
                
                fputcsv($file, [
                    'ID', 'Title', 'Category', 'Date', 'Venue', 'Organizer',
                    'Max Participants', 'Registrations', 'Attendance', 'Status'
                ]);
                
                foreach ($events as $event) {
                    fputcsv($file, [
                        $event->id,
                        $event->title,
                        $event->category,
                        $event->event_date->format('Y-m-d'),
                        $event->venue,
                        $event->organizer->name,
                        $event->max_participants,
                        $event->registrations()->count(),
                        $event->attendance()->where('attended', true)->count(),
                        $event->status
                    ]);
                }
                
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
        
        abort(400, 'Unsupported export format');
    }

    private function exportRegistrations($user, $format)
    {
        // Implementation similar to exportEvents
        return $this->exportEvents($user, $format); // Placeholder
    }

    private function exportAttendance($user, $format)
    {
        // Implementation similar to exportEvents
        return $this->exportEvents($user, $format); // Placeholder
    }

    /**
     * Admin reports dashboard
     */
    public function adminReports()
    {
        $stats = [
            'total_events' => Event::count(),
            'total_registrations' => Registration::count(),
            'total_organizers' => User::where('role', 'organizer')->count(),
            'total_participants' => User::where('role', 'participant')->count(),
        ];

        $monthlyData = collect();
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyData->push([
                'month' => $month->format('M Y'),
                'events' => Event::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'registrations' => Registration::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ]);
        }

        $topEvents = Event::withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->take(10)
            ->get();

        return view('admin.reports.index', compact('stats', 'monthlyData', 'topEvents'));
    }

    /**
     * Admin reports dashboard (alias for adminReports)
     */
    public function adminIndex()
    {
        return $this->adminReports();
    }

    /**
     * Organizer reports
     */
    public function organizerReports()
    {
        $organizers = User::where('role', 'organizer')
            ->withCount(['organizedEvents', 'organizedEvents as completed_events_count' => function($query) {
                $query->where('status', 'completed');
            }])
            ->with(['organizedEvents' => function($query) {
                $query->withCount('registrations');
            }])
            ->get()
            ->map(function($organizer) {
                $totalRegistrations = $organizer->organizedEvents->sum('registrations_count');
                $organizer->total_registrations = $totalRegistrations;
                return $organizer;
            })
            ->sortByDesc('total_registrations');

        return view('admin.reports.organizers', compact('organizers'));
    }

    /**
     * Event reports
     */
    public function eventReports()
    {
        $events = Event::with(['organizer', 'registrations', 'attendance'])
            ->withCount(['registrations', 'attendance'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $categoryStats = Event::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->get();

        $statusStats = Event::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        return view('admin.reports.events', compact('events', 'categoryStats', 'statusStats'));
    }

    /**
     * Show export reports dashboard
     */
    public function exportDashboard()
    {
        $user = auth()->user();

        // Get available report types based on user role
        $reportTypes = [
            'events' => [
                'name' => 'Events Report',
                'description' => 'Comprehensive event data including registrations and attendance',
                'icon' => 'fas fa-calendar-alt',
                'available' => true,
            ],
            'registrations' => [
                'name' => 'Registrations Report',
                'description' => 'User registration data and statistics',
                'icon' => 'fas fa-user-plus',
                'available' => true,
            ],
            'attendance' => [
                'name' => 'Attendance Report',
                'description' => 'Event attendance tracking and analytics',
                'icon' => 'fas fa-user-check',
                'available' => true,
            ],
            'feedback' => [
                'name' => 'Feedback Report',
                'description' => 'User feedback and ratings analysis',
                'icon' => 'fas fa-comments',
                'available' => true,
            ],
            'certificates' => [
                'name' => 'Certificates Report',
                'description' => 'Certificate issuance and distribution data',
                'icon' => 'fas fa-certificate',
                'available' => $user->canOrganizeEvents(),
            ],
            'revenue' => [
                'name' => 'Revenue Report',
                'description' => 'Financial data and revenue analytics',
                'icon' => 'fas fa-dollar-sign',
                'available' => $user->isAdmin(),
            ],
        ];

        return view('reports.export-dashboard', compact('reportTypes'));
    }

    /**
     * Export report data
     */
    public function exportReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:events,registrations,attendance,feedback,certificates,revenue',
            'format' => 'required|in:pdf,excel,csv',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'event_id' => 'nullable|exists:events,id',
        ]);

        $reportType = $request->report_type;
        $format = $request->format;
        $dateFrom = $request->date_from ? Carbon::parse($request->date_from) : now()->subMonth();
        $dateTo = $request->date_to ? Carbon::parse($request->date_to) : now();

        // Generate report data
        $data = $this->generateReportData($reportType, $dateFrom, $dateTo, $request);

        // Export based on format
        switch ($format) {
            case 'pdf':
                return $this->exportToPdf($data, $reportType, $dateFrom, $dateTo);
            case 'excel':
                return $this->exportToExcel($data, $reportType, $dateFrom, $dateTo);
            case 'csv':
                return $this->exportToCsv($data, $reportType, $dateFrom, $dateTo);
        }
    }

    /**
     * Generate report data based on type
     */
    private function generateReportData($reportType, $dateFrom, $dateTo, $request = null)
    {
        $user = auth()->user();

        switch ($reportType) {
            case 'events':
                $query = Event::with(['organizer', 'registrations', 'attendance'])
                    ->whereBetween('event_date', [$dateFrom, $dateTo]);

                if (!$user->isAdmin()) {
                    $query->where('organizer_id', $user->id);
                }

                return $query->get();

            case 'registrations':
                $query = Registration::with(['user', 'event'])
                    ->whereBetween('created_at', [$dateFrom, $dateTo]);

                if (!$user->isAdmin()) {
                    $query->whereHas('event', function($q) use ($user) {
                        $q->where('organizer_id', $user->id);
                    });
                }

                return $query->get();

            case 'attendance':
                $query = Attendance::with(['user', 'event'])
                    ->whereBetween('created_at', [$dateFrom, $dateTo]);

                if (!$user->isAdmin()) {
                    $query->whereHas('event', function($q) use ($user) {
                        $q->where('organizer_id', $user->id);
                    });
                }

                return $query->get();

            case 'feedback':
                $query = Feedback::with(['user', 'event'])
                    ->whereBetween('created_at', [$dateFrom, $dateTo]);

                if (!$user->isAdmin()) {
                    $query->whereHas('event', function($q) use ($user) {
                        $q->where('organizer_id', $user->id);
                    });
                }

                return $query->get();

            case 'certificates':
                $query = Certificate::with(['user', 'event'])
                    ->whereBetween('issued_date', [$dateFrom, $dateTo]);

                if (!$user->isAdmin()) {
                    $query->whereHas('event', function($q) use ($user) {
                        $q->where('organizer_id', $user->id);
                    });
                }

                return $query->get();

            case 'revenue':
                if (!$user->isAdmin()) {
                    abort(403);
                }

                return Registration::with(['event', 'user'])
                    ->whereHas('event', function($q) {
                        $q->where('registration_fee', '>', 0);
                    })
                    ->whereBetween('created_at', [$dateFrom, $dateTo])
                    ->get();

            default:
                return collect();
        }
    }

    /**
     * Export to CSV
     */
    private function exportToCsv($data, $reportType, $dateFrom, $dateTo)
    {
        $filename = "{$reportType}_report_" . $dateFrom->format('Y-m-d') . "_to_" . $dateTo->format('Y-m-d') . ".csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($data, $reportType) {
            $file = fopen('php://output', 'w');

            // Add headers based on report type
            $this->addCsvHeaders($file, $reportType);

            // Add data rows
            foreach ($data as $item) {
                $this->addCsvRow($file, $item, $reportType);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Add CSV headers
     */
    private function addCsvHeaders($file, $reportType)
    {
        switch ($reportType) {
            case 'events':
                fputcsv($file, ['ID', 'Title', 'Date', 'Venue', 'Organizer', 'Registrations', 'Attendance', 'Status']);
                break;
            case 'registrations':
                fputcsv($file, ['ID', 'User Name', 'Email', 'Event', 'Registration Date', 'Status', 'Fee Paid']);
                break;
            case 'attendance':
                fputcsv($file, ['ID', 'User Name', 'Email', 'Event', 'Attended', 'Check-in Time']);
                break;
            case 'feedback':
                fputcsv($file, ['ID', 'User Name', 'Event', 'Rating', 'Comment', 'Date']);
                break;
            case 'certificates':
                fputcsv($file, ['ID', 'User Name', 'Event', 'Certificate Number', 'Issue Date', 'Status']);
                break;
            case 'revenue':
                fputcsv($file, ['ID', 'Event', 'User', 'Amount', 'Date', 'Status']);
                break;
        }
    }

    /**
     * Add CSV row
     */
    private function addCsvRow($file, $item, $reportType)
    {
        switch ($reportType) {
            case 'events':
                fputcsv($file, [
                    $item->id,
                    $item->title,
                    $item->event_date->format('Y-m-d'),
                    $item->venue,
                    $item->organizer->name,
                    $item->registrations->count(),
                    $item->attendance->count(),
                    $item->status,
                ]);
                break;
            case 'registrations':
                fputcsv($file, [
                    $item->id,
                    $item->user->name,
                    $item->user->email,
                    $item->event->title,
                    $item->created_at->format('Y-m-d H:i:s'),
                    $item->status,
                    $item->event->registration_fee ?? 0,
                ]);
                break;
            // Add other cases as needed
        }
    }

    /**
     * Export to Excel (placeholder)
     */
    private function exportToExcel($data, $reportType, $dateFrom, $dateTo)
    {
        // For now, return CSV with .xlsx extension
        // In production, use PhpSpreadsheet
        return $this->exportToCsv($data, $reportType, $dateFrom, $dateTo);
    }

    /**
     * Export to PDF (placeholder)
     */
    private function exportToPdf($data, $reportType, $dateFrom, $dateTo)
    {
        // For now, return a simple text response
        // In production, use DomPDF or similar
        $content = "PDF Report: {$reportType}\nDate Range: {$dateFrom->format('Y-m-d')} to {$dateTo->format('Y-m-d')}\nTotal Records: " . $data->count();

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$reportType}_report.pdf\"",
        ]);
    }
}
