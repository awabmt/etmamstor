@extends('layouts.platform')

@section('title', __('Choose Plan'))

@section('content')
<div class="container py-5">
    <h1 class="text-center text-primary mb-4">{{ __('onboarding.plan.heading') }}</h1>
    @if($plans->isEmpty())
    <div class="alert alert-info text-center">
        <p class="mb-2">{{ app()->getLocale() === 'ar' ? 'لا توجد باقات متاحة حالياً. يرجى تشغيل: php artisan db:seed --class=PlansSeeder' : 'No plans available. Please run: php artisan db:seed --class=PlansSeeder' }}</p>
    </div>
    @else
    <div class="row g-4 justify-content-center">
        @foreach($plans as $p)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 pricing-card {{ $p->slug === 'pro' ? 'featured' : '' }} {{ $plan && $plan->id === $p->id ? 'border-primary' : '' }}">
                <div class="card-body d-flex flex-column p-4">
                    <h5 class="card-title text-primary">{{ $p->name(app()->getLocale()) }}</h5>
                    <div class="my-3">
                        <span class="display-5 fw-bold">{{ number_format($p->price, 0) }}</span>
                        <span class="text-muted"> SAR / {{ $p->billing_interval === 'yearly' ? __('per year') : __('per month') }}</span>
                    </div>
                    <ul class="list-unstyled flex-grow-1 mb-4 small">
                        <li class="mb-2">✓ {{ $p->getFeature('products') }} {{ __('Products') }}</li>
                        <li class="mb-2">✓ {{ $p->getFeature('staff') }} {{ __('Staff') }}</li>
                        <li class="mb-2">✓ {{ $p->getFeature('orders_per_month') }} {{ __('Orders') }}/{{ __('month') }}</li>
                        @if($p->getFeatureBool('coupons'))<li class="mb-2">✓ {{ __('Coupons') }}</li>@endif
                        <li class="mb-2">✓ {{ $p->getFeature('banners') }} {{ __('Banners') }}</li>
                        @if($p->getFeatureBool('custom_domain'))<li class="mb-2">✓ {{ __('Custom Domain') }}</li>@endif
                    </ul>
                    @php $returnUrl = request()->query('return_url') ?? session('onboarding.return_url'); @endphp
                    <a href="{{ route('platform.onboarding.payment', array_filter(['plan_id' => $p->id, 'return_url' => $returnUrl])) }}" class="btn {{ $p->slug === 'pro' ? 'btn-accent' : 'btn-outline-primary' }} w-100">{{ __('Choose Plan') }}</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
