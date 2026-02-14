@extends('layouts.storeadmin')
@section('title', __('storeadmin.products.retail'))
@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-shop"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.retail') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'ربط نقاط البيع والمتاجر الفعلية مع المخزون والمبيعات أونلاين' : 'Connect POS and physical stores with online inventory and sales' }}</p>
            </div>
        </div>
    </div>
    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-cash-register"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'متاجر التجزئة ونقاط البيع' : 'Retail stores & POS' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'مزامنة المخزون بين متجرك الإلكتروني ومتاجر التجزئة أو أجهزة نقاط البيع. مبيعات واحدة ومخزون محدث في كل القنوات.' : 'Sync inventory between your online store and retail locations or POS devices. One sales view and updated stock across all channels.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <p class="mb-0">{{ $isAr ? 'سيتم إتاحة ربط نقاط البيع ومتاجر التجزئة مع المخزون الموحد قريباً.' : 'POS and retail store integration with unified inventory will be available soon.' }}</p>
        </div>
    </div>
    <a href="{{ storeadmin_url('products') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-bag me-2"></i>{{ $isAr ? 'المنتجات' : 'Products' }}</a>
</div>
@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
