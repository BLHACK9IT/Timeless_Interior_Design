<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorites - Timeless Home Design</title>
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

    <!-- Favorites Header -->
    <div class="bg-gray-900 py-2 pt-[100px] overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">My Favorites</h1>
            <p class="text-orange-100 text-lg">Your favorite timeless pieces</p>
        </div>
    </div>

    <!-- Favorites Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if($favoriteItems->count() > 0)
            <div class="flex justify-between items-center mb-8">
                <p class="text-gray-600">
                    {{ $favoriteItems->count() }} item{{ $favoriteItems->count() > 1 ? 's' : '' }} in your favorites
                </p>
                <button onclick="clearAllFavorites()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-semibold transition-colors">
                    <i class="fas fa-trash mr-2"></i>Clear All
                </button>
            </div>

            <!-- Favorites Items Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($favoriteItems as $favoriteItem)
                    @php $product = $favoriteItem->product; @endphp
                    <div class="product-card bg-white rounded-lg shadow-sm overflow-hidden fade-in group" data-favorite-id="{{ $favoriteItem->id }}">
                        <div class="relative">
                            <img src="{{ $product->primaryImage->image_url ?? '/images/placeholder-product.jpg' }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-48 object-cover">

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

                            <div class="absolute top-3 right-3 flex flex-col space-y-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <button class="remove-favorite-btn w-12 h-12 bg-white border border-gray-300 rounded-lg flex items-center justify-center hover:bg-red-50 hover:border-red-300 transition-colors"
                                        data-favorite-id="{{ $favoriteItem->id }}"
                                        onclick="removeFromFavorites({{ $favoriteItem->id }}, this)">
                                    <i class="fas fa-heart text-orange-500"></i>
                                </button>
                                <a href="{{ route('user.shop.show', $product) }}" 
                                   class="w-8 h-8 bg-white rounded-full shadow-md flex items-center justify-center hover:bg-gray-50 transition-colors">
                                    <i class="far fa-eye text-gray-600 hover:text-blue-500"></i>
                                </a>
                            </div>
                        </div>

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

                            <div class="flex space-x-2">
                                <button class="add-to-cart-btn flex-1 bg-orange-500 hover:bg-orange-600 text-white py-2 rounded-lg font-semibold transition-colors flex items-center justify-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                        data-product-id="{{ $product->id }}"
                                        {{ !$product->in_stock ? 'disabled' : '' }}>
                                    <i class="fas fa-shopping-cart"></i>
                                    <span>Add to Cart</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <i class="fas fa-heart text-gray-300 text-6xl mb-6"></i>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">Your favorites list is empty</h3>
                    <p class="text-gray-600 mb-8">Start exploring our collection and add your favorite items!</p>
                    <a href="{{ route('user.shop.index') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-semibold transition-colors inline-flex items-center space-x-2">
                        <i class="fas fa-shopping-bag"></i>
                        <span>Start Shopping</span>
                    </a>
                </div>
            </div>
        @endif
    </div>

    <x-whats-app-button />
    <x-footer />

    <script>
        // Remove from favorites functionality
        async function removeFromFavorites(favoriteId, button = null) {
            console.log('Removing from favorites:', favoriteId);
            
            const productCard = button ? button.closest('.product-card') : document.querySelector(`[data-favorite-id="${favoriteId}"]`);
            
            if (button) {
                const heartIcon = button.querySelector('i');
                const originalClass = heartIcon.className;
                heartIcon.className = 'fas fa-spinner fa-spin text-red-500';
                button.disabled = true;
            }

            try {
                const response = await fetch(`/favorites/remove/${favoriteId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                });

                const data = await response.json();
                console.log('Remove favorite response:', data);

                if (data.success) {
                    if (productCard) {
                        productCard.style.opacity = '0';
                        productCard.style.transform = 'translateY(-20px)';
                        setTimeout(() => {
                            productCard.remove();
                            document.getElementById('favorites-count').textContent = data.favorites_count;
                            const remainingItems = document.querySelectorAll('.product-card').length;
                            if (remainingItems === 0) {
                                location.reload();
                            }
                        }, 300);
                    }
                    showNotification('Removed from favorites!', 'info');
                } else {
                    throw new Error(data.message || 'Failed to remove from favorites');
                }
            } catch (error) {
                console.error('Remove favorite error:', error);
                showNotification('Error: ' + error.message, 'error');
                
                if (button) {
                    const heartIcon = button.querySelector('i');
                    heartIcon.className = 'fas fa-heart text-red-500';
                    button.disabled = false;
                }
            }
        }

        async function clearAllFavorites() {
            if (!confirm('Are you sure you want to remove all items from your favorites?')) {
                return;
            }

            try {
                const favoriteItems = document.querySelectorAll('[data-favorite-id]');
                const favoriteIds = Array.from(favoriteItems).map(item => item.dataset.favoriteId);

                for (const favoriteId of favoriteIds) {
                    await removeFromFavorites(favoriteId);
                    await new Promise(resolve => setTimeout(resolve, 100));
                }

                showNotification('All items removed from favorites!', 'success');
                setTimeout(() => { location.reload(); }, 1000);
            } catch (error) {
                console.error('Clear all favorites error:', error);
                showNotification('Error clearing favorites!', 'error');
            }
        }

        // Add to cart handler (same as shop page)
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                button.addEventListener('click', async function() {
                    const productId = this.dataset.productId;
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Adding...</span>';
                    this.disabled = true;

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
                            document.getElementById('cart-count').textContent = data.cart_count;
                            showNotification(data.message, 'success');
                        } else {
                            showNotification(data.message || 'Error adding to cart', 'error');
                        }
                    } catch (err) {
                        console.error('Error adding to cart:', err);
                        showNotification('Error adding product to cart!', 'error');
                    } finally {
                        this.innerHTML = originalText;
                        this.disabled = false;
                    }
                });
            });
        });

        // Notification function
        function showNotification(message, type = 'info') {
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                info: 'bg-blue-500',
                warning: 'bg-orange-500'
            };

            document.querySelectorAll('.fixed.bottom-4.right-4').forEach(notif => {
                notif.remove();
            });

            const toast = document.createElement('div');
            toast.className = `fixed bottom-4 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-y-full opacity-0 transition-all duration-300`;
            toast.innerHTML = `
                <div class="flex items-center space-x-2">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.classList.remove('translate-y-full', 'opacity-0');
                toast.classList.add('translate-y-0', 'opacity-100');
            }, 10);

            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-full', 'opacity-0');
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.remove();
                    }
                }, 300);
            }, 3000);
        }
    </script>
</body>
</html>
