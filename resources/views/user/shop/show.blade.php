<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Timeless Home Design</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <x-navbar />

    <!-- Breadcrumb -->
  {{-- <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <a href="{{ route('user.home') }}" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('user.shop.index') }}" class="text-gray-500 hover:text-gray-700">Shop</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('user.shop.index', ['category' => $product->category->slug]) }}" class="text-gray-500 hover:text-gray-700">{{ $product->category->name }}</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-700 font-medium">{{ $product->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    --}}
    <!-- header --> 
     <div class=" bg-gray-900 py-2 pt-[100px] overflow-hidden">
    <div class="absolute w-80 h-20 bg-orange-500/20 rounded-full blur-3xl top-10 left-10 floating-element"></div>
    <div class="absolute w-96 h-20 bg-purple-500/10 rounded-full blur-3xl bottom-10 right-10 floating-element" style="animation-delay: 2s;"></div>
    <div class="absolute w-64 h-20 bg-amber-500/15 rounded-full blur-3xl top-1/2 left-1/3 floating-element" style="animation-delay: 4s;"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
           
        </div>
    </div>

    <!-- Product Detail -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
                <!-- Product Images -->
            <!-- Product Images -->
<div class="space-y-4">
    <!-- Main Image -->
    <div class="rounded-lg overflow-hidden bg-gray-100">
        <img src="{{ $product->main_image_url }}" 
             alt="{{ $product->name }}" 
             class="w-full h-96 object-cover rounded-lg" id="mainImage">
    </div>
    
    <!-- Thumbnails -->
    @if($product->has_images)
        <div class="grid grid-cols-4 gap-2">
            @foreach($product->images as $image)
                <img src="{{ $image->image_url }}" 
                     alt="{{ $image->alt_text ?? $product->name }}" 
                     class="w-full h-20 object-cover rounded cursor-pointer border-2 border-transparent hover:border-orange-500 thumbnail {{ $loop->first ? 'border-orange-500' : '' }}"
                     data-image="{{ $image->image_url }}"
                     onclick="changeMainImage('{{ $image->image_url }}', this)">
            @endforeach
        </div>
    @else
        <!-- Single placeholder thumbnail -->
        <div class="grid grid-cols-4 gap-2">
            <img src="/images/placeholder-product.jpg" 
                 alt="{{ $product->name }}" 
                 class="w-full h-20 object-cover rounded cursor-pointer border-2 border-orange-500"
                 data-image="/images/placeholder-product.jpg"
                 onclick="changeMainImage('/images/placeholder-product.jpg', this)">
        </div>
    @endif
</div>

                <!-- Product Info -->
                <div class="space-y-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>
                        <p class="text-gray-500 mt-2">
                            <a href="{{ route('user.shop.index', ['category' => $product->category->slug]) }}" 
                               class="text-orange-500 hover:text-orange-600">
                                {{ $product->category->name }}
                            </a>
                        </p>
                    </div>

                    <!-- Price -->
                    <div class="flex items-center space-x-4">
                        @if($product->sale_price && $product->sale_price < $product->price)
                            <span class="text-3xl font-bold text-gray-900">${{ number_format($product->sale_price, 2) }}</span>
                            <span class="text-xl text-gray-500 line-through">${{ number_format($product->price, 2) }}</span>
                            <span class="bg-red-500 text-white px-2 py-1 rounded text-sm font-semibold">
                                Save {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                            </span>
                        @else
                            <span class="text-3xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>

                    <!-- Stock Status -->
                    <div class="flex items-center space-x-2">
                        <span class="{{ $product->in_stock ? 'text-green-600' : 'text-red-600' }} font-semibold">
                            {{ $product->in_stock ? 'In Stock' : 'Out of Stock' }}
                        </span>
                        <span class="text-gray-500">•</span>
                        <span class="text-gray-500">{{ $product->stock_quantity }} units available</span>
                    </div>

                    <!-- Short Description -->
                    @if($product->short_description)
                        <p class="text-gray-700 text-lg leading-relaxed">{{ $product->short_description }}</p>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex space-x-4 items-center">
                        <button class="add-to-cart-btn flex-1 bg-orange-500 hover:bg-orange-600 text-white py-3 px-6 rounded-lg font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center space-x-2"
                                data-product-id="{{ $product->id }}"
                                {{ !$product->in_stock ? 'disabled' : '' }}>
                            <i class="fas fa-shopping-cart"></i>
                            <span>Add to Cart</span>
                        </button>
                        <button class="wishlist-btn w-12 h-12 bg-white border border-gray-300 rounded-lg flex items-center justify-center hover:bg-gray-50 transition-colors z-50 relative"
                                data-product-id="{{ $product->id }}"
                                onclick="toggleWishlist({{ $product->id }}, this)">
                                @php
                                    // Use the variable set by the controller (isInFavorite)
                                    $isInFavorite = $isInFavorite ?? false;
                                @endphp
                                @if($isInFavorite)
                                    <i class="fas fa-heart text-orange-500"></i>
                                @else
                                    <i class="far fa-heart text-gray-600 hover:text-orange-500"></i>
                                @endif
                        </button>
                    </div>

                    <!-- Features -->
                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                        <div class="flex items-center">
                            <i class="fas fa-shipping-fast mr-2 text-orange-500"></i>
                            Free Shipping
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-undo-alt mr-2 text-orange-500"></i>
                            30-Day Return
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-shield-alt mr-2 text-orange-500"></i>
                            2-Year Warranty
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-headset mr-2 text-orange-500"></i>
                            24/7 Support
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Description -->
            <div class="border-t border-gray-200 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Product Description</h2>
                <div class="prose max-w-none text-gray-700 leading-relaxed">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>

            <!-- Product Specifications -->
            @if($product->specifications)
                <div class="border-t border-gray-200 p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Specifications</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($product->specifications as $key => $value)
                            <div class="flex justify-between py-2 border-b border-gray-100">
                                <span class="font-medium text-gray-600">{{ ucfirst($key) }}</span>
                                <span class="text-gray-900">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Related Products -->
        @if($relatedProducts && $relatedProducts->count() > 0)
            <div class="mt-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Related Products</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden product-card hover:shadow-md transition-shadow duration-300">
                            <a href="{{ route('user.shop.show', $relatedProduct) }}">
                                <img src="{{ $relatedProduct->primaryImage->image_url ?? '/images/placeholder-product.jpg' }}" 
                                     alt="{{ $relatedProduct->name }}" 
                                     class="w-full h-48 object-cover">
                            </a>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 line-clamp-1">{{ $relatedProduct->name }}</h3>
                                <p class="text-orange-500 font-bold mt-2">${{ number_format($relatedProduct->price, 2) }}</p>
                                <a href="{{ route('user.shop.show', $relatedProduct) }}" 
                                   class="block mt-4 text-center bg-gray-100 hover:bg-gray-200 text-gray-800 py-2 rounded-lg transition-colors">
                                    View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <x-footer />

    <script>
    // Image gallery functionality
function changeMainImage(imageUrl, clickedThumb) {
    const mainImage = document.getElementById('mainImage');
    mainImage.src = imageUrl;
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail').forEach(thumb => {
        thumb.classList.remove('border-orange-500');
    });
    clickedThumb.classList.add('border-orange-500');
}

        // Add to cart functionality
        document.querySelector('.add-to-cart-btn')?.addEventListener('click', function() {
            const productId = this.dataset.productId;
            
            // Disable button and show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            this.disabled = true;

            // Simulate API call
            setTimeout(() => {
                // Update cart count in navbar
                const cartCount = document.getElementById('cart-count');
                let currentCount = parseInt(cartCount.textContent) || 0;
                cartCount.textContent = currentCount + 1;

                // Show success message
                showNotification('Product added to cart!', 'success');

                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
            }, 1000);
        });

        // Favorites toggle function (same behavior as shop index)
        async function toggleWishlist(productId, buttonElement) {
            console.log('Toggling favorites for product:', productId);

            if (!buttonElement) {
                buttonElement = document.querySelector(`.wishlist-btn[data-product-id="${productId}"]`);
            }

            if (!buttonElement) return;
            if (buttonElement.dataset.toggling === '1') return;
            buttonElement.dataset.toggling = '1';
            buttonElement.disabled = true;

            const originalInner = buttonElement.innerHTML;
            buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin text-gray-600"></i>';

            @guest
                showNotification('Please login to add products to favorites', 'warning');
                buttonElement.innerHTML = originalInner;
                buttonElement.disabled = false;
                buttonElement.dataset.toggling = '0';
                setTimeout(() => { window.location.href = '{{ route("login") }}'; }, 1200);
                return;
            @endguest

            try {
                const response = await fetch(`/favorites/toggle/${productId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({})
                });

                const contentType = response.headers.get('content-type') || '';
                if (!response.ok || !contentType.includes('application/json')) {
                    if (response.status === 419 || response.status === 401) {
                        showNotification('Session expired. Redirecting to login...', 'warning');
                        setTimeout(() => { window.location.href = '{{ route("login") }}'; }, 1200);
                        return;
                    }
                    let text = await response.text();
                    console.error('Non-JSON favorites response:', response.status, text);
                    showNotification('Error updating favorites. Please try again.', 'error');
                    buttonElement.innerHTML = originalInner;
                    return;
                }

                const data = await response.json();
                console.log('Server response:', data);

                if (data.success) {
                    if (data.added) {
                        buttonElement.innerHTML = '<i class="fas fa-heart text-orange-500"></i>';
                        const wishlistUrl = '{{ route('user.favorites.index') }}';
                        const toastHtml = `❤️ Added to favorites! <a href="${wishlistUrl}" class="underline font-semibold ml-2">View favorites</a>`;
                        showNotificationHtml(toastHtml, 'success');
                    } else {
                        buttonElement.innerHTML = '<i class="far fa-heart text-gray-600"></i>';
                        showNotification('Removed from favorites', 'info');
                    }

                    const wishlistCount = document.getElementById('favorites-count');
                    if (wishlistCount) {
                        wishlistCount.textContent = data.favorites_count;
                        wishlistCount.classList.toggle('hidden', data.favorites_count === 0);
                    }
                } else {
                    throw new Error(data.message || 'Failed to update favorites');
                }
            } catch (error) {
                console.error('Favorites error:', error);
                showNotification('Error: ' + (error.message || 'Failed to update favorites'), 'error');
                buttonElement.innerHTML = originalInner;
            } finally {
                buttonElement.disabled = false;
                buttonElement.dataset.toggling = '0';
            }
        }

        // Notification function
        function showNotification(message, type = 'info') {
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                info: 'bg-blue-500',
                warning: 'bg-orange-500'
            };

            const toast = document.createElement('div');
            toast.className = `fixed bottom-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50 transform transition-transform duration-300`;
            toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle mr-2"></i>${message}`;
            document.body.appendChild(toast);

            // Remove toast after 3 seconds
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }

        // Show notification with HTML content (used for view wishlist link)
        function showNotificationHtml(htmlContent, type = 'info') {
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                info: 'bg-blue-500',
                warning: 'bg-orange-500'
            };

            const toast = document.createElement('div');
            toast.className = `fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50`;
            toast.innerHTML = `
                <div class="flex items-center space-x-2">
                    <span class="font-medium">${htmlContent}</span>
                </div>
            `;
            document.body.appendChild(toast);

            // Remove after 4 seconds
            setTimeout(() => {
                toast.remove();
            }, 4000);
        }
    </script>
</body>
</html>