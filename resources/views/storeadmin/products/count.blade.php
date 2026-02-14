@extends('layouts.storeadmin')
@section('title', __('storeadmin.products.count'))
@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-clipboard2-data"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.count') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'جرد المخزون الفعلي ومطابقته مع الأرقام المسجلة' : 'Count physical inventory and match it with recorded quantities' }}</p>
            </div>
        </div>
    </div>
    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-list-check"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'عملية الجرد' : 'Count process' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'إنشاء جردة جديدة، إدخال الكميات الفعلية لكل منتج، ثم الموافقة لتحديث الأرصدة في النظام.' : 'Create a new count, enter actual quantities per product, then approve to update balances in the system.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <p class="mb-0">{{ $isAr ? 'الجرد يساعد في اكتشاف الفروقات بين المخزون الفعلي والمخزون المسجل. يمكن تنفيذ الجرد لفرع أو مستودع محدد أو لجميع المنتجات.' : 'Counting helps identify discrepancies between physical and recorded stock. You can run a count for a specific branch/warehouse or all products.' }}</p>
        </div>
    </div>
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <a href="{{ storeadmin_url('products/inventory') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-boxes me-2"></i>{{ $isAr ? 'صفحة المخزون' : 'Inventory' }}</a>
        <a href="{{ storeadmin_url('products') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ $isAr ? 'المنتجات' : 'Products' }}</a>
    </div>
</div>
@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
