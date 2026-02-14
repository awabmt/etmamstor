<?php

namespace App\Services;

use App\Models\Store;
use App\Models\Subscription;
use Illuminate\Routing\Route;

class StoreSubscriptionService
{
    /**
     * Single source of truth: store has an active or trial subscription.
     * Orders and core store-admin features are allowed when this is true (or when store exists with membership).
     */
    public function isActive(Store $store): bool
    {
        $subscription = Subscription::where('store_id', $store->id)
            ->whereIn('status', [Subscription::STATUS_ACTIVE, Subscription::STATUS_PENDING])
            ->orderByDesc('id')
            ->first();
        if (! $subscription) {
            return false;
        }
        if ($subscription->status === Subscription::STATUS_ACTIVE) {
            return true;
        }
        if ($subscription->status === Subscription::STATUS_PENDING && $subscription->ends_at && $subscription->ends_at->isFuture()) {
            return true; // trial
        }
        return false;
    }

    /**
     * Whether the current route requires an active subscription.
     * Store-admin Orders routes must NEVER require subscription (all plans support orders).
     * Only premium features (e.g. custom domain, extra staff, specific add-ons) can require it.
     */
    public function requiresSubscription(Route $route): bool
    {
        $name = $route->getName() ?? '';
        $path = $route->uri();
        // Orders: never require subscription
        if (str_contains($path, 'store-admin/orders') || str_contains($name, 'orders')) {
            return false;
        }
        // Dashboard, products index, orders, settings identity, store design, reports, customers, staff, addons: core, no gate
        if (preg_match('#store-admin/(orders|addons|reports|customers|staff|settings/identity|store/design)#', $path)) {
            return false;
        }
        // Placeholder pages (orders/settings, orders/statuses, etc.) are gated by add-on, not by subscription
        if (str_contains($path, 'store-admin/orders/')) {
            return false;
        }
        return false;
    }

    /**
     * Cache key for store subscription state (clear after activation).
     */
    public static function cacheKey(int $storeId): string
    {
        return 'store_subscription_active:' . $storeId;
    }

    /**
     * Clear subscription cache for a store (call after activation/update).
     */
    public static function clearCacheForStore(int $storeId): void
    {
        \Illuminate\Support\Facades\Cache::forget(self::cacheKey($storeId));
    }
}
