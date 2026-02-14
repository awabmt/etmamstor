@extends('layouts.storeadmin')

@section('title', __('Coupons'))

@section('content')
<h1 class="text-primary mb-4">{{ __('Coupons') }}</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'إدارة الكوبونات والخصومات — قريباً.' : 'Manage coupons and discounts — coming soon.' }}</p>
    </div>
</div>
@endsection
