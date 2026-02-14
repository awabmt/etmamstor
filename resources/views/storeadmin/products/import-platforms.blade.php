@extends('layouts.storeadmin')
@section('title', __('storeadmin.products.import_platforms'))
@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-cloud-download"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.import_platforms') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'استيراد المنتجات من منصات أخرى إلى متجرك' : 'Import products from other platforms into your store' }}</p>
            </div>
        </div>
    </div>
    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-grid-3x3-gap"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'المنصات المدعومة' : 'Supported platforms' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'استيراد الكتالوج من متاجر سابقة أو من منصات مثل WooCommerce، Shopify، أو ملفات CSV جاهزة.' : 'Import your catalog from previous stores or from platforms like WooCommerce, Shopify, or ready-made CSV files.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <p class="mb-0">{{ $isAr ? 'سيتم إتاحة معالج الاستيراد من المنصات قريباً. حالياً يمكنك استخدام الاستيراد والتصدير لملفات CSV لاستيراد المنتجات.' : 'The platform import wizard will be available soon. You can use Import & Export for CSV files to import products in the meantime.' }}</p>
        </div>
    </div>
    <a href="{{ storeadmin_url('products/import-export') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-file-earmark-arrow-down me-2"></i>{{ $isAr ? 'الاستيراد والتصدير' : 'Import & Export' }}</a>
</div>
@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
