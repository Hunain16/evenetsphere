<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'mobile' => 'required|string|max:15|unique:users',
            'department' => 'required|string|max:100',
            'enrollment_no' => 'required|string|max:50|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'department' => $request->department,
            'enrollment_no' => $request->enrollment_no,
            'password' => Hash::make($request->password),
            'role' => 'participant', // Default role for new registrations
            'is_active' => true,
        ]);

        // Assign default role using Spatie permissions
        $user->assignRole('participant');

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'Registration successful! Welcome to EventSphere.');
    }
}
