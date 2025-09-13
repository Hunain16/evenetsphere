<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(Request $request)
    {
        $query = User::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('enrollment_no', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        $roles = ['visitor', 'participant', 'organizer', 'admin'];

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function show(User $user)
    {
        $user->load(['registrations.event', 'organizedEvents', 'certificates', 'feedback']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = ['visitor', 'participant', 'organizer', 'admin'];
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'mobile' => 'required|string|max:15|unique:users,mobile,' . $user->id,
            'department' => 'required|string|max:100',
            'enrollment_no' => 'required|string|max:50|unique:users,enrollment_no,' . $user->id,
            'role' => 'required|in:visitor,participant,organizer,admin',
            'is_active' => 'boolean',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'department' => $request->department,
            'enrollment_no' => $request->enrollment_no,
            'role' => $request->role,
            'is_active' => $request->boolean('is_active'),
        ]);

        // Update Spatie role
        $user->syncRoles([$request->role]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully!');
    }

    public function destroy(User $user)
    {
        // Prevent deleting the current admin user
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully!');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "User {$status} successfully!");
    }

    public function create()
    {
        $roles = ['visitor', 'participant', 'organizer', 'admin'];
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'mobile' => 'required|string|max:15|unique:users',
            'department' => 'required|string|max:100',
            'enrollment_no' => 'required|string|max:50|unique:users',
            'role' => 'required|in:visitor,participant,organizer,admin',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'department' => $request->department,
            'enrollment_no' => $request->enrollment_no,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Assign Spatie role
        $user->assignRole($request->role);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully!');
    }

    /**
     * Assign role to user
     */
    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:visitor,participant,organizer,admin',
        ]);

        $user->update(['role' => $request->role]);
        $user->syncRoles([$request->role]);

        return back()->with('success', 'Role assigned successfully!');
    }

    /**
     * Show user events
     */
    public function userEvents(User $user)
    {
        $events = $user->organizedEvents()->with(['registrations', 'attendance'])->paginate(10);
        return view('admin.users.events', compact('user', 'events'));
    }

    /**
     * Show user registrations
     */
    public function userRegistrations(User $user)
    {
        $registrations = $user->registrations()->with(['event', 'attendance'])->paginate(10);
        return view('admin.users.registrations', compact('user', 'registrations'));
    }

    /**
     * Force delete user
     */
    public function forceDelete(User $user)
    {
        // Prevent deleting the current admin user
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Delete related records first
        $user->registrations()->delete();
        $user->attendance()->delete();
        $user->certificates()->delete();
        $user->feedback()->delete();
        $user->organizedEvents()->update(['organizer_id' => null]);

        $user->forceDelete();
        return redirect()->route('admin.users.index')->with('success', 'User permanently deleted!');
    }

    /**
     * Show all organizers
     */
    public function organizers()
    {
        $organizers = User::where('role', 'organizer')
            ->withCount(['organizedEvents', 'organizedEvents as completed_events_count' => function($query) {
                $query->where('status', 'completed');
            }])
            ->with(['organizedEvents' => function($query) {
                $query->latest()->take(3);
            }])
            ->paginate(15);

        return view('admin.organizers.index', compact('organizers'));
    }

    /**
     * Show organizer details
     */
    public function organizerDetails(User $user)
    {
        if ($user->role !== 'organizer') {
            abort(404, 'Organizer not found');
        }

        $user->load(['organizedEvents.registrations', 'organizedEvents.attendance']);

        $stats = [
            'total_events' => $user->organizedEvents->count(),
            'completed_events' => $user->organizedEvents->where('status', 'completed')->count(),
            'total_registrations' => $user->organizedEvents->sum(function($event) {
                return $event->registrations->count();
            }),
            'total_attendance' => $user->organizedEvents->sum(function($event) {
                return $event->attendance->count();
            }),
        ];

        $recentEvents = $user->organizedEvents()
            ->with(['registrations', 'attendance'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.organizers.show', compact('user', 'stats', 'recentEvents'));
    }

    /**
     * Show organizer details page (alternative method)
     */
    public function showOrganizer($id)
    {
        $organizer = User::where('role', 'organizer')
            ->withCount(['organizedEvents', 'organizedEvents as completed_events_count' => function($query) {
                $query->where('status', 'completed');
            }])
            ->findOrFail($id);

        $events = $organizer->organizedEvents()
            ->withCount(['registrations', 'attendance'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalRegistrations = $events->sum('registrations_count');
        $publishedEvents = $events->where('status', 'published')->count();
        $completedEvents = $events->where('status', 'completed')->count();
        $avgRegistrations = $events->count() > 0 ? round($totalRegistrations / $events->count(), 1) : 0;
        $successRate = $events->count() > 0 ? round(($completedEvents / $events->count()) * 100, 1) : 0;

        return view('admin.organizers.show', compact(
            'organizer',
            'events',
            'totalRegistrations',
            'publishedEvents',
            'completedEvents',
            'avgRegistrations',
            'successRate'
        ));
    }
}
