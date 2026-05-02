<?php
// app/Http/Controllers/User/CheckoutController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

  public function show()
{
    \Log::info('Checkout page accessed', [
        'user_authenticated' => auth()->check(),
        'user_id' => auth()->check() ? auth()->id() : 'Not authenticated',
        'session_id' => session()->getId()
    ]);

    // Double-check authentication with more verbose error
    if (!auth()->check()) {
        \Log::warning('User not authenticated at checkout', [
            'previous_url' => url()->previous(),
            'session_data' => session()->all()
        ]);
        return redirect()->route('login')
            ->with('error', 'Your session has expired. Please login again to continue with checkout.')
            ->with('intended', url()->current());
    }

    $cartItems = Cart::with('product')
        ->where('user_id', auth()->id())
        ->get();

    if ($cartItems->isEmpty()) {
        return redirect()->route('user.cart.index')->with('error', 'Your cart is empty.');
    }

    $total = $cartItems->sum(function ($item) {
        return $item->quantity * $item->product->price;
    });

    \Log::info('Checkout page loaded successfully', [
        'user_id' => auth()->id(),
        'cart_items_count' => $cartItems->count(),
        'total_amount' => $total
    ]);

    return view('user.checkout.show', compact('cartItems', 'total'));
}
}