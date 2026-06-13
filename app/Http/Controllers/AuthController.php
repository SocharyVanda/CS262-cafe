<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ─── SIGNUP ───────────────────────────────────────────────

    // Show signup form
    public function signupView()
    {
        return view('signup');
    }

    // Handle signup form submission
    public function signup(Request $request)
    {
        // Validate input
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:2|confirmed',
        ]);

        // Save new user to database
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Redirect to login with success message
        return redirect()->route('login')
            ->with('success', 'Account created! Please log in.');
    }

    // ─── LOGIN ────────────────────────────────────────────────

    // Show login form
    public function loginView()
    {
        return view('login');
    }

    // Handle login form submission
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to log in
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            // Redirect to dashboard with success message
            return redirect()->route('dashboard')
                ->with('success', 'Welcome back! You are now logged in.');
        }

        // Login failed — go back with error
        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->onlyInput('email');
    }

    // ─── LOGOUT ───────────────────────────────────────────────

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }
}
