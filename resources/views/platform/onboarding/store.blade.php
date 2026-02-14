@extends('layouts.platform')

@section('title', app()->getLocale() === 'ar' ? 'إنشاء المتجر' : 'Create Store')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="text-primary mb-4">{{ app()->getLocale() === 'ar' ? 'إنشاء متجرك' : 'Create your store' }}</h2>
                    <form method="POST" action="{{ route('platform.onboarding.store.process') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم المتجر' : 'Store name' }}</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="slug" class="form-label">{{ app()->getLocale() === 'ar' ? 'الرابط (slug)' : 'URL slug' }}</label>
                            <div class="input-group">
                                <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug') }}" pattern="[a-z0-9\-]+" placeholder="mystore" autocomplete="off">
                                <span class="input-group-text">.{{ config('app.platform_domain', 'etmamstore.com') }}</span>
                            </div>
                            <div id="slug-feedback" class="small mt-1" aria-live="polite"></div>
                            <small class="text-muted d-block mt-1">{{ app()->getLocale() === 'ar' ? 'أحرف صغيرة، أرقام وشرطة فقط' : 'Lowercase, numbers and hyphens only' }}</small>
                            @error('slug')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="language" class="form-label">{{ app()->getLocale() === 'ar' ? 'اللغة' : 'Language' }}</label>
                                <select name="language" id="language" class="form-select">
                                    <option value="ar" {{ old('language', $defaultLanguage ?? 'ar') === 'ar' ? 'selected' : '' }}>العربية</option>
                                    <option value="en" {{ old('language', $defaultLanguage ?? 'ar') === 'en' ? 'selected' : '' }}>English</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="currency" class="form-label">{{ app()->getLocale() === 'ar' ? 'العملة' : 'Currency' }}</label>
                                <select name="currency" id="currency" class="form-select">
                                    <option value="SAR" {{ old('currency', 'SAR') === 'SAR' ? 'selected' : '' }}>SAR</option>
                                    <option value="USD">USD</option>
                                    <option value="EUR">EUR</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="country" class="form-label">{{ app()->getLocale() === 'ar' ? 'الدولة' : 'Country' }}</label>
                            <select name="country" id="country" class="form-select">
                                <option value="SA" {{ old('country', $defaultCountry ?? 'SA') === 'SA' ? 'selected' : '' }}>Saudi Arabia</option>
                                <option value="AE" {{ old('country', $defaultCountry ?? 'SA') === 'AE' ? 'selected' : '' }}>UAE</option>
                                <option value="EG">Egypt</option>
                                <option value="US">United States</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100" id="submit-store">{{ app()->getLocale() === 'ar' ? 'إنشاء المتجر' : 'Create store' }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
(function() {
    var slugInput = document.getElementById('slug');
    var nameInput = document.getElementById('name');
    var feedback = document.getElementById('slug-feedback');
    var checkUrl = '{{ route("platform.onboarding.check-slug") }}';
    var debounceTimer = null;
    var availableLabel = '{{ __("slug.available") }}';
    var takenLabel = '{{ __("slug.taken") }}';
    var invalidLabel = '{{ __("slug.invalid") }}';

    function slugFromName(s) {
        return (s || '').toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^a-z0-9\-]/g, '')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
    }

    function showFeedback(html, className) {
        feedback.innerHTML = html;
        feedback.className = 'small mt-1 ' + (className || '');
    }

    function checkSlug() {
        var slug = slugInput.value.trim().toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9\-]/g, '');
        if (!slug) {
            showFeedback('', '');
            return;
        }
        if (!/^[a-z0-9\-]+$/.test(slug)) {
            showFeedback('<span class="text-warning">' + invalidLabel + '</span>', '');
            return;
        }
        showFeedback('<span class="text-muted">...</span>', '');
        fetch(checkUrl + '?slug=' + encodeURIComponent(slug), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.available) {
                    showFeedback('<span class="text-success fw-semibold">' + availableLabel + '</span>', '');
                } else {
                    showFeedback('<span class="text-danger fw-semibold">' + takenLabel + '</span>', '');
                }
            })
            .catch(function() {
                showFeedback('', '');
            });
    }

    if (slugInput) {
        slugInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(checkSlug, 350);
        });
        slugInput.addEventListener('blur', function() {
            clearTimeout(debounceTimer);
            checkSlug();
        });
    }
    if (nameInput && slugInput && !slugInput.value) {
        nameInput.addEventListener('blur', function() {
            if (!slugInput.value) {
                var suggested = slugFromName(nameInput.value);
                if (suggested) {
                    slugInput.value = suggested;
                    checkSlug();
                }
            }
        });
    }
})();
</script>
@endpush
@endsection
