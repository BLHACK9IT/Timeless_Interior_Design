<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Timeless Home Design</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <x-navbar />

    <!-- Checkout Header -->
    <div class="bg-gray-900 py-2 pt-[100px] overflow-hidden">
        <div class="absolute w-80 h-20 bg-orange-500/20 rounded-full blur-3xl top-10 left-10 floating-element"></div>
        <div class="absolute w-96 h-20 bg-purple-500/10 rounded-full blur-3xl bottom-10 right-10 floating-element" style="animation-delay: 2s;"></div>
        <div class="absolute w-64 h-20 bg-amber-500/15 rounded-full blur-3xl top-1/2 left-1/3 floating-element" style="animation-delay: 4s;"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Checkout</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Display Errors -->
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Checkout Form -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Shipping Information</h2>
                
                <form id="checkoutForm" method="POST">
                    @csrf
                    @php
                        $user = auth()->user();
                        $profile = $user->profile ?? null;
                        $shippingFull = $profile->shipping_name ?? '';
                        $shippingParts = array_filter(explode(' ', trim($shippingFull)), fn($v) => $v !== '');
                        $first = old('shipping_address.first_name') ?? ($shippingParts[0] ?? $user->name);
                        $last = old('shipping_address.last_name') ?? ($shippingParts[1] ?? ($shippingParts[0] ?? ''));
                        $email = old('shipping_address.email') ?? $user->email;
                        $phone = old('shipping_address.phone') ?? ($profile->phone ?? '');
                        $address = old('shipping_address.address') ?? ($profile->shipping_address ?? $profile->address ?? '');
                        $city = old('shipping_address.city') ?? ($profile->shipping_city ?? $profile->city ?? '');
                        $state = old('shipping_address.state') ?? ($profile->shipping_state ?? $profile->state ?? '');
                        $zip = old('shipping_address.zip_code') ?? ($profile->shipping_postal_code ?? $profile->postal_code ?? '');
                    @endphp
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                            <input type="text" name="shipping_address[first_name]" required value="{{ $first }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                            <input type="text" name="shipping_address[last_name]" required value="{{ $last }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" name="shipping_address[email]" required value="{{ $email }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone *</label>
                        <input type="text" name="shipping_address[phone]" required value="{{ $phone }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Address *</label>
                        <textarea name="shipping_address[address]" rows="3" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">{{ $address }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                            <input type="text" name="shipping_address[city]" required value="{{ $city }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">State *</label>
                            <input type="text" name="shipping_address[state]" required value="{{ $state }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Zip Code *</label>
                            <input type="text" name="shipping_address[zip_code]" required value="{{ $zip }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        </div>
                    </div>

                    <!-- Payment Method Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-4">Payment Method *</label>
                        
                        <!-- Paystack Option -->
                        <div class="flex items-center mb-3 p-4 border border-gray-200 rounded-lg hover:border-orange-500 cursor-pointer">
                            <input type="radio" name="payment_method" value="paystack" id="paystack" required 
                                   class="h-4 w-4 text-orange-500 focus:ring-orange-500 border-gray-300" checked>
                            <label for="paystack" class="ml-3 block text-sm font-medium text-gray-700 cursor-pointer">
                                <span class="flex items-center">
                                    <i class="fas fa-credit-card text-orange-500 mr-2"></i>
                                    Paystack (Instant Payment - Card, Bank Transfer, USSD)
                                </span>
                                <span class="text-xs text-gray-500 mt-1 block">Pay securely with your card, bank account, or USSD</span>
                            </label>
                        </div>

                        <!-- Manual Transfer Option -->
                        <div class="flex items-center mb-3 p-4 border border-gray-200 rounded-lg hover:border-orange-500 cursor-pointer">
                            <input type="radio" name="payment_method" value="manual_transfer" id="manual_transfer" required 
                                   class="h-4 w-4 text-orange-500 focus:ring-orange-500 border-gray-300">
                            <label for="manual_transfer" class="ml-3 block text-sm font-medium text-gray-700 cursor-pointer">
                                <span class="flex items-center">
                                    <i class="fas fa-university text-orange-500 mr-2"></i>
                                    Manual Bank Transfer
                                </span>
                                <span class="text-xs text-gray-500 mt-1 block">Make transfer to our bank account. Admin will verify payment.</span>
                            </label>
                        </div>

                        <!-- Payment on Delivery Option -->
                        <div class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-orange-500 cursor-pointer">
                            <input type="radio" name="payment_method" value="delivery" id="delivery" required 
                                   class="h-4 w-4 text-orange-500 focus:ring-orange-500 border-gray-300">
                            <label for="delivery" class="ml-3 block text-sm font-medium text-gray-700 cursor-pointer">
                                <span class="flex items-center">
                                    <i class="fas fa-truck text-orange-500 mr-2"></i>
                                    Payment on Delivery
                                </span>
                                <span class="text-xs text-gray-500 mt-1 block">Pay with cash when your order is delivered</span>
                            </label>
                        </div>
                    </div>

                    <!-- Bank Transfer Details -->
                    <div id="bankDetails" class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg hidden">
                        <h4 class="font-medium text-blue-900 mb-2">Bank Transfer Instructions</h4>
                        <div class="text-sm text-blue-800 space-y-1">
                            <p><strong>Bank Name:</strong> Your Bank Name</p>
                            <p><strong>Account Name:</strong> Timeless Home Design</p>
                            <p><strong>Account Number:</strong> 0123456789</p>
                            <p class="mt-2 text-xs">After making transfer, contact us with your transfer details for verification.</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Order Notes (Optional)</label>
                        <textarea name="notes" rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                placeholder="Any special instructions..."></textarea>
                    </div>

                    <button type="submit" id="submitBtn"
                            class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-lg transition-colors">
                        Complete Order - ₦{{ number_format($total, 2) }}
                    </button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow-sm p-6 h-fit">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Summary</h2>
                
                <div class="space-y-4 mb-6">
                    @foreach($cartItems as $item)
                    <div class="flex items-center justify-between border-b pb-4">
                        <div class="flex items-center space-x-4">
                            @if($item->product->has_images)
                            <img src="{{ $item->product->main_image_url }}" 
                                 alt="{{ $item->product->name }}" 
                                 class="w-16 h-16 object-cover rounded">
                            @else
                            <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                <i class="fas fa-couch text-gray-400"></i>
                            </div>
                            @endif
                            <div>
                                <h3 class="font-medium text-gray-900">{{ $item->product->name }}</h3>
                                <p class="text-sm text-gray-600">Qty: {{ $item->quantity }}</p>
                            </div>
                        </div>
                        <span class="font-medium text-gray-900">₦{{ number_format($item->quantity * $item->product->price, 2) }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="border-t pt-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="text-gray-900">₦{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600">Shipping</span>
                        <span class="text-gray-900">₦0.00</span>
                    </div>
                    <div class="flex justify-between items-center text-lg font-bold mt-4">
                        <span>Total</span>
                        <span>₦{{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-whats-app-button />
    <x-footer />

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('checkoutForm');
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const bankDetails = document.getElementById('bankDetails');
    const submitBtn = document.getElementById('submitBtn');

    // Create a hidden input to store the selected payment method
    const paymentMethodInput = document.createElement('input');
    paymentMethodInput.type = 'hidden';
    paymentMethodInput.name = 'selected_payment_method';
    paymentMethodInput.value = 'paystack'; // Default
    form.appendChild(paymentMethodInput);

    // Set initial form action to a single endpoint
    form.action = "{{ route('user.payment.process') }}";

    // Handle payment method changes - just update UI and hidden field
    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            paymentMethodInput.value = this.value;
            
            if (this.value === 'paystack') {
                bankDetails.classList.add('hidden');
                submitBtn.innerHTML = 'Proceed to Paystack - ₦{{ number_format($total, 2) }}';
            } else if (this.value === 'manual_transfer') {
                form.action = "{{ route('user.payment.process') }}";
                bankDetails.classList.remove('hidden');
                submitBtn.innerHTML = 'Place Order - ₦{{ number_format($total, 2) }}';
            } else if (this.value === 'delivery') {
                form.action = "{{ route('user.payment.process') }}";
                bankDetails.classList.add('hidden');
                submitBtn.innerHTML = 'Place Order - ₦{{ number_format($total, 2) }}';
            }
        });
    });

    // Prevent form resubmission
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Processing...';
        
        // Add a small delay to ensure the form submits properly
        setTimeout(() => {
            submitBtn.disabled = false;
        }, 5000);
    });
});
</script>

    <style>
        .floating-element {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
    </style>
</body>
</html>