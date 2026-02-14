@extends('layouts.platform')

@section('title', app()->getLocale() === 'ar' ? 'تم إنشاء المتجر' : 'Store created')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <div class="rounded-circle bg-accent bg-opacity-10 text-accent d-inline-flex align-items-center justify-content-center mb-4" style="width:80px;height:80px;font-size:2rem">✓</div>
                    <h2 class="text-primary mb-3">{{ app()->getLocale() === 'ar' ? 'تم إنشاء متجرك بنجاح' : 'Your store has been created' }}</h2>
                    <p class="text-muted mb-4">{{ $store->name }} — {{ store_url_use_path_mode() ? url('s/'.$store->slug) : $store->default_domain }}</p>
                    <a href="{{ store_storeadmin_url($store) }}" class="btn btn-primary me-2" target="_blank">{{ app()->getLocale() === 'ar' ? 'لوحة إدارة المتجر' : 'Store Admin' }}</a>
                    <a href="{{ store_storefront_url($store) }}" class="btn btn-outline-primary" target="_blank">{{ app()->getLocale() === 'ar' ? 'عرض المتجر' : 'View storefront' }}</a>
                    <hr class="my-4">
                    <a href="{{ route('platform.dashboard') }}" class="btn btn-accent">{{ __('Dashboard') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
