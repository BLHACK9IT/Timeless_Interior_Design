<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->checkAdmin();
    }

   private function checkAdmin()
{
    if (!Auth::check()) {
        return redirect('/login')->with('error', 'Please login first.');
    }
    
    if (Auth::user()->role !== 'admin') {
        // Redirect to user home instead of aborting for better UX
        return redirect()->route('user.home')
            ->with('error', 'Access denied: Admin area only.');
    }
    
    return null; // No error, user is admin
}

    public function index()
    {
        // Get statistics data
        $totalProducts = Product::count();
        $totalCategories = Category::where('is_active', true)->count();
        $totalUsers = User::count();
        
        // ENHANCED: Real low stock calculation
        $lowStockCount = Product::whereRaw('stock_quantity <= low_stock_threshold')
            ->where('stock_quantity', '>', 0)
            ->count();
            
        $outOfStockCount = Product::where('stock_quantity', 0)->count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $todayOrders = Order::whereDate('created_at', today())->count();

        // Get actual low stock products for alerts
        $lowStockProducts = Product::whereRaw('stock_quantity <= low_stock_threshold')
            ->where('stock_quantity', '>', 0)
            ->with('category')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalUsers', 
            'lowStockCount',
            'outOfStockCount',
            'totalOrders',
            'pendingOrders',
            'todayOrders',
            'lowStockProducts' // Real stock alerts data
        ));
    }
}