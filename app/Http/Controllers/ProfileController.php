<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Display user's profile
     */
    public function index()
    {
        $user = auth()->user();
        $user->load(['organizedEvents', 'registrations.event', 'certificates', 'wishlists']);

        return view('profile.index', compact('user'));
    }

    public function show()
    {
        $user = auth()->user();
        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'mobile' => 'required|string|max:15|unique:users,mobile,' . $user->id,
            'department' => 'required|string|max:100',
            'enrollment_no' => 'required|string|max:50|unique:users,enrollment_no,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'department' => $request->department,
            'enrollment_no' => $request->enrollment_no,
        ]);

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile.show')->with('success', 'Password changed successfully!');
    }

    public function dashboard()
    {
        $user = auth()->user();

        // Get user statistics based on role
        $stats = [];

        if ($user->isParticipant()) {
            $stats = [
                'registered_events' => $user->registrations()->count(),
                'attended_events' => $user->attendance()->where('attended', true)->count(),
                'certificates' => $user->certificates()->count(),
                'saved_media' => $user->savedMedia()->count(),
            ];
        } elseif ($user->isOrganizer()) {
            $stats = [
                'organized_events' => $user->organizedEvents()->count(),
                'total_registrations' => $user->organizedEvents()->withSum('registrations', 'id')->sum('registrations_sum_id') ?? 0,
                'active_events' => $user->organizedEvents()->where('status', 'published')->count(),
                'completed_events' => $user->organizedEvents()->where('status', 'completed')->count(),
            ];
        } elseif ($user->isAdmin()) {
            $stats = [
                'total_users' => User::count(),
                'total_events' => \App\Models\Event::count(),
                'total_registrations' => \App\Models\Registration::count(),
                'active_events' => \App\Models\Event::where('status', 'published')->count(),
            ];
        }

        return view('dashboard', compact('user', 'stats'));
    }
}
