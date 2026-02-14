@extends('layouts.storeadmin')
@section('title', __('storeadmin.products.branches'))
@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-building"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.branches') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'إدارة الفروع والمستودعات والمخزون في كل موقع' : 'Manage branches, warehouses and stock at each location' }}</p>
            </div>
        </div>
    </div>
    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-geo-alt"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'الفروع والمستودعات' : 'Branches & Warehouses' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'أضف فروعاً أو مستودعات لكل موقع، ثم حدد كميات المنتجات في كل فرع. يمكن نقل المخزون بين الفروع من صفحة نقل المخزون.' : 'Add branches or warehouses for each location, then set product quantities per branch. Transfer stock between branches from the Transfer Inventory page.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <p class="mb-0">{{ $isAr ? 'سيتم تفعيل إدارة الفروع والمستودعات مع إضافة واجهة إنشاء وتعديل الفروع وتحديد المخزون لكل فرع قريباً.' : 'Branch and warehouse management with create/edit UI and per-branch stock will be available soon.' }}</p>
        </div>
    </div>
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <a href="{{ storeadmin_url('products/transfer') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-arrow-left-right me-2"></i>{{ $isAr ? 'نقل المخزون' : 'Transfer Inventory' }}</a>
        <a href="{{ storeadmin_url('products/inventory') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ $isAr ? 'المخزون' : 'Inventory' }}</a>
    </div>
</div>
@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
