@extends('layouts.storeadmin')

@section('title', __('storeadmin.products.settings'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-gear-wide-connected"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.settings') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'إعدادات عامة لعرض المنتجات والأسعار في المتجر' : 'General settings for how products and prices are displayed in your store' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('products/settings') }}" method="post">
        @csrf
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-currency-dollar"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'عرض الأسعار' : 'Price display' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'عدد الخانات العشرية والعملة تُؤخذ من إعدادات المتجر' : 'Decimal places; currency is taken from store settings' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-600">{{ $isAr ? 'الخانات العشرية' : 'Decimal places' }}</label>
                        <select name="decimal_places" class="form-select">
                            @foreach([0 => '0', 1 => '1', 2 => '2', 3 => '3', 4 => '4'] as $v => $l)
                                <option value="{{ $v }}" {{ old('decimal_places', $p['decimal_places'] ?? 2) == $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                        @error('decimal_places')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-upc-scan"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'حقول المنتج' : 'Product fields' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'إظهار أو إخفاء رمز المنتج والباركود في صفحات المنتجات' : 'Show or hide SKU and barcode on product pages' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="form-check form-switch form-check-lg mb-3">
                    <input class="form-check-input" type="checkbox" name="show_sku" value="1" id="show_sku" {{ old('show_sku', $p['show_sku'] ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label fw-500" for="show_sku">{{ $isAr ? 'إظهار رمز المنتج (SKU)' : 'Show product SKU' }}</label>
                </div>
                <div class="form-check form-switch form-check-lg">
                    <input class="form-check-input" type="checkbox" name="show_barcode" value="1" id="show_barcode" {{ old('show_barcode', $p['show_barcode'] ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label fw-500" for="show_barcode">{{ $isAr ? 'إظهار الباركود' : 'Show barcode' }}</label>
                </div>
                @error('show_sku')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                @error('show_barcode')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-list-ul"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'القوائم' : 'Listing' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'عدد المنتجات في كل صفحة في لوحة التحكم وقائمة المنتجات' : 'Number of products per page in admin and storefront listing' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="col-md-6">
                    <label class="form-label fw-600">{{ $isAr ? 'منتجات في الصفحة' : 'Products per page' }}</label>
                    <select name="products_per_page" class="form-select">
                        @foreach([12 => '12', 24 => '24', 36 => '36', 48 => '48'] as $v => $l)
                            <option value="{{ $v }}" {{ old('products_per_page', $p['products_per_page'] ?? 24) == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                    @error('products_per_page')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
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
