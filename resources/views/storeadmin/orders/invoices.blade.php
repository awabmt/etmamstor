@extends('layouts.storeadmin')

@section('title', __('storeadmin.orders.invoice_custom'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-orders-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-receipt"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.orders.invoice_custom') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'تخصيص شكل الفاتورة: الشعار، التذييل والحقول المعروضة' : 'Customize invoice appearance: logo, footer and visible fields' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('orders/invoices') }}" method="post">
        @csrf
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-image"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'مظهر الفاتورة' : 'Invoice appearance' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'رابط الشعار ونص التذييل يظهران في الفواتير المصدّرة.' : 'Logo URL and footer text appear on exported invoices.' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-600">{{ $isAr ? 'رابط شعار الفاتورة' : 'Invoice logo URL' }}</label>
                        <input type="url" name="logo_url" class="form-control" placeholder="https://..." value="{{ old('logo_url', $invoice['logo_url'] ?? '') }}" maxlength="500">
                        @error('logo_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-600">{{ $isAr ? 'نص التذييل' : 'Footer text' }}</label>
                        <textarea name="footer_text" class="form-control" rows="2" placeholder="{{ $isAr ? 'شكراً لتعاملكم معنا' : 'Thank you for your business' }}" maxlength="500">{{ old('footer_text', $invoice['footer_text'] ?? '') }}</textarea>
                        @error('footer_text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch form-check-lg">
                            <input class="form-check-input" type="checkbox" name="show_logo" value="1" id="show_logo" {{ old('show_logo', $invoice['show_logo'] ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-500" for="show_logo">{{ $isAr ? 'إظهار الشعار في الفاتورة' : 'Show logo on invoice' }}</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch form-check-lg">
                            <input class="form-check-input" type="checkbox" name="show_tax_id" value="1" id="show_tax_id" {{ old('show_tax_id', $invoice['show_tax_id'] ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-500" for="show_tax_id">{{ $isAr ? 'إظهار الرقم الضريبي إن وُجد' : 'Show tax ID if available' }}</label>
                        </div>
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
