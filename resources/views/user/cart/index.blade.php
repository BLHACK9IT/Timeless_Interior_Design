<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Timeless Home Design</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <x-navbar />

    <!-- Cart Header -->
      <div class=" bg-gray-900 py-2 pt-[100px] overflow-hidden">
    <div class="absolute w-80 h-20 bg-orange-500/20 rounded-full blur-3xl top-10 left-10 floating-element"></div>
    <div class="absolute w-96 h-20 bg-purple-500/10 rounded-full blur-3xl bottom-10 right-10 floating-element" style="animation-delay: 2s;"></div>
    <div class="absolute w-64 h-20 bg-amber-500/15 rounded-full blur-3xl top-1/2 left-1/3 floating-element" style="animation-delay: 4s;"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Shopping Cart</h1>
        </div>
    </div>

    <!-- Cart Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if($cartItems->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900">
                                Your Cart Items ({{ $cartItems->count() }})
                            </h2>
                        </div>
                        
                        <div class="divide-y divide-gray-200">
                            @foreach($cartItems as $item)
                                <div class="p-6 flex items-center space-x-4 cart-item" data-cart-id="{{ $item->id }}">
                                    <img src="https://via.placeholder.com/100x100?text=Product" 
                                         alt="{{ $item->product->name }}" 
                                         class="w-20 h-20 object-cover rounded-lg">
                                    
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900">{{ $item->product->name }}</h3>
                                        <p class="text-gray-600 text-sm">{{ $item->product->category->name }}</p>
                                        <p class="text-orange-500 font-bold mt-1">${{ number_format($item->product->price, 2) }}</p>
                                    </div>
                                    
                                    <div class="flex items-center space-x-2">
                                        <button class="quantity-btn decrease w-8 h-8 border border-gray-300 rounded flex items-center justify-center hover:bg-gray-50"
                                                data-action="decrease">
                                            <i class="fas fa-minus text-gray-600 text-xs"></i>
                                        </button>
                                        <span class="quantity-display w-12 text-center font-semibold">{{ $item->quantity }}</span>
                                        <button class="quantity-btn increase w-8 h-8 border border-gray-300 rounded flex items-center justify-center hover:bg-gray-50"
                                                data-action="increase">
                                            <i class="fas fa-plus text-gray-600 text-xs"></i>
                                        </button>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="font-bold text-gray-900 item-total">
                                            ${{ number_format($item->product->price * $item->quantity, 2) }}
                                        </p>
                                        <button class="remove-btn text-red-500 hover:text-red-700 text-sm mt-2" 
                                                data-cart-id="{{ $item->id }}">
                                            <i class="fas fa-trash mr-1"></i>Remove
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm p-6 sticky top-[150px]">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h2>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold">${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Shipping</span>
                                <span class="font-semibold">$0.00</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tax</span>
                                <span class="font-semibold">$0.00</span>
                            </div>
                            <div class="border-t border-gray-200 pt-3">
                                <div class="flex justify-between text-lg font-bold">
                                    <span>Total</span>
                                    <span id="cart-total">${{ number_format($total, 2) }}</span>
                                </div>
                            </div>
                        </div>

                      <a href="{{ route('user.checkout.show') }}" 
   class="block w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-lg font-semibold transition-colors text-center">
    Proceed to Checkout
</a>
                        
                        <a href="{{ route('user.shop.index') }}" 
                           class="block text-center text-gray-600 hover:text-orange-500 mt-4 transition-colors">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart -->
            <div class="text-center py-12">
                <i class="fas fa-shopping-cart text-gray-400 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Your cart is empty</h3>
                <p class="text-gray-600 mb-6">Start shopping to add items to your cart</p>
                <a href="{{ route('user.shop.index') }}" 
                   class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
 <!-- Floating WhatsApp Button -->
 <x-whats-app-button />
    <x-footer />

    <script>
        // Quantity update functionality
        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', async function() {
                const cartItem = this.closest('.cart-item');
                const cartId = cartItem.dataset.cartId;
                const quantityDisplay = cartItem.querySelector('.quantity-display');
                const action = this.dataset.action;
                
                let newQuantity = parseInt(quantityDisplay.textContent);
                
                if (action === 'increase') {
                    newQuantity += 1;
                } else if (action === 'decrease' && newQuantity > 1) {
                    newQuantity -= 1;
                } else {
                    return; // Don't allow quantity below 1
                }

                try {
                    const response = await fetch(`/cart/update/${cartId}`, {
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            quantity: newQuantity
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        quantityDisplay.textContent = newQuantity;
                        cartItem.querySelector('.item-total').textContent = '$' + data.item_total;
                        document.getElementById('cart-total').textContent = '$' + data.total;
                        document.getElementById('cart-count').textContent = data.cart_count;
                    }
                } catch (err) {
                    console.error('Error updating quantity:', err);
                }
            });
        });

        // Remove item functionality
        document.querySelectorAll('.remove-btn').forEach(button => {
            button.addEventListener('click', async function() {
                const cartId = this.dataset.cartId;
                const cartItem = this.closest('.cart-item');

                if (!confirm('Are you sure you want to remove this item from your cart?')) {
                    return;
                }

                try {
                    const response = await fetch(`/cart/remove/${cartId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        cartItem.remove();
                        document.getElementById('cart-total').textContent = '$' + data.total;
                        document.getElementById('cart-count').textContent = data.cart_count;
                        
                        // If no items left, reload page to show empty cart message
                        if (document.querySelectorAll('.cart-item').length === 0) {
                            location.reload();
                        }
                    }
                } catch (err) {
                    console.error('Error removing item:', err);
                }
            });
        });
    </script>
</body>
</html>