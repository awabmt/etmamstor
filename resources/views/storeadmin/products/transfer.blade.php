@extends('layouts.storeadmin')
@section('title', __('storeadmin.products.transfer'))
@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-arrow-left-right"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.transfer') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'نقل الكميات بين الفروع أو المستودعات وتحديث المخزون' : 'Transfer stock between branches or warehouses and update inventory' }}</p>
            </div>
        </div>
    </div>
    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-truck"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'كيف يعمل نقل المخزون' : 'How stock transfer works' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'اختر الفرع المصدر والفرع المستهدف والمنتج والكمية. سيتم خصم الكمية من المصدر وإضافتها إلى المستهدف بعد التأكيد.' : 'Select source and destination branch, product and quantity. Quantity will be deducted from source and added to destination after confirmation.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <ol class="mb-0 ps-3">
                <li class="mb-2">{{ $isAr ? 'تأكد من إعداد الفروع والمستودعات من صفحة الفروع والمستودعات.' : 'Make sure branches and warehouses are set up from the Branches & Warehouses page.' }}</li>
                <li class="mb-2">{{ $isAr ? 'اختر طلب نقل جديد وحدد المصدر والوجهة والمنتجات.' : 'Create a new transfer order and select source, destination and products.' }}</li>
                <li>{{ $isAr ? 'بعد الموافقة، يتم تحديث المخزون تلقائياً.' : 'After approval, inventory is updated automatically.' }}</li>
            </ol>
        </div>
    </div>
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <a href="{{ storeadmin_url('products/branches') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-building me-2"></i>{{ $isAr ? 'الفروع والمستودعات' : 'Branches & Warehouses' }}</a>
        <a href="{{ storeadmin_url('products/inventory') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ $isAr ? 'إدارة المخزون' : 'Inventory' }}</a>
    </div>
</div>
@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
