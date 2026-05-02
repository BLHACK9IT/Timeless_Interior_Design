<?php
// app/Http/Controllers/User/OrderController.php

namespace App\Http\Controllers\User;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{

    public function index()
    {
        $orders = Order::with(['items.product'])
            ->where('user_id', auth()->id())
            ->latest()
             ->paginate(10); 

        return view('user.orders.index', compact('orders'));
    }

    public function show($orderId)
    {
        $order = Order::with(['items.product'])
            ->where('user_id', auth()->id())
            ->where('id', $orderId)
            ->firstOrFail();

        return view('user.orders.show', compact('order'));
    }

//    public function store(Request $request)
// {
//     \Log::info('=== ORDER STORE METHOD CALLED ===');
//     \Log::info('User: ' . auth()->id());
//     \Log::info('Payment method: ' . $request->payment_method);

//     $request->validate([
//         'shipping_address.first_name' => 'required|string|max:255',
//         'shipping_address.last_name' => 'required|string|max:255',
//         'shipping_address.email' => 'required|email',
//         'shipping_address.phone' => 'required|string|max:20',
//         'shipping_address.address' => 'required|string|max:500',
//         'shipping_address.city' => 'required|string|max:255',
//         'shipping_address.state' => 'required|string|max:255',
//         'shipping_address.zip_code' => 'required|string|max:20',
//         'payment_method' => 'required|in:paystack,card,transfer',
//     ]);

//     \Log::info('Validation passed');

//     try {
//         return DB::transaction(function () use ($request) {
//             $cartItems = Cart::with('product')
//                 ->where('user_id', auth()->id())
//                 ->get();

//             \Log::info('Cart items retrieved: ' . $cartItems->count());

//             if ($cartItems->isEmpty()) {
//                 \Log::error('REDIRECT: Cart is empty');
//                 return redirect()->route('user.cart.index')->with('error', 'Your cart is empty.');
//             }

//             // Check for missing products
//             foreach ($cartItems as $cartItem) {
//                 if (!$cartItem->product) {
//                     \Log::error('REDIRECT: Product missing for cart item: ' . $cartItem->id);
//                     return redirect()->route('user.cart.index')->with('error', 'One or more products in your cart are no longer available.');
//                 }
//             }

//             // Calculate total and validate stock
//             $totalAmount = 0;
//             $orderItems = [];
            
//             foreach ($cartItems as $cartItem) {
//                 if ($cartItem->product->stock_quantity < $cartItem->quantity) {
//                     \Log::error('REDIRECT: Insufficient stock for: ' . $cartItem->product->name);
//                     return redirect()->route('user.cart.index')->with('error', 
//                         "Sorry, {$cartItem->product->name} only has {$cartItem->product->stock_quantity} items in stock."
//                     );
//                 }
//                 $totalAmount += $cartItem->quantity * $cartItem->product->price;
                
//                 // Store cart item data for later
//                 $orderItems[] = [
//                     'product_id' => $cartItem->product_id,
//                     'quantity' => $cartItem->quantity,
//                     'unit_price' => $cartItem->product->price,
//                     'total_price' => $cartItem->quantity * $cartItem->product->price,
//                 ];
//             }

//             \Log::info('Preparing payment for total: ' . $totalAmount);

//             // For Paystack: Store order data in session and redirect to payment
//             if ($request->payment_method === 'paystack') {
//                 // Store pending order data in session
//                 session()->put('pending_order', [
//                     'shipping_address' => $request->shipping_address,
//                     'billing_address' => $request->billing_address ?? $request->shipping_address,
//                     'payment_method' => $request->payment_method,
//                     'notes' => $request->notes,
//                     'total_amount' => $totalAmount,
//                     'cart_items' => $cartItems->toArray(),
//                     'order_items' => $orderItems,
//                 ]);

//                 \Log::info('SUCCESS: Redirecting to payment initialize');
//                 \Log::info('Session pending_order set:', session('pending_order'));
                
//                 return redirect()->route('user.payment.initialize')
//                     ->with('info', 'Redirecting to secure payment...');
//             }

//             // For other payment methods that don't require immediate payment
//             \Log::error('Non-paystack payment method selected');
//             return redirect()->route('user.cart.index')->with('error', 'Payment method not supported.');
//         });
//     } catch (\Exception $e) {
//         \Log::error('Checkout failed: ' . $e->getMessage());
//         \Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
//         return redirect()->route('user.cart.index')->with('error', 'Checkout failed. Please try again.');
//     }
// }

public function store(Request $request)
{
    \Log::info('=== ORDER STORE METHOD CALLED ===');
    
    $request->validate([
        'shipping_address.first_name' => 'required|string|max:255',
        'shipping_address.last_name' => 'required|string|max:255',
        'shipping_address.email' => 'required|email',
        'shipping_address.phone' => 'required|string|max:20',
        'shipping_address.address' => 'required|string|max:500',
        'shipping_address.city' => 'required|string|max:255',
        'shipping_address.state' => 'required|string|max:255',
        'shipping_address.zip_code' => 'required|string|max:20',
        'payment_method' => 'required|in:paystack,card,transfer',
    ]);

    try {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('user.cart.index')->with('error', 'Your cart is empty.');
        }

        // Calculate total and validate stock
        $totalAmount = 0;
        foreach ($cartItems as $cartItem) {
            if (!$cartItem->product || $cartItem->product->stock_quantity < $cartItem->quantity) {
                return redirect()->route('user.cart.index')->with('error', 
                    "Sorry, {$cartItem->product->name} only has {$cartItem->product->stock_quantity} items in stock."
                );
            }
            $totalAmount += $cartItem->quantity * $cartItem->product->price;
        }

        // Store ALL checkout data in session (NO ORDER CREATED YET)
        session()->put('pending_order', [
            'shipping_address' => $request->shipping_address,
            'billing_address' => $request->billing_address ?? $request->shipping_address,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
            'total_amount' => $totalAmount,
            'cart_items' => $cartItems->toArray(),
        ]);

        \Log::info('Checkout data stored in session, redirecting to payment initialize');
        
        // Redirect to payment page
        return redirect()->route('user.payment.initialize')
            ->with('info', 'Please review your order and proceed with payment.');

    } catch (\Exception $e) {
        \Log::error('Checkout failed: ' . $e->getMessage());
        return redirect()->route('user.cart.index')->with('error', 'Checkout failed. Please try again.');
    }
}
    public function create()
    {
        // Show order creation form if needed
        return redirect()->route('user.checkout.show');
    }

    public function edit(Order $order)
    {
        // Edit order if needed
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        
        return view('user.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        // Update order if needed
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        
        // Update logic here
    }

    public function destroy(Order $order)
    {
        // Cancel/delete order if needed
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        
        // Only allow cancellation for pending orders
        if ($order->status === 'pending') {
            $order->update(['status' => 'cancelled']);
            return redirect()->route('user.orders.index')->with('success', 'Order cancelled successfully.');
        }
        
        return redirect()->back()->with('error', 'Cannot cancel this order.');
    }


    
//     public function __construct()
//     {
//         $this->middleware('auth');
//     }

//     public function index()
//     {
//         $orders = Order::with(['items.product'])
//             ->where('user_id', auth()->id())
//             ->latest()
//             ->paginate(10);

//         return view('user.orders.index', compact('orders'));
//     }

//     public function show(Order $order)
//     {
//         if ($order->user_id !== auth()->id()) {
//             abort(403, 'Unauthorized access.');
//         }

//         $order->load(['items.product', 'user']);

//         return view('user.orders.show', compact('order'));
//     }

//     public function store(Request $request)
//     {
//         $request->validate([
//             'shipping_address.first_name' => 'required|string|max:255',
//             'shipping_address.last_name' => 'required|string|max:255',
//             'shipping_address.email' => 'required|email',
//             'shipping_address.phone' => 'required|string|max:20',
//             'shipping_address.address' => 'required|string|max:500',
//             'shipping_address.city' => 'required|string|max:255',
//             'shipping_address.state' => 'required|string|max:255',
//             'shipping_address.zip_code' => 'required|string|max:20',
//             'payment_method' => 'required|in:paystack,card,transfer',
//         ]);

        
//         return DB::transaction(function () use ($request) {
//             $cartItems = Cart::with('product')
//                 ->where('user_id', auth()->id())
//                 ->get();

//             if ($cartItems->isEmpty()) {
//                 return redirect()->route('user.cart.index')->with('error', 'Your cart is empty.');
//             }

//             // Calculate total and validate stock
//             $totalAmount = 0;
//             foreach ($cartItems as $cartItem) {
//                 if ($cartItem->product->stock_quantity < $cartItem->quantity) {
//                     return redirect()->route('user.cart.index')->with('error', 
//                         "Sorry, {$cartItem->product->name} only has {$cartItem->product->stock_quantity} items in stock."
//                     );
//                 }
//                 $totalAmount += $cartItem->quantity * $cartItem->product->price;
//             }

//             // Create order
//             $order = Order::create([
//                 'user_id' => auth()->id(),
//                 'total_amount' => $totalAmount,
//                 'shipping_address' => $request->shipping_address,
//                 'billing_address' => $request->billing_address ?? $request->shipping_address,
//                 'payment_method' => $request->payment_method,
//                 'notes' => $request->notes,
//                 'status' => 'pending',
//                 'payment_status' => 'pending',
//             ]);

//             // Create order items and update product stock
//             foreach ($cartItems as $cartItem) {
//                 $order->items()->create([
//                     'product_id' => $cartItem->product_id,
//                     'quantity' => $cartItem->quantity,
//                     'unit_price' => $cartItem->product->price,
//                     'total_price' => $cartItem->quantity * $cartItem->product->price,
//                 ]);

//                 // Update product stock
//                 $cartItem->product->decrement('stock_quantity', $cartItem->quantity);
//             }

//             // Clear cart
//             Cart::where('user_id', auth()->id())->delete();

//             // AUTO-REDIRECT TO PAYSTACK PAYMENT IF PAYSTACK IS SELECTED
//             if ($request->payment_method === 'paystack') {
//                               return redirect()->route('user.payment.process', $order)
//                     ->with('success', 'Order created! Redirecting to secure payment...');
//             }

//             // For other payment methods (manual/offline)
//             return redirect()->route('user.orders.show', $order)
//                 ->with('info', 'Order created successfully! For bank transfer/card payments, our team will contact you for payment confirmation.');
//         });
//     }

// public function store(Request $request)
// {
//     \Log::info('=== CHECKOUT STARTED ===');
//     \Log::info('Payment method: ' . $request->payment_method);
    
//     $request->validate([
//         'shipping_address.first_name' => 'required|string|max:255',
//         'shipping_address.last_name' => 'required|string|max:255',
//         'shipping_address.email' => 'required|email',
//         'shipping_address.phone' => 'required|string|max:20',
//         'shipping_address.address' => 'required|string|max:500',
//         'shipping_address.city' => 'required|string|max:255',
//         'shipping_address.state' => 'required|string|max:255',
//         'shipping_address.zip_code' => 'required|string|max:20',
//         'payment_method' => 'required|in:paystack,card,transfer',
//     ]);

//     \Log::info('Validation passed');

//     return DB::transaction(function () use ($request) {
//         $cartItems = Cart::with('product')
//             ->where('user_id', auth()->id())
//             ->get();

//         \Log::info('Cart items count: ' . $cartItems->count());

//         // Log cart items details for debugging
//         foreach ($cartItems as $ci) {
//             \Log::info('CartItem debug', [
//                 'product_id' => $ci->product_id,
//                 'product_name' => $ci->product->name ?? null,
//                 'requested_qty' => $ci->quantity,
//                 'stock_quantity' => $ci->product->stock_quantity ?? null,
//             ]);
//         }

//         if ($cartItems->isEmpty()) {
//             \Log::error('Cart is empty during checkout');
//             return redirect()->route('user.cart.index')->with('error', 'Your cart is empty.');
//         }

//         // Calculate total and validate stock
//         $totalAmount = 0;
//         foreach ($cartItems as $cartItem) {
//             if ($cartItem->product->stock_quantity < $cartItem->quantity) {
//                 \Log::error('Stock validation failed for: ' . $cartItem->product->name);
//                 return redirect()->route('user.cart.index')->with('error', 
//                     "Sorry, {$cartItem->product->name} only has {$cartItem->product->stock_quantity} items in stock."
//                 );
//             }
//             $totalAmount += $cartItem->quantity * $cartItem->product->price;
//         }

//         \Log::info('Creating order with total: ' . $totalAmount);

//         // Create order
//         $order = Order::create([
//             'user_id' => auth()->id(),
//             'total_amount' => $totalAmount,
//             'shipping_address' => $request->shipping_address,
//             'billing_address' => $request->billing_address ?? $request->shipping_address,
//             'payment_method' => $request->payment_method,
//             'notes' => $request->notes,
//             'status' => 'pending',
//             'payment_status' => 'pending',
//         ]);

//         \Log::info('Order created with ID: ' . $order->id);

//         // Create order items and update product stock
//         foreach ($cartItems as $cartItem) {
//             $order->items()->create([
//                 'product_id' => $cartItem->product_id,
//                 'quantity' => $cartItem->quantity,
//                 'unit_price' => $cartItem->product->price,
//                 'total_price' => $cartItem->quantity * $cartItem->product->price,
//             ]);

//             // Update product stock
//             $cartItem->product->decrement('stock_quantity', $cartItem->quantity);
//         }

//         // Clear cart
//         Cart::where('user_id', auth()->id())->delete();
//         \Log::info('Cart cleared');

//         // AUTO-REDIRECT TO PAYSTACK PAYMENT
//         if ($request->payment_method === 'paystack') {
//             \Log::info('Redirecting to payment process for order: ' . $order->id);
//             return redirect()->route('user.payment.process', $order)
//                 ->with('success', 'Order created! Redirecting to secure payment...');
//         }

//         \Log::info('Redirecting to order show page');
//         return redirect()->route('user.orders.show', $order)
//             ->with('info', 'Order created successfully!');
//     });
// }


}