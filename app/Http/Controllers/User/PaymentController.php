<?php
// app/Http\Controllers\User\PaymentController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    protected $paystackService;

    public function __construct(PaystackService $paystackService)
    {
        $this->paystackService = $paystackService;
    }

    /**
     * Handle Paystack payment initialization
     */
   public function initializePaystack(Request $request)
{
    $request->validate([
        'shipping_address.first_name' => 'required|string',
        'shipping_address.last_name' => 'required|string',
        'shipping_address.email' => 'required|email',
        'shipping_address.phone' => 'required|string',
        'shipping_address.address' => 'required|string',
        'shipping_address.city' => 'required|string',
        'shipping_address.state' => 'required|string',
        'shipping_address.zip_code' => 'required|string',
        'payment_method' => 'required|in:paystack,manual_transfer,delivery',
        'notes' => 'nullable|string'
    ]);

    // Debug: Check if payment method is paystack
    if ($request->payment_method !== 'paystack') {
        return back()->with('error', 'Invalid payment method for Paystack.');
    }

    // Get cart items and total
    $cartItems = Cart::with('product')
        ->where('user_id', auth()->id())
        ->get();

    if ($cartItems->isEmpty()) {
        return redirect()->route('user.cart.index')->with('error', 'Your cart is empty.');
    }

    $total = $cartItems->sum(function ($item) {
        return $item->quantity * $item->product->price;
    });

    try {
        DB::beginTransaction();

        // Create order with pending payment
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_amount' => $total,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'paystack',
            'shipping_address' => $request->shipping_address,
            'billing_address' => $request->shipping_address,
            'notes' => $request->notes,
        ]);

        // Create order items from cart
        foreach ($cartItems as $cartItem) {
            $order->items()->create([
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'unit_price' => $cartItem->product->price,
                'total_price' => $cartItem->quantity * $cartItem->product->price
            ]);
        }

        // Initialize Paystack payment
        $paystackData = [
            'email' => $request->shipping_address['email'],
            'amount' => $total * 100, // Convert to kobo
            'reference' => $order->order_number,
            'callback_url' => route('payment.paystack.verify'),
            'metadata' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'user_id' => auth()->id()
            ]
        ];

        // Debug: Log the Paystack request
        \Log::info('Paystack Initialization Request:', $paystackData);

        $paystackResponse = $this->paystackService->initializeTransaction($paystackData);

        // Debug: Log the Paystack response
        \Log::info('Paystack Initialization Response:', $paystackResponse);

        if (!$paystackResponse['status']) {
            DB::rollBack();
            return back()->with('error', 'Payment initialization failed: ' . ($paystackResponse['message'] ?? 'Unknown error'));
        }

        // Check if authorization_url exists
        if (!isset($paystackResponse['data']['authorization_url'])) {
            DB::rollBack();
            return back()->with('error', 'Payment URL not received from Paystack.');
        }

        DB::commit();

        // Debug: Log successful redirect
        \Log::info('Redirecting to Paystack:', ['url' => $paystackResponse['data']['authorization_url']]);

        // Redirect to Paystack payment page
        return redirect($paystackResponse['data']['authorization_url']);

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Paystack Error: ' . $e->getMessage());
        return back()->with('error', 'Payment failed: ' . $e->getMessage());
    }
}

    /**
     * Verify Paystack payment callback
     */
 /**
 * Verify Paystack payment callback
 */
public function verifyPaystack(Request $request)
{
    \Log::info('Paystack Verification Started', [
        'user_authenticated' => auth()->check(),
        'user_id' => auth()->check() ? auth()->id() : 'Not authenticated',
        'reference' => $request->query('reference'),
        'all_query_params' => $request->query()
    ]);

    $reference = $request->query('reference');

    if (!$reference) {
        \Log::error('No reference provided in Paystack callback');
        return redirect()->route('user.orders.index')
            ->with('error', 'Invalid payment reference');
    }

    try {
        $verification = $this->paystackService->verifyTransaction($reference);

        \Log::info('Paystack Verification Response', [
            'status' => $verification['status'] ?? false,
            'data_status' => $verification['data']['status'] ?? 'No data status',
            'reference' => $reference
        ]);

        if ($verification['status'] && $verification['data']['status'] === 'success') {
            // Payment successful
            $order = Order::where('order_number', $reference)->first();

            if ($order) {
                \Log::info('Order found for verification', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'current_user_id' => auth()->check() ? auth()->id() : 'No user',
                    'order_user_id' => $order->user_id
                ]);

                // Mark order as paid
                $order->markAsPaid([
                    'reference' => $verification['data']['reference'],
                    'channel' => $verification['data']['channel']
                ]);

                // Clear the cart for the order user (not necessarily current auth user)
                Cart::where('user_id', $order->user_id)->delete();

                \Log::info('Payment successful and order updated', [
                    'order_id' => $order->id,
                    'user_id' => $order->user_id
                ]);

                // If user is logged in, redirect normally
                if (auth()->check()) {
                    return redirect()->route('user.orders.show', $order)
                        ->with('success', 'Payment successful! Your order has been confirmed.');
                } else {
                    // User not logged in, redirect to login with message
                    return redirect()->route('login')
                        ->with('success', 'Payment successful! Please login to view your order.');
                }
            } else {
                \Log::error('Order not found for reference', ['reference' => $reference]);
                return redirect()->route('user.orders.index')
                    ->with('error', 'Order not found. Please contact support with reference: ' . $reference);
            }
        }

        // Payment failed
        \Log::error('Paystack verification failed', ['response' => $verification]);
        return redirect()->route('user.orders.index')
            ->with('error', 'Payment failed or could not be verified');

    } catch (\Exception $e) {
        \Log::error('Paystack verification exception', [
            'error' => $e->getMessage(),
            'reference' => $reference
        ]);
        return redirect()->route('user.orders.index')
            ->with('error', 'Payment verification failed: ' . $e->getMessage());
    }
}

    /**
     * Handle other payment methods (manual transfer, delivery)
     */
    public function handleOtherPayment(Request $request)
    {
        $request->validate([
            'shipping_address.first_name' => 'required|string',
            'shipping_address.last_name' => 'required|string',
            'shipping_address.email' => 'required|email',
            'shipping_address.phone' => 'required|string',
            'shipping_address.address' => 'required|string',
            'shipping_address.city' => 'required|string',
            'shipping_address.state' => 'required|string',
            'shipping_address.zip_code' => 'required|string',
            'payment_method' => 'required|in:manual_transfer,delivery',
            'notes' => 'nullable|string'
        ]);

        // Get cart items and total
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('user.cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        try {
            DB::beginTransaction();

            // Create order with pending payment
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $total,
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => $request->payment_method,
                'shipping_address' => $request->shipping_address,
                'billing_address' => $request->shipping_address,
                'notes' => $request->notes,
            ]);

            // Create order items from cart
            foreach ($cartItems as $cartItem) {
                $order->items()->create([
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->product->price,
                    'total_price' => $cartItem->quantity * $cartItem->product->price
                ]);
            }

            // Clear the cart
            Cart::where('user_id', auth()->id())->delete();

            DB::commit();

            // Set appropriate success message
            $message = match($request->payment_method) {
                'manual_transfer' => 'Order placed successfully! Please make transfer to our bank account. Our admin will confirm your payment and update the status.',
                'delivery' => 'Order placed successfully! Please have cash ready for delivery. Our team will contact you soon.',
                default => 'Order placed successfully!'
            };

            return redirect()->route('user.orders.show', $order)
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Order creation failed: ' . $e->getMessage());
        }
    }
}