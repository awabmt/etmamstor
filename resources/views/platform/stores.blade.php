@extends('layouts.platform')

@section('title', __('My Stores'))

@section('content')
<div class="container py-5">
    <h1 class="text-primary mb-4">{{ app()->getLocale() === 'ar' ? 'متاجري' : 'My Stores' }}</h1>
    @if($memberships->isEmpty())
        <p class="text-muted">{{ app()->getLocale() === 'ar' ? 'لا توجد متاجر.' : 'No stores.' }}</p>
        <a href="{{ route('platform.onboarding.plan') }}" class="btn btn-accent">{{ __('Get Started') }}</a>
    @else
        <div class="row g-3">
            @foreach($memberships as $m)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $m->store->name }}</h5>
                        <p class="small text-muted">{{ store_url_use_path_mode() ? 's/'.$m->store->slug : $m->store->default_domain }}</p>
                        <a href="{{ store_storeadmin_url($m->store) }}" class="btn btn-sm btn-primary">{{ __('Dashboard') }}</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
