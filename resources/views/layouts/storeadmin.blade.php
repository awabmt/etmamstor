<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('storeadmin.dashboard')) - {{ tenancy()->getStore()?->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/etmam.css') }}">
    @stack('styles')
</head>
<body class="sa-body sa-body-topnav {{ app()->getLocale() === 'ar' ? 'rtl' : '' }}">
    @php
        $store = tenancy()->getStore();
        $user = auth()->user();
        $storeAdminPlaceholders = $storeAdminPlaceholders ?? config('storeadmin.placeholders', []);
    @endphp

    @include('layouts.storeadmin-navbar')
    <form id="sa-logout-form" action="{{ route('platform.logout') }}" method="post" class="d-none">@csrf</form>

    <div class="sa-main-wrap sa-main-wrap-full">

        <main class="sa-content">
            @hasSection('sa_help_progress')
            <div class="sa-content-toolbar d-flex align-items-center justify-content-between gap-2 mb-3 flex-wrap">
                <div class="d-flex align-items-center gap-2">
                    <a href="#" class="btn btn-sm sa-help-btn"><i class="bi bi-question-circle me-1"></i>{{ __('storeadmin.help') }}</a>
                    <span class="sa-progress-text text-muted small">1/7</span>
                </div>
            </div>
            @endif
            <div class="sa-content-inner">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show sa-alert" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show sa-alert" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
