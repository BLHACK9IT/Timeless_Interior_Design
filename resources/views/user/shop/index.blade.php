<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - Timeless Home Design</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .fade-in {
            animation: fadeIn 0.6s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .product-card {
            transition: all 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <x-navbar />

    <!-- Shop Header -->
  <div class=" bg-gray-900 py-2 pt-[100px] overflow-hidden">
    <div class="absolute w-80 h-20 bg-orange-500/20 rounded-full blur-3xl top-10 left-10 floating-element"></div>
    <div class="absolute w-96 h-20 bg-purple-500/10 rounded-full blur-3xl bottom-10 right-10 floating-element" style="animation-delay: 2s;"></div>
    <div class="absolute w-64 h-20 bg-amber-500/15 rounded-full blur-3xl top-1/2 left-1/3 floating-element" style="animation-delay: 4s;"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Shopping Cart</h1>
            <p class="text-orange-100 text-lg">Discover timeless pieces for your home</p>
        </div>
    </div>

    <!-- Shop Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col lg:flex-row relative gap-8">

            <!-- Sidebar Filters -->
            <div class="lg:w-1/4 space-y-6  sticky top-[150px]">
                <!-- Search -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Search Products</h3>
                    <form method="GET" action="{{ route('user.shop.index') }}">
                        <div class="relative">
                            <input type="text" name="search" value="{{ $search ?? '' }}" 
                                   placeholder="Search products..." 
                                   class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        @if(request()->anyFilled(['category', 'sort']))
                            <input type="hidden" name="category" value="{{ $category ?? '' }}">
                            <input type="hidden" name="sort" value="{{ $sort ?? '' }}">
                        @endif
                    </form>
                </div>

                <!-- Categories -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Categories</h3>
                    <div class="space-y-2">
                        <a href="{{ route('user.shop.index', ['category' => 'all'] + request()->except('category', 'page')) }}" 
                           class="block px-3 py-2 rounded-lg transition-colors {{ (!$category || $category === 'all') ? 'bg-orange-100 text-orange-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            All Categories
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('user.shop.index', ['category' => $cat->slug] + request()->except('category', 'page')) }}" 
                               class="block px-3 py-2 rounded-lg transition-colors {{ $category === $cat->slug ? 'bg-orange-100 text-orange-700' : 'text-gray-700 hover:bg-gray-100' }}">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Sort -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Sort By</h3>
                    <form method="GET" action="{{ route('user.shop.index') }}">
                        @if($category && $category !== 'all')
                            <input type="hidden" name="category" value="{{ $category }}">
                        @endif
                        @if($search)
                            <input type="hidden" name="search" value="{{ $search }}">
                        @endif
                        <select name="sort" onchange="this.form.submit()" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="price_low" {{ $sort === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ $sort === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>Name A-Z</option>
                            <option value="featured" {{ $sort === 'featured' ? 'selected' : '' }}>Featured</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="lg:w-3/4">
                <!-- Results Info -->
                <div class="flex justify-between items-center mb-6">
                    <p class="text-gray-600">
                        Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products
                    </p>
                    <div class="flex items-center space-x-2">
                        @if($search)
                            <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm">
                                Search: "{{ $search }}"
                            </span>
                        @endif
                        @if($category && $category !== 'all')
                            <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm">
                                Category: {{ $categories->where('slug', $category)->first()->name ?? '' }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Products -->
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <div class="product-card bg-white rounded-lg shadow-sm overflow-hidden fade-in group">
                                <!-- Product Image -->
                                <div class="relative">
                                      <a href="{{ route('user.shop.show', $product) }}" class="block">
    <img src="{{ $product->primaryImage->image_url ?? '/images/placeholder-product.jpg' }}" 
         alt="{{ $product->name }}" 
         class="w-full h-48 object-cover">
</a>
                                    @if($product->isOnSale())
                                        <span class="absolute top-3 left-3 bg-red-500 text-white px-2 py-1 rounded text-sm font-semibold">
                                            -{{ $product->discount_percentage }}%
                                        </span>
                                    @endif
                                    
                                    @if($product->is_featured)
                                        <span class="absolute top-3 right-3 bg-orange-500 text-white px-2 py-1 rounded text-sm font-semibold">
                                            Featured
                                        </span>
                                    @endif

                                    <!-- Action Buttons -->
                                    <!-- Action Buttons -->
                                    <div class="absolute top-3 right-3 flex flex-col space-y-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-50 pointer-events-auto">
    <!-- Wishlist Button -->
    <button class="wishlist-btn w-12 h-12 bg-white border border-gray-300 rounded-lg flex items-center justify-center hover:bg-gray-50 transition-colors z-50 relative"
            data-product-id="{{ $product->id }}"
            onclick="toggleWishlist({{ $product->id }}, this)">
        @php
            $inWishlist = in_array($product->id, $favoriteProductIds ?? []);
        @endphp
        @if($inWishlist)
            <i class="fas fa-heart text-orange-500"></i>
        @else
            <i class="far fa-heart text-gray-600 hover:text-orange-500"></i>
        @endif
    </button>

    <!-- View Button -->
    <a href="{{ route('user.shop.show', $product) }}" 
   class="w-8 h-8 bg-white rounded-full shadow-md flex items-center justify-center hover:bg-gray-50 transition-colors">
    <i class="far fa-eye text-gray-600 hover:text-blue-500"></i>
</a>
    
</div>
                                </div>

                                <!-- Product Info -->
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-semibold text-gray-900 text-lg">{{ $product->name }}</h3>
                                        <span class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                            {{ $product->category->name }}
                                        </span>
                                    </div>
                                    
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                        {{ $product->short_description ?: Str::limit(strip_tags($product->description), 100) }}
                                    </p>

                                    <!-- Price -->
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center space-x-2">
                                            @if($product->isOnSale())
                                                <span class="text-lg font-bold text-gray-900">${{ number_format($product->sale_price, 2) }}</span>
                                                <span class="text-sm text-gray-500 line-through">${{ number_format($product->price, 2) }}</span>
                                            @else
                                                <span class="text-lg font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                                            @endif
                                        </div>
                                        <span class="text-sm {{ $product->in_stock ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $product->in_stock ? 'In Stock' : 'Out of Stock' }}
                                        </span>
                                    </div>

                                    <!-- Add to Cart Button -->
                                    <button class="add-to-cart-btn w-full bg-orange-500 hover:bg-orange-600 text-white py-2 rounded-lg font-semibold transition-colors flex items-center justify-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                            data-product-id="{{ $product->id }}"
                                            {{ !$product->in_stock ? 'disabled' : '' }}>
                                        <i class="fas fa-shopping-cart"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12">
                        {{ $products->withQueryString()->links() }}
                    </div>
                @else
                    <!-- No Products Found -->
                    <div class="text-center py-12">
                        <i class="fas fa-search text-gray-400 text-6xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No products found</h3>
                        <p class="text-gray-600 mb-6">Try adjusting your search or filter criteria</p>
                        <a href="{{ route('user.shop.index') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                            Clear Filters
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

 <!-- Floating WhatsApp Button -->
 <x-whats-app-button />
    <x-footer />

    <script>

    // Add to cart functionality
    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
        button.addEventListener('click', async function() {
            const productId = this.dataset.productId;
            
            // Disable button and show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Adding...</span>';
            this.disabled = true;
            // If the visitor is a guest, show a friendly message and redirect
            // to the login page instead of attempting the AJAX request.
            @guest
                showNotification('Please login to add products to cart', 'warning');
                // restore button state quickly
                this.innerHTML = originalText;
                this.disabled = false;
                setTimeout(() => {
                    window.location.href = '{{ route("login") }}';
                }, 1200);
                return;
            @endguest

            try {
                const response = await fetch(`/cart/add/${productId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ quantity: 1 })
                });

                const data = await response.json();

                if (data.success) {
                    // Update cart count in navbar
                    const cartCount = document.getElementById('cart-count');
                    if (cartCount) {
                        cartCount.textContent = data.cart_count;
                    }
                    showNotification('🛒 ' + data.message, 'success');
                } else {
                    showNotification(data.message || 'Error adding to cart', 'error');
                }
            } catch (err) {
                console.error('Error adding to cart:', err);
                showNotification('Error adding product to cart!', 'error');
            } finally {
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
            }
        });
    });

    // Simple notification function
    function showNotification(message, type = 'info') {
        // Remove existing notifications
        const existing = document.querySelector('.custom-notification');
        if (existing) existing.remove();

        const colors = {
            success: 'bg-green-500',
            error: 'bg-red-500',
            info: 'bg-blue-500',
            warning: 'bg-orange-500'
        };

        const toast = document.createElement('div');
        toast.className = `custom-notification fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50`;
        toast.innerHTML = `
            <div class="flex items-center space-x-2">
                <span class="font-medium">${message}</span>
            </div>
        `;
        
        document.body.appendChild(toast);

        // Remove after 3 seconds
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }

    // Show notification with HTML content (used for view wishlist link)
    function showNotificationHtml(htmlContent, type = 'info') {
        const existing = document.querySelector('.custom-notification');
        if (existing) existing.remove();

        const colors = {
            success: 'bg-green-500',
            error: 'bg-red-500',
            info: 'bg-blue-500',
            warning: 'bg-orange-500'
        };

        const toast = document.createElement('div');
        toast.className = `custom-notification fixed top-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50`;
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

    // Debug: Check if buttons are working
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Shop page loaded successfully');
        
        // Add click listeners to all wishlist buttons
            document.querySelectorAll('.wishlist-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                console.log('Favorites button clicked:', this.dataset.productId);
            });
        });
        // Debug helper: log clicks inside product cards to help diagnose blocked buttons
        document.addEventListener('click', function(e) {
            const productCard = e.target.closest('.product-card');
            if (productCard) {
                console.log('Product card click target:', e.target, 'product-id:', productCard.querySelector('[data-product-id]')?.dataset?.productId || null);
            }
        }, true);
        
        // Check if user is logged in
        @auth
            console.log('User is authenticated');
        @else
            console.log('User is guest');
            // Redirect guests to login when clicking favorites
            document.querySelectorAll('.wishlist-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    @guest
                    e.preventDefault();
                    showNotification('Please login to use favorites', 'warning');
                    setTimeout(() => {
                        window.location.href = '{{ route("login") }}';
                    }, 1500);
                    @endguest
                });
            });
        @endauth
    });

    // Favorites toggle function
    async function toggleWishlist(productId, buttonElement) {
        console.log('Toggling favorites for product:', productId);

        if (!buttonElement) {
            buttonElement = document.querySelector(`.wishlist-btn[data-product-id="${productId}"]`);
        }

        // Prevent concurrent toggles on same button
        if (!buttonElement) return;
        if (buttonElement.dataset.toggling === '1') return;
        buttonElement.dataset.toggling = '1';
        buttonElement.disabled = true;

        const originalInner = buttonElement.innerHTML;
        // show a single spinner icon while request is in-flight
        buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin text-gray-600"></i>';

        @guest
            showNotification('Please login to add products to favorites', 'warning');
            // restore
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
                // restore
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
            // restore
            buttonElement.innerHTML = originalInner;
        } finally {
            buttonElement.disabled = false;
            buttonElement.dataset.toggling = '0';
        }
    }
</script>
    
</body>
</html>