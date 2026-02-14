<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class StorefrontTrackLastVisit
{
    private const KEY_PREFIX = 'storefront_last_visit_';
    private const TTL_DAYS = 90;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! auth()->check()) {
            return $response;
        }

        $store = tenancy()->getStore();
        if (! $store) {
            return $response;
        }

        if (str_contains($request->path(), 'my-account')) {
            return $response;
        }

        $key = self::KEY_PREFIX . $store->id . '_' . auth()->id();
        Cache::put($key, now()->toDateTimeString(), now()->addDays(self::TTL_DAYS));

        return $response;
    }
}
