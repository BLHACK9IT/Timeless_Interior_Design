@php
use App\Models\Cart;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

$cartCount = 0;
$favoritesCount = 0;
if (Auth::check()) {
    $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');
    $favoritesCount = Favorite::where('user_id', Auth::id())->count();
}

// Detect if current route is home
$isHome = request()->routeIs('user.home');
@endphp

<nav id="navbar"
     class="fixed top-6 left-1/2 transform -translate-x-1/2 w-[90%] md:w-[80%] 
            bg-white/10 backdrop-blur-md border border-white/20 text-white 
            rounded-2xl shadow-lg transition-all duration-500 z-50 px-6 py-3 flex items-center justify-between">

    <div class="font-bold text-orange-400 text-2xl tracking-wide">
        Timeless<span class="text-white"> Design</span>
    </div>

    <!-- Desktop Links -->
    <ul class="hidden md:flex space-x-8 text-sm font-medium">
        <li>
            <a href="{{ $isHome ? '#home' : route('user.home') }}" 
               class="{{ $isHome ? 'text-orange-400' : 'text-gray-300 hover:text-orange-400' }} font-medium transition-colors duration-300">
               Home
            </a>
        </li>
        <li>
            <a href="{{ route('user.shop.index') }}" 
               class="{{ Route::currentRouteName() === 'user.shop.index' ? 'text-orange-400' : 'text-gray-300 hover:text-orange-400' }} font-medium transition-colors duration-300">
               Shop
            </a>
        </li>
        <li>
            <a href="{{ $isHome ? '#about' : route('user.home') . '#about' }}" 
               class="{{ $isHome ? 'text-orange-400' : 'text-gray-300 hover:text-orange-400' }} font-medium transition-colors duration-300">
               About
            </a>
        </li>
        <li>
            <a href="{{ $isHome ? '#services' : route('user.home') . '#services' }}" 
               class="{{ $isHome ? 'text-orange-400' : 'text-gray-300 hover:text-orange-400' }} font-medium transition-colors duration-300">
               Services
            </a>
        </li>
    </ul>

    <!-- Right section -->
    <div class="flex items-center space-x-4">
        <!-- Cart -->
        @auth
            <a href="{{ route('user.cart.index') }}" 
               class="{{ Route::currentRouteName() === 'user.cart.index' ? 'text-orange-400' : 'text-gray-300 hover:text-orange-400' }} font-medium relative transition-colors duration-300 mr-4">
                <i class="fas fa-shopping-cart"></i>
                <span id="cart-count" class="absolute -top-2 -right-3 bg-orange-500 text-black text-xs rounded-full px-1.5 font-bold min-w-[20px] text-center">
                    {{ $cartCount }}
                </span>
            </a>

            <a href="{{ route('user.favorites.index') }}" 
               class="{{ Route::currentRouteName() === 'user.favorites.index' ? 'text-orange-400' : 'text-gray-300 hover:text-orange-400' }} font-medium relative transition-colors duration-300">
                <i class="fas fa-heart"></i>
                <span id="favorites-count" class="absolute -top-2 -right-3 bg-orange-500 text-black text-xs rounded-full px-1.5 font-bold min-w-[20px] text-center">
                    {{ $favoritesCount }}
                </span>
            </a>
        @else
            <a href="{{ route('login') }}" 
               class="text-gray-300 hover:text-orange-400 font-medium relative transition-colors duration-300 mr-4">
                <i class="fas fa-shopping-cart"></i>
                <span id="cart-count" class="absolute -top-2 -right-3 bg-orange-500 text-black text-xs rounded-full px-1.5 font-bold min-w-[20px] text-center">
                    0
                </span>
            </a>

            <a href="{{ route('login') }}" 
               class="text-gray-300 hover:text-orange-400 font-medium relative transition-colors duration-300">
                <i class="fas fa-heart"></i>
                <span id="favorites-count" class="absolute -top-2 -right-3 bg-orange-500 text-black text-xs rounded-full px-1.5 font-bold min-w-[20px] text-center">
                    0
                </span>
            </a>
        @endauth

        <!-- Profile / Auth -->
        @auth
            <div class="relative">
                <button id="profile-btn" class="flex items-center gap-2 px-3 py-1 bg-gray-700 rounded-lg hover:bg-gray-600 transition duration-300">
                    <i class="fas fa-user"></i>
                    <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                </button>
                <div id="profile-menu" class="absolute right-0 mt-2 w-40 bg-gray-800 rounded-lg shadow-lg transform -translate-y-3 opacity-0 scale-95 pointer-events-none transition-all duration-200 ease-out border border-gray-600">
                    <a href="{{ route('user.profile.edit') }}" class="block px-4 py-2 text-gray-300 border-b border-gray-600 hover:bg-gray-700">
                        <i class="fas fa-user-circle mr-2"></i>{{ Auth::user()->name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-red-400 hover:bg-gray-700 rounded transition-colors duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-semibold px-4 py-2 rounded-lg transition-all duration-300 transform hover:scale-105">
                Login
            </a>
        @endauth

        <!-- Mobile menu button -->
        <button id="menu-toggle" class="md:hidden text-white text-2xl ml-2 transition-transform duration-300">☰</button>
    </div>

    <!-- Mobile Menu - Fixed positioning -->
    <div id="mobile-menu" class="absolute top-full left-0 w-full bg-gray-800/95 backdrop-blur-md md:hidden transform -translate-y-5 opacity-0 pointer-events-none transition-all duration-300 z-40 rounded-b-2xl border border-white/10 shadow-xl mt-3">
        <ul class="flex flex-col p-4 space-y-2 text-center">
            <li>
                <a href="{{ $isHome ? '#home' : route('user.home') }}" 
                   class="block py-3 px-4 rounded-lg hover:bg-white/10 hover:text-orange-400 transition-all duration-300 font-medium mobile-nav-link">
                   Home
                </a>
            </li>
            <li>
                <a href="{{ route('user.shop.index') }}" 
                   class="block py-3 px-4 rounded-lg hover:bg-white/10 hover:text-orange-400 transition-all duration-300 font-medium mobile-nav-link">
                   Shop
                </a>
            </li>
            <li>
                <a href="{{ $isHome ? '#about' : route('user.home') . '#about' }}" 
                   class="block py-3 px-4 rounded-lg hover:bg-white/10 hover:text-orange-400 transition-all duration-300 font-medium mobile-nav-link">
                   About
                </a>
            </li>
            <li>
                <a href="{{ $isHome ? '#services' : route('user.home') . '#services' }}" 
                   class="block py-3 px-4 rounded-lg hover:bg-white/10 hover:text-orange-400 transition-all duration-300 font-medium mobile-nav-link">
                   Services
                </a>
            </li>
            
            <!-- Mobile auth section -->
            @guest
            <li class="pt-2 border-t border-white/10">
                <a href="{{ route('login') }}" 
                   class="block py-3 px-4 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-semibold rounded-lg transition-all duration-300 mt-2 mobile-nav-link">
                   Login
                </a>
            </li>
            @endguest
        </ul>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const profileBtn = document.getElementById('profile-btn');
    const profileMenu = document.getElementById('profile-menu');
    
    let isMenuOpen = false;
    let isProfileOpen = false;

    // Mobile menu toggle - Fixed version
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            if (isMenuOpen) {
                // Close menu
                mobileMenu.style.transform = 'translateY(-5px)';
                mobileMenu.style.opacity = '0';
                mobileMenu.style.pointerEvents = 'none';
                menuToggle.style.transform = 'rotate(0deg)';
                menuToggle.innerHTML = '☰';
                document.body.style.overflow = 'auto';
            } else {
                // Open menu
                mobileMenu.style.transform = 'translateY(0)';
                mobileMenu.style.opacity = '1';
                mobileMenu.style.pointerEvents = 'auto';
                menuToggle.style.transform = 'rotate(90deg)';
                menuToggle.innerHTML = '✕';
                document.body.style.overflow = 'hidden';
                
                // Close profile menu if open
                if (isProfileOpen) {
                    closeProfileMenu();
                }
            }
            
            isMenuOpen = !isMenuOpen;
        });
    }

    // Profile menu toggle
    if (profileBtn && profileMenu) {
        profileBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            
            if (isProfileOpen) {
                closeProfileMenu();
            } else {
                // Open profile menu
                profileMenu.style.transform = 'translateY(0)';
                profileMenu.style.opacity = '1';
                profileMenu.style.pointerEvents = 'auto';
                
                // Close mobile menu if open
                if (isMenuOpen) {
                    closeMobileMenu();
                }
            }
            
            isProfileOpen = !isProfileOpen;
        });
    }

    // Close menus when clicking outside
    document.addEventListener('click', function(e) {
        // Only close if click is outside both menus and buttons
        if (!mobileMenu.contains(e.target) && e.target !== menuToggle) {
            if (isMenuOpen) {
                closeMobileMenu();
            }
        }
        
        if (profileBtn && profileMenu && !profileMenu.contains(e.target) && e.target !== profileBtn) {
            if (isProfileOpen) {
                closeProfileMenu();
            }
        }
    });

    // Handle mobile navigation links - prevent default for anchor links on same page
    const mobileLinks = document.querySelectorAll('.mobile-nav-link');
    mobileLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // If it's an anchor link on the same page
            if (href && href.includes('#')) {
                if (isMenuOpen) {
                    closeMobileMenu();
                }
                
                // Allow default behavior for anchor links
                return true;
            }
            
            // For regular links, close menu and allow navigation
            if (isMenuOpen) {
                closeMobileMenu();
            }
        });
    });

    function closeMobileMenu() {
        if (mobileMenu && menuToggle) {
            mobileMenu.style.transform = 'translateY(-5px)';
            mobileMenu.style.opacity = '0';
            mobileMenu.style.pointerEvents = 'none';
            menuToggle.style.transform = 'rotate(0deg)';
            menuToggle.innerHTML = '☰';
            document.body.style.overflow = 'auto';
            isMenuOpen = false;
        }
    }

    function closeProfileMenu() {
        if (profileMenu) {
            profileMenu.style.transform = 'translateY(-10px)';
            profileMenu.style.opacity = '0';
            profileMenu.style.pointerEvents = 'none';
            isProfileOpen = false;
        }
    }

    // Close menus on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (isMenuOpen) closeMobileMenu();
            if (isProfileOpen) closeProfileMenu();
        }
    });

    // Handle window resize - close mobile menu on desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768 && isMenuOpen) {
            closeMobileMenu();
        }
    });
});
</script>

<style>
/* Additional styles for better mobile experience */
@media (max-width: 767px) {
    body.menu-open {
        overflow: hidden;
    }
    
    #mobile-menu {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }
    
    .mobile-nav-link {
        -webkit-tap-highlight-color: transparent;
    }
}

/* Smooth scrolling for anchor links */
html {
    scroll-behavior: smooth;
}
</style>