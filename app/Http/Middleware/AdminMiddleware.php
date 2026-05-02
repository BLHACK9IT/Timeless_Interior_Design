<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * This middleware checks if the authenticated user is an admin.
     * If not, redirect them to the user home or login page.
     */
    public function handle(Request $request, Closure $next)
    {
        // If the user is NOT logged in
        if (!Auth::check()) {
            return redirect()->guest(route('login'))->with('error', 'Please login first.');
        }

        // Normalize role value and check (case-insensitive, defensive)
        $role = is_string(Auth::user()->role) ? strtolower(trim(Auth::user()->role)) : null;

        // If logged in but NOT an admin - BLOCK ACCESS
        if ($role !== 'admin') {
            // Log the access attempt
            \Log::warning('Non-admin user attempted to access admin area', [
                'user_id' => Auth::id(),
                'user_role' => Auth::user()->role,
                'attempted_route' => $request->route()->getName()
            ]);
            
            // Redirect to user home with error message
            return redirect()->route('user.home')->with('error', 'Access denied: Admin area only.');
        }

        // If admin, continue to the next request
        return $next($request);
    }
}
