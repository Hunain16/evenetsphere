<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Attendance;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Apply role middleware only to non-admin methods
        $this->middleware('role:organizer,admin')->except(['adminIndex', 'adminShow']);
    }

    /**
     * Show attendance overview for organizers
     */
    public function organizerIndex(Request $request)
    {
        $user = auth()->user();

        // Get events organized by this user
        $query = Event::with(['organizer', 'registrations', 'attendance'])
            ->withCount(['registrations', 'attendance']);

        // If not admin, only show user's events
        if (!$user->isAdmin()) {
            $query->where('organizer_id', $user->id);
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $events = $query->orderBy('event_date', 'desc')->paginate(15);

        // Calculate statistics
        $stats = [
            'total_events' => $user->isAdmin() ? Event::count() : Event::where('organizer_id', $user->id)->count(),
            'events_with_attendance' => $user->isAdmin() ?
                Event::whereHas('attendance')->count() :
                Event::where('organizer_id', $user->id)->whereHas('attendance')->count(),
            'total_registrations' => $user->isAdmin() ?
                \App\Models\Registration::count() :
                \App\Models\Registration::whereHas('event', function($q) use ($user) {
                    $q->where('organizer_id', $user->id);
                })->count(),
            'total_attendance' => $user->isAdmin() ?
                \App\Models\Attendance::where('attended', true)->count() :
                \App\Models\Attendance::whereHas('event', function($q) use ($user) {
                    $q->where('organizer_id', $user->id);
                })->where('attended', true)->count(),
        ];

        return view('attendance.organizer-index', compact('events', 'stats'));
    }

    /**
     * Show all attendance records (for admins)
     */
    public function adminIndex(Request $request)
    {
        $user = auth()->user();

        // Build query based on user role
        $query = Attendance::with(['user', 'event']);

        // If organizer, only show attendance for their events
        if ($user->canOrganizeEvents() && !$user->isAdmin()) {
            $query->whereHas('event', function ($q) use ($user) {
                $q->where('organizer_id', $user->id);
            });
        }

        // Apply filters
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'present') {
                $query->where('attended', true);
            } else {
                $query->where('attended', false);
            }
        }

        if ($request->filled('date_from')) {
            $query->whereDate('check_in_time', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('check_in_time', '<=', $request->date_to);
        }

        // Search by user name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $attendances = $query->orderBy('check_in_time', 'desc')->paginate(20);

        // Get events with relationships for the admin view
        $events = Event::with(['organizer', 'registrations', 'attendance'])
            ->withCount(['registrations', 'attendance'])
            ->orderBy('event_date', 'desc')
            ->paginate(15);

        // Calculate statistics
        $stats = [
            'total_events' => Event::count(),
            'events_with_attendance' => Event::whereHas('attendance')->count(),
            'total_registrations' => \App\Models\Registration::count(),
            'total_attendance' => \App\Models\Attendance::where('attended', true)->count(),
        ];

        return view('admin.attendance.index', compact('attendances', 'events', 'stats'));
    }

    /**
     * Admin view of specific event attendance
     */
    public function adminShow(Event $event)
    {
        $registrations = $event->registrations()
            ->with(['user', 'attendance'])
            ->where('status', 'registered')
            ->orderBy('created_at')
            ->get();

        $attendanceStats = [
            'total_registered' => $registrations->count(),
            'present' => $registrations->filter(function($reg) {
                return $reg->attendance && $reg->attendance->attended;
            })->count(),
            'absent' => $registrations->filter(function($reg) {
                return !$reg->attendance || !$reg->attendance->attended;
            })->count(),
        ];

        return view('admin.attendance.show', compact('event', 'registrations', 'attendanceStats'));
    }

    /**
     * Show attendance management for an event
     */
    public function index(Event $event, Request $request)
    {
        $this->authorize('manageRegistrations', $event);

        // Get registrations with attendance data
        $query = $event->registrations()
            ->with(['user', 'attendance'])
            ->where('status', 'confirmed');

        // Apply filters
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'present':
                    $query->whereHas('attendance', function($q) {
                        $q->where('attended', true);
                    });
                    break;
                case 'absent':
                    $query->whereDoesntHave('attendance')
                          ->orWhereHas('attendance', function($q) {
                              $q->where('attended', false);
                          });
                    break;
                case 'pending':
                    $query->whereDoesntHave('attendance');
                    break;
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('enrollment_number', 'like', "%{$search}%");
            });
        }

        $registrations = $query->orderBy('created_at')->get();

        // Calculate detailed statistics
        $attendanceStats = [
            'total_registered' => $event->registrations()->where('status', 'confirmed')->count(),
            'present' => $registrations->filter(function($reg) {
                return $reg->attendance && $reg->attendance->attended;
            })->count(),
            'absent' => $registrations->filter(function($reg) {
                return $reg->attendance && !$reg->attendance->attended;
            })->count(),
            'pending' => $registrations->filter(function($reg) {
                return !$reg->attendance;
            })->count(),
        ];

        $attendanceStats['attendance_rate'] = $attendanceStats['total_registered'] > 0
            ? round(($attendanceStats['present'] / $attendanceStats['total_registered']) * 100, 1)
            : 0;

        // Get recent attendance activities
        $recentActivities = $event->attendance()
            ->with(['user', 'markedBy'])
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        return view('attendance.index', compact('event', 'registrations', 'attendanceStats', 'recentActivities'));
    }

    /**
     * Show QR code scanner
     */
    public function scanner(Event $event)
    {
        $this->authorize('manageRegistrations', $event);
        return view('attendance.scanner', compact('event'));
    }

    /**
     * Process QR code scan for attendance
     */
    public function scan(Request $request, Event $event)
    {
        $this->authorize('manageRegistrations', $event);

        $request->validate([
            'qr_data' => 'required|string',
        ]);

        try {
            $qrData = json_decode($request->qr_data, true);

            if (!$qrData || !isset($qrData['registration_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid QR code format'
                ], 400);
            }

            $registration = Registration::with('user')
                ->where('id', $qrData['registration_id'])
                ->where('event_id', $event->id)
                ->where('status', 'confirmed')
                ->first();

            if (!$registration) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration not found or not confirmed'
                ], 404);
            }

            // Check if already marked present
            $existingAttendance = Attendance::where('registration_id', $registration->id)->first();

            if ($existingAttendance) {
                $status = $existingAttendance->attended ? 'present' : 'absent';
                return response()->json([
                    'success' => false,
                    'message' => 'Attendance already recorded for this participant',
                    'user' => $registration->user->name,
                    'status' => $status,
                    'time' => $existingAttendance->check_in_time ? $existingAttendance->check_in_time->format('h:i A') : 'N/A'
                ], 400);
            }

            // Create attendance record (always mark as present when scanned)
            $attendance = Attendance::create([
                'user_id' => $registration->user_id,
                'event_id' => $event->id,
                'registration_id' => $registration->id,
                'attended' => true,
                'check_in_time' => now(),
                'scanned_by' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Attendance recorded successfully',
                'user' => $registration->user->name,
                'status' => 'present',
                'time' => $attendance->check_in_time->format('h:i A')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error processing QR code: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Manual attendance marking
     */
    public function markAttendance(Request $request, Event $event)
    {
        $this->authorize('manageRegistrations', $event);

        $request->validate([
            'registration_id' => 'required|exists:registrations,id',
            'status' => 'required|in:present,absent',
        ]);

        $registration = Registration::where('id', $request->registration_id)
            ->where('event_id', $event->id)
            ->where('status', 'registered')
            ->first();

        if (!$registration) {
            return redirect()->back()->with('error', 'Registration not found.');
        }

        $isPresent = $request->status === 'present';

        // Check if attendance already exists
        $attendance = Attendance::where('registration_id', $registration->id)->first();

        if ($attendance) {
            $attendance->update([
                'attended' => $isPresent,
                'check_in_time' => $isPresent ? ($attendance->check_in_time ?? now()) : null,
                'scanned_by' => auth()->id(),
            ]);
        } else {
            Attendance::create([
                'user_id' => $registration->user_id,
                'event_id' => $event->id,
                'registration_id' => $registration->id,
                'attended' => $isPresent,
                'check_in_time' => $isPresent ? now() : null,
                'scanned_by' => auth()->id(),
            ]);
        }

        return redirect()->back()->with('success', 'Attendance updated successfully.');
    }

    /**
     * Mark check-out for a participant
     */
    public function checkOut(Request $request, Event $event, Attendance $attendance)
    {
        $this->authorize('manageRegistrations', $event);

        if ($attendance->event_id !== $event->id) {
            return redirect()->back()->with('error', 'Invalid attendance record.');
        }

        if ($attendance->check_out_time) {
            return redirect()->back()->with('error', 'Participant already checked out.');
        }

        $attendance->update([
            'check_out_time' => now(),
            'status' => 'checked_out',
        ]);

        return redirect()->back()->with('success', 'Check-out recorded successfully.');
    }

    /**
     * Export attendance report
     */
    public function export(Event $event)
    {
        $this->authorize('manageRegistrations', $event);

        $attendanceData = $event->registrations()
            ->with(['user', 'attendance'])
            ->where('status', 'registered')
            ->get()
            ->map(function ($registration) {
                $attendanceStatus = 'absent';
                if ($registration->attendance) {
                    $attendanceStatus = $registration->attendance->attended ? 'present' : 'absent';
                }

                return [
                    'Name' => $registration->user->name,
                    'Email' => $registration->user->email,
                    'Department' => $registration->user->department ?? 'N/A',
                    'Enrollment No' => $registration->user->enrollment_no ?? 'N/A',
                    'Registration Date' => $registration->created_at ? $registration->created_at->format('Y-m-d H:i:s') : 'Unknown',
                    'Attendance Status' => $attendanceStatus,
                    'Check-in Time' => $registration->attendance && $registration->attendance->check_in_time
                        ? $registration->attendance->check_in_time->format('Y-m-d H:i:s') : '',
                    'Check-out Time' => $registration->attendance && $registration->attendance->check_out_time
                        ? $registration->attendance->check_out_time->format('Y-m-d H:i:s') : '',
                    'Duration' => $registration->attendance ? $registration->attendance->duration : '',
                ];
            });

        $filename = 'attendance_' . $event->title . '_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($attendanceData) {
            $file = fopen('php://output', 'w');

            // Add CSV headers
            if ($attendanceData->isNotEmpty()) {
                fputcsv($file, array_keys($attendanceData->first()));
            }

            // Add data rows
            foreach ($attendanceData as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get attendance statistics for dashboard
     */
    public function getStats(Event $event)
    {
        $this->authorize('manageRegistrations', $event);

        $stats = [
            'total_registered' => $event->registrations()->where('status', 'registered')->count(),
            'present' => $event->attendance()->where('attended', true)->count(),
            'late' => 0, // Late status not supported with boolean field
            'absent' => $event->registrations()->where('status', 'registered')
                ->whereDoesntHave('attendance')->count() +
                $event->attendance()->where('attended', false)->count(),
            'checked_out' => $event->attendance()->whereNotNull('check_out_time')->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Mark attendance for a registration (Admin)
     */
    public function adminMarkAttendance(Registration $registration)
    {
        // Check if attendance already exists
        if ($registration->attendance) {
            return response()->json([
                'success' => false,
                'message' => 'Attendance already marked for this participant'
            ]);
        }

        // Create attendance record
        $attendance = Attendance::create([
            'event_id' => $registration->event_id,
            'user_id' => $registration->user_id,
            'registration_id' => $registration->id,
            'marked_by' => auth()->id(),
            'marked_at' => now(),
            'attendance_method' => 'manual_admin',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Attendance marked successfully',
            'attendance' => $attendance
        ]);
    }
}
