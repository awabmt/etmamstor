<?php

namespace App\Providers;

use App\Models\Order;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Resolve Order for store-admin: only orders belonging to current store
        Route::bind('order', function (string $value) {
            $tenancy = app(\App\Tenancy\Tenancy::class);
            $storeId = $tenancy->getStoreId();
            if ($storeId === null) {
                abort(404, __('Store not found.'));
            }
            $order = Order::withoutGlobalScopes()
                ->where('store_id', $storeId)
                ->where('id', $value)
                ->first();
            if ($order === null) {
                abort(404, __('Order not found.'));
            }
            return $order;
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
