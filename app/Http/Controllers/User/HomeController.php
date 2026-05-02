<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Check if user is authenticated and is an admin
        if ($user && $user->role === 'admin') {
            // Option 1: Redirect to admin dashboard with warning message
            return redirect()->route('admin.dashboard')
                ->with('warning', 'Admins cannot access the user home page.');
            
            // Option 2: Show 403 Forbidden page
            // abort(403, 'Admins cannot access the user home page.');
            
            // Option 3: Redirect to login with message
            // Auth::logout();
            // return redirect()->route('login')
            //     ->with('error', 'Admin accounts cannot access user pages.');
        }

        return view('user.home');
    }
}