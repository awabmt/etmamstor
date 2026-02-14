{{-- Full sidebar with all menu items (Salla-style) --}}
<aside class="sa-sidebar" id="saSidebar">
    <div class="sa-sidebar-brand">
        <a href="{{ $sa('dashboard') }}" class="sa-logo">
            <span class="sa-logo-et">ET</span><span class="sa-logo-mam">MAM</span>
        </a>
        <span class="sa-store-name text-truncate" title="{{ $store->name ?? '' }}">{{ $store->name ?? '' }}</span>
    </div>
    <nav class="sa-sidebar-nav">
        <a href="{{ $sa('dashboard') }}" class="sa-nav-item {{ request()->routeIs('*storeadmin*dashboard*') && !request()->is('*settings*') && !request()->is('*store*') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill"></i>
            <span>{{ __('storeadmin.home') }}</span>
        </a>

        <span class="sa-nav-group-title">{{ __('Orders') }}</span>
        <a href="{{ $sa('orders.index') }}" class="sa-nav-item {{ request()->routeIs('*orders*index*') || request()->routeIs('*orders*show*') ? 'active' : '' }}"><i class="bi bi-bag-check-fill"></i><span>{{ __('storeadmin.orders.manage') }}</span></a>
        <a href="{{ $sa('orders.settings') }}" class="sa-nav-item"><i class="bi bi-gear"></i><span>{{ __('storeadmin.orders.settings') }}</span></a>
        <a href="{{ $sa('orders.statuses') }}" class="sa-nav-item"><i class="bi bi-flag"></i><span>{{ __('storeadmin.orders.statuses') }}</span></a>
        <a href="{{ $sa('orders.bulk-status') }}" class="sa-nav-item"><i class="bi bi-arrow-repeat"></i><span>{{ __('storeadmin.orders.bulk_status') }}</span></a>
        <a href="{{ $sa('orders.auto-assign') }}" class="sa-nav-item"><i class="bi bi-person-plus"></i><span>{{ __('storeadmin.orders.auto_assign') }}</span></a>
        <a href="{{ $sa('orders.invoices') }}" class="sa-nav-item"><i class="bi bi-receipt"></i><span>{{ __('storeadmin.orders.invoice_custom') }}</span></a>
        <a href="{{ $sa('orders.reservations') }}" class="sa-nav-item"><i class="bi bi-calendar-check"></i><span>{{ __('storeadmin.orders.reservations') }}</span></a>
        <a href="{{ $sa('orders.custom-fields') }}" class="sa-nav-item"><i class="bi bi-input-cursor-text"></i><span>{{ __('storeadmin.orders.custom_fields') }}</span></a>
        <a href="{{ $sa('orders.options') }}" class="sa-nav-item"><i class="bi bi-sliders"></i><span>{{ __('storeadmin.orders.options') }}</span></a>
        <a href="{{ $sa('orders.export-templates') }}" class="sa-nav-item"><i class="bi bi-file-earmark-arrow-down"></i><span>{{ __('storeadmin.orders.export_templates') }}</span></a>
        <a href="{{ $sa('orders.auto-tags') }}" class="sa-nav-item"><i class="bi bi-tags"></i><span>{{ __('storeadmin.orders.auto_tags') }}</span> <span class="badge bg-danger ms-1">جديد</span></a>

        <span class="sa-nav-group-title">{{ __('Products') }}</span>
        <a href="{{ $sa('products.index') }}" class="sa-nav-item {{ request()->routeIs('*products*') && !request()->is('*products*settings*') && !request()->is('*products*categories*') ? 'active' : '' }}"><i class="bi bi-box-seam-fill"></i><span>{{ __('storeadmin.products.manage') }}</span></a>
        <a href="{{ $sa('products.settings') }}" class="sa-nav-item"><i class="bi bi-gear"></i><span>{{ __('storeadmin.products.settings') }}</span></a>
        <a href="{{ $sa('products.categories') }}" class="sa-nav-item"><i class="bi bi-diagram-3"></i><span>{{ __('storeadmin.products.categories_options') }}</span></a>
        <a href="{{ $sa('products.editor') }}" class="sa-nav-item"><i class="bi bi-pencil-square"></i><span>{{ __('storeadmin.products.editor') }}</span></a>
        <a href="{{ $sa('products.inventory') }}" class="sa-nav-item"><i class="bi bi-boxes"></i><span>{{ __('storeadmin.products.inventory') }}</span></a>
        <a href="{{ $sa('products.transfer') }}" class="sa-nav-item"><i class="bi bi-arrow-left-right"></i><span>{{ __('storeadmin.products.transfer') }}</span></a>
        <a href="{{ $sa('products.multi-market') }}" class="sa-nav-item"><i class="bi bi-shop-window"></i><span>{{ __('storeadmin.products.multi_market') }}</span></a>
        <a href="{{ $sa('products.preorder') }}" class="sa-nav-item"><i class="bi bi-clock-history"></i><span>{{ __('storeadmin.products.preorder') }}</span> <span class="badge bg-danger ms-1">جديد</span></a>
        <a href="{{ $sa('products.restrictions') }}" class="sa-nav-item"><i class="bi bi-shield-lock"></i><span>{{ __('storeadmin.products.restrictions') }}</span></a>
        <a href="{{ $sa('products.count') }}" class="sa-nav-item"><i class="bi bi-calculator"></i><span>{{ __('storeadmin.products.count') }}</span></a>
        <a href="{{ $sa('products.import-platforms') }}" class="sa-nav-item"><i class="bi bi-cloud-download"></i><span>{{ __('storeadmin.products.import_platforms') }}</span></a>
        <a href="{{ $sa('products.import-export') }}" class="sa-nav-item"><i class="bi bi-arrow-down-up"></i><span>{{ __('storeadmin.products.import_export') }}</span></a>
        <a href="{{ $sa('products.export-templates') }}" class="sa-nav-item"><i class="bi bi-file-earmark"></i><span>{{ __('storeadmin.products.export_templates') }}</span></a>
        <a href="{{ $sa('products.branches') }}" class="sa-nav-item"><i class="bi bi-building"></i><span>{{ __('storeadmin.products.branches') }}</span></a>
        <a href="{{ $sa('products.retail') }}" class="sa-nav-item"><i class="bi bi-shop"></i><span>{{ __('storeadmin.products.retail') }}</span></a>

        <span class="sa-nav-group-title">{{ __('storeadmin.marketing') }}</span>
        <a href="{{ $sa('marketing.ads') }}" class="sa-nav-item"><i class="bi bi-megaphone"></i><span>{{ __('storeadmin.marketing.ads') }}</span></a>
        <a href="{{ $sa('marketing.tracking') }}" class="sa-nav-item"><i class="bi bi-graph-up"></i><span>{{ __('storeadmin.marketing.tracking') }}</span></a>
        <a href="{{ $sa('marketing.abandoned-carts') }}" class="sa-nav-item"><i class="bi bi-cart-x-fill"></i><span>{{ __('storeadmin.marketing.abandoned_carts') }}</span></a>
        <a href="{{ $sa('marketing.coupons') }}" class="sa-nav-item"><i class="bi bi-tag-fill"></i><span>{{ __('Coupons') }}</span></a>
        <a href="{{ $sa('marketing.influencers') }}" class="sa-nav-item"><i class="bi bi-people"></i><span>{{ __('storeadmin.marketing.influencers') }}</span></a>
        <a href="{{ $sa('marketing.special-offers') }}" class="sa-nav-item"><i class="bi bi-gift"></i><span>{{ __('storeadmin.marketing.special_offers') }}</span></a>
        <a href="{{ $sa('marketing.campaigns') }}" class="sa-nav-item"><i class="bi bi-bullseye"></i><span>{{ __('storeadmin.marketing.campaigns') }}</span></a>
        <a href="{{ $sa('marketing.custom-links') }}" class="sa-nav-item"><i class="bi bi-link-45deg"></i><span>{{ __('storeadmin.marketing.custom_links') }}</span></a>
        <a href="{{ $sa('marketing.bank-offers') }}" class="sa-nav-item"><i class="bi bi-bank"></i><span>{{ __('storeadmin.marketing.bank_offers') }}</span></a>
        <a href="{{ $sa('marketing.schedule') }}" class="sa-nav-item"><i class="bi bi-calendar3"></i><span>{{ __('storeadmin.marketing.schedule') }}</span></a>
        <a href="{{ $sa('marketing.wallet') }}" class="sa-nav-item"><i class="bi bi-wallet2"></i><span>{{ __('storeadmin.marketing.wallet') }}</span></a>
        <a href="{{ $sa('marketing.cashback') }}" class="sa-nav-item"><i class="bi bi-cash-coin"></i><span>{{ __('storeadmin.marketing.cashback') }}</span></a>
        <a href="{{ $sa('marketing.affiliate') }}" class="sa-nav-item"><i class="bi bi-share"></i><span>{{ __('storeadmin.marketing.affiliate') }}</span></a>
        <a href="{{ $sa('marketing.seo') }}" class="sa-nav-item"><i class="bi bi-search"></i><span>{{ __('storeadmin.marketing.seo') }}</span></a>
        <a href="{{ $sa('marketing.loyalty') }}" class="sa-nav-item"><i class="bi bi-heart"></i><span>{{ __('storeadmin.marketing.loyalty') }}</span></a>
        <a href="{{ $sa('marketing.direct-order') }}" class="sa-nav-item"><i class="bi bi-bag-plus"></i><span>{{ __('storeadmin.marketing.direct_order') }}</span></a>

        <span class="sa-nav-group-title">{{ __('storeadmin.store_data') }}</span>
        <a href="{{ $sa('settings.identity') }}" class="sa-nav-item {{ request()->routeIs('*settings*identity*') ? 'active' : '' }}"><i class="bi bi-palette-fill"></i><span>{{ __('storeadmin.store.identity') }}</span></a>
        <a href="{{ $sa('store.design') }}" class="sa-nav-item"><i class="bi bi-brush"></i><span>{{ __('storeadmin.store.design') }}</span></a>
        <a href="{{ $sa('store.themes') }}" class="sa-nav-item"><i class="bi bi-droplet"></i><span>{{ __('storeadmin.store.themes') }}</span></a>
        <a href="{{ $sa('store.domain') }}" class="sa-nav-item"><i class="bi bi-globe"></i><span>{{ __('storeadmin.store.domain') }}</span></a>
        <a href="{{ $sa('store.pages') }}" class="sa-nav-item"><i class="bi bi-file-text"></i><span>{{ __('storeadmin.store.pages') }}</span></a>
        <a href="{{ $sa('store.promo-bar') }}" class="sa-nav-item"><i class="bi bi-badge-ad"></i><span>{{ __('storeadmin.store.promo_bar') }}</span></a>
        <a href="{{ $sa('store.links') }}" class="sa-nav-item"><i class="bi bi-link"></i><span>{{ __('storeadmin.marketing.custom_links') }}</span></a>
        <a href="{{ $sa('store.languages') }}" class="sa-nav-item"><i class="bi bi-translate"></i><span>{{ __('storeadmin.store.languages') }}</span></a>
        <a href="{{ $sa('store.currencies') }}" class="sa-nav-item"><i class="bi bi-currency-exchange"></i><span>{{ __('storeadmin.store.currencies') }}</span></a>
        <a href="{{ $sa('store.maintenance') }}" class="sa-nav-item"><i class="bi bi-tools"></i><span>{{ __('storeadmin.store.maintenance') }}</span></a>
        <span class="sa-nav-group-title">{{ __('storeadmin.sales_channels') }}</span>
        <a href="{{ $sa('store.point') }}" class="sa-nav-item"><i class="bi bi-geo-alt"></i><span>{{ __('storeadmin.store.point') }}</span></a>
        <a href="{{ $sa('store.app') }}" class="sa-nav-item"><i class="bi bi-phone"></i><span>{{ __('storeadmin.store.app') }}</span></a>
        <a href="{{ $sa('store.landing') }}" class="sa-nav-item"><i class="bi bi-window-stack"></i><span>{{ __('storeadmin.store.landing') }}</span></a>
        <a href="{{ $sa('store.local') }}" class="sa-nav-item"><i class="bi bi-pin-map"></i><span>{{ __('storeadmin.store.local') }}</span></a>
        <a href="{{ $sa('store.wholesale') }}" class="sa-nav-item"><i class="bi bi-basket"></i><span>{{ __('storeadmin.store.wholesale') }}</span></a>
        <a href="{{ $sa('banners.index') }}" class="sa-nav-item {{ request()->routeIs('*banners*') ? 'active' : '' }}"><i class="bi bi-image-fill"></i><span>{{ __('Banners') }}</span></a>

        <span class="sa-nav-group-title">{{ __('storeadmin.customers') }}</span>
        <a href="{{ $sa('customers.index') }}" class="sa-nav-item {{ request()->routeIs('*customers*index*') ? 'active' : '' }}"><i class="bi bi-people-fill"></i><span>{{ __('storeadmin.customers.manage') }}</span></a>
        <a href="{{ $sa('customers.settings') }}" class="sa-nav-item"><i class="bi bi-gear"></i><span>{{ __('storeadmin.customers.settings') }}</span></a>
        <a href="{{ $sa('customers.groups') }}" class="sa-nav-item"><i class="bi bi-collection"></i><span>{{ __('storeadmin.customers.groups') }}</span></a>
        <a href="{{ $sa('customers.import') }}" class="sa-nav-item"><i class="bi bi-upload"></i><span>{{ __('storeadmin.customers.import') }}</span></a>
        <span class="sa-nav-group-title">{{ __('storeadmin.staff.manage') }}</span>
        <a href="{{ $sa('staff.index') }}" class="sa-nav-item {{ request()->routeIs('*staff*') ? 'active' : '' }}"><i class="bi bi-person-badge-fill"></i><span>{{ __('storeadmin.staff.manage') }}</span></a>
        <a href="{{ $sa('staff.roles') }}" class="sa-nav-item"><i class="bi bi-person-rolodex"></i><span>{{ __('storeadmin.staff.roles') }}</span></a>
        <a href="{{ $sa('staff.goals') }}" class="sa-nav-item"><i class="bi bi-bullseye"></i><span>{{ __('storeadmin.staff.goals') }}</span></a>

        <span class="sa-nav-group-title">{{ __('storeadmin.reports') }}</span>
        <a href="{{ $sa('reports.index') }}" class="sa-nav-item {{ request()->routeIs('*reports*') ? 'active' : '' }}"><i class="bi bi-bar-chart-fill"></i><span>{{ __('storeadmin.reports.performance') }}</span></a>
        <a href="{{ $sa('reports.analytics') }}" class="sa-nav-item"><i class="bi bi-graph-up-arrow"></i><span>{{ __('storeadmin.reports.analytics') }}</span></a>
        <a href="{{ $sa('reports.reports') }}" class="sa-nav-item"><i class="bi bi-file-earmark-bar-graph"></i><span>{{ __('storeadmin.reports.reports') }}</span></a>

        <span class="sa-nav-group-title">{{ __('storeadmin.settings_tools') }}</span>
        <a href="{{ $sa('payments.methods') }}" class="sa-nav-item"><i class="bi bi-credit-card"></i><span>{{ __('storeadmin.payments.methods') }}</span></a>
        <a href="{{ $sa('payments.wallet') }}" class="sa-nav-item"><i class="bi bi-wallet2"></i><span>{{ __('storeadmin.payments.wallet') }}</span></a>
        <a href="{{ $sa('shipping.companies') }}" class="sa-nav-item"><i class="bi bi-truck"></i><span>{{ __('storeadmin.shipping.companies') }}</span></a>
        <a href="{{ $sa('shipping.settings') }}" class="sa-nav-item"><i class="bi bi-gear"></i><span>{{ __('storeadmin.shipping.settings') }}</span></a>
        <a href="{{ $sa('tools.apps') }}" class="sa-nav-item"><i class="bi bi-grid-3x3-gap"></i><span>{{ __('storeadmin.tools.apps') }}</span></a>
        <a href="{{ $sa('logs.activity') }}" class="sa-nav-item"><i class="bi bi-journal-text"></i><span>{{ __('storeadmin.logs.activity') }}</span></a>
        <a href="{{ $sa('support.reviews') }}" class="sa-nav-item"><i class="bi bi-chat-quote"></i><span>{{ __('storeadmin.support.reviews') }}</span></a>
    </nav>
    <div class="sa-sidebar-footer">
        <a href="{{ storefront_url() }}" target="_blank" class="sa-nav-item small">
            <i class="bi bi-box-arrow-up-right"></i>
            <span>{{ __('View store') }}</span>
        </a>
    </div>
</aside>
