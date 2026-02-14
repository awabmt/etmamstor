@extends('layouts.storeadmin')

@section('title', (app()->getLocale() === 'ar' ? 'طلب' : 'Order') . ' #' . $order->number)

@section('content')
@php
    $isAr = app()->getLocale() === 'ar';
    $defaultStatusLabels = [
        'pending'     => ['ar' => 'قيد الانتظار', 'en' => 'Pending'],
        'confirmed'   => ['ar' => 'مؤكد', 'en' => 'Confirmed'],
        'processing'  => ['ar' => 'قيد التجهيز', 'en' => 'Processing'],
        'shipped'     => ['ar' => 'تم الشحن', 'en' => 'Shipped'],
        'delivered'   => ['ar' => 'تم التوصيل', 'en' => 'Delivered'],
        'cancelled'   => ['ar' => 'ملغي', 'en' => 'Cancelled'],
    ];
    $statusLabels = [];
    foreach ($customStatuses as $s) {
        $k = $s['key'] ?? '';
        $statusLabels[$k] = $isAr ? ($s['name_ar'] ?? $s['name_en'] ?? $k) : ($s['name_en'] ?? $s['name_ar'] ?? $k);
    }
    foreach ($defaultStatusLabels as $k => $l) {
        if (!isset($statusLabels[$k])) {
            $statusLabels[$k] = $isAr ? $l['ar'] : $l['en'];
        }
    }
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <h1 class="text-primary mb-0">{{ $isAr ? 'طلب' : 'Order' }} <span class="text-dark">#{{ $order->number }}</span></h1>
    <a href="{{ $sa('orders.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-right me-1"></i>{{ $isAr ? 'قائمة الطلبات' : 'Back to orders' }}</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light"><strong>{{ $isAr ? 'العميل' : 'Customer' }}</strong></div>
            <div class="card-body">
                <p class="mb-1">{{ $order->customer_name }}</p>
                <p class="mb-1"><a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a></p>
                <p class="mb-1">{{ $order->customer_phone }}</p>
                @if($order->shipping_address)
                    <p class="mb-0 text-muted small">{{ $order->shipping_address }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light"><strong>{{ $isAr ? 'الملخص' : 'Summary' }}</strong></div>
            <div class="card-body">
                <p class="mb-1">{{ $isAr ? 'الحالة' : 'Status' }}: <span class="badge bg-secondary">{{ $statusLabels[$order->status] ?? $order->status }}</span></p>
                <p class="mb-1">{{ __('Subtotal') }}: {{ number_format((float) $order->subtotal, 2) }} {{ $order->currency }}</p>
                <p class="mb-1">{{ __('Total') }}: <strong>{{ number_format((float) $order->total, 2) }} {{ $order->currency }}</strong></p>
                <p class="mb-0 text-muted small">{{ $isAr ? 'الدفع' : 'Payment' }}: {{ $order->payment_method ?? '-' }} ({{ $order->payment_status ?? 'pending' }})</p>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light d-flex align-items-center justify-content-between flex-wrap gap-2">
        <strong>{{ $isAr ? 'تحديث حالة الطلب — استكمال عملية الشراء' : 'Update order status — complete the purchase' }}</strong>
    </div>
    <div class="card-body">
        @if($isAr)
            <p class="text-muted small mb-3">غيّر الحالة حسب مرحلة الطلب: قيد الانتظار → مؤكد → قيد التجهيز → تم الشحن → تم التوصيل.</p>
        @else
            <p class="text-muted small mb-3">Change status as the order progresses: Pending → Confirmed → Processing → Shipped → Delivered.</p>
        @endif
        <form action="{{ $sa('orders.update-status', ['order' => $order->id]) }}" method="post" class="row g-2 align-items-end">
            @csrf
            <div class="col-auto">
                <label for="order-status" class="form-label mb-0">{{ $isAr ? 'الحالة' : 'Status' }}</label>
                <select name="status" id="order-status" class="form-select" style="min-width: 200px;">
                    @foreach($statusKeys as $key)
                        <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>
                            {{ $statusLabels[$key] ?? $key }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i>{{ $isAr ? 'حفظ واستكمال' : 'Save & complete' }}</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-light"><strong>{{ $isAr ? 'البنود' : 'Items' }}</strong></div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>{{ __('Products') }}</th><th>{{ __('Quantity') }}</th><th>{{ __('Price') }}</th><th>{{ __('Subtotal') }}</th></tr></thead>
            <tbody>
                @forelse($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }} @if(!empty($item->variant_name))<small class="text-muted">({{ $item->variant_name }})</small>@endif</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format((float) $item->unit_price, 2) }}</td>
                    <td>{{ number_format((float) $item->total, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-muted text-center py-4">{{ $isAr ? 'لا توجد بنود' : 'No items' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<a href="{{ $sa('orders.index') }}" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-right me-1"></i>{{ $isAr ? 'رجوع للقائمة' : 'Back to list' }}</a>
@endsection
