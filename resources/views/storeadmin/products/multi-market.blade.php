@extends('layouts.storeadmin')
@section('title', __('storeadmin.products.multi_market'))
@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-shop-window"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.multi_market') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'بيع منتجاتك على منصات متعددة ومتاجر إلكترونية من مكان واحد' : 'Sell your products on multiple marketplaces and storefronts from one place' }}</p>
            </div>
        </div>
    </div>
    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-link-45deg"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'ربط القنوات' : 'Connect channels' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'ربط متجرك بمنصات مثل نمشي، جرير، أمازون، أو متاجر إضافية. مزامنة المخزون والأسعار والطلبات من لوحة واحدة.' : 'Connect your store to platforms like Namshi, Jarir, Amazon, or additional storefronts. Sync inventory, prices and orders from one dashboard.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <p class="text-muted mb-0">{{ $isAr ? 'سيتم تفعيل الربط مع المنصات من خلال الإضافات أو التكاملات قريباً. يمكنك إدارة منتجاتك من قائمة المنتجات حالياً.' : 'Channel connections will be available through add-ons or integrations soon. You can manage your products from the products list for now.' }}</p>
        </div>
    </div>
    <a href="{{ storeadmin_url('products') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-bag me-2"></i>{{ $isAr ? 'قائمة المنتجات' : 'Products list' }}</a>
</div>
@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
