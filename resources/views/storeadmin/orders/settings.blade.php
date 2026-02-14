@extends('layouts.storeadmin')

@section('title', __('storeadmin.orders.settings'))

@section('content')
@php
    $isAr = app()->getLocale() === 'ar';
    $o = $ordersSettings ?? [];
@endphp

<div class="sa-orders-settings">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap">
                <i class="bi bi-gear-wide-connected"></i>
            </div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.orders.settings') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'ترقيم الطلبات، الحالة الافتراضية، الإشعارات وخيارات إتمام الطلب' : 'Order numbering, default status, notifications and checkout options' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('orders/settings') }}" method="post" id="orders-settings-form">
        @csrf

        {{-- General: numbering & default status --}}
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-hash"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'عام' : 'General' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'بادئة رقم الطلب والحالة الافتراضية للطلبات الجديدة' : 'Order number prefix and default status for new orders' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-600">{{ $isAr ? 'بادئة رقم الطلب' : 'Order number prefix' }}</label>
                        <input type="text" name="order_number_prefix" class="form-control form-control-lg" placeholder="{{ $isAr ? 'مثال: ORD أو AW-' : 'e.g. ORD or AW-' }}" value="{{ old('order_number_prefix', $o['number_prefix'] ?? '') }}" maxlength="20">
                        <p class="form-text small text-muted mb-0 mt-1">{{ $isAr ? 'اتركه فارغاً لاستخدام الافتراضي (ORD-)' : 'Leave empty to use default (ORD-)' }}</p>
                        @error('order_number_prefix')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-600">{{ $isAr ? 'الحالة الافتراضية' : 'Default status' }}</label>
                        <select name="default_status" class="form-select form-select-lg">
                            @foreach(['pending' => $isAr ? 'قيد الانتظار' : 'Pending', 'confirmed' => $isAr ? 'مؤكد' : 'Confirmed', 'processing' => $isAr ? 'قيد المعالجة' : 'Processing', 'shipped' => $isAr ? 'تم الشحن' : 'Shipped', 'delivered' => $isAr ? 'تم التوصيل' : 'Delivered', 'cancelled' => $isAr ? 'ملغي' : 'Cancelled'] as $val => $label)
                                <option value="{{ $val }}" {{ old('default_status', $o['default_status'] ?? 'pending') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <p class="form-text small text-muted mb-0 mt-1">{{ $isAr ? 'تُطبّق على الطلبات الجديدة' : 'Applied to new orders' }}</p>
                        @error('default_status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Notifications --}}
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-bell"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'الإشعارات' : 'Notifications' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'إرسال بريد عند استلام طلب جديد' : 'Send email when a new order is received' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="form-check form-switch form-check-lg">
                    <input class="form-check-input" type="checkbox" name="send_email_on_new_order" value="1" id="send_email_on_new_order" {{ old('send_email_on_new_order', $o['send_email_on_new_order'] ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label fw-500" for="send_email_on_new_order">{{ $isAr ? 'إرسال بريد إلكتروني عند طلب جديد' : 'Send email when a new order is placed' }}</label>
                </div>
                @error('send_email_on_new_order')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Checkout options --}}
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-bag-check"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'خيارات إتمام الطلب' : 'Checkout options' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'إلزام رقم الجوال والشراء كزائر' : 'Require phone number and allow guest checkout' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="form-check form-switch form-check-lg">
                            <input class="form-check-input" type="checkbox" name="require_phone" value="1" id="require_phone" {{ old('require_phone', $o['require_phone'] ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-500" for="require_phone">{{ $isAr ? 'إلزام إدخال رقم الجوال عند الطلب' : 'Require phone number at checkout' }}</label>
                        </div>
                        @error('require_phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch form-check-lg">
                            <input class="form-check-input" type="checkbox" name="allow_guest_checkout" value="1" id="allow_guest_checkout" {{ old('allow_guest_checkout', $o['allow_guest_checkout'] ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-500" for="allow_guest_checkout">{{ $isAr ? 'السماح بالشراء دون تسجيل دخول (زائر)' : 'Allow checkout without account (guest)' }}</label>
                        </div>
                        @error('allow_guest_checkout')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Optional: order notes placeholder --}}
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-chat-left-text"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'ملاحظات الطلب' : 'Order notes' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'نص تلميحي لحقل ملاحظات العميل في صفحة الطلب' : 'Placeholder text for customer notes field at checkout' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <label class="form-label fw-600">{{ $isAr ? 'نص التلميح (اختياري)' : 'Placeholder text (optional)' }}</label>
                <input type="text" name="order_notes_placeholder" class="form-control" placeholder="{{ $isAr ? 'مثال: تعليمات التوصيل أو طلبات خاصة' : 'e.g. Delivery instructions or special requests' }}" value="{{ old('order_notes_placeholder', $o['notes_placeholder'] ?? '') }}" maxlength="200">
                @error('order_notes_placeholder')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 flex-wrap">
            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-4">
                <i class="bi bi-check2-circle me-2"></i>{{ __('storeadmin.save') }}
            </button>
            <a href="{{ storeadmin_url('orders') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ $isAr ? 'العودة للطلبات' : 'Back to orders' }}</a>
        </div>
    </form>
</div>

@push('styles')
<style>
.sa-orders-settings .sa-page-icon-wrap {
    width: 56px; height: 56px; border-radius: 14px;
    background: linear-gradient(135deg, rgba(30, 58, 95, 0.12), rgba(249, 115, 22, 0.08));
    color: var(--sa-primary);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 1.75rem; flex-shrink: 0;
}
.sa-settings-card { overflow: hidden; }
.sa-settings-card-header {
    display: flex; align-items: flex-start; gap: 1rem; padding: 1.25rem 1.5rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-bottom: 1px solid #e2e8f0;
}
.sa-settings-card-header > i {
    width: 44px; height: 44px; border-radius: 12px;
    background: #fff; color: var(--sa-primary);
    display: inline-flex; align-items: center; justify-content: center; font-size: 1.25rem;
    box-shadow: 0 2px 8px rgba(30, 58, 95, 0.08); flex-shrink: 0;
}
.sa-settings-card-title { font-size: 1.1rem; font-weight: 700; color: var(--sa-primary); margin: 0 0 0.25rem 0; }
.sa-settings-card-desc { font-size: 0.875rem; color: #64748b; margin: 0; }
.sa-settings-card-body { padding: 1.5rem; }
.sa-settings-card-body .form-control-lg, .sa-settings-card-body .form-select-lg { border-radius: 10px; border-color: #e2e8f0; }
.sa-settings-card-body .form-control:focus, .sa-settings-card-body .form-select:focus { border-color: var(--sa-primary); box-shadow: 0 0 0 3px rgba(30, 58, 95, 0.1); }
.form-check-lg .form-check-input { width: 2.75rem; height: 1.4rem; }
.form-check-lg .form-check-label { font-size: 1rem; }
</style>
@endpush
@endsection
