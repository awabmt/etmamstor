@extends('layouts.storeadmin')

@section('title', __('storeadmin.products.editor'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-pencil-square"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.editor') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'إعدادات محرر وصف المنتج والصور الافتراضية' : 'Default settings for product description editor and images' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('products/editor') }}" method="post">
        @csrf
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-card-text"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'وصف المنتج' : 'Product description' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'استخدام محرر نص غني (Rich Text) لوصف المنتج افتراضياً' : 'Use rich text editor for product description by default' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="form-check form-switch form-check-lg">
                    <input class="form-check-input" type="checkbox" name="rich_text_default" value="1" id="rich_text_default" {{ old('rich_text_default', $editor['rich_text_default'] ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label fw-500" for="rich_text_default">{{ $isAr ? 'تفعيل محرر النص الغني (تنسيق، روابط، قوائم)' : 'Enable rich text editor (formatting, links, lists)' }}</label>
                </div>
                @error('rich_text_default')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-image"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'الصور' : 'Images' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'الحد الأقصى لعرض الصور وجودة الضغط عند رفع صور المنتجات' : 'Max width and compression quality when uploading product images' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-600">{{ $isAr ? 'أقصى عرض للصورة (بكسل)' : 'Max image width (px)' }}</label>
                        <input type="number" name="image_max_width" class="form-control" min="400" max="2000" value="{{ old('image_max_width', $editor['image_max_width'] ?? 1200) }}" placeholder="1200">
                        <p class="form-text small text-muted mb-0">{{ $isAr ? 'من 400 إلى 2000' : 'Between 400 and 2000' }}</p>
                        @error('image_max_width')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-600">{{ $isAr ? 'جودة الضغط (%)' : 'Compression quality (%)' }}</label>
                        <input type="number" name="image_quality" class="form-control" min="50" max="100" value="{{ old('image_quality', $editor['image_quality'] ?? 85) }}" placeholder="85">
                        <p class="form-text small text-muted mb-0">{{ $isAr ? 'من 50 إلى 100' : 'Between 50 and 100' }}</p>
                        @error('image_quality')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 flex-wrap">
            <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="bi bi-check2 me-2"></i>{{ __('storeadmin.save') }}</button>
            <a href="{{ storeadmin_url('products') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ $isAr ? 'العودة للمنتجات' : 'Back to products' }}</a>
        </div>
    </form>
</div>

@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
