<?php

namespace App\Http\Middleware;

use App\Tenancy\Tenancy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveStoreFromPath
{
    public function __construct(
        protected Tenancy $tenancy
    ) {}

    /**
     * Resolve store from route parameter store_slug (path mode: /s/{store_slug}/...).
     * On localhost/127.0.0.1, if slug is not found, fall back to dev_store_slug or first store.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->route('store_slug');
        if ($slug) {
            $store = $this->tenancy->resolveBySlug($slug);
            if (! $store && in_array($request->getHost(), ['127.0.0.1', 'localhost'], true)) {
                $devSlug = config('storeadmin.dev_store_slug');
                if ($devSlug) {
                    $store = $this->tenancy->resolveBySlug($devSlug);
                }
                if (! $store) {
                    $store = \App\Models\Store::where('is_active', true)->orderBy('id')->first();
                }
                if (! $store) {
                    $store = \App\Models\Store::orderBy('id')->first();
                }
            }
            if ($store) {
                $this->tenancy->setStore($store);
                $request->attributes->set('store', $store);
            }
        }
        return $next($request);
    }
}
