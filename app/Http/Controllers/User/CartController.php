<?php
// app/Http/Controllers/User/CartController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();
            
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('user.cart.index', compact('cartItems', 'total'));
    }

    public function store(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'sometimes|integer|min:1'
        ]);

        $product = Product::findOrFail($productId);

        // Check if product is already in cart
        $existingCartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->first();

        if ($existingCartItem) {
            // Update quantity if product already in cart
            $existingCartItem->update([
                'quantity' => $existingCartItem->quantity + ($request->quantity ?? 1)
            ]);
        } else {
            // Add new item to cart
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'quantity' => $request->quantity ?? 1
            ]);
        }

        // Get updated cart count
        $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully!',
            'cart_count' => $cartCount
        ]);
    }

    public function update(Request $request, $cartId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = Cart::where('user_id', Auth::id())
            ->where('id', $cartId)
            ->firstOrFail();

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        // Recalculate totals
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $itemTotal = $cartItem->product->price * $request->quantity;

        return response()->json([
            'success' => true,
            'item_total' => number_format($itemTotal, 2),
            'total' => number_format($total, 2),
            'cart_count' => Cart::where('user_id', Auth::id())->sum('quantity')
        ]);
    }

    public function destroy($cartId)
    {
        $cartItem = Cart::where('user_id', Auth::id())
            ->where('id', $cartId)
            ->firstOrFail();

        $cartItem->delete();

        // Recalculate totals
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
            'total' => number_format($total, 2),
            'cart_count' => Cart::where('user_id', Auth::id())->sum('quantity')
        ]);
    }

    public function getCartCount()
    {
        $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');
        
        return response()->json([
            'cart_count' => $cartCount
        ]);
    }
}