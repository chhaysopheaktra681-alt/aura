<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends ApiController
{
    /**
     * Get Maison executive dashboard metrics.
     */
    public function index(): JsonResponse
    {
        $totalRevenue = (float) Order::where('order_status', '!=', 'cancelled')->sum('total_amount');
        $ordersCount = Order::where('order_status', '!=', 'cancelled')->count();
        $productsCount = Product::count();
        $clientsCount = User::whereNotIn('role', ['admin', 'super_admin'])->count();
        $lowStockCount = Product::where('stock', '<', 10)->count();

        $recentOrders = Order::with(['items', 'payment'])
            ->latest()
            ->limit(5)
            ->get();

        return $this->respondWithSuccess([
            'metrics' => [
                'total_revenue' => $totalRevenue,
                'formatted_revenue' => '$' . number_format($totalRevenue, 2),
                'total_orders' => $ordersCount,
                'catalogue_flacons' => $productsCount,
                'registered_clients' => $clientsCount,
                'low_stock_alerts' => $lowStockCount,
            ],
            'recent_acquisitions' => OrderResource::collection($recentOrders),
        ]);
    }
}

