<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsletterAdminController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\PageAdminController;
use App\Http\Controllers\Admin\PartController;
use App\Http\Controllers\Admin\ReturnController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\VehicleAdminController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Vehicle
Route::post('/vehicle/select', [VehicleController::class, 'select'])->name('vehicle.select');
Route::post('/vehicle/clear', [VehicleController::class, 'clear'])->name('vehicle.clear');
Route::get('/api/vehicles/makes', [VehicleController::class, 'makes'])->name('api.vehicles.makes');
Route::get('/api/vehicles/models', [VehicleController::class, 'models'])->name('api.vehicles.models');

// Search
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');

// Catalog
Route::get('/parts', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/parts/category/{slug}', [CatalogController::class, 'category'])->name('catalog.category');
Route::get('/parts/category/{cat}/{sub}', [CatalogController::class, 'subcategory'])->name('catalog.subcategory');
Route::get('/parts/{slug}', [ProductController::class, 'show'])->name('product.show');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::post('/cart/shipping', [CartController::class, 'setShipping'])->name('cart.shipping');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place');
Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

// Order track
Route::get('/track-order', [OrderController::class, 'trackForm'])->name('order.track');
Route::post('/track-order', [OrderController::class, 'track'])->name('order.track.post');

// Pages / contact
Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Account
Route::middleware(['auth'])->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
    Route::post('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::get('/password', [AccountController::class, 'changePassword'])->name('password');
    Route::post('/password', [AccountController::class, 'updatePassword'])->name('password.update');
    Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [AccountController::class, 'orderDetail'])->name('order.detail');
    Route::post('/orders/{order}/reorder', [AccountController::class, 'reorder'])->name('order.reorder');
    Route::get('/wishlist', [AccountController::class, 'wishlist'])->name('wishlist');
    Route::post('/addresses', [AccountController::class, 'saveAddress'])->name('address.save');
    Route::get('/returns/create/{order}', [AccountController::class, 'returnForm'])->name('return.form');
    Route::post('/returns', [AccountController::class, 'submitReturn'])->name('return.submit');
});
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->middleware('auth')->name('wishlist.toggle');

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth.admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('parts', PartController::class);
        Route::post('parts/bulk-action', [PartController::class, 'bulkAction'])->name('parts.bulk');
        Route::get('parts-import', [PartController::class, 'importForm'])->name('parts.import');
        Route::post('parts-import', [PartController::class, 'import'])->name('parts.import.post');
        Route::patch('parts/{part}/toggle', [PartController::class, 'toggle'])->name('parts.toggle');
        Route::resource('categories', CategoryController::class);
        Route::resource('subcategories', SubCategoryController::class);
        Route::get('vehicles/years', [VehicleAdminController::class, 'years'])->name('vehicles.years');
        Route::get('vehicles/makes', [VehicleAdminController::class, 'makes'])->name('vehicles.makes');
        Route::get('vehicles/models', [VehicleAdminController::class, 'models'])->name('vehicles.models');
        Route::resource('vehicles', VehicleAdminController::class)->except(['show']);
        Route::post('vehicles/import', [VehicleAdminController::class, 'import'])->name('vehicles.import');
        Route::resource('orders', OrderAdminController::class)->only(['index', 'show', 'update']);
        Route::post('orders/{order}/status', [OrderAdminController::class, 'updateStatus'])->name('orders.status');
        Route::get('orders/{order}/invoice', [OrderAdminController::class, 'invoice'])->name('orders.invoice');
        Route::get('orders/{order}/packing-slip', [OrderAdminController::class, 'packingSlip'])->name('orders.packing-slip');
        Route::resource('returns', ReturnController::class)->only(['index', 'show', 'update']);
        Route::resource('customers', CustomerAdminController::class)->only(['index', 'show', 'destroy']);
        Route::resource('coupons', CouponController::class);
        Route::patch('coupons/{coupon}/toggle', [CouponController::class, 'toggle'])->name('coupons.toggle');
        Route::get('shipping', [ShippingController::class, 'index'])->name('shipping.index');
        Route::post('shipping', [ShippingController::class, 'store'])->name('shipping.store');
        Route::put('shipping/{rate}', [ShippingController::class, 'update'])->name('shipping.update');
        Route::delete('shipping/{rate}', [ShippingController::class, 'destroy'])->name('shipping.destroy');
        Route::resource('pages', PageAdminController::class);
        Route::resource('banners', BannerController::class);
        Route::get('contacts', [ContactAdminController::class, 'index'])->name('contacts.index');
        Route::get('contacts/{contact}', [ContactAdminController::class, 'show'])->name('contacts.show');
        Route::post('contacts/{contact}/reply', [ContactAdminController::class, 'reply'])->name('contacts.reply');
        Route::delete('contacts/{contact}', [ContactAdminController::class, 'destroy'])->name('contacts.destroy');
        Route::get('newsletters', [NewsletterAdminController::class, 'index'])->name('newsletters.index');
        Route::delete('newsletters/{sub}', [NewsletterAdminController::class, 'destroy'])->name('newsletters.destroy');
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chart');
    });
});

// Admin fitment helpers (used by part create/edit form)
Route::middleware(['auth.admin'])->prefix('api')->name('api.admin.')->group(function () {
    Route::get('/vehicles/models-by-make', [\App\Http\Controllers\Admin\VehicleAdminController::class, 'modelsByMake'])->name('vehicles.modelsByMake');
    Route::get('/vehicles/years-by-model', [\App\Http\Controllers\Admin\VehicleAdminController::class, 'yearsByModel'])->name('vehicles.yearsByModel');
    Route::get('/subcategories-by-category', [\App\Http\Controllers\Admin\CategoryController::class, 'byParent'])->name('subcats.byParent');
});
