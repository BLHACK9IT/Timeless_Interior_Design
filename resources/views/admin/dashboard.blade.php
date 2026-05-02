<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Timeless Home Design</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Alpine.js for dropdown functionality -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        timeless: {
                            orange: '#f97316',
                            amber: '#f59e0b',
                            dark: '#0f172a',
                            card: '#1e293b',
                            accent: '#ea580c'
                        }
                    },
                    animation: {
                        'glow': 'glow 3s ease-in-out infinite alternate',
                        'float': 'float 6s ease-in-out infinite',
                        'slide-in': 'slideIn 0.6s ease-out',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite'
                    },
                    keyframes: {
                        glow: {
                            '0%': { 'box-shadow': '0 0 20px rgba(249, 115, 22, 0.5)' },
                            '100%': { 'box-shadow': '0 0 40px rgba(249, 115, 22, 0.8), 0 0 60px rgba(245, 158, 11, 0.6)' }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-12px)' }
                        },
                        slideIn: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-timeless-dark min-h-screen text-white overflow-x-hidden">
    <!-- Animated Background Orbs -->
    <div class="fixed w-80 h-80 bg-orange-500/10 rounded-full blur-3xl top-10 left-10 animate-float"></div>
    <div class="fixed w-96 h-96 bg-amber-500/10 rounded-full blur-3xl bottom-10 right-10 animate-float" style="animation-delay: 2s;"></div>
    <div class="fixed w-64 h-64 bg-orange-600/10 rounded-full blur-3xl top-1/2 left-1/3 animate-float" style="animation-delay: 4s;"></div>

    <!-- Admin Header -->
 <!-- Admin Header - Add z-50 to header -->
<header class="relative bg-timeless-card/80 backdrop-blur-xl border-b border-orange-500/30 shadow-2xl z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center space-x-4">
                <a href="{{ route('user.home') }}" class="text-2xl font-bold text-orange-500 hover:text-orange-400 transition-colors cursor-pointer">
                    <i class="fas fa-home mr-2"></i>Home
                </a>
                <div class="text-2xl font-bold bg-gradient-to-r from-timeless-orange to-timeless-amber bg-clip-text text-transparent animate-glow">
                    <i class="fas fa-crown mr-2"></i>
                    Timeless<span class="text-white">Admin</span>
                </div>
            </div>
            <div class="flex items-center space-x-6">
                <div class="flex items-center space-x-3 bg-timeless-card/50 px-4 py-2 rounded-full border border-orange-500/20">
                    <div class="w-2 h-2 bg-gradient-to-r from-timeless-orange to-timeless-amber rounded-full animate-pulse"></div>
                    <span class="text-timeless-orange font-medium">Welcome, {{ Auth::user()->name }}</span>
                </div>
                
                <!-- Admin Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button 
                        @click="open = !open"
                        class="bg-gradient-to-r from-timeless-orange to-timeless-amber text-white px-6 py-2 rounded-lg font-semibold transition-all duration-300 hover:scale-105 hover:animate-glow flex items-center space-x-2 cursor-pointer"
                    >
                        <i class="fas fa-cog"></i>
                        <span>Admin</span>
                        <i class="fas fa-chevron-down text-sm transition-transform duration-300" :class="{'rotate-180': open}"></i>
                    </button>
                    
                    <!-- Dropdown Menu - Increased z-index -->
                    <div 
                        x-show="open"
                        @click.outside="open = false"
                        class="absolute right-0 mt-2 w-64 bg-timeless-card/90 backdrop-blur-xl border border-orange-500/30 rounded-lg shadow-2xl z-[100]"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 transform translate-y-0"
                        x-transition:leave-end="opacity-0 transform translate-y-2"
                        style="display: none;"
                    >
                        <div class="p-4 space-y-2">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-orange-300 bg-orange-500/20 border border-orange-500/30 rounded-lg transition-all duration-300 group cursor-pointer">
                                <i class="fas fa-tachometer-alt w-5"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-300 hover:bg-orange-500/20 hover:text-orange-300 rounded-lg transition-all duration-300 group cursor-pointer">
                                <i class="fas fa-cube w-5"></i>
                                <span>Products</span>
                                <span class="ml-auto bg-orange-500 text-white text-xs px-2 py-1 rounded-full">
                                    {{ $totalProducts ?? 0 }}
                                </span>
                            </a>
                            <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-300 hover:bg-orange-500/20 hover:text-orange-300 rounded-lg transition-all duration-300 group cursor-pointer">
                                <i class="fas fa-tags w-5"></i>
                                <span>Categories</span>
                                <span class="ml-auto bg-orange-500 text-white text-xs px-2 py-1 rounded-full">
                                    {{ $totalCategories ?? 0 }}
                                </span>
                            </a>
                            <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-300 hover:bg-orange-500/20 hover:text-orange-300 rounded-lg transition-all duration-300 group cursor-pointer">
                                <i class="fas fa-shopping-bag w-5"></i>
                                <span>Orders</span>
                                <span class="ml-auto bg-orange-500 text-white text-xs px-2 py-1 rounded-full">
                                    {{ $totalOrders ?? 0 }}
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('user.home') }}" class="group relative overflow-hidden bg-gradient-to-r from-timeless-orange to-timeless-amber text-white px-6 py-2 rounded-lg font-semibold transition-all duration-300 hover:scale-105 hover:animate-glow cursor-pointer">
                    <i class="fas fa-external-link-alt mr-2"></i>View Site
                    <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-300 hover:text-timeless-orange transition-colors duration-300 group cursor-pointer">
                        <i class="fas fa-sign-out-alt mr-2 group-hover:animate-pulse"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
    <!-- Main Content -->
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-12 text-center animate-slide-in">
            <div class="inline-flex items-center justify-center mb-4">
                <span class="text-timeless-orange bg-orange-500/20 px-6 py-3 rounded-full text-lg font-semibold backdrop-blur-sm border border-orange-500/30">
                    <i class="fas fa-gem mr-2"></i>Admin Command Center
                </span>
            </div>
            <h1 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight">
                <span class="bg-gradient-to-r from-timeless-orange to-timeless-amber bg-clip-text text-transparent">Dashboard</span>
            </h1>
            <p class="text-orange-200 text-xl max-w-2xl mx-auto">
                Manage your luxury furniture empire with precision and style
            </p>
            <div class="w-32 h-1 bg-gradient-to-r from-timeless-orange to-timeless-amber mx-auto mt-6 rounded-full"></div>
        </div>

        <!-- Statistics Overview -->
             <!-- Statistics Overview - 3 per row -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            <!-- Total Products -->
            <div class="group relative bg-timeless-card/60 backdrop-blur-lg rounded-2xl p-6 border border-orange-500/20 hover:border-timeless-orange transition-all duration-500 hover:scale-105 animate-float">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-500/10 to-amber-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-orange-200 text-sm font-light mb-2">TOTAL PRODUCTS</p>
                        <p class="text-4xl font-bold text-timeless-orange">{{ $totalProducts ?? 0 }}</p>
                        <p class="text-amber-400 text-xs mt-1"><i class="fas fa-arrow-up mr-1"></i>Premium Collection</p>
                    </div>
                    <div class="bg-gradient-to-br from-timeless-orange to-timeless-amber p-4 rounded-2xl group-hover:animate-glow">
                        <i class="fas fa-couch text-white text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Total Categories -->
            <div class="group relative bg-timeless-card/60 backdrop-blur-lg rounded-2xl p-6 border border-amber-500/20 hover:border-amber-400 transition-all duration-500 hover:scale-105 animate-float" style="animation-delay: 0.2s">
                <div class="absolute inset-0 bg-gradient-to-br from-amber-500/10 to-yellow-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-amber-200 text-sm font-light mb-2">CATEGORIES</p>
                        <p class="text-4xl font-bold text-amber-400">{{ $totalCategories ?? 0 }}</p>
                        <p class="text-orange-400 text-xs mt-1"><i class="fas fa-layer-group mr-1"></i>Organized Styles</p>
                    </div>
                    <div class="bg-gradient-to-br from-amber-500 to-yellow-600 p-4 rounded-2xl">
                        <i class="fas fa-tags text-white text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Total Users -->
            <div class="group relative bg-timeless-card/60 backdrop-blur-lg rounded-2xl p-6 border border-orange-600/20 hover:border-orange-500 transition-all duration-500 hover:scale-105 animate-float" style="animation-delay: 0.4s">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-600/10 to-red-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-orange-200 text-sm font-light mb-2">ELITE CLIENTS</p>
                        <p class="text-4xl font-bold text-orange-500">{{ $totalUsers ?? 0 }}</p>
                        <p class="text-amber-400 text-xs mt-1"><i class="fas fa-star mr-1"></i>Premium Community</p>
                    </div>
                    <div class="bg-gradient-to-br from-orange-600 to-red-600 p-4 rounded-2xl">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="group relative bg-timeless-card/60 backdrop-blur-lg rounded-2xl p-6 border border-blue-500/20 hover:border-blue-400 transition-all duration-500 hover:scale-105 animate-float" style="animation-delay: 0.6s">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-cyan-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-blue-200 text-sm font-light mb-2">TOTAL ORDERS</p>
                        <p class="text-4xl font-bold text-blue-400">{{ $totalOrders ?? 0 }}</p>
                        <p class="text-cyan-400 text-xs mt-1"><i class="fas fa-shopping-bag mr-1"></i>All Time</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-500 to-cyan-600 p-4 rounded-2xl">
                        <i class="fas fa-shopping-bag text-white text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Pending Orders -->
            <div class="group relative bg-timeless-card/60 backdrop-blur-lg rounded-2xl p-6 border border-yellow-500/20 hover:border-yellow-400 transition-all duration-500 hover:scale-105 animate-float" style="animation-delay: 0.8s">
                <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-orange-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-yellow-200 text-sm font-light mb-2">PENDING ORDERS</p>
                        <p class="text-4xl font-bold text-yellow-400">{{ $pendingOrders ?? 0 }}</p>
                        <p class="text-orange-400 text-xs mt-1"><i class="fas fa-clock mr-1"></i>Needs Attention</p>
                    </div>
                    <div class="bg-gradient-to-br from-yellow-500 to-orange-600 p-4 rounded-2xl">
                        <i class="fas fa-clock text-white text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Today's Orders -->
            <div class="group relative bg-timeless-card/60 backdrop-blur-lg rounded-2xl p-6 border border-green-500/20 hover:border-green-400 transition-all duration-500 hover:scale-105 animate-float" style="animation-delay: 1s">
                <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 to-emerald-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-green-200 text-sm font-light mb-2">TODAY'S ORDERS</p>
                        <p class="text-4xl font-bold text-green-400">{{ $todayOrders ?? 0 }}</p>
                        <p class="text-emerald-400 text-xs mt-1"><i class="fas fa-calendar-day mr-1"></i>Today</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-500 to-emerald-600 p-4 rounded-2xl">
                        <i class="fas fa-calendar-day text-white text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Rest of your dashboard content remains exactly the same -->
        <!-- Main Dashboard Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Analytics & Alerts -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Stock Alerts -->
               <!-- Stock Alerts - REPLACE THIS ENTIRE SECTION -->
<div class="relative bg-timeless-card/60 backdrop-blur-lg rounded-2xl p-6 border border-red-500/30 hover:border-red-400 transition-all duration-500 group">
    <div class="absolute -top-3 left-6 bg-gradient-to-r from-red-500 to-pink-600 px-4 py-1 rounded-full text-sm font-semibold animate-pulse-slow">
        <i class="fas fa-fire mr-2"></i>STOCK ALERTS
    </div>
    <h3 class="text-xl font-bold text-red-400 mb-6 mt-4">INVENTORY MONITOR</h3>
    <div class="space-y-4">
        @forelse($lowStockProducts as $product)
        <div class="flex items-center justify-between p-4 bg-gradient-to-r from-red-500/20 to-red-600/10 border border-red-500/30 rounded-xl hover:border-red-400 transition-all duration-300 group/item">
            <div class="flex items-center space-x-4">
                <div class="w-2 h-2 bg-red-400 rounded-full animate-pulse"></div>
                <div>
                    <p class="font-semibold text-white">{{ $product->name }}</p>
                    <p class="text-sm text-red-300">
                        Low Stock: {{ $product->stock_quantity }} units remaining
                        @if($product->low_stock_threshold)
                        (Threshold: {{ $product->low_stock_threshold }})
                        @endif
                    </p>
                </div>
            </div>
            <a href="{{ route('admin.products.edit', $product) }}" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-semibold transition-all duration-300 transform hover:scale-105 cursor-pointer">
                RESTOCK
            </a>
        </div>
        @empty
        <div class="text-center py-8">
            <i class="fas fa-check-circle text-green-400 text-3xl mb-3"></i>
            <p class="text-green-400 font-semibold">All products are well stocked!</p>
        </div>
        @endforelse
    </div>
</div>

                <!-- Recent Activity -->
                <div class="relative bg-timeless-card/60 backdrop-blur-lg rounded-2xl p-6 border border-amber-500/30 group">
                    <div class="absolute -top-3 left-6 bg-gradient-to-r from-amber-500 to-yellow-600 px-4 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-bolt mr-2"></i>RECENT ACTIVITY
                    </div>
                    <h3 class="text-xl font-bold text-amber-400 mb-6 mt-4">LATEST ORDERS</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-gradient-to-r from-amber-500/10 to-orange-500/10 border border-amber-500/20 rounded-xl hover:border-amber-400 transition-all duration-300">
                            <div>
                                <p class="font-semibold text-white">ORDER #TL-001</p>
                                <p class="text-sm text-amber-300">John Doe • $2,999.99 • 2 hours ago</p>
                            </div>
                            <span class="px-3 py-1 bg-green-500/20 text-green-400 border border-green-500/30 rounded-full text-xs font-semibold">COMPLETED</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Quick Actions & Stats -->
            <div class="space-y-8">
                <!-- Quick Actions -->
                <div class="relative bg-timeless-card/60 backdrop-blur-lg rounded-2xl p-6 border border-timeless-orange/30 group">
                    <div class="absolute -top-3 left-6 bg-gradient-to-r from-timeless-orange to-timeless-amber px-4 py-1 rounded-full text-sm font-semibold text-white">
                        <i class="fas fa-rocket mr-2"></i>QUICK ACTIONS
                    </div>
                    <h3 class="text-xl font-bold text-timeless-orange mb-6 mt-4">MANAGEMENT TOOLS</h3>
                    <div class="space-y-4">
                        <a href="{{ route('admin.products.create') }}" class="block w-full bg-gradient-to-r from-timeless-orange to-timeless-amber hover:from-amber-500 hover:to-orange-500 text-white text-center py-4 px-6 rounded-xl font-bold transition-all duration-500 transform hover:scale-105 hover:shadow-2xl group/btn">
                            <i class="fas fa-plus mr-2 group-hover/btn:animate-bounce"></i>ADD PRODUCT
                            <div class="absolute inset-0 bg-white/20 rounded-xl translate-y-full group-hover/btn:translate-y-0 transition-transform duration-300"></div>
                        </a>
                        <a href="{{ route('admin.categories.create') }}" class="block w-full bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-yellow-500 hover:to-amber-500 text-white text-center py-4 px-6 rounded-xl font-bold transition-all duration-500 transform hover:scale-105 hover:shadow-2xl">
                            <i class="fas fa-tag mr-2"></i>ADD CATEGORY
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="block w-full border border-orange-500/30 bg-orange-500/10 hover:bg-orange-500/20 text-orange-300 text-center py-4 px-6 rounded-xl font-bold transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-cubes mr-2"></i>MANAGE PRODUCTS
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="block w-full border border-amber-500/30 bg-amber-500/10 hover:bg-amber-500/20 text-amber-300 text-center py-4 px-6 rounded-xl font-bold transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-tags mr-2"></i>MANAGE CATEGORIES
                        </a>
                    </div>
                </div>

                <!-- Category Distribution -->
                <div class="relative bg-timeless-card/60 backdrop-blur-lg rounded-2xl p-6 border border-orange-500/30 group">
                    <div class="absolute -top-3 left-6 bg-gradient-to-r from-orange-500 to-amber-500 px-4 py-1 rounded-full text-sm font-semibold text-white">
                        <i class="fas fa-chart-pie mr-2"></i>CATEGORIES
                    </div>
                    <h3 class="text-xl font-bold text-orange-400 mb-6 mt-4">COLLECTION STATS</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-gradient-to-r from-orange-500/10 to-amber-500/5 rounded-lg border border-orange-500/20">
                            <span class="text-orange-200">Living Room</span>
                            <div class="flex items-center space-x-3">
                                <div class="w-16 h-2 bg-timeless-card rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-timeless-orange to-timeless-amber rounded-full" style="width: 75%"></div>
                                </div>
                                <span class="font-bold text-timeless-orange">15</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gradient-to-r from-amber-500/10 to-yellow-500/5 rounded-lg border border-amber-500/20">
                            <span class="text-amber-200">Bedroom</span>
                            <div class="flex items-center space-x-3">
                                <div class="w-16 h-2 bg-timeless-card rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-amber-400 to-yellow-400 rounded-full" style="width: 40%"></div>
                                </div>
                                <span class="font-bold text-amber-400">8</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gradient-to-r from-yellow-500/10 to-orange-500/5 rounded-lg border border-yellow-500/20">
                            <span class="text-yellow-200">Dining</span>
                            <div class="flex items-center space-x-3">
                                <div class="w-16 h-2 bg-timeless-card rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-yellow-400 to-orange-400 rounded-full" style="width: 60%"></div>
                                </div>
                                <span class="font-bold text-yellow-400">12</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Enhanced animations matching your theme
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to all interactive elements
            const interactiveElements = document.querySelectorAll('.group');
            interactiveElements.forEach(element => {
                element.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px)';
                });
                element.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Auto-refresh animation for counters
            setInterval(() => {
                const counters = document.querySelectorAll('.text-4xl');
                counters.forEach(counter => {
                    counter.style.transform = 'scale(1.1)';
                    setTimeout(() => counter.style.transform = 'scale(1)', 300);
                });
            }, 10000);
        });
    </script>
</body>
</html>