<?php

namespace App\Http\Middleware;

use App\Services\StoreSubscriptionService;
use App\Tenancy\Tenancy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Redirect to plan/subscriptions page ONLY when the route requires an active subscription.
 * Do NOT apply this middleware to store-admin Orders routes (orders are allowed for all plans).
 * Apply only to premium/gated features if needed.
 */
class EnsureStoreSubscriptionActive
{
    public function __construct(
        protected Tenancy $tenancy,
        protected StoreSubscriptionService $subscriptionService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        if (! $route) {
            return $next($request);
        }
        if (! $this->subscriptionService->requiresSubscription($route)) {
            return $next($request);
        }
        $store = $this->tenancy->getStore();
        if (! $store) {
            return $next($request);
        }
        if ($this->subscriptionService->isActive($store)) {
            return $next($request);
        }
        $returnUrl = $request->fullUrl();
        if (! $this->isSafeReturnUrl($returnUrl)) {
            $returnUrl = url('/store-admin');
        }
        return redirect()->route('platform.onboarding.plan', ['return_url' => $returnUrl])
            ->with('message', __('Please choose a plan to access this feature.'));
    }

    private function isSafeReturnUrl(string $url): bool
    {
        $parsed = parse_url($url);
        if (! isset($parsed['host'])) {
            return true;
        }
        $host = strtolower($parsed['host']);
        $allowed = [request()->getHost(), '127.0.0.1', 'localhost'];
        return in_array($host, $allowed, true);
    }
}
