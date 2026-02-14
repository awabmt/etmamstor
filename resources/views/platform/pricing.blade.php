@extends('layouts.platform')

@section('title', __('Pricing'))

@section('content')
<div class="container py-5">
    <h1 class="text-center text-primary mb-5">{{ __('Pricing') }}</h1>
    <div class="row g-4 justify-content-center">
        @foreach($plans as $plan)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 pricing-card {{ $plan->slug === 'pro' ? 'featured' : '' }}">
                <div class="card-body d-flex flex-column p-4">
                    <h5 class="card-title text-primary">{{ $plan->name(app()->getLocale()) }}</h5>
                    <div class="my-3">
                        <span class="display-5 fw-bold">{{ number_format($plan->price, 0) }}</span>
                        <span class="text-muted"> SAR / {{ $plan->billing_interval === 'yearly' ? __('per year') : __('per month') }}</span>
                    </div>
                    <ul class="list-unstyled flex-grow-1 mb-4">
                        <li class="mb-2">✓ {{ $plan->getFeature('products') }} {{ __('Products') }}</li>
                        <li class="mb-2">✓ {{ $plan->getFeature('staff') }} {{ __('Staff') }}</li>
                        <li class="mb-2">✓ {{ $plan->getFeature('orders_per_month') }} {{ __('Orders') }}/{{ app()->getLocale() === 'ar' ? 'شهر' : 'month' }}</li>
                        @if($plan->getFeatureBool('coupons'))<li class="mb-2">✓ {{ __('Coupons') }}</li>@endif
                        <li class="mb-2">✓ {{ $plan->getFeature('banners') }} {{ __('Banners') }}</li>
                        @if($plan->getFeatureBool('custom_domain'))<li class="mb-2">✓ {{ __('Custom Domain') }}</li>@endif
                    </ul>
                    <a href="{{ route('platform.register', ['plan' => $plan->slug]) }}" class="btn {{ $plan->slug === 'pro' ? 'btn-accent' : 'btn-outline-primary' }} w-100">{{ __('Choose Plan') }}</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
