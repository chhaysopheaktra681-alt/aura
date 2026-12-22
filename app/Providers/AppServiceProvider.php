<?php

namespace App\Providers;

use App\Models\Order;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Share cart count to frontend navbar and views
        View::composer(['front.*', 'front.share.*'], function ($view): void {
            $cart = session()->get('cart', []);
            $cartCount = 0;
            if (is_array($cart)) {
                foreach ($cart as $item) {
                    $cartCount += (int) ($item['quantity'] ?? 1);
                }
            }
            $view->with('navbarCartCount', $cartCount);
        });

        // Share pending orders notifications to admin control panel
        View::composer(['admin.*', 'admin.layout.*'], function ($view): void {
            $pendingOrdersCount = 0;
            $recentPendingOrders = collect();

            try {
                if (Schema::hasTable('orders')) {
                    $pendingOrdersCount = Order::whereIn('order_status', ['pending', 'unconfirmed'])->count();
                    $recentPendingOrders = Order::whereIn('order_status', ['pending', 'unconfirmed'])
                        ->latest()
                        ->take(5)
                        ->get();
                }
            } catch (\Throwable $e) {
                // Fail silently in environments where DB is not yet migrated
            }

            $view->with([
                'adminPendingOrdersCount' => $pendingOrdersCount,
                'adminPendingOrders' => $recentPendingOrders,
            ]);
        });
    }
}
