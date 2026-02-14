<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ app()->getLocale() === 'ar' ? 'تدشين المتجر' : 'Store Launch' }} — {{ $store->name ?? '' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/etmam.css') }}">
    @stack('styles')
</head>
<body class="launch-page {{ app()->getLocale() === 'ar' ? 'rtl' : '' }}">
    {{-- بانر: متجرك حاليًا قيد الإنشاء --}}
    <div class="launch-banner bg-primary text-white py-3">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a href="#launch-steps" class="btn btn-light btn-sm px-3 rounded-pill text-primary fw-bold text-decoration-none">
                {{ app()->getLocale() === 'ar' ? 'استكمل خطوات التدشين' : 'Complete launch steps' }}
                <i class="bi bi-arrow-down ms-1"></i>
            </a>
            <div class="d-flex align-items-center gap-2 flex-grow-1 flex-md-grow-0 justify-content-center order-first order-md-0 w-100 w-md-auto">
                <span class="fw-bold">{{ app()->getLocale() === 'ar' ? 'متجرك حاليًا قيد الإنشاء' : 'Your store is under construction' }}</span>
                <span class="d-none d-sm-inline small opacity-90">{{ app()->getLocale() === 'ar' ? 'كل ما عليك هو إتمام خطوات تدشين المتجر اليوم لبدء رحلتك في التجارة مع ETMAM' : 'Complete the store launch steps today to start your journey with ETMAM.' }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('platform.locale', ['locale' => 'ar']) }}?return_url={{ urlencode(url()->current()) }}" class="btn btn-sm {{ app()->getLocale() === 'ar' ? 'btn-light' : 'btn-outline-light' }} rounded-pill px-3">العربية</a>
                <a href="{{ route('platform.locale', ['locale' => 'en']) }}?return_url={{ urlencode(url()->current()) }}" class="btn btn-sm {{ app()->getLocale() === 'en' ? 'btn-light' : 'btn-outline-light' }} rounded-pill px-3">English</a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="container mt-2"><div class="alert alert-success alert-dismissible fade show mb-0">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
    @endif
    @if(session('error'))
        <div class="container mt-2"><div class="alert alert-danger alert-dismissible fade show mb-0">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
    @endif

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
