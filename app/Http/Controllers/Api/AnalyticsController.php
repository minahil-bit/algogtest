<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function summary(): JsonResponse
    {
        $data = Cache::remember('dashboard_summary', now()->addMinutes(5), function () {
            $totalUsers = User::count();
            $orders = Order::with('items')->get();

            $totalOrders = $orders->count();
            $totalRevenue = $orders->sum('total_amount');
            $averageOrderValue = $totalOrders > 0 ? ($totalRevenue / $totalOrders) : 0;

            return [
                'total_users' => $totalUsers,
                'total_orders' => $totalOrders,
                'total_revenue' => $totalRevenue,
                'average_order_value' => $averageOrderValue,
            ];
        });

        return response()->json($data);
    }

    public function salesTrend(): JsonResponse
    {
        $data = Cache::remember('dashboard_sales_trend', now()->addMinutes(10), function () {
            $orders = Order::where('created_at', '>=', now()->subDays(30))
                ->get(['id', 'total_amount', 'created_at']);

            $grouped = $orders->groupBy(function ($order) {
                return Carbon::parse($order->created_at)->format('Y-m-d');
            })->sortKeys();

            $labels = [];
            $values = [];

            foreach ($grouped as $date => $dailyOrders) {
                $labels[] = $date;
                $values[] = $dailyOrders->sum('total_amount');
            }

            return [
                'labels' => array_values($labels),
                'values' => array_values($values),
            ];
        });

        return response()->json($data);
    }

    public function topProducts(): JsonResponse
    {
        $data = Cache::remember('dashboard_top_products', now()->addMinutes(10), function () {
            $products = Product::with('orderItems')
                ->get()
                ->map(function ($product) {
                    $totalQuantity = $product->orderItems->sum('quantity');
                    $totalRevenue = $product->orderItems->sum('price');

                    return [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'total_quantity' => $totalQuantity,
                        'total_revenue' => $totalRevenue,
                    ];
                })
                ->sortByDesc('total_quantity')
                ->take(5)
                ->values();

            return $products;
        });

        return response()->json($data);
    }
}
