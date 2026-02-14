@extends('layouts.storeadmin')
@section('title', __('storeadmin.products.preorder'))
@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-calendar-check"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.preorder') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'السماح بالطلب المسبق للمنتجات وتحديد تاريخ التوفر' : 'Allow pre-orders for products and set availability date' }}</p>
            </div>
        </div>
    </div>
    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-info-circle"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'الطلب المسبق' : 'Pre-order' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'عند تفعيل الطلب المسبق لمنتج، يمكن للعميل الطلب قبل توفر الكمية. حدد تاريخ التوفر المتوقع عند إنشاء أو تعديل المنتج.' : 'When pre-order is enabled for a product, customers can order before stock is available. Set expected availability date when creating or editing the product.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <p class="mb-0">{{ $isAr ? 'يمكنك تفعيل «السماح بالطلب المسبق» لكل منتج من صفحة تعديل المنتج. المنتجات التي تدعم الطلب المسبق تظهر للعميل مع توضيح تاريخ التوفر.' : 'You can enable "Allow backorder / pre-order" per product from the product edit page. Products that support pre-order are shown to customers with the availability date.' }}</p>
        </div>
    </div>
    <a href="{{ storeadmin_url('products') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-pencil-square me-2"></i>{{ $isAr ? 'إدارة المنتجات' : 'Manage products' }}</a>
</div>
@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
