<?php

namespace App\Http\Middleware;

use App\Tenancy\Tenancy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveStore
{
    public function __construct(
        protected Tenancy $tenancy
    ) {}

    /**
     * Resolve current store from host (subdomain or custom domain) and set tenancy context.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $platformDomain = config('app.platform_domain', 'etmamstore.com');
        $host = $request->getHost();

        $store = $this->tenancy->resolveFromHost($host, $platformDomain);

        // Local dev fallback: when host is localhost/127.0.0.1 and no store resolved
        if (! $store && in_array($host, ['127.0.0.1', 'localhost'], true)) {
            $devSlug = config('storeadmin.dev_store_slug');
            if ($devSlug) {
                $store = $this->tenancy->resolveBySlug($devSlug);
            }
            if (! $store) {
                $store = \App\Models\Store::where('is_active', true)->orderBy('id')->first();
            }
            // Last resort: any store (dev only) so /store-admin works after fresh install
            if (! $store) {
                $store = \App\Models\Store::orderBy('id')->first();
            }
        }

        if ($store) {
            $this->tenancy->setStore($store);
            $request->attributes->set('store', $store);
        }

        return $next($request);
    }
}
