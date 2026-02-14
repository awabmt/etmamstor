<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $store = tenancy()->getStore();
        $ordersCount = Order::withoutGlobalScopes()->where('store_id', $store->id)->count();
        $ordersThisMonth = Order::withoutGlobalScopes()
            ->where('store_id', $store->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $salesThisMonth = Order::withoutGlobalScopes()
            ->where('store_id', $store->id)
            ->whereNotIn('status', ['cancelled'])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');
        $productsCount = Product::withoutGlobalScopes()->where('store_id', $store->id)->count();
        $lowStockCount = Product::withoutGlobalScopes()
            ->where('store_id', $store->id)
            ->where('track_quantity', true)
            ->whereColumn('quantity', '<=', 'low_stock_threshold')
            ->count();
        $recentOrders = Order::withoutGlobalScopes()
            ->where('store_id', $store->id)
            ->latest()
            ->take(10)
            ->get();

        return view('storeadmin.dashboard', compact(
            'store', 'ordersCount', 'ordersThisMonth', 'salesThisMonth', 'productsCount', 'lowStockCount', 'recentOrders'
        ));
    }
}
