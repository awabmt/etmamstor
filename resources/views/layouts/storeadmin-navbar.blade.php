{{-- Top horizontal navbar with mega dropdowns (Salla-style) - $sa is shared via View::share in AppServiceProvider --}}
<header class="sa-navbar">
    <div class="sa-navbar-inner">
        <div class="sa-navbar-brand">
            <button type="button" class="sa-navbar-toggler d-xl-none" data-bs-toggle="offcanvas" data-bs-target="#saNavOffcanvas" aria-controls="saNavOffcanvas" aria-label="{{ __('storeadmin.all') }}">
                <i class="bi bi-list"></i>
            </button>
            <a href="{{ $sa('dashboard') }}" class="sa-logo">
                <span class="sa-logo-et">ET</span><span class="sa-logo-mam">MAM</span>
            </a>
            <span class="sa-navbar-store d-none d-md-inline text-truncate">{{ $store->name ?? '' }}</span>
        </div>

        <nav class="sa-navbar-nav d-none d-xl-flex">
            <a href="{{ $sa('dashboard') }}" class="sa-nav-link {{ request()->routeIs('*storeadmin*dashboard*') && !request()->is('*settings*') && !request()->is('*store*') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i>
                <span>{{ __('storeadmin.home') }}</span>
            </a>

            {{-- الطلبات --}}
            <div class="dropdown sa-nav-dropdown">
                <button type="button" class="sa-nav-link dropdown-toggle {{ request()->routeIs('*orders*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bag-check-fill"></i>
                    <span>{{ __('Orders') }}</span>
                </button>
                <div class="dropdown-menu sa-mega-menu">
                    <div class="sa-mega-inner">
                        <a class="dropdown-item" href="{{ $sa('orders.index') }}"><i class="bi bi-bag-check me-2"></i>{{ __('storeadmin.orders.manage') }}</a>
                        <a class="dropdown-item" href="{{ $sa('orders.settings') }}"><i class="bi bi-gear me-2"></i>{{ __('storeadmin.orders.settings') }}</a>
                        <a class="dropdown-item" href="{{ $sa('orders.statuses') }}"><i class="bi bi-flag me-2"></i>{{ __('storeadmin.orders.statuses') }}</a>
                        <a class="dropdown-item" href="{{ $sa('orders.bulk-status') }}"><i class="bi bi-arrow-repeat me-2"></i>{{ __('storeadmin.orders.bulk_status') }}</a>
                        <a class="dropdown-item" href="{{ $sa('orders.auto-assign') }}"><i class="bi bi-person-plus me-2"></i>{{ __('storeadmin.orders.auto_assign') }}</a>
                        <a class="dropdown-item" href="{{ $sa('orders.invoices') }}"><i class="bi bi-receipt me-2"></i>{{ __('storeadmin.orders.invoice_custom') }}</a>
                        <a class="dropdown-item" href="{{ $sa('orders.reservations') }}"><i class="bi bi-calendar-check me-2"></i>{{ __('storeadmin.orders.reservations') }}</a>
                        <a class="dropdown-item" href="{{ $sa('orders.custom-fields') }}"><i class="bi bi-input-cursor-text me-2"></i>{{ __('storeadmin.orders.custom_fields') }}</a>
                        <a class="dropdown-item" href="{{ $sa('orders.options') }}"><i class="bi bi-sliders me-2"></i>{{ __('storeadmin.orders.options') }}</a>
                        <a class="dropdown-item" href="{{ $sa('orders.export-templates') }}"><i class="bi bi-file-earmark-arrow-down me-2"></i>{{ __('storeadmin.orders.export_templates') }}</a>
                        <a class="dropdown-item" href="{{ $sa('orders.auto-tags') }}"><i class="bi bi-tags me-2"></i>{{ __('storeadmin.orders.auto_tags') }} <span class="badge bg-danger ms-1">جديد</span></a>
                    </div>
                </div>
            </div>

            {{-- المنتجات --}}
            <div class="dropdown sa-nav-dropdown">
                <button type="button" class="sa-nav-link dropdown-toggle {{ request()->routeIs('*products*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>{{ __('Products') }}</span>
                </button>
                <div class="dropdown-menu sa-mega-menu">
                    <div class="sa-mega-inner">
                        <a class="dropdown-item" href="{{ $sa('products.index') }}"><i class="bi bi-box-seam me-2"></i>{{ __('storeadmin.products.manage') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.settings') }}"><i class="bi bi-gear me-2"></i>{{ __('storeadmin.products.settings') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.categories') }}"><i class="bi bi-diagram-3 me-2"></i>{{ __('storeadmin.products.categories_options') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.editor') }}"><i class="bi bi-pencil-square me-2"></i>{{ __('storeadmin.products.editor') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.inventory') }}"><i class="bi bi-boxes me-2"></i>{{ __('storeadmin.products.inventory') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.transfer') }}"><i class="bi bi-arrow-left-right me-2"></i>{{ __('storeadmin.products.transfer') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.multi-market') }}"><i class="bi bi-shop-window me-2"></i>{{ __('storeadmin.products.multi_market') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.preorder') }}"><i class="bi bi-clock-history me-2"></i>{{ __('storeadmin.products.preorder') }} <span class="badge bg-danger ms-1">جديد</span></a>
                        <a class="dropdown-item" href="{{ $sa('products.restrictions') }}"><i class="bi bi-shield-lock me-2"></i>{{ __('storeadmin.products.restrictions') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.count') }}"><i class="bi bi-calculator me-2"></i>{{ __('storeadmin.products.count') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.import-platforms') }}"><i class="bi bi-cloud-download me-2"></i>{{ __('storeadmin.products.import_platforms') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.import-export') }}"><i class="bi bi-arrow-down-up me-2"></i>{{ __('storeadmin.products.import_export') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.export-templates') }}"><i class="bi bi-file-earmark me-2"></i>{{ __('storeadmin.products.export_templates') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.branches') }}"><i class="bi bi-building me-2"></i>{{ __('storeadmin.products.branches') }}</a>
                        <a class="dropdown-item" href="{{ $sa('products.retail') }}"><i class="bi bi-shop me-2"></i>{{ __('storeadmin.products.retail') }}</a>
                    </div>
                </div>
            </div>

            {{-- التسويق --}}
            <div class="dropdown sa-nav-dropdown">
                <button type="button" class="sa-nav-link dropdown-toggle {{ request()->routeIs('*marketing*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-megaphone-fill"></i>
                    <span>{{ __('storeadmin.marketing') }}</span>
                </button>
                <div class="dropdown-menu sa-mega-menu">
                    <div class="sa-mega-inner">
                        <a class="dropdown-item" href="{{ $sa('marketing.ads') }}"><i class="bi bi-megaphone me-2"></i>{{ __('storeadmin.marketing.ads') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.tracking') }}"><i class="bi bi-graph-up me-2"></i>{{ __('storeadmin.marketing.tracking') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.abandoned-carts') }}"><i class="bi bi-cart-x me-2"></i>{{ __('storeadmin.marketing.abandoned_carts') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.coupons') }}"><i class="bi bi-tag me-2"></i>{{ __('Coupons') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.influencers') }}"><i class="bi bi-people me-2"></i>{{ __('storeadmin.marketing.influencers') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.special-offers') }}"><i class="bi bi-gift me-2"></i>{{ __('storeadmin.marketing.special_offers') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.campaigns') }}"><i class="bi bi-bullseye me-2"></i>{{ __('storeadmin.marketing.campaigns') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.bank-offers') }}"><i class="bi bi-bank me-2"></i>{{ __('storeadmin.marketing.bank_offers') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.schedule') }}"><i class="bi bi-calendar3 me-2"></i>{{ __('storeadmin.marketing.schedule') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.wallet') }}"><i class="bi bi-wallet2 me-2"></i>{{ __('storeadmin.marketing.wallet') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.cashback') }}"><i class="bi bi-cash-coin me-2"></i>{{ __('storeadmin.marketing.cashback') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.affiliate') }}"><i class="bi bi-share me-2"></i>{{ __('storeadmin.marketing.affiliate') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.seo') }}"><i class="bi bi-search me-2"></i>{{ __('storeadmin.marketing.seo') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.loyalty') }}"><i class="bi bi-heart me-2"></i>{{ __('storeadmin.marketing.loyalty') }}</a>
                        <a class="dropdown-item" href="{{ $sa('marketing.direct-order') }}"><i class="bi bi-bag-plus me-2"></i>{{ __('storeadmin.marketing.direct_order') }}</a>
                    </div>
                </div>
            </div>

            {{-- المتجر وقنوات البيع --}}
            <div class="dropdown sa-nav-dropdown">
                <button type="button" class="sa-nav-link dropdown-toggle {{ request()->routeIs('*settings*') || request()->routeIs('*store*') || request()->routeIs('*banners*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-shop"></i>
                    <span>{{ __('storeadmin.store_channels') }}</span>
                </button>
                <div class="dropdown-menu sa-mega-menu sa-mega-wide">
                    <div class="sa-mega-inner">
                        <h6 class="sa-mega-title">{{ __('storeadmin.store_data') }}</h6>
                        <a class="dropdown-item" href="{{ $sa('settings.identity') }}"><i class="bi bi-palette me-2"></i>{{ __('storeadmin.store.identity') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.design') }}"><i class="bi bi-brush me-2"></i>{{ __('storeadmin.store.design') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.themes') }}"><i class="bi bi-droplet me-2"></i>{{ __('storeadmin.store.themes') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.domain') }}"><i class="bi bi-globe me-2"></i>{{ __('storeadmin.store.domain') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.pages') }}"><i class="bi bi-file-text me-2"></i>{{ __('storeadmin.store.pages') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.promo-bar') }}"><i class="bi bi-badge-ad me-2"></i>{{ __('storeadmin.store.promo_bar') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.links') }}"><i class="bi bi-link me-2"></i>{{ __('storeadmin.marketing.custom_links') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.languages') }}"><i class="bi bi-translate me-2"></i>{{ __('storeadmin.store.languages') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.currencies') }}"><i class="bi bi-currency-exchange me-2"></i>{{ __('storeadmin.store.currencies') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.maintenance') }}"><i class="bi bi-tools me-2"></i>{{ __('storeadmin.store.maintenance') }}</a>
                        <h6 class="sa-mega-title mt-3">{{ __('storeadmin.sales_channels') }}</h6>
                        <a class="dropdown-item" href="{{ $sa('store.point') }}"><i class="bi bi-geo-alt me-2"></i>{{ __('storeadmin.store.point') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.app') }}"><i class="bi bi-phone me-2"></i>{{ __('storeadmin.store.app') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.landing') }}"><i class="bi bi-window-stack me-2"></i>{{ __('storeadmin.store.landing') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.local') }}"><i class="bi bi-pin-map me-2"></i>{{ __('storeadmin.store.local') }}</a>
                        <a class="dropdown-item" href="{{ $sa('store.wholesale') }}"><i class="bi bi-basket me-2"></i>{{ __('storeadmin.store.wholesale') }}</a>
                        <a class="dropdown-item" href="{{ $sa('banners.index') }}"><i class="bi bi-image me-2"></i>{{ __('Banners') }}</a>
                    </div>
                </div>
            </div>

            {{-- العملاء --}}
            <div class="dropdown sa-nav-dropdown">
                <button type="button" class="sa-nav-link dropdown-toggle {{ request()->routeIs('*customers*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-people-fill"></i>
                    <span>{{ __('storeadmin.customers') }}</span>
                </button>
                <div class="dropdown-menu sa-mega-menu">
                    <div class="sa-mega-inner">
                        <a class="dropdown-item" href="{{ $sa('customers.index') }}"><i class="bi bi-people me-2"></i>{{ __('storeadmin.customers.manage') }}</a>
                        <a class="dropdown-item" href="{{ $sa('customers.settings') }}"><i class="bi bi-gear me-2"></i>{{ __('storeadmin.customers.settings') }}</a>
                        <a class="dropdown-item" href="{{ $sa('customers.groups') }}"><i class="bi bi-collection me-2"></i>{{ __('storeadmin.customers.groups') }}</a>
                        <a class="dropdown-item" href="{{ $sa('customers.import') }}"><i class="bi bi-upload me-2"></i>{{ __('storeadmin.customers.import') }}</a>
                        <h6 class="sa-mega-title mt-3">{{ __('storeadmin.staff.manage') }}</h6>
                        <a class="dropdown-item" href="{{ $sa('staff.index') }}"><i class="bi bi-person-badge me-2"></i>{{ __('storeadmin.staff.manage') }}</a>
                        <a class="dropdown-item" href="{{ $sa('staff.roles') }}"><i class="bi bi-person-rolodex me-2"></i>{{ __('storeadmin.staff.roles') }}</a>
                        <a class="dropdown-item" href="{{ $sa('staff.goals') }}"><i class="bi bi-bullseye me-2"></i>{{ __('storeadmin.staff.goals') }}</a>
                    </div>
                </div>
            </div>

            {{-- التقارير --}}
            <div class="dropdown sa-nav-dropdown">
                <button type="button" class="sa-nav-link dropdown-toggle {{ request()->routeIs('*reports*') ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bar-chart-fill"></i>
                    <span>{{ __('storeadmin.reports') }}</span>
                </button>
                <div class="dropdown-menu sa-mega-menu">
                    <div class="sa-mega-inner">
                        <a class="dropdown-item" href="{{ $sa('reports.index') }}"><i class="bi bi-bar-chart me-2"></i>{{ __('storeadmin.reports.performance') }}</a>
                        <a class="dropdown-item" href="{{ $sa('reports.analytics') }}"><i class="bi bi-graph-up-arrow me-2"></i>{{ __('storeadmin.reports.analytics') }}</a>
                        <a class="dropdown-item" href="{{ $sa('reports.reports') }}"><i class="bi bi-file-earmark-bar-graph me-2"></i>{{ __('storeadmin.reports.reports') }}</a>
                    </div>
                </div>
            </div>

            {{-- الإعدادات والأدوات --}}
            <div class="dropdown sa-nav-dropdown">
                <button type="button" class="sa-nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-gear-wide-connected"></i>
                    <span>{{ __('storeadmin.settings_tools') }}</span>
                </button>
                <div class="dropdown-menu sa-mega-menu sa-mega-wide">
                    <div class="sa-mega-inner">
                        <h6 class="sa-mega-title">{{ __('addons.store_title') }}</h6>
                        <a class="dropdown-item" href="{{ $sa('addons.index') }}"><i class="bi bi-box-seam me-2"></i>{{ __('addons.store_title') }}</a>
                        <h6 class="sa-mega-title mt-3">{{ __('storeadmin.payments.methods') }}</h6>
                        <a class="dropdown-item" href="{{ $sa('payments.methods') }}"><i class="bi bi-credit-card me-2"></i>{{ __('storeadmin.payments.methods') }}</a>
                        <a class="dropdown-item" href="{{ $sa('payments.wallet') }}"><i class="bi bi-wallet2 me-2"></i>{{ __('storeadmin.payments.wallet') }}</a>
                        <a class="dropdown-item" href="{{ $sa('payments.restrictions') }}"><i class="bi bi-shield-lock me-2"></i>{{ __('storeadmin.payments.restrictions') }}</a>
                        <a class="dropdown-item" href="{{ $sa('payments.vat') }}"><i class="bi bi-percent me-2"></i>{{ __('storeadmin.payments.vat') }}</a>
                        <a class="dropdown-item" href="{{ $sa('payments.transactions') }}"><i class="bi bi-currency-exchange me-2"></i>{{ __('storeadmin.payments.transactions') }}</a>
                        <h6 class="sa-mega-title mt-3">{{ __('storeadmin.shipping.companies') }}</h6>
                        <a class="dropdown-item" href="{{ $sa('shipping.companies') }}"><i class="bi bi-truck me-2"></i>{{ __('storeadmin.shipping.companies') }}</a>
                        <a class="dropdown-item" href="{{ $sa('shipping.settings') }}"><i class="bi bi-gear me-2"></i>{{ __('storeadmin.shipping.settings') }}</a>
                        <a class="dropdown-item" href="{{ $sa('shipping.packaging') }}"><i class="bi bi-box me-2"></i>{{ __('storeadmin.shipping.packaging') }}</a>
                        <a class="dropdown-item" href="{{ $sa('shipping.waybills') }}"><i class="bi bi-archive me-2"></i>{{ __('storeadmin.shipping.waybills') }}</a>
                        <h6 class="sa-mega-title mt-3">{{ __('storeadmin.tools.apps') }}</h6>
                        <a class="dropdown-item" href="{{ $sa('tools.apps') }}"><i class="bi bi-grid-3x3-gap me-2"></i>{{ __('storeadmin.tools.apps') }}</a>
                        <a class="dropdown-item" href="{{ $sa('tools.app-store') }}"><i class="bi bi-shop me-2"></i>{{ __('storeadmin.tools.app_store') }}</a>
                        <a class="dropdown-item" href="{{ $sa('tools.merchant') }}"><i class="bi bi-briefcase me-2"></i>{{ __('storeadmin.tools.merchant') }}</a>
                        <a class="dropdown-item" href="{{ $sa('tools.developer') }}"><i class="bi bi-code-slash me-2"></i>{{ __('storeadmin.tools.developer') }}</a>
                        <h6 class="sa-mega-title mt-3">{{ __('storeadmin.logs.activity') }}</h6>
                        <a class="dropdown-item" href="{{ $sa('logs.activity') }}"><i class="bi bi-journal-text me-2"></i>{{ __('storeadmin.logs.activity') }}</a>
                        <a class="dropdown-item" href="{{ $sa('logs.export') }}"><i class="bi bi-file-earmark-arrow-down me-2"></i>{{ __('storeadmin.logs.export') }}</a>
                        <a class="dropdown-item" href="{{ $sa('logs.inventory') }}"><i class="bi bi-boxes me-2"></i>{{ __('storeadmin.logs.inventory') }}</a>
                        <a class="dropdown-item" href="{{ $sa('logs.deleted-orders') }}"><i class="bi bi-trash me-2"></i>{{ __('storeadmin.logs.deleted_orders') }}</a>
                        <a class="dropdown-item" href="{{ $sa('logs.deleted-products') }}"><i class="bi bi-trash me-2"></i>{{ __('storeadmin.logs.deleted_products') }}</a>
                        <h6 class="sa-mega-title mt-3">{{ __('storeadmin.support.reviews') }}</h6>
                        <a class="dropdown-item" href="{{ $sa('support.reviews') }}"><i class="bi bi-chat-quote me-2"></i>{{ __('storeadmin.support.reviews') }}</a>
                        <a class="dropdown-item" href="{{ $sa('support.self-service') }}"><i class="bi bi-question-circle me-2"></i>{{ __('storeadmin.support.self_service') }}</a>
                        <a class="dropdown-item" href="{{ $sa('support.quality') }}"><i class="bi bi-award me-2"></i>{{ __('storeadmin.support.quality') }}</a>
                        <a class="dropdown-item" href="{{ $sa('support.chat') }}"><i class="bi bi-chat-dots me-2"></i>{{ __('storeadmin.support.chat') }}</a>
                        <a class="dropdown-item" href="{{ $sa('support.complaints') }}"><i class="bi bi-exclamation-triangle me-2"></i>{{ __('storeadmin.support.complaints') }}</a>
                    </div>
                </div>
            </div>
        </nav>

        <div class="sa-navbar-actions">
            <a href="#" class="btn btn-sm sa-ramadan-btn d-none d-md-inline-flex"><i class="bi bi-stars me-1"></i>{{ app()->getLocale() === 'ar' ? 'رحلة رمضان' : 'Ramadan Journey' }}</a>
            <div class="sa-navbar-search d-none d-md-flex">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control form-control-sm" placeholder="{{ __('Search') }}..." aria-label="{{ __('Search') }}">
            </div>
            <a href="{{ route('platform.locale', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar']) }}?return_url={{ urlencode(url()->current()) }}" class="sa-navbar-icon" title="{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}">{{ app()->getLocale() === 'ar' ? 'EN' : 'ع' }}</a>
            <div class="dropdown">
                <a href="{{ $sa('notifications.index') }}" class="sa-navbar-icon position-relative" title="{{ __('storeadmin.notifications') }}" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell-fill"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.65rem;">3</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end sa-dropdown py-0" style="min-width: 320px;">
                    <li class="dropdown-header d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                        <strong>{{ __('storeadmin.notifications') }}</strong>
                        <a href="{{ $sa('notifications.index') }}" class="btn btn-sm btn-link p-0">{{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View all' }}</a>
                    </li>
                    <li><a class="dropdown-item py-3" href="{{ $sa('notifications.index') }}"><i class="bi bi-bag-check me-2 text-primary"></i>{{ app()->getLocale() === 'ar' ? 'طلب جديد' : 'New order' }}</a></li>
                    <li><a class="dropdown-item py-3" href="{{ $sa('notifications.index') }}"><i class="bi bi-person-plus me-2 text-success"></i>{{ app()->getLocale() === 'ar' ? 'عميل جديد' : 'New customer' }}</a></li>
                    <li><a class="dropdown-item py-3 border-bottom" href="{{ $sa('notifications.index') }}"><i class="bi bi-chat-dots me-2 text-info"></i>{{ app()->getLocale() === 'ar' ? 'رسالة جديدة' : 'New message' }}</a></li>
                    <li><a class="dropdown-item text-center text-primary py-2 small" href="{{ $sa('notifications.index') }}">{{ app()->getLocale() === 'ar' ? 'فتح صفحة الإشعارات' : 'Open notifications page' }}</a></li>
                </ul>
            </div>
            <a href="{{ $sa('messages.index') }}" class="sa-navbar-icon" title="{{ __('storeadmin.messages') }}"><i class="bi bi-chat-dots-fill"></i></a>
            <a href="{{ $sa('tools.apps') }}" class="sa-navbar-icon" title="{{ __('storeadmin.apps') }}"><i class="bi bi-grid-3x3-gap-fill"></i></a>
            <div class="dropdown">
                <button type="button" class="sa-user-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="sa-user-avatar"><i class="bi bi-person-fill"></i></span>
                    <span class="sa-user-name d-none d-sm-inline">{{ $user->name ?? 'اواب بيسك' }}</span>
                    <i class="bi bi-chevron-down small ms-1"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end sa-dropdown">
                    <li><a class="dropdown-item" href="{{ route('platform.dashboard') }}"><i class="bi bi-grid me-2"></i>{{ __('storeadmin.all') }}</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-muted" href="#" onclick="event.preventDefault(); document.getElementById('sa-logout-form').submit();"><i class="bi bi-box-arrow-right me-2"></i>{{ __('Logout') }}</a></li>
                </ul>
            </div>
        </div>
    </div>
</header>

{{-- Mobile/tablet offcanvas menu --}}
<div class="offcanvas offcanvas-start sa-offcanvas-nav" tabindex="-1" id="saNavOffcanvas" aria-labelledby="saNavOffcanvasLabel">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title" id="saNavOffcanvasLabel">{{ __('storeadmin.all') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <nav class="sa-offcanvas-nav-inner">
            <a href="{{ $sa('dashboard') }}" class="sa-offcanvas-item"><i class="bi bi-house-door-fill"></i> {{ __('storeadmin.home') }}</a>
            <span class="sa-offcanvas-group">{{ __('Orders') }}</span>
            @foreach($ordersOffcanvasItems as $o)
                @php $routeName = $o[0]; $labelKey = $o[1]; $iconClass = $o[2]; @endphp
                <a href="{{ $sa($routeName) }}" class="sa-offcanvas-item"><i class="bi {{ $iconClass }}"></i> {{ __($labelKey) }}</a>
            @endforeach
            <span class="sa-offcanvas-group">{{ __('Products') }}</span>
            <a href="{{ $sa('products.index') }}" class="sa-offcanvas-item"><i class="bi bi-box-seam"></i> {{ __('storeadmin.products.manage') }}</a>
            <a href="{{ $sa('products.settings') }}" class="sa-offcanvas-item"><i class="bi bi-gear"></i> {{ __('storeadmin.products.settings') }}</a>
            <a href="{{ $sa('products.categories') }}" class="sa-offcanvas-item"><i class="bi bi-diagram-3"></i> {{ __('storeadmin.products.categories_options') }}</a>
            <a href="{{ $sa('marketing.coupons') }}" class="sa-offcanvas-item"><i class="bi bi-tag"></i> {{ __('Coupons') }}</a>
            <span class="sa-offcanvas-group">{{ __('storeadmin.store_channels') }}</span>
            <a href="{{ $sa('settings.identity') }}" class="sa-offcanvas-item"><i class="bi bi-palette"></i> {{ __('storeadmin.store.identity') }}</a>
            <a href="{{ $sa('store.design') }}" class="sa-offcanvas-item"><i class="bi bi-brush"></i> {{ __('storeadmin.store.design') }}</a>
            <a href="{{ $sa('store.domain') }}" class="sa-offcanvas-item"><i class="bi bi-globe"></i> {{ __('storeadmin.store.domain') }}</a>
            <a href="{{ $sa('banners.index') }}" class="sa-offcanvas-item"><i class="bi bi-image"></i> {{ __('Banners') }}</a>
            <span class="sa-offcanvas-group">{{ __('storeadmin.customers') }}</span>
            <a href="{{ $sa('customers.index') }}" class="sa-offcanvas-item"><i class="bi bi-people"></i> {{ __('storeadmin.customers.manage') }}</a>
            <a href="{{ $sa('staff.index') }}" class="sa-offcanvas-item"><i class="bi bi-person-badge"></i> {{ __('storeadmin.staff.manage') }}</a>
            <span class="sa-offcanvas-group">{{ __('storeadmin.reports') }}</span>
            <a href="{{ $sa('reports.index') }}" class="sa-offcanvas-item"><i class="bi bi-bar-chart"></i> {{ __('storeadmin.reports.performance') }}</a>
            <span class="sa-offcanvas-group">{{ __('storeadmin.notifications') }}</span>
            <a href="{{ $sa('notifications.index') }}" class="sa-offcanvas-item"><i class="bi bi-bell"></i> {{ __('storeadmin.notifications') }}</a>
            <a href="{{ $sa('messages.index') }}" class="sa-offcanvas-item"><i class="bi bi-chat-dots"></i> {{ __('storeadmin.messages') }}</a>
            <span class="sa-offcanvas-group">{{ __('addons.store_title') }}</span>
            <a href="{{ $sa('addons.index') }}" class="sa-offcanvas-item"><i class="bi bi-box-seam"></i> {{ __('addons.store_title') }}</a>
        </nav>
    </div>
</div>
