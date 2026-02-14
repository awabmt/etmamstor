@extends('layouts.storefront')

@section('title', __('Checkout') . ' - ' . ($store->name ?? ''))

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ storefront_url() }}">{{ __('Home') }}</a></li><li class="breadcrumb-item"><a href="{{ storefront_url('cart') }}">{{ __('Cart') }}</a></li><li class="breadcrumb-item active">{{ __('Checkout') }}</li></ol></nav>
    <h1 class="text-primary mb-4">{{ __('Checkout') }}</h1>
    <div class="row">
        <div class="col-lg-8">
            <form action="{{ storefront_url('checkout') }}" method="post">
                @csrf
                <input type="hidden" name="payment_method" value="cod">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">{{ app()->getLocale() === 'ar' ? 'معلومات التوصيل' : 'Shipping details' }}</h5>
                        <div class="mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</label><input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name', auth()->user()?->name) }}" required>@error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'البريد' : 'Email' }}</label><input type="email" name="customer_email" class="form-control @error('customer_email') is-invalid @enderror" value="{{ old('customer_email', auth()->user()?->email) }}" required>@error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</label><input type="text" name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror" value="{{ old('customer_phone', auth()->user()?->phone) }}">@error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</label><textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror" rows="3" required>{{ old('shipping_address') }}</textarea>@error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>
                </div>
                <p class="text-muted small">{{ __('Cash on Delivery') }} (COD)</p>
                <button type="submit" class="btn btn-accent btn-lg w-100">{{ __('Place Order') }}</button>
            </form>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ __('Total') }}</h5>
                    <p class="fs-4 fw-bold text-primary">{{ number_format($cart->subtotal, 2) }} {{ $store->currency }}</p>
                    <ul class="list-unstyled small">
                        @foreach($cart->items as $item)<li>{{ $item->product->name() }} &times; {{ $item->quantity }}</li>@endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
