<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ app()->getLocale() === 'ar' ? 'المتجر تحت الصيانة' : 'Store under maintenance' }} - {{ $store->name ?? '' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #1e3a5f 0%, #2d4a6f 100%); color: #fff; }
        .m-box { max-width: 480px; text-align: center; }
        .m-box .bi-tools { font-size: 4rem; opacity: 0.9; }
        .m-box h1 { font-size: 1.75rem; margin-bottom: 1rem; }
        .m-box p { opacity: 0.9; }
    </style>
</head>
<body>
    <div class="m-box px-3">
        <i class="bi bi-tools d-block mb-3"></i>
        <h1>{{ app()->getLocale() === 'ar' ? 'المتجر تحت الصيانة' : 'Store under maintenance' }}</h1>
        <p class="mb-0">{{ app()->getLocale() === 'ar' ? 'نعمل على تحسين تجربتك. سنعود قريباً.' : 'We are improving your experience. We will be back soon.' }}</p>
        <p class="mt-2 small opacity-75">{{ $store->name ?? '' }}</p>
    </div>
</body>
</html>
