<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $live = Order::where('status', '!=', 'cancelled');
        $today = now()->startOfDay();
        $days = collect(range(13, 0))->map(function ($d) {
            $day = now()->subDays($d)->startOfDay();
            $q = Order::where('status', '!=', 'cancelled')->whereBetween('created_at', [$day, $day->copy()->endOfDay()]);

            return ['date' => $day->toDateString(), 'orders' => (clone $q)->count(), 'revenue' => (int) (clone $q)->sum('total')];
        });

        return response()->json([
            'orders_today' => (clone $live)->where('created_at', '>=', $today)->count(),
            'revenue_today' => (int) (clone $live)->where('created_at', '>=', $today)->sum('total'),
            'revenue_month' => (int) (clone $live)->where('created_at', '>=', now()->startOfMonth())->sum('total'),
            'pending' => Order::where('status', 'pending')->count(),
            'to_ship' => Order::where('status', 'confirmed')->count(),
            'cod_to_collect' => (int) Order::where('status', 'shipped')->where('payment_status', 'unpaid')->sum('total'),
            'products' => Product::count(),
            'low_stock' => Product::where('is_active', true)->where('stock', '<=', 3)->orderBy('stock')->limit(8)->get(['id', 'name', 'stock']),
            'top' => OrderItem::selectRaw('name, sum(qty) as qty, sum(line_total) as revenue')
                ->whereHas('order', fn ($q) => $q->where('status', '!=', 'cancelled'))
                ->groupBy('name')->orderByDesc('qty')->limit(5)->get(),
            'recent' => Order::with('items')->latest('id')->limit(6)->get()->map->toPublic(true),
            'days' => $days,
        ]);
    }
}
