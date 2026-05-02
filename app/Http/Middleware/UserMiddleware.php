<?php

    namespace App\Http\Middleware;

    use Closure;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;

    class UserMiddleware
    {
        /**
         * Handle an incoming request.
         *
         * This middleware ensures only regular users can access certain routes.
         */
     public function handle(Request $request, Closure $next)
    {
        // If the user is NOT logged in
        if (!Auth::check()) {
            return redirect()->guest(route('login'))->with('error', 'Please login first.');
        }

        // Normalize role value and check (case-insensitive, defensive)
        $role = is_string(Auth::user()->role) ? strtolower(trim(Auth::user()->role)) : null;

        // If logged in but NOT a normal user (i.e., admin) - BLOCK ACCESS
        if ($role !== 'user') {
            // Log the access attempt
            \Log::warning('Admin user attempted to access user area', [
                'user_id' => Auth::id(),
                'user_role' => Auth::user()->role,
                'attempted_route' => $request->route()->getName()
            ]);
            
            // Redirect to admin dashboard with error message
            return redirect()->route('admin.dashboard')->with('error', 'Access denied: User area only. Admin accounts cannot access user pages.');
        }

        // If user, allow request
        return $next($request);
    }
    }
