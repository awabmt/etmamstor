@extends('layouts.storeadmin')

@section('title', __('storeadmin.identity'))

@section('sa_help_progress')
@endsection

@section('content')
<div class="sa-welcome mb-4">
    <h1 class="sa-page-title">{{ __('storeadmin.summary') }}</h1>
    <p class="sa-page-subtitle mb-0">{{ __('storeadmin.continue_steps') }} 🚀</p>
</div>

@if(auth()->user() && !auth()->user()->email_verified_at)
<div class="sa-email-banner">
    <i class="bi bi-envelope-exclamation-fill icon"></i>
    <div class="flex-grow-1">
        <strong class="d-block mb-1">{{ __('storeadmin.confirm_email_title') }}</strong>
        <p class="mb-2 small text-muted">{{ __('storeadmin.confirm_email_msg') }}</p>
        <a href="#" class="btn btn-warning btn-sm rounded-pill px-3">{{ __('storeadmin.resend_email') }}</a>
    </div>
</div>
@endif

<div class="sa-identity-card">
    <h2 class="card-title mb-3"><i class="bi bi-star-fill text-warning me-1"></i> {{ __('storeadmin.identity') }}</h2>
    <form action="{{ storeadmin_url('settings/identity') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">{{ __('storeadmin.store_name') }}</label>
            <p class="small text-muted mb-1">{{ __('storeadmin.store_name_hint') }}</p>
            <input type="text" name="name" class="form-control" value="{{ old('name', $store->name) }}" placeholder="{{ __('storeadmin.store_name_placeholder') }}" required>
            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">{{ __('storeadmin.store_description') }} <span class="text-muted">({{ __('storeadmin.optional') }})</span></label>
            <p class="small text-muted mb-1">{{ __('storeadmin.store_description_hint') }}</p>
            <textarea name="description" class="form-control" rows="3" maxlength="200" placeholder="{{ __('storeadmin.store_description_placeholder') }}">{{ old('description', $store->settings['description'] ?? '') }}</textarea>
            <div class="small text-muted text-end"><span id="desc-count">0</span>/200</div>
            @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">{{ __('storeadmin.store_logo') }} <span class="text-muted">({{ __('storeadmin.optional') }})</span></label>
            <p class="small text-muted mb-1">{{ __('storeadmin.store_logo_hint') }}</p>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="sa-logo-upload" onclick="document.getElementById('logo-input').click()">
                        <i class="bi bi-cloud-arrow-up fs-2 text-secondary"></i>
                        <p class="mb-0 mt-2 small text-muted">{{ app()->getLocale() === 'ar' ? 'اسحب الصورة وأفلتها هنا أو تصفح من جهازك' : 'Drag image here or browse from your device' }}</p>
                        <input type="file" id="logo-input" name="logo_file" accept="image/*" class="d-none">
                    </div>
                    <input type="hidden" name="logo" id="logo-path" value="{{ old('logo', $store->settings['logo'] ?? '') }}">
                </div>
                <div class="col-md-6">
                    <div class="sa-preview-box">
                        <p class="mb-2">{{ __('storeadmin.identity_preview') }}</p>
                        <div class="d-flex align-items-center gap-2 p-2 bg-white rounded border">
                            <span class="placeholder-icon bg-light rounded p-2"><i class="bi bi-image"></i></span>
                            <span class="flex-grow-1 small text-muted">{{ app()->getLocale() === 'ar' ? 'شريط بحث وقائمة' : 'Search bar & menu' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary rounded-pill px-4">{{ __('storeadmin.save') }}</button>
    </form>
</div>

@push('scripts')
<script>
document.querySelector('textarea[name="description"]').addEventListener('input', function() {
    document.getElementById('desc-count').textContent = this.value.length;
});
document.querySelector('textarea[name="description"]').dispatchEvent(new Event('input'));
</script>
@endpush
@endsection
