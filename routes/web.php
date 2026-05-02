<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ShopController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\FavoriteController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

/** -------------------- PUBLIC ROUTES -------------------- **/
Route::get('/', [HomeController::class, 'index'])->name('user.home');

// Authentication (login / register / logout / password reset)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

// Password reset
Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Public shop routes (accessible to everyone)
Route::get('/shop', [ShopController::class, 'index'])->name('user.shop.index');
Route::get('/shop/{product}', [ShopController::class, 'show'])->name('user.shop.show');

/** -------------------- USER ROUTES (Only for role='user') -------------------- **/
Route::middleware(['auth', \App\Http\Middleware\UserMiddleware::class])->group(function () { // CHANGED: 'user' → 'user_role'
    // User home
    Route::get('/home', [HomeController::class, 'index'])->name('user.home.alternative');
    
    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('user.cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'store'])->name('user.cart.store');
    Route::put('/cart/update/{cart}', [CartController::class, 'update'])->name('user.cart.update');
    Route::delete('/cart/remove/{cart}', [CartController::class, 'destroy'])->name('user.cart.destroy');
    Route::get('/cart/count', [CartController::class, 'getCartCount'])->name('user.cart.count');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('user.profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('user.profile.update');

    // Favorites Routes
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('user.favorites.index');
    Route::post('/favorites/toggle/{product:id}', [FavoriteController::class, 'toggle'])->name('user.favorites.toggle');
    Route::delete('/favorites/remove/{favorite}', [FavoriteController::class, 'destroy'])->name('user.favorites.destroy');
    Route::get('/favorites/count', [FavoriteController::class, 'getFavoritesCount'])->name('user.favorites.count');

    // Backwards-compatible aliases
    Route::get('/wishlist', function () { return redirect()->route('user.favorites.index'); });
    Route::post('/wishlist/toggle/{product}', [FavoriteController::class, 'toggle']);
    Route::delete('/wishlist/remove/{favorite}', [FavoriteController::class, 'destroy']);
    Route::get('/wishlist/count', [FavoriteController::class, 'getFavoritesCount']);

    // Orders & Checkout
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('user.checkout.show');
    Route::post('/orders', [OrderController::class, 'store'])->name('user.orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('user.orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('user.orders.create');
    Route::get('/orders/{order}/show', [OrderController::class, 'show'])->name('user.orders.show');
    Route::get('/orders/{order}', [OrderController::class, 'view'])->name('user.orders.view');
    
    // Payment routes
    Route::post('/payment/process', [PaymentController::class, 'initializePaystack'])->name('user.payment.process');
    Route::get('/payment/paystack/verify', [PaymentController::class, 'verifyPaystack'])->name('payment.paystack.verify');
});

/** -------------------- ADMIN ROUTES (Only for role='admin') -------------------- **/
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () { // CHANGED: 'admin' → 'admin_role'
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    
    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    
    // Product Images
    Route::post('/products/{product}/images', [ProductImageController::class, 'store'])->name('products.images.store');
    Route::put('/products/images/{image}/primary', [ProductImageController::class, 'setPrimary'])->name('products.images.primary');
    Route::delete('/products/images/{image}', [ProductImageController::class, 'destroy'])->name('products.images.destroy');
    Route::post('/products/{product}/images/reorder', [ProductImageController::class, 'reorder'])->name('products.images.reorder');
    
    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::put('/orders/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.updatePaymentStatus');
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
});

/** -------------------- PAYMENT WEBHOOK (No CSRF protection) -------------------- **/
Route::post('/webhook/paystack', [\App\Http\Controllers\Webhook\PaystackWebhookController::class, 'handleWebhook'])
    ->name('webhook.paystack');

/** -------------------- DEBUG & TEST ROUTES -------------------- **/
// ... keep all your existing debug routes exactly as they were ...
Route::get('/test-payment-controller', function () {
    try {
        $paystackService = new \App\Services\PaystackService();
        $paymentController = new \App\Http\Controllers\User\PaymentController($paystackService);
        
        return [
            'success' => true,
            'message' => 'PaymentController is properly set up',
            'paystack_service' => 'Connected'
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
});

Route::get('/test-paystack-keys', function () {
    try {
        $paystack = new \App\Services\PaystackService();
        
        $testData = [
            'email' => 'test@example.com',
            'amount' => 1000,
            'reference' => 'TEST_' . uniqid(),
        ];
        
        $response = $paystack->initializeTransaction($testData);
        
        return [
            'paystack_response' => $response,
            'keys_working' => $response['status'] ?? false,
            'message' => $response['message'] ?? 'No message'
        ];
        
    } catch (\Exception $e) {
        return [
            'error' => $e->getMessage(),
            'keys_working' => false
        ];
    }
});

Route::get('/test-ssl-setup', function () {
    try {
        $paystackService = new \App\Services\PaystackService();
        $sslTest = $paystackService->testSSLConnection();
        
        $testData = [
            'email' => 'test@example.com',
            'amount' => 1000,
            'reference' => 'TEST_' . uniqid(),
        ];
        
        $paystackResponse = $paystackService->initializeTransaction($testData);
        
        return [
            'ssl_configuration' => $sslTest,
            'paystack_test' => $paystackResponse,
            'overall_status' => $paystackResponse['status'] ? 'SUCCESS' : 'FAILED'
        ];
        
    } catch (\Exception $e) {
        return [
            'error' => $e->getMessage(),
            'ssl_configuration' => (new \App\Services\PaystackService())->testSSLConnection(),
        ];
    }
});

Route::get('/test-network', function () {
    $tests = [];
    
    $host = 'api.paystack.co';
    $ip = gethostbyname($host);
    $tests['dns_resolution'] = [
        'host' => $host,
        'resolved_ip' => $ip,
        'success' => $ip !== $host
    ];
    
    $connected = @fsockopen($host, 443, $errno, $errstr, 10);
    $tests['port_443_connectivity'] = [
        'success' => $connected !== false,
        'error' => $connected ? null : "$errno: $errstr"
    ];
    if ($connected) fclose($connected);
    
    $tests['local_network'] = [
        'localhost' => @fsockopen('localhost', 80, $errno, $errstr, 5) !== false,
        'google_dns' => @fsockopen('8.8.8.8', 53, $errno, $errstr, 5) !== false
    ];
    
    return $tests;
});

Route::get('    ', function () {
    return [
        'is_authenticated' => auth()->check(),
        'user_id' => auth()->check() ? auth()->id() : null,
        'user_name' => auth()->check() ? auth()->user()->name : 'Not logged in',
        'session_id' => session()->getId(),
        'all_session' => session()->all()
    ];
});

// Add to routes/web.php
Route::get('/test-middleware-names', function () {
    return [
        'admin_middleware' => app('router')->getMiddleware()['admin_role'] ?? 'NOT FOUND',
        'user_middleware' => app('router')->getMiddleware()['user_role'] ?? 'NOT FOUND',
        'all_middleware' => array_keys(app('router')->getMiddleware())
    ];
});


Route::get('/test-middleware-loading', function () {
    try {
        // Test loading AdminMiddleware
        $adminMiddleware = new \App\Http\Middleware\AdminMiddleware();
        $adminResult = 'AdminMiddleware: LOADED SUCCESSFULLY';
    } catch (\Exception $e) {
        $adminResult = 'AdminMiddleware ERROR: ' . $e->getMessage();
    }

    try {
        // Test loading UserMiddleware
        $userMiddleware = new \App\Http\Middleware\UserMiddleware();
        $userResult = 'UserMiddleware: LOADED SUCCESSFULLY';
    } catch (\Exception $e) {
        $userResult = 'UserMiddleware ERROR: ' . $e->getMessage();
    }

    return [
        'admin_middleware' => $adminResult,
        'user_middleware' => $userResult,
    ];
});

Route::get('/test-admin-route', function () {
    return "Admin middleware test route - SUCCESS!";
})->middleware(['auth', 'admin']);

Route::get('/test-user-route', function () {
    return "User middleware test route - SUCCESS!";
})->middleware(['auth', 'user']);


// Test routes for access control
Route::get('/test-admin-access', function () {
    return "Admin access test - SUCCESS! You are an admin.";
})->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class]);

Route::get('/test-user-access', function () {
    return "User access test - SUCCESS! You are a regular user.";
})->middleware(['auth', \App\Http\Middleware\UserMiddleware::class]);

// Test what happens when wrong role accesses protected area
Route::get('/test-wrong-access', function () {
    return [
        'user' => Auth::user(),
        'role' => Auth::user()->role,
        'is_admin' => Auth::user()->role === 'admin',
        'is_user' => Auth::user()->role === 'user'
    ];
});