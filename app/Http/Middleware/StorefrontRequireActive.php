<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StorefrontRequireActive
{
    /**
     * When store is paused (is_active=false), show maintenance page instead of storefront.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $store = tenancy()->getStore();
        if ($store && ! $store->is_active) {
            return response()->view('storefront.maintenance', compact('store'), 503);
        }

        return $next($request);
    }
}
