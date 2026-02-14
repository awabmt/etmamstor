<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $store->name ?? '')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/etmam.css') }}">
    @stack('styles')
</head>
<body class="{{ app()->getLocale() === 'ar' ? 'rtl' : '' }}">
    @php $store = tenancy()->getStore(); $cart = app(\App\Storefront\CartService::class)->getCart(); @endphp
    @if($store && !empty($store->settings['primary_color']))
    <style>:root { --etmam-navy: {{ $store->settings['primary_color'] }}; }</style>
    @endif
    <header class="sf-navbar-wrap">
        <nav class="navbar navbar-expand-lg sf-navbar">
            <div class="container">
                <a class="navbar-brand sf-navbar-brand" href="{{ storefront_url() }}">
                    <span class="sf-brand-et">ET</span><span class="sf-brand-mam">MAM</span>
                    <span class="sf-navbar-store-name">{{ $store->name }}</span>
                </a>
                <button class="navbar-toggler sf-navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#storefrontNav" aria-controls="storefrontNav" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse sf-navbar-collapse" id="storefrontNav">
                    <ul class="navbar-nav sf-nav-main me-auto">
                        <li class="nav-item"><a class="nav-link sf-nav-link" href="{{ storefront_url() }}"><i class="bi bi-house-door-fill"></i><span>{{ __('Home') }}</span></a></li>
                        <li class="nav-item"><a class="nav-link sf-nav-link" href="{{ storefront_url('products') }}"><i class="bi bi-bag"></i><span>{{ __('Products') }}</span></a></li>
                        <li class="nav-item"><a class="nav-link sf-nav-link" href="{{ storefront_url('categories') }}"><i class="bi bi-grid-3x3-gap"></i><span>{{ __('Categories') }}</span></a></li>
                        <li class="nav-item"><a class="nav-link sf-nav-link" href="{{ storefront_url('about') }}"><i class="bi bi-info-circle"></i><span>{{ app()->getLocale() === 'ar' ? 'من نحن' : 'About' }}</span></a></li>
                        <li class="nav-item"><a class="nav-link sf-nav-link" href="{{ storefront_url('contact') }}"><i class="bi bi-chat-dots"></i><span>{{ app()->getLocale() === 'ar' ? 'اتصل بنا' : 'Contact' }}</span></a></li>
                    </ul>
                    <ul class="navbar-nav sf-nav-actions align-items-center">
                        <li class="nav-item sf-nav-cart">
                            <a class="nav-link sf-nav-link sf-nav-cart-link position-relative" href="{{ storefront_url('cart') }}" id="storefront-cart-link">
                                <i class="bi bi-cart3"></i><span class="d-none d-md-inline">{{ __('Cart') }}</span>
                                <span class="cart-count-badge position-absolute top-0 start-100 translate-middle badge rounded-pill" id="cart-count-badge" style="{{ ($cart && $cart->item_count > 0) ? '' : 'display:none' }}">{{ $cart && $cart->item_count > 0 ? $cart->item_count : 0 }}</span>
                            </a>
                        </li>
                        <li class="nav-item sf-nav-divider d-none d-lg-block" aria-hidden="true"></li>
                        @auth
                        <li class="nav-item"><a class="nav-link sf-nav-link sf-nav-account" href="{{ storefront_url('my-account') }}"><i class="bi bi-person-circle"></i><span>{{ app()->getLocale() === 'ar' ? 'حسابي' : 'My account' }}</span></a></li>
                        <li class="nav-item">
                            <form method="post" action="{{ route('platform.logout') }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="return_url" value="{{ storefront_url() }}">
                                <button type="submit" class="btn btn-link nav-link sf-nav-link sf-nav-logout p-0 border-0 text-decoration-none"><i class="bi bi-box-arrow-right"></i><span>{{ __('Logout') }}</span></button>
                            </form>
                        </li>
                        @else
                        <li class="nav-item"><a class="nav-link sf-nav-link" href="{{ storefront_url('login') }}"><i class="bi bi-box-arrow-in-right"></i><span>{{ __('Login') }}</span></a></li>
                        <li class="nav-item"><a class="nav-link sf-nav-link sf-nav-register" href="{{ storefront_url('register') }}"><span>{{ __('Register') }}</span></a></li>
                        @endauth
                        <li class="nav-item sf-nav-divider d-none d-lg-block" aria-hidden="true"></li>
                        <li class="nav-item">
                            <a class="nav-link sf-nav-link sf-nav-lang" href="{{ route('platform.locale', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar']) }}?return_url={{ urlencode(url()->current()) }}" title="{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}">{{ app()->getLocale() === 'ar' ? 'EN' : 'ع' }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div id="cart-toast" class="position-fixed bottom-0 end-0 m-3 p-3 bg-success text-white rounded shadow-sm" style="display:none; z-index:1050;" role="alert">{{ __('Added to cart.') }}</div>
    <main class="py-4">
        @if(session('success'))<div class="container"><div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>@endif
        @if(session('error'))<div class="container"><div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>@endif
        @yield('content')
    </main>

    <footer class="storefront-footer bg-dark text-light mt-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="footer-brand mb-3"><span class="brand-et">ET</span><span class="brand-mam">MAM</span></h5>
                    <p class="small text-light opacity-90">{{ $store->name }}</p>
                    <p class="small text-light opacity-75">{{ app()->getLocale() === 'ar' ? 'متجرك الموثوق لكل ما تحتاجه. جودة عالية، أسعار منافسة، وتوصيل سريع.' : 'Your trusted store for everything you need. High quality, competitive prices, and fast delivery.' }}</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-uppercase small fw-bold mb-3">{{ app()->getLocale() === 'ar' ? 'روابط سريعة' : 'Quick Links' }}</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ storefront_url() }}" class="text-light text-decoration-none opacity-75 d-flex align-items-center gap-1"><i class="bi bi-house"></i>{{ __('Home') }}</a></li>
                        <li class="mb-2"><a href="{{ storefront_url('products') }}" class="text-light text-decoration-none opacity-75 d-flex align-items-center gap-1"><i class="bi bi-bag"></i>{{ __('Products') }}</a></li>
                        <li class="mb-2"><a href="{{ storefront_url('categories') }}" class="text-light text-decoration-none opacity-75 d-flex align-items-center gap-1"><i class="bi bi-grid"></i>{{ __('Categories') }}</a></li>
                        <li class="mb-2"><a href="{{ storefront_url('cart') }}" class="text-light text-decoration-none opacity-75 d-flex align-items-center gap-1"><i class="bi bi-cart"></i>{{ __('Cart') }}</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-uppercase small fw-bold mb-3">{{ app()->getLocale() === 'ar' ? 'المتجر' : 'Store' }}</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ storefront_url('about') }}" class="text-light text-decoration-none opacity-75 d-flex align-items-center gap-1"><i class="bi bi-info-circle"></i>{{ app()->getLocale() === 'ar' ? 'من نحن' : 'About' }}</a></li>
                        <li class="mb-2"><a href="{{ storefront_url('contact') }}" class="text-light text-decoration-none opacity-75 d-flex align-items-center gap-1"><i class="bi bi-chat-dots"></i>{{ app()->getLocale() === 'ar' ? 'اتصل بنا' : 'Contact' }}</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-uppercase small fw-bold mb-3">{{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Get in Touch' }}</h6>
                    @if(!empty($store->phone))<p class="small mb-1 opacity-75"><i class="bi bi-telephone me-2"></i>{{ $store->phone }}</p>@endif
                    @if(!empty($store->address))<p class="small mb-1 opacity-75"><i class="bi bi-geo-alt me-2"></i>{{ $store->address }}</p>@endif
                </div>
            </div>
            <hr class="my-4 border-secondary">
            <div class="text-center small opacity-75">&copy; {{ date('Y') }} {{ $store->name }}. {{ app()->getLocale() === 'ar' ? 'جميع الحقوق محفوظة.' : 'All rights reserved.' }}</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function() {
        var cartAddForms = document.querySelectorAll('form[action*="cart/add"]');
        var badge = document.getElementById('cart-count-badge');
        var toast = document.getElementById('cart-toast');
        var csrf = document.querySelector('meta[name="csrf-token"]');
        function updateCartCount(n) {
            if (!badge) return;
            badge.textContent = n;
            badge.style.display = n > 0 ? '' : 'none';
        }
        function showToast(msg) {
            if (!toast) return;
            toast.textContent = msg || '{{ __("Added to cart.") }}';
            toast.style.display = 'block';
            setTimeout(function() { toast.style.display = 'none'; }, 2500);
        }
        cartAddForms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                var action = form.getAttribute('action');
                var body = new FormData(form);
                var req = new Request(action, {
                    method: 'POST',
                    body: body,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                fetch(req).then(function(r) { return r.json(); }).then(function(data) {
                    if (data.success) {
                        if (data.cart_count !== undefined) updateCartCount(data.cart_count);
                        else if (badge) updateCartCount(parseInt(badge.textContent || 0, 10) + 1);
                        showToast(data.message || '{{ __("Added to cart.") }}');
                    }
                }).catch(function() {
                    form.submit();
                });
            });
        });
    })();
    </script>
    @stack('scripts')
</body>
</html>
