@extends('layouts.storefront')

@section('title', __('Cart') . ' - ' . ($store->name ?? ''))

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ storefront_url() }}">{{ __('Home') }}</a></li><li class="breadcrumb-item active">{{ __('Cart') }}</li></ol></nav>
    <h1 class="text-primary mb-4">{{ __('Cart') }}</h1>
    @if(!$cart || $cart->items->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-cart-x display-4 text-muted mb-3"></i>
                <h5 class="text-muted">{{ app()->getLocale() === 'ar' ? 'السلة فارغة' : 'Your cart is empty.' }}</h5>
                <p class="text-secondary mb-4">{{ app()->getLocale() === 'ar' ? 'أضف منتجات من المتجر لبدء الطلب.' : 'Add products from the store to start your order.' }}</p>
                <a href="{{ storefront_url('products') }}" class="btn btn-accent">{{ __('Continue Shopping') }}</a>
            </div>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('Products') }}</th><th>{{ __('Price') }}</th><th>{{ __('Quantity') }}</th><th>{{ __('Subtotal') }}</th><th></th></tr></thead>
                <tbody>
                    @foreach($cart->items as $item)
                    <tr>
                        <td>{{ $item->product->name() }} @if($item->productVariant)<small class="text-muted">({{ $item->productVariant->name }})</small>@endif</td>
                        <td>{{ number_format($item->price_snapshot, 2) }} {{ $store->currency }}</td>
                        <td>
                            <form action="{{ storefront_url('cart/update') }}" method="post" class="d-inline">@csrf<input type="hidden" name="product_id" value="{{ $item->product_id }}"><input type="hidden" name="variant_id" value="{{ $item->product_variant_id }}"><input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control form-control-sm d-inline-block" style="width:70px" onchange="this.form.submit()"></form>
                        </td>
                        <td>{{ number_format($item->quantity * $item->price_snapshot, 2) }} {{ $store->currency }}</td>
                        <td>
                            <form action="{{ storefront_url('cart/remove') }}" method="post" class="d-inline">@csrf<input type="hidden" name="product_id" value="{{ $item->product_id }}"><input type="hidden" name="variant_id" value="{{ $item->product_variant_id }}"><button type="submit" class="btn btn-sm btn-outline-danger">&times;</button></form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                <p class="fw-bold mb-0 fs-5">{{ __('Total') }}: <span class="text-primary">{{ number_format($cart->subtotal, 2) }} {{ $store->currency }}</span></p>
                <div>
                    <a href="{{ storefront_url('products') }}" class="btn btn-outline-primary me-2">{{ __('Continue Shopping') }}</a>
                    <a href="{{ storefront_url('checkout') }}" class="btn btn-accent">{{ __('Checkout') }}</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
