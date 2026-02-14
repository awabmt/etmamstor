<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (! function_exists('store_url_use_path_mode')) {
            require_once app_path('helpers.php');
        }
        $this->app->singleton('storeadmin.url', function () {
            return function (string $name, array $params = []) {
                return route(store_admin_route_name($name), array_merge(store_admin_route_params(), $params));
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::share('sa', function (string $name, array $params = []) {
            return route(store_admin_route_name($name), array_merge(store_admin_route_params(), $params));
        });
        View::share('storeAdminPlaceholders', config('storeadmin.placeholders', []));

        // Orders menu items for store admin navbar offcanvas (avoids Blade bracket parsing issues)
        View::share('ordersOffcanvasItems', [
            ['orders.index', 'storeadmin.orders.manage', 'bi-bag-check'],
            ['orders.settings', 'storeadmin.orders.settings', 'bi-gear'],
            ['orders.statuses', 'storeadmin.orders.statuses', 'bi-flag'],
            ['orders.bulk-status', 'storeadmin.orders.bulk_status', 'bi-arrow-repeat'],
            ['orders.auto-assign', 'storeadmin.orders.auto_assign', 'bi-person-plus'],
            ['orders.invoices', 'storeadmin.orders.invoice_custom', 'bi-receipt'],
            ['orders.reservations', 'storeadmin.orders.reservations', 'bi-calendar-check'],
            ['orders.custom-fields', 'storeadmin.orders.custom_fields', 'bi-input-cursor-text'],
            ['orders.options', 'storeadmin.orders.options', 'bi-sliders'],
            ['orders.export-templates', 'storeadmin.orders.export_templates', 'bi-file-earmark-arrow-down'],
            ['orders.auto-tags', 'storeadmin.orders.auto_tags', 'bi-tags'],
        ]);

        // Ensure storeAdminPlaceholders is always available for store admin views
        View::composer(['layouts.storeadmin', 'storeadmin.*'], function ($view) {
            $view->with('storeAdminPlaceholders', config('storeadmin.placeholders', []));
        });
    }
}
