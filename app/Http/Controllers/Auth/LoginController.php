<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validate input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt login (pass remember flag)
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Log for debugging (remove in production if you don't want logs)
            Log::info('User authenticated', [
                'id' => $user->id ?? null,
                'email' => $user->email ?? null,
                'role_raw' => $user->role ?? null,
            ]);

            // Normalize role check (case-insensitive, defensive)
            $role = is_string($user->role) ? strtolower(trim($user->role)) : null;

            // Prefer redirect()->intended() so if Laravel saved an intended URL it goes there first
            if ($role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }

            // Treat any non-admin account as a regular user by default. This
            // handles cases where the role value may be missing, empty, or
            // unexpected (e.g. 'customer', null, ''). We still log the raw
            // role for diagnostics.
            if ($role === 'user' || $role === 'member' || $role === null || $role === '' ) {
                return redirect()->intended(route('user.home'));
            }

            // Role is present but not admin/user/member - log and still send to
            // user home as a safe fallback instead of logging the user out.
            Log::warning('Login succeeded with an unexpected role value; falling back to user.home', [
                'user_id' => $user->id ?? null,
                'role' => $user->role ?? null,
            ]);

            return redirect()->intended(route('user.home'));
        }

        // Auth::attempt failed
        return back()->withErrors([
            'email' => 'Invalid credentials, please try again.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // After logout send user to the public home page
        return redirect()->route('user.home');
    }
}
