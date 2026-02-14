@extends('layouts.storeadmin')

@section('title', __('storeadmin.orders.reservations'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-orders-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-clock-history"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.orders.reservations') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'حجز الكمية في السلة لفترة محددة حتى يكمل العميل الطلب' : 'Reserve cart items for a set time until the customer completes checkout' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('orders/reservations') }}" method="post">
        @csrf
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-hourglass-split"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'مدة الحجز' : 'Reservation duration' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'عند إضافة منتج للسلة تُحجز الكمية لمدة محددة. بعد انتهاء المدة تُحرّر الكمية تلقائياً إن لم يُكمل الطلب.' : 'When a product is added to cart, quantity is reserved for the set duration. After expiry, stock is released if order is not completed.' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="form-check form-switch form-check-lg">
                            <input class="form-check-input" type="checkbox" name="enabled" value="1" id="res_enabled" {{ old('enabled', $reservations['enabled'] ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label fw-500" for="res_enabled">{{ $isAr ? 'تفعيل حجز الكمية عند الإضافة للسلة' : 'Enable stock reservation when added to cart' }}</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-600">{{ $isAr ? 'المدة (دقيقة)' : 'Duration (minutes)' }}</label>
                        <input type="number" name="minutes" class="form-control" min="5" max="1440" value="{{ old('minutes', $reservations['minutes'] ?? 30) }}" placeholder="30">
                        <p class="form-text small text-muted mb-0">{{ $isAr ? 'من 5 إلى 1440 (24 ساعة)' : 'Between 5 and 1440 (24 hours)' }}</p>
                        @error('minutes')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="bi bi-check2 me-2"></i>{{ __('storeadmin.save') }}</button>
            <a href="{{ storeadmin_url('orders') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ $isAr ? 'العودة للطلبات' : 'Back to orders' }}</a>
        </div>
    </form>
</div>

@push('styles') @include('storeadmin.orders.partials.pro-page-styles') @endpush
@endsection
