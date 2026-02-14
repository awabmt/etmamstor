@extends('layouts.storeadmin')

@section('title', __('storeadmin.orders.bulk_status'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-orders-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-pencil-square"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.orders.bulk_status') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'تحديث حالة عدة طلبات دفعة واحدة' : 'Update status of multiple orders at once' }}</p>
            </div>
        </div>
    </div>

    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-collection"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'كيف يعمل' : 'How it works' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'انتقل إلى قائمة الطلبات، حدد الطلبات المطلوبة من خلال مربعات الاختيار، ثم اختر الحالة الجديدة من قائمة «تحديث الحالة» واضغط تطبيق.' : 'Go to the orders list, select the orders you want using the checkboxes, then choose the new status from the "Update status" dropdown and click Apply.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <ol class="mb-0 ps-3">
                <li class="mb-2">{{ $isAr ? 'افتح قائمة الطلبات.' : 'Open the orders list.' }}</li>
                <li class="mb-2">{{ $isAr ? 'حدد الطلبات بتفعيل مربع الاختيار بجانب كل طلب، أو «تحديد الكل».' : 'Select orders by checking the box next to each order, or "Select all".' }}</li>
                <li class="mb-2">{{ $isAr ? 'اختر الحالة الجديدة من القائمة المنسدلة «تحديث الحالة».' : 'Choose the new status from the "Update status" dropdown.' }}</li>
                <li>{{ $isAr ? 'اضغط «تطبيق» لتحديث الحالة لجميع الطلبات المحددة.' : 'Click "Apply" to update the status for all selected orders.' }}</li>
            </ol>
        </div>
    </div>

    <a href="{{ storeadmin_url('orders') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-list-ul me-2"></i>{{ $isAr ? 'فتح قائمة الطلبات' : 'Open orders list' }}</a>
</div>

@push('styles') @include('storeadmin.orders.partials.pro-page-styles') @endpush
@endsection
