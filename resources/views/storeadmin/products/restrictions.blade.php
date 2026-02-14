@extends('layouts.storeadmin')
@section('title', __('storeadmin.products.restrictions'))
@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-lock"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.restrictions') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'حد أدنى للطلب، قيود حسب المنطقة أو فئة العميل' : 'Minimum order, restrictions by region or customer group' }}</p>
            </div>
        </div>
    </div>
    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-sliders"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'أنواع القيود' : 'Types of restrictions' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'حد أدنى لكمية الطلب، بيع منتج معيّن لمناطق فقط، أو لعملاء معتمدين (B2B).' : 'Minimum order quantity, sell specific products to certain regions only, or to approved customers (B2B).' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <ul class="mb-0">
                <li class="mb-2">{{ $isAr ? 'الحد الأدنى للطلب: يمكن تعيينه لاحقاً لكل منتج أو للطلب كاملاً.' : 'Minimum order: can be set per product or for the whole order later.' }}</li>
                <li class="mb-2">{{ $isAr ? 'القيود الجغرافية: إظهار أو منع منتجات حسب منطقة الشحن.' : 'Geographic restrictions: show or block products by shipping region.' }}</li>
                <li>{{ $isAr ? 'منتجات B2B: تقييد عرض منتجات على فئات عملاء معينة.' : 'B2B products: restrict product visibility to certain customer groups.' }}</li>
            </ul>
        </div>
    </div>
    <a href="{{ storeadmin_url('products') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-bag me-2"></i>{{ $isAr ? 'المنتجات' : 'Products' }}</a>
</div>
@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
