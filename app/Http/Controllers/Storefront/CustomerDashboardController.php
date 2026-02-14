<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CustomerDashboardController extends Controller
{
    private const LAST_VISIT_CACHE_PREFIX = 'storefront_last_visit_';
    private const LAST_VISIT_TTL_DAYS = 90;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $store = tenancy()->getStore();
        if (! $store) {
            abort(404, __('Store not found.'));
        }

        $user = $request->user();

        $orders = Order::withoutGlobalScopes()
            ->where('store_id', $store->id)
            ->where('user_id', $user->id)
            ->latest()
            ->take(20)
            ->get();

        $lastVisitAt = $this->getLastVisit($store->id, $user->id);

        return view('storefront.my-account', compact('store', 'user', 'orders', 'lastVisitAt'));
    }

    private function getLastVisit(int $storeId, int $userId): ?string
    {
        $key = self::LAST_VISIT_CACHE_PREFIX . $storeId . '_' . $userId;
        return Cache::get($key);
    }

}
