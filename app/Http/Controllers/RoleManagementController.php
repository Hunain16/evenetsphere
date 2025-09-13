<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\RoleChangeLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RoleManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Show role management dashboard
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Apply filters
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereNull('suspended_at');
            } elseif ($request->status === 'suspended') {
                $query->whereNotNull('suspended_at');
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('enrollment_number', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        // Statistics
        $stats = [
            'total_users' => User::count(),
            'students' => User::where('role', 'student')->count(),
            'organizers' => User::where('role', 'organizer')->count(),
            'admins' => User::where('role', 'admin')->count(),
            'suspended' => User::whereNotNull('suspended_at')->count(),
            'recent_changes' => RoleChangeLog::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        // Recent role changes
        $recentChanges = RoleChangeLog::with(['user', 'changedBy'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('role-management.index', compact('users', 'stats', 'recentChanges'));
    }

    /**
     * Show user details for role management
     */
    public function show(User $user)
    {
        $user->load(['events', 'registrations', 'certificates']);

        // Get role change history
        $roleHistory = RoleChangeLog::with('changedBy')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Get user statistics
        $userStats = [
            'events_organized' => $user->events()->count(),
            'events_attended' => $user->registrations()->whereHas('attendance', function($q) {
                $q->where('attended', true);
            })->count(),
            'certificates_earned' => $user->certificates()->count(),
            'feedback_given' => $user->feedback()->count(),
        ];

        return view('role-management.show', compact('user', 'roleHistory', 'userStats'));
    }

    /**
     * Update user role
     */
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', Rule::in(['student', 'organizer', 'admin'])],
            'reason' => 'required|string|max:500',
        ]);

        $oldRole = $user->role;
        $newRole = $request->role;

        if ($oldRole === $newRole) {
            return redirect()->back()->with('error', 'User already has this role.');
        }

        // Prevent self-demotion from admin
        if (auth()->id() === $user->id && $oldRole === 'admin' && $newRole !== 'admin') {
            return redirect()->back()->with('error', 'You cannot change your own admin role.');
        }

        DB::transaction(function() use ($user, $oldRole, $newRole, $request) {
            // Update user role
            $user->update(['role' => $newRole]);

            // Log the change
            RoleChangeLog::create([
                'user_id' => $user->id,
                'old_role' => $oldRole,
                'new_role' => $newRole,
                'reason' => $request->reason,
                'changed_by' => auth()->id(),
            ]);
        });

        return redirect()->back()->with('success', "User role updated from {$oldRole} to {$newRole} successfully.");
    }

    /**
     * Suspend user
     */
    public function suspend(Request $request, User $user)
    {
        $request->validate([
            'suspension_reason' => 'required|string|max:500',
            'suspension_duration' => 'nullable|integer|min:1|max:365', // days
        ]);

        if ($user->suspended_at) {
            return redirect()->back()->with('error', 'User is already suspended.');
        }

        // Prevent self-suspension
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'You cannot suspend yourself.');
        }

        $suspensionEnd = $request->suspension_duration
            ? now()->addDays($request->suspension_duration)
            : null; // Indefinite suspension

        $user->update([
            'suspended_at' => now(),
            'suspended_until' => $suspensionEnd,
            'suspension_reason' => $request->suspension_reason,
            'suspended_by' => auth()->id(),
        ]);

        // Log the action
        RoleChangeLog::create([
            'user_id' => $user->id,
            'old_role' => $user->role,
            'new_role' => $user->role,
            'action' => 'suspended',
            'reason' => $request->suspension_reason,
            'changed_by' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'User suspended successfully.');
    }

    /**
     * Unsuspend user
     */
    public function unsuspend(User $user)
    {
        if (!$user->suspended_at) {
            return redirect()->back()->with('error', 'User is not suspended.');
        }

        $user->update([
            'suspended_at' => null,
            'suspended_until' => null,
            'suspension_reason' => null,
            'suspended_by' => null,
        ]);

        // Log the action
        RoleChangeLog::create([
            'user_id' => $user->id,
            'old_role' => $user->role,
            'new_role' => $user->role,
            'action' => 'unsuspended',
            'reason' => 'Suspension lifted by admin',
            'changed_by' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'User unsuspended successfully.');
    }

    /**
     * Delete user (soft delete)
     */
    public function destroy(Request $request, User $user)
    {
        $request->validate([
            'deletion_reason' => 'required|string|max:500',
        ]);

        // Prevent self-deletion
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'You cannot delete yourself.');
        }

        // Prevent deletion of other admins (unless super admin)
        if ($user->role === 'admin' && !auth()->user()->isSuperAdmin()) {
            return redirect()->back()->with('error', 'You cannot delete other administrators.');
        }

        // Log the action before deletion
        RoleChangeLog::create([
            'user_id' => $user->id,
            'old_role' => $user->role,
            'new_role' => null,
            'action' => 'deleted',
            'reason' => $request->deletion_reason,
            'changed_by' => auth()->id(),
        ]);

        // Soft delete the user
        $user->delete();

        return redirect()->route('role-management.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Bulk role update
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'action' => 'required|in:promote_to_organizer,demote_to_student,suspend,unsuspend',
            'reason' => 'required|string|max:500',
        ]);

        $userIds = $request->user_ids;
        $action = $request->action;
        $reason = $request->reason;

        // Prevent bulk action on self
        if (in_array(auth()->id(), $userIds)) {
            return redirect()->back()->with('error', 'You cannot perform bulk actions on yourself.');
        }

        $count = 0;

        DB::transaction(function() use ($userIds, $action, $reason, &$count) {
            foreach ($userIds as $userId) {
                $user = User::find($userId);
                if (!$user) continue;

                switch ($action) {
                    case 'promote_to_organizer':
                        if ($user->role === 'student') {
                            $oldRole = $user->role;
                            $user->update(['role' => 'organizer']);
                            $this->logRoleChange($user, $oldRole, 'organizer', $reason);
                            $count++;
                        }
                        break;

                    case 'demote_to_student':
                        if ($user->role === 'organizer') {
                            $oldRole = $user->role;
                            $user->update(['role' => 'student']);
                            $this->logRoleChange($user, $oldRole, 'student', $reason);
                            $count++;
                        }
                        break;

                    case 'suspend':
                        if (!$user->suspended_at) {
                            $user->update([
                                'suspended_at' => now(),
                                'suspension_reason' => $reason,
                                'suspended_by' => auth()->id(),
                            ]);
                            $this->logRoleChange($user, $user->role, $user->role, $reason, 'suspended');
                            $count++;
                        }
                        break;

                    case 'unsuspend':
                        if ($user->suspended_at) {
                            $user->update([
                                'suspended_at' => null,
                                'suspended_until' => null,
                                'suspension_reason' => null,
                                'suspended_by' => null,
                            ]);
                            $this->logRoleChange($user, $user->role, $user->role, $reason, 'unsuspended');
                            $count++;
                        }
                        break;
                }
            }
        });

        return redirect()->back()->with('success', "Bulk action completed successfully. {$count} users affected.");
    }

    /**
     * Export users data
     */
    public function export(Request $request)
    {
        $query = User::query();

        // Apply same filters as index
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereNull('suspended_at');
            } elseif ($request->status === 'suspended') {
                $query->whereNotNull('suspended_at');
            }
        }

        $users = $query->get();

        // Generate CSV
        $filename = 'users_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, [
                'ID', 'Name', 'Email', 'Role', 'Department', 'Enrollment Number',
                'Status', 'Created At', 'Suspended At', 'Suspension Reason'
            ]);

            // CSV data
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->role,
                    $user->department,
                    $user->enrollment_number,
                    $user->suspended_at ? 'Suspended' : 'Active',
                    $user->created_at->format('Y-m-d H:i:s'),
                    $user->suspended_at ? $user->suspended_at->format('Y-m-d H:i:s') : '',
                    $user->suspension_reason ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Helper method to log role changes
     */
    private function logRoleChange($user, $oldRole, $newRole, $reason, $action = 'role_changed')
    {
        RoleChangeLog::create([
            'user_id' => $user->id,
            'old_role' => $oldRole,
            'new_role' => $newRole,
            'action' => $action,
            'reason' => $reason,
            'changed_by' => auth()->id(),
        ]);
    }
}
