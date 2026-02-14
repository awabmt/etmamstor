<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ar' ? 'ar' : 'en' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('ETMAM Store')) - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/etmam.css') }}">
    @stack('styles')
</head>
<body class="{{ app()->getLocale() === 'ar' ? 'rtl' : '' }}">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm navbar-etmam">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('platform.home') }}">
                <span class="brand-et">ET</span><span class="brand-mam">MAM</span> <span class="text-secondary small">STORE</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#platformNav" aria-controls="platformNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="platformNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('platform.home') }}">{{ __('Home') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('platform.pricing') }}">{{ __('Pricing') }}</a></li>
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ auth()->user()->name }}</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('platform.dashboard') }}">{{ __('Dashboard') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('platform.stores') }}">{{ __('My Stores') }}</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('platform.logout') }}" method="post">@csrf<button type="submit" class="dropdown-item">{{ __('Logout') }}</button></form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('platform.login') }}">{{ __('Login') }}</a></li>
                        <li class="nav-item"><a class="btn btn-accent {{ app()->getLocale() === 'ar' ? 'me-2' : 'ms-2' }}" href="{{ route('platform.register') }}">{{ __('Get Started') }}</a></li>
                    @endauth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('platform.locale', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar']) }}?return_url={{ urlencode(url()->current()) }}">{{ app()->getLocale() === 'ar' ? 'EN' : 'ع' }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @if(session('success'))<div class="container"><div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>@endif
        @if(session('error'))<div class="container"><div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>@endif
        @yield('content')
    </main>

    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row g-4 text-center text-md-start">
                <div class="col-md-3">
                    <div class="mb-3"><span class="brand-et">ET</span><span class="brand-mam">MAM</span> Store</div>
                    <p class="small opacity-75">{{ app()->getLocale() === 'ar' ? 'منصة سعودية للتجارة الإلكترونية — إنشاء متجرك في دقائق.' : 'Saudi e-commerce platform — Create your store in minutes.' }}</p>
                </div>
                <div class="col-6 col-md-2">
                    <h6 class="text-accent mb-3">{{ __('platform.footer.quick_links') }}</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a class="text-light text-decoration-none opacity-75" href="{{ route('platform.home') }}">{{ __('Home') }}</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none opacity-75" href="{{ route('platform.pricing') }}">{{ __('Pricing') }}</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none opacity-75" href="{{ route('platform.register') }}">{{ __('Get Started') }}</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-2">
                    <h6 class="text-accent mb-3">{{ __('platform.footer.resources') }}</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><span class="opacity-75">{{ __('platform.footer.help') }}</span></li>
                        <li class="mb-2"><span class="opacity-75">{{ __('platform.footer.privacy') }}</span></li>
                        <li class="mb-2"><span class="opacity-75">{{ __('platform.footer.terms') }}</span></li>
                    </ul>
                </div>
                <div class="col-6 col-md-2">
                    <h6 class="text-accent mb-3">{{ __('platform.footer.solutions') }}</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a class="text-light text-decoration-none opacity-75" href="{{ route('platform.pricing') }}">{{ __('Pricing') }}</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none opacity-75" href="{{ route('platform.register') }}">{{ __('Custom Domain') }}</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-3">
                    <h6 class="text-accent mb-3">{{ __('platform.footer.contact') }}</h6>
                    <p class="small opacity-75 mb-1">{{ __('platform.footer.saudi') }}</p>
                    <p class="small opacity-75 mb-0">info@etmamstore.com</p>
                </div>
            </div>
            <hr class="my-4 border-secondary">
            <div class="text-center small opacity-75">{{ __('platform.footer.rights') }} &copy; {{ date('Y') }} <span class="brand-et">ET</span><span class="brand-mam">MAM</span> Store. {{ __('platform.footer.vat') }}</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
