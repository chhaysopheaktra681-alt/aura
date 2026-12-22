<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin control panel dashboard with real database metrics.
     */
    public function index(): View
    {
        $revenue = (float) Order::where('order_status', '!=', 'cancelled')->sum('total_amount');
        $ordersCount = Order::where('order_status', '!=', 'cancelled')->count();
        $productsCount = Product::count();
        $customersCount = User::where('role', 'customer')->count();

        $stats = [
            'total_revenue' => $revenue,
            'revenue_growth' => '+0.0%',
            'total_orders' => $ordersCount,
            'orders_growth' => '+0.0%',
            'total_products' => $productsCount,
            'products_growth' => "+{$productsCount} flacons",
            'active_customers' => $customersCount,
            'customers_growth' => '+0.0%',
        ];

        $orders = Order::with('items')->latest()->limit(5)->get();
        $recentOrders = $orders->map(function (Order $order): array {
            return [
                'id' => $order->order_number,
                'customer' => $order->customer_name,
                'email' => $order->customer_email,
                'items' => $order->items->pluck('product_name')->implode(', ') ?: 'Flacon Flacon',
                'amount' => (float) $order->total_amount,
                'status' => ucfirst($order->order_status),
                'status_class' => $order->statusBadgeClass(),
                'date' => $order->created_at?->format('Y-m-d H:i') ?? '',
            ];
        });

        $products = Product::with('brand')->orderByDesc('rating')->limit(4)->get();
        $topPerfumes = $products->map(function (Product $p): array {
            return [
                'name' => $p->name,
                'brand' => $p->brand?->name ?? 'Maison Aura',
                'image' => $p->image ?? 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=150&q=80',
                'revenue' => (float) $p->price * max(1, $p->reviews_count),
                'stock' => $p->stock,
                'stock_status' => $p->stock <= 3 ? 'Critical' : ($p->stock <= 10 ? 'Low Stock' : 'In Stock'),
            ];
        });

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topPerfumes'));
    }
}
