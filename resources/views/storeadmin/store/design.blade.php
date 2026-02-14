@extends('layouts.storeadmin')

@section('title', __('storeadmin.store.design'))

@section('sa_help_progress')
@endsection

@section('content')
<div class="sa-welcome mb-4">
    <h1 class="sa-page-title">{{ __('storeadmin.summary') }}</h1>
    <p class="sa-page-subtitle mb-0">{{ __('storeadmin.continue_steps') }} 🚀 <span class="text-muted ms-1">1/7</span></p>
</div>

@if(auth()->user() && !auth()->user()->email_verified_at)
<div class="sa-email-banner mb-4">
    <i class="bi bi-envelope-exclamation-fill icon"></i>
    <div class="flex-grow-1">
        <strong class="d-block mb-1">{{ __('storeadmin.confirm_email_title') }}</strong>
        <p class="mb-2 small text-muted">{{ __('storeadmin.confirm_email_msg') }}</p>
        <a href="#" class="btn btn-warning btn-sm rounded-pill px-3">{{ __('storeadmin.resend_email') }}</a>
    </div>
</div>
@endif

<div class="sa-card p-4 mb-4">
    <h2 class="sa-page-title mb-4"><i class="bi bi-star-fill text-warning me-1"></i> {{ __('storeadmin.store.design') }}</h2>

    <form action="{{ storeadmin_url('store/design') }}" method="post" enctype="multipart/form-data" id="store-design-form">
        @csrf
        <div class="row g-4">
            {{-- صورة البانر / الشعار --}}
            <div class="col-12 col-lg-6">
                <label class="form-label">{{ __('storeadmin.store_logo') }} <span class="text-muted">({{ __('storeadmin.optional') }})</span></label>
                <p class="small text-muted mb-2">{{ __('storeadmin.store_logo_hint') }}</p>
                <div class="sa-logo-upload sa-design-upload position-relative" id="design-upload-zone" onclick="document.getElementById('design-banner-input').click()">
                    <input type="file" id="design-banner-input" name="banner_file" accept="image/*" class="d-none">
                    <i class="bi bi-cloud-arrow-up fs-1 text-secondary d-block mb-2"></i>
                    <p class="mb-1 small text-muted">{{ __('storeadmin.design.upload_drag') }}</p>
                    <p class="mb-0 small text-muted">{{ __('storeadmin.design.upload_browse') }}</p>
                </div>
                <input type="hidden" name="banner_image" id="design-banner-path" value="{{ old('banner_image', $store->settings['banner_image'] ?? '') }}">
            </div>

            {{-- لون المتجر --}}
            <div class="col-12 col-lg-6">
                <label class="form-label">{{ __('storeadmin.design.store_color') }} <span class="text-muted">({{ __('storeadmin.optional') }})</span></label>
                <p class="small text-muted mb-2">{{ __('storeadmin.design.store_color_hint') }}</p>
                <div class="sa-color-palette d-flex flex-wrap gap-2">
                    @php
                        $colors = ['#0d9488', '#15803d', '#b91c1c', '#ea580c', '#f59e0b', '#10b981', '#0ea5e9', '#ec4899'];
                        $current = old('primary_color', $store->settings['primary_color'] ?? '#1e3a5f');
                    @endphp
                    @foreach($colors as $hex)
                        <button type="button" class="sa-color-swatch {{ $hex === $current ? 'active' : '' }}" style="background-color: {{ $hex }};" data-color="{{ $hex }}" aria-label="Color {{ $hex }}" title="{{ $hex }}"></button>
                    @endforeach
                </div>
                <input type="hidden" name="primary_color" id="primary-color-input" value="{{ $current }}">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="bi bi-check2 me-1"></i>{{ __('storeadmin.save') }}</button>
        </div>
    </form>
</div>

{{-- قائمة المهام (خطوات الإعداد) --}}
<div class="sa-card p-4">
    <h3 class="h6 fw-bold text-secondary mb-3">{{ app()->getLocale() === 'ar' ? 'خطوات إعداد متجرك' : 'Store setup steps' }}</h3>
    <div class="sa-checklist list-group list-group-flush">
        <a href="{{ storeadmin_url('settings/identity') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 border-bottom">
            <span class="sa-checklist-icon text-success"><i class="bi bi-check-circle-fill"></i></span>
            <span class="flex-grow-1">{{ __('storeadmin.design.checklist.customer_service') }}</span>
            <span class="btn btn-sm btn-outline-primary rounded-pill">{{ __('storeadmin.design.action.customize') }}</span>
        </a>
        <a href="{{ storeadmin_url('store/domain') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 border-bottom">
            <span class="sa-checklist-icon text-muted"><i class="bi bi-link-45deg"></i></span>
            <span class="flex-grow-1">{{ __('storeadmin.design.checklist.domain') }}</span>
            <span class="btn btn-sm btn-outline-primary rounded-pill">{{ __('storeadmin.design.action.add') }}</span>
        </a>
        <a href="{{ storeadmin_url('products/create') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 border-bottom">
            <span class="sa-checklist-icon text-muted"><i class="bi bi-cart-plus"></i></span>
            <span class="flex-grow-1">{{ __('storeadmin.design.checklist.first_product') }}</span>
            <span class="btn btn-sm btn-outline-primary rounded-pill">{{ __('storeadmin.design.action.select') }}</span>
        </a>
        <a href="{{ storeadmin_url('shipping/settings') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 border-bottom">
            <span class="sa-checklist-icon text-muted"><i class="bi bi-truck"></i></span>
            <span class="flex-grow-1">{{ __('storeadmin.design.checklist.shipping_location') }}</span>
            <span class="btn btn-sm btn-outline-primary rounded-pill">{{ __('storeadmin.design.action.design') }}</span>
        </a>
        <a href="{{ storeadmin_url('store/design') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0">
            <span class="sa-checklist-icon text-muted"><i class="bi bi-brush"></i></span>
            <span class="flex-grow-1">{{ __('storeadmin.design.checklist.store_design') }}</span>
            <span class="btn btn-sm btn-outline-primary rounded-pill">{{ __('storeadmin.design.action.manage') }}</span>
        </a>
    </div>
</div>

@push('styles')
<style>
.sa-color-swatch { width: 40px; height: 40px; border-radius: 50%; border: 3px solid transparent; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; }
.sa-color-swatch:hover { transform: scale(1.1); box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
.sa-color-swatch.active { border-color: #1e3a5f; box-shadow: 0 0 0 2px #fff; }
.sa-design-upload { min-height: 180px; display: flex; flex-direction: column; align-items: center; justify-content: center; }
.sa-checklist-icon { font-size: 1.25rem; width: 1.5rem; text-align: center; }
</style>
@endpush
@push('scripts')
<script>
document.querySelectorAll('.sa-color-swatch').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.sa-color-swatch').forEach(function(b) { b.classList.remove('active'); });
        this.classList.add('active');
        document.getElementById('primary-color-input').value = this.getAttribute('data-color');
    });
});
document.getElementById('design-upload-zone').addEventListener('dragover', function(e) { e.preventDefault(); this.classList.add('border-primary'); });
document.getElementById('design-upload-zone').addEventListener('dragleave', function() { this.classList.remove('border-primary'); });
document.getElementById('design-upload-zone').addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('border-primary');
    var f = e.dataTransfer?.files?.[0];
    if (f && f.type.startsWith('image/')) {
        document.getElementById('design-banner-input').files = e.dataTransfer.files;
    }
});
document.getElementById('design-banner-input').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        var name = this.files[0].name;
        document.getElementById('design-banner-path').value = name;
    }
});
</script>
@endpush
@endsection
