<?php
namespace App\Providers;

use App\Services\CartService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind CartService as a singleton so one instance is shared per request
        $this->app->singleton(CartService::class, function () {
            return new CartService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share cart count with every view that uses the frontend layout
        View::composer(['layouts.app', 'layouts.auth'], function ($view) {
            $cart  = app(CartService::class);
            $count = $cart->count();
            // Keep session in sync
            session(['cart_count' => $count]);
            $view->with('cartCount', $count);
        });
    }
}
