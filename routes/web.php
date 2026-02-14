<?php

use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Platform\AuthController;
use App\Http\Controllers\Platform\DashboardController;
use App\Http\Controllers\Platform\HomeController;
use App\Http\Controllers\Platform\OnboardingController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\HomeController as StorefrontHomeController;
use App\Http\Controllers\Storefront\AuthController as StorefrontAuthController;
use App\Http\Controllers\Storefront\ProductController;
use App\Http\Controllers\Storefront\CustomerDashboardController;
use App\Http\Controllers\Storefront\StoreLaunchController;
use App\Http\Controllers\StoreAdmin\BannerController;
use App\Http\Controllers\StoreAdmin\CustomersController;
use App\Http\Controllers\StoreAdmin\DashboardController as StoreAdminDashboardController;
use App\Http\Controllers\StoreAdmin\MarketingController;
use App\Http\Controllers\StoreAdmin\OrderController;
use App\Http\Controllers\StoreAdmin\OrderProController;
use App\Http\Controllers\StoreAdmin\OrderSettingsController;
use App\Http\Controllers\StoreAdmin\ProductController as StoreAdminProductController;
use App\Http\Controllers\StoreAdmin\AddonsController;
use App\Http\Controllers\StoreAdmin\MessagesController;
use App\Http\Controllers\StoreAdmin\NotificationsController;
use App\Http\Controllers\StoreAdmin\PlaceholderController;
use App\Http\Controllers\StoreAdmin\ProductProController;
use App\Http\Controllers\StoreAdmin\ReportsController;
use App\Http\Controllers\StoreAdmin\StaffController;
use App\Http\Controllers\StoreAdmin\StoreSettingsController;
use App\Http\Controllers\StoreAdmin\StoreDomainController;
use Illuminate\Support\Facades\Route;

$storeAdminPlaceholders = config('storeadmin.placeholders', array());
$storeSlugRegex = config('storeadmin.store_slug_regex', 'a-z0-9-');

/*
|--------------------------------------------------------------------------
| Platform routes (main domain only - no store context)
|--------------------------------------------------------------------------
| For local dev: platform works at localhost and 127.0.0.1 (php artisan serve).
| Storefront runs on path /s/{slug} (e.g. /s/demo).
*/
$platformRoutes = function () {
    Route::get('/locale/{locale}', array(LocaleController::class, 'setLocale'))->name('platform.locale')->where('locale', 'ar|en');
    Route::get('/', array(HomeController::class, 'index'))->name('platform.home');
    Route::get('/pricing', array(HomeController::class, 'pricing'))->name('platform.pricing');
    Route::get('/login', array(AuthController::class, 'showLogin'))->name('platform.login')->middleware('guest');
    Route::post('/login', array(AuthController::class, 'login'))->name('platform.login.post')->middleware('guest');
    Route::get('/register', array(AuthController::class, 'showRegister'))->name('platform.register')->middleware('guest');
    Route::post('/register', array(AuthController::class, 'register'))->name('platform.register.post')->middleware('guest');
    Route::post('/logout', array(AuthController::class, 'logout'))->name('platform.logout')->middleware('auth');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', array(DashboardController::class, 'index'))->name('platform.dashboard');
        Route::get('/stores', array(DashboardController::class, 'stores'))->name('platform.stores');
        Route::post('/dashboard/stores/{store}/pause', array(DashboardController::class, 'pauseStore'))->name('platform.stores.pause');
        Route::post('/dashboard/stores/{store}/unpause', array(DashboardController::class, 'unpauseStore'))->name('platform.stores.unpause');
        Route::post('/dashboard/stores/{store}/delete', array(DashboardController::class, 'deleteStore'))->name('platform.stores.delete');
        Route::get('/onboarding', array(OnboardingController::class, 'welcome'))->name('platform.onboarding.welcome');
        Route::post('/onboarding/start', array(OnboardingController::class, 'startQuestionnaire'))->name('platform.onboarding.start');
        Route::get('/onboarding/step1', array(OnboardingController::class, 'step1'))->name('platform.onboarding.step1');
        Route::post('/onboarding/step1', array(OnboardingController::class, 'step1'));
        Route::get('/onboarding/step2', array(OnboardingController::class, 'step2'))->name('platform.onboarding.step2');
        Route::post('/onboarding/step2', array(OnboardingController::class, 'step2'));
        Route::get('/onboarding/step3', array(OnboardingController::class, 'step3'))->name('platform.onboarding.step3');
        Route::post('/onboarding/step3', array(OnboardingController::class, 'step3'));
        Route::get('/onboarding/step4', array(OnboardingController::class, 'step4'))->name('platform.onboarding.step4');
        Route::post('/onboarding/step4', array(OnboardingController::class, 'step4'));
        Route::get('/onboarding/step5', array(OnboardingController::class, 'step5'))->name('platform.onboarding.step5');
        Route::post('/onboarding/step5', array(OnboardingController::class, 'step5'));
        Route::get('/onboarding/plan', array(OnboardingController::class, 'stepPlan'))->name('platform.onboarding.plan');
        Route::get('/onboarding/payment', array(OnboardingController::class, 'stepPayment'))->name('platform.onboarding.payment');
        Route::post('/onboarding/payment', array(OnboardingController::class, 'processPayment'))->name('platform.onboarding.payment.process');
        Route::get('/onboarding/store', array(OnboardingController::class, 'stepStore'))->name('platform.onboarding.store');
        Route::get('/onboarding/check-slug', array(OnboardingController::class, 'checkSlug'))->name('platform.onboarding.check-slug');
        Route::post('/onboarding/store', array(OnboardingController::class, 'processStore'))->name('platform.onboarding.store.process');
        Route::get('/onboarding/complete', array(OnboardingController::class, 'complete'))->name('platform.onboarding.complete');
    });
};

// مسارات المنصة أولاً = الصفحة الرئيسية على 127.0.0.1 و localhost (php artisan serve)
// Platform routes first = homepage at 127.0.0.1 and localhost
$platformRoutes();

/*
| Storefront بدون نطاق: لا نُسجّل GET / هنا حتى لا يطابق قبل المنصة.
| المتجر يعمل فقط عبر المسار /s/{slug} (مثل /s/demo).
*/

/*
| Path mode: etmamstore.com/s/{store_slug}/... (for local dev - use same route names with store_slug param when generating)
*/
Route::prefix('s/{store_slug}')->where(array('store_slug' => $storeSlugRegex))->middleware(array('resolve.store.path', 'require.store'))->group(function () use ($storeAdminPlaceholders) {
    Route::middleware(array('storefront.require_active', 'storefront.track_last_visit'))->group(function () {
        Route::get('/', array(StorefrontHomeController::class, 'index'))->name('storefront.path.home');
        Route::post('launch/save', array(StoreLaunchController::class, 'saveStep'))->name('storefront.path.launch.save')->middleware('auth', 'require.store.membership:owner,admin');
        Route::post('launch/complete', array(StoreLaunchController::class, 'complete'))->name('storefront.path.launch.complete')->middleware('auth', 'require.store.membership:owner,admin');
        Route::post('launch/domain/check', array(StoreLaunchController::class, 'checkDomain'))->name('storefront.path.launch.domain.check')->middleware('auth', 'require.store.membership:owner,admin');
        Route::post('launch/domain/create', array(StoreLaunchController::class, 'createDomain'))->name('storefront.path.launch.domain.create')->middleware('auth', 'require.store.membership:owner,admin');
        Route::get('/my-account', array(CustomerDashboardController::class, 'index'))->name('storefront.path.my-account')->middleware('auth');
        Route::get('/login', array(StorefrontAuthController::class, 'showLogin'))->name('storefront.path.login')->middleware('guest');
        Route::post('/login/send-otp', array(StorefrontAuthController::class, 'sendOtp'))->name('storefront.path.login.send-otp')->middleware('guest');
        Route::get('/login/verify', array(StorefrontAuthController::class, 'showVerify'))->name('storefront.path.login.verify')->middleware('guest');
        Route::post('/login/verify', array(StorefrontAuthController::class, 'verifyOtp'))->name('storefront.path.login.verify.post')->middleware('guest');
        Route::get('/login/complete-profile', array(StorefrontAuthController::class, 'showCompleteProfile'))->name('storefront.path.login.complete-profile')->middleware('guest');
        Route::post('/login/complete-profile', array(StorefrontAuthController::class, 'completeProfile'))->name('storefront.path.login.complete-profile.post')->middleware('guest');
        Route::get('/register', array(StorefrontAuthController::class, 'showRegister'))->name('storefront.path.register')->middleware('guest');
        Route::get('/about', array(StorefrontHomeController::class, 'about'))->name('storefront.path.about');
        Route::get('/contact', array(StorefrontHomeController::class, 'contact'))->name('storefront.path.contact');
        Route::get('/categories', array(StorefrontHomeController::class, 'categories'))->name('storefront.path.categories');
        Route::get('/products', array(ProductController::class, 'index'))->name('storefront.path.products');
        Route::get('/products/{product:slug}', array(ProductController::class, 'show'))->name('storefront.path.product')->scopeBindings();
        Route::get('/page/{page:slug}', array(StorefrontHomeController::class, 'page'))->name('storefront.path.page')->scopeBindings();
        Route::get('/cart', array(CartController::class, 'index'))->name('storefront.path.cart');
        Route::post('/cart/add', array(CartController::class, 'add'))->name('storefront.cart.add');
        Route::post('/cart/update', array(CartController::class, 'update'))->name('storefront.cart.update');
        Route::post('/cart/remove', array(CartController::class, 'remove'))->name('storefront.cart.remove');
        Route::get('/checkout', array(CheckoutController::class, 'index'))->name('storefront.path.checkout');
        Route::post('/checkout', array(CheckoutController::class, 'placeOrder'))->name('storefront.checkout.place');
    });

    Route::prefix('store-admin')->middleware('require.store.membership:owner,admin,staff,marketer')->group(function () use ($storeAdminPlaceholders) {
        Route::get('/', array(StoreAdminDashboardController::class, 'index'))->name('storeadmin.path.dashboard');
        Route::get('orders/settings', array(OrderSettingsController::class, 'index'))->name('storeadmin.path.orders.settings');
        Route::post('orders/settings', array(OrderSettingsController::class, 'update'));
        Route::get('orders/statuses', array(OrderProController::class, 'statuses'))->name('storeadmin.path.orders.statuses');
        Route::post('orders/statuses', array(OrderProController::class, 'updateStatuses'));
        Route::get('orders/bulk-status', array(OrderProController::class, 'bulkStatus'))->name('storeadmin.path.orders.bulk-status');
        Route::get('orders/auto-assign', array(OrderProController::class, 'autoAssign'))->name('storeadmin.path.orders.auto-assign');
        Route::post('orders/auto-assign', array(OrderProController::class, 'updateAutoAssign'));
        Route::get('orders/invoices', array(OrderProController::class, 'invoices'))->name('storeadmin.path.orders.invoices');
        Route::post('orders/invoices', array(OrderProController::class, 'updateInvoices'));
        Route::get('orders/reservations', array(OrderProController::class, 'reservations'))->name('storeadmin.path.orders.reservations');
        Route::post('orders/reservations', array(OrderProController::class, 'updateReservations'));
        Route::get('orders/custom-fields', array(OrderProController::class, 'customFields'))->name('storeadmin.path.orders.custom-fields');
        Route::post('orders/custom-fields', array(OrderProController::class, 'updateCustomFields'));
        Route::get('orders/options', array(OrderProController::class, 'options'))->name('storeadmin.path.orders.options');
        Route::post('orders/options', array(OrderProController::class, 'updateOptions'));
        Route::get('orders/export-templates', array(OrderProController::class, 'exportTemplates'))->name('storeadmin.path.orders.export-templates');
        Route::post('orders/export-templates', array(OrderProController::class, 'updateExportTemplates'));
        Route::get('orders/auto-tags', array(OrderProController::class, 'autoTags'))->name('storeadmin.path.orders.auto-tags');
        Route::post('orders/auto-tags', array(OrderProController::class, 'updateAutoTags'));
        Route::get('products/settings', array(ProductProController::class, 'settings'))->name('storeadmin.path.products.settings');
        Route::post('products/settings', array(ProductProController::class, 'updateSettings'));
        Route::get('products/categories', array(ProductProController::class, 'categories'))->name('storeadmin.path.products.categories');
        Route::get('products/editor', array(ProductProController::class, 'editor'))->name('storeadmin.path.products.editor');
        Route::post('products/editor', array(ProductProController::class, 'updateEditor'));
        Route::get('products/inventory', array(ProductProController::class, 'inventory'))->name('storeadmin.path.products.inventory');
        Route::post('products/inventory', array(ProductProController::class, 'updateInventory'));
        Route::get('products/transfer', array(ProductProController::class, 'transfer'))->name('storeadmin.path.products.transfer');
        Route::get('products/multi-market', array(ProductProController::class, 'multiMarket'))->name('storeadmin.path.products.multi-market');
        Route::get('products/preorder', array(ProductProController::class, 'preorder'))->name('storeadmin.path.products.preorder');
        Route::get('products/restrictions', array(ProductProController::class, 'restrictions'))->name('storeadmin.path.products.restrictions');
        Route::get('products/count', array(ProductProController::class, 'count'))->name('storeadmin.path.products.count');
        Route::get('products/import-platforms', array(ProductProController::class, 'importPlatforms'))->name('storeadmin.path.products.import-platforms');
        Route::get('products/import-export', array(ProductProController::class, 'importExport'))->name('storeadmin.path.products.import-export');
        Route::get('products/export-templates', array(ProductProController::class, 'exportTemplates'))->name('storeadmin.path.products.export-templates');
        Route::get('products/branches', array(ProductProController::class, 'branches'))->name('storeadmin.path.products.branches');
        Route::get('products/retail', array(ProductProController::class, 'retail'))->name('storeadmin.path.products.retail');
        $orderProPaths = array('orders/settings', 'orders/statuses', 'orders/bulk-status', 'orders/auto-assign', 'orders/invoices', 'orders/reservations', 'orders/custom-fields', 'orders/options', 'orders/export-templates', 'orders/auto-tags');
        $productProPaths = array('products/settings', 'products/categories', 'products/editor', 'products/inventory', 'products/transfer', 'products/multi-market', 'products/preorder', 'products/restrictions', 'products/count', 'products/import-platforms', 'products/import-export', 'products/export-templates', 'products/branches', 'products/retail');
        $storeDomainPaths = array('store/domain');
        foreach ($storeAdminPlaceholders as $path => $titleKey) {
            if (in_array($path, $orderProPaths, true) || in_array($path, $productProPaths, true) || in_array($path, $storeDomainPaths, true)) { continue; }
            Route::get($path, array(PlaceholderController::class, 'show'))->name('storeadmin.path.' . str_replace('/', '.', $path))->defaults('title_key', $titleKey, 'placeholder_path', $path);
        }
        Route::resource('products', StoreAdminProductController::class)->names('storeadmin.path.products');
        Route::get('orders', array(OrderController::class, 'index'))->name('storeadmin.path.orders.index');
        Route::get('orders/{order}', array(OrderController::class, 'show'))->name('storeadmin.path.orders.show');
        Route::post('orders/{order}/status', array(OrderController::class, 'updateStatus'))->name('storeadmin.path.orders.update-status');
        Route::resource('banners', BannerController::class)->only('index', 'create', 'store', 'edit', 'update', 'destroy')->names('storeadmin.path.banners');
        Route::get('settings/identity', array(StoreSettingsController::class, 'identity'))->name('storeadmin.path.settings.identity');
        Route::post('settings/identity', array(StoreSettingsController::class, 'updateIdentity'));
        Route::get('store/design', array(StoreSettingsController::class, 'design'))->name('storeadmin.path.store.design');
        Route::post('store/design', array(StoreSettingsController::class, 'updateDesign'));
        Route::get('store/domain', array(StoreDomainController::class, 'index'))->name('storeadmin.path.store.domain');
        Route::post('store/domain/check', array(StoreDomainController::class, 'checkDomain'))->name('storeadmin.path.store.domain.check');
        Route::post('store/domain/check-bulk', array(StoreDomainController::class, 'checkDomainsBulk'))->name('storeadmin.path.store.domain.check-bulk');
        Route::post('store/domain/create', array(StoreDomainController::class, 'createDomain'))->name('storeadmin.path.store.domain.create');
        Route::get('reports', array(ReportsController::class, 'index'))->name('storeadmin.path.reports.index');
        Route::get('marketing/coupons', array(MarketingController::class, 'coupons'))->name('storeadmin.path.marketing.coupons');
        Route::get('marketing/abandoned-carts', array(MarketingController::class, 'abandonedCarts'))->name('storeadmin.path.marketing.abandoned-carts');
        Route::get('customers', array(CustomersController::class, 'index'))->name('storeadmin.path.customers.index');
        Route::get('staff', array(StaffController::class, 'index'))->name('storeadmin.path.staff.index');
        Route::get('addons', array(AddonsController::class, 'index'))->name('storeadmin.path.addons.index');
        Route::post('addons/activate', array(AddonsController::class, 'activate'))->name('storeadmin.path.addons.activate');
        Route::post('addons/deactivate', array(AddonsController::class, 'deactivate'))->name('storeadmin.path.addons.deactivate');
        Route::get('notifications', array(NotificationsController::class, 'index'))->name('storeadmin.path.notifications.index');
        Route::get('messages', array(MessagesController::class, 'index'))->name('storeadmin.path.messages.index');
    });
});

/*
|--------------------------------------------------------------------------
| Store admin routes (store context + membership required)
|--------------------------------------------------------------------------
| Do NOT add ensure.store.subscription here: Orders and core features are
| allowed for all plans; only premium features (e.g. coupons/banners limits)
| are gated via PlanGate in controllers.
*/
Route::prefix('store-admin')->middleware(array('resolve.store', 'require.store', 'require.store.membership:owner,admin,staff,marketer'))->group(function () use ($storeAdminPlaceholders) {
    Route::get('/', array(StoreAdminDashboardController::class, 'index'))->name('storeadmin.dashboard');
    Route::get('orders', array(OrderController::class, 'index'))->name('storeadmin.orders.index');
    Route::get('orders/settings', array(OrderSettingsController::class, 'index'))->name('storeadmin.orders.settings');
    Route::post('orders/settings', array(OrderSettingsController::class, 'update'));
    Route::get('orders/statuses', array(OrderProController::class, 'statuses'))->name('storeadmin.orders.statuses');
    Route::post('orders/statuses', array(OrderProController::class, 'updateStatuses'));
    Route::get('orders/bulk-status', array(OrderProController::class, 'bulkStatus'))->name('storeadmin.orders.bulk-status');
    Route::get('orders/auto-assign', array(OrderProController::class, 'autoAssign'))->name('storeadmin.orders.auto-assign');
    Route::post('orders/auto-assign', array(OrderProController::class, 'updateAutoAssign'));
    Route::get('orders/invoices', array(OrderProController::class, 'invoices'))->name('storeadmin.orders.invoices');
    Route::post('orders/invoices', array(OrderProController::class, 'updateInvoices'));
    Route::get('orders/reservations', array(OrderProController::class, 'reservations'))->name('storeadmin.orders.reservations');
    Route::post('orders/reservations', array(OrderProController::class, 'updateReservations'));
    Route::get('orders/custom-fields', array(OrderProController::class, 'customFields'))->name('storeadmin.orders.custom-fields');
    Route::post('orders/custom-fields', array(OrderProController::class, 'updateCustomFields'));
    Route::get('orders/options', array(OrderProController::class, 'options'))->name('storeadmin.orders.options');
    Route::post('orders/options', array(OrderProController::class, 'updateOptions'));
    Route::get('orders/export-templates', array(OrderProController::class, 'exportTemplates'))->name('storeadmin.orders.export-templates');
    Route::post('orders/export-templates', array(OrderProController::class, 'updateExportTemplates'));
    Route::get('orders/auto-tags', array(OrderProController::class, 'autoTags'))->name('storeadmin.orders.auto-tags');
    Route::post('orders/auto-tags', array(OrderProController::class, 'updateAutoTags'));
    Route::get('products/settings', array(ProductProController::class, 'settings'))->name('storeadmin.products.settings');
    Route::post('products/settings', array(ProductProController::class, 'updateSettings'));
    Route::get('products/categories', array(ProductProController::class, 'categories'))->name('storeadmin.products.categories');
    Route::get('products/editor', array(ProductProController::class, 'editor'))->name('storeadmin.products.editor');
    Route::post('products/editor', array(ProductProController::class, 'updateEditor'));
    Route::get('products/inventory', array(ProductProController::class, 'inventory'))->name('storeadmin.products.inventory');
    Route::post('products/inventory', array(ProductProController::class, 'updateInventory'));
    Route::get('products/transfer', array(ProductProController::class, 'transfer'))->name('storeadmin.products.transfer');
    Route::get('products/multi-market', array(ProductProController::class, 'multiMarket'))->name('storeadmin.products.multi-market');
    Route::get('products/preorder', array(ProductProController::class, 'preorder'))->name('storeadmin.products.preorder');
    Route::get('products/restrictions', array(ProductProController::class, 'restrictions'))->name('storeadmin.products.restrictions');
    Route::get('products/count', array(ProductProController::class, 'count'))->name('storeadmin.products.count');
    Route::get('products/import-platforms', array(ProductProController::class, 'importPlatforms'))->name('storeadmin.products.import-platforms');
    Route::get('products/import-export', array(ProductProController::class, 'importExport'))->name('storeadmin.products.import-export');
    Route::get('products/export-templates', array(ProductProController::class, 'exportTemplates'))->name('storeadmin.products.export-templates');
    Route::get('products/branches', array(ProductProController::class, 'branches'))->name('storeadmin.products.branches');
    Route::get('products/retail', array(ProductProController::class, 'retail'))->name('storeadmin.products.retail');
    $orderProPaths = array('orders/settings', 'orders/statuses', 'orders/bulk-status', 'orders/auto-assign', 'orders/invoices', 'orders/reservations', 'orders/custom-fields', 'orders/options', 'orders/export-templates', 'orders/auto-tags');
    $productProPaths = array('products/settings', 'products/categories', 'products/editor', 'products/inventory', 'products/transfer', 'products/multi-market', 'products/preorder', 'products/restrictions', 'products/count', 'products/import-platforms', 'products/import-export', 'products/export-templates', 'products/branches', 'products/retail');
    $storeDomainPaths = array('store/domain');
    foreach ($storeAdminPlaceholders as $path => $titleKey) {
        if (in_array($path, $orderProPaths, true) || in_array($path, $productProPaths, true) || in_array($path, $storeDomainPaths, true)) { continue; }
        Route::get($path, array(PlaceholderController::class, 'show'))->name('storeadmin.' . str_replace('/', '.', $path))->defaults('title_key', $titleKey, 'placeholder_path', $path);
    }
    Route::get('orders/{order}', array(OrderController::class, 'show'))->name('storeadmin.orders.show');
    Route::post('orders/{order}/status', array(OrderController::class, 'updateStatus'))->name('storeadmin.orders.update-status');
    Route::resource('products', StoreAdminProductController::class)->names('storeadmin.products');
    Route::resource('banners', BannerController::class)->only('index', 'create', 'store', 'edit', 'update', 'destroy')->names('storeadmin.banners');
    Route::get('settings/identity', array(StoreSettingsController::class, 'identity'))->name('storeadmin.settings.identity');
    Route::post('settings/identity', array(StoreSettingsController::class, 'updateIdentity'));
    Route::get('store/design', array(StoreSettingsController::class, 'design'))->name('storeadmin.store.design');
    Route::post('store/design', array(StoreSettingsController::class, 'updateDesign'));
    Route::get('store/domain', array(StoreDomainController::class, 'index'))->name('storeadmin.store.domain');
    Route::post('store/domain/check', array(StoreDomainController::class, 'checkDomain'))->name('storeadmin.store.domain.check');
    Route::post('store/domain/check-bulk', array(StoreDomainController::class, 'checkDomainsBulk'))->name('storeadmin.store.domain.check-bulk');
    Route::post('store/domain/create', array(StoreDomainController::class, 'createDomain'))->name('storeadmin.store.domain.create');
    Route::get('reports', array(ReportsController::class, 'index'))->name('storeadmin.reports.index');
    Route::get('marketing/coupons', array(MarketingController::class, 'coupons'))->name('storeadmin.marketing.coupons');
    Route::get('marketing/abandoned-carts', array(MarketingController::class, 'abandonedCarts'))->name('storeadmin.marketing.abandoned-carts');
    Route::get('customers', array(CustomersController::class, 'index'))->name('storeadmin.customers.index');
    Route::get('staff', array(StaffController::class, 'index'))->name('storeadmin.staff.index');
    Route::get('addons', array(AddonsController::class, 'index'))->name('storeadmin.addons.index');
    Route::post('addons/activate', array(AddonsController::class, 'activate'))->name('storeadmin.addons.activate');
    Route::post('addons/deactivate', array(AddonsController::class, 'deactivate'))->name('storeadmin.addons.deactivate');
    Route::get('notifications', array(NotificationsController::class, 'index'))->name('storeadmin.notifications.index');
    Route::get('messages', array(MessagesController::class, 'index'))->name('storeadmin.messages.index');
});
