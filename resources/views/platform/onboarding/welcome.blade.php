@extends('layouts.platform')

@section('title', __('Register'))

@section('content')
<div class="container py-5">
    <div class="onboarding-wrap">
        <h1 class="text-primary mb-3" style="font-size: 1.75rem;">
            {{ __('onboarding.welcome.title', ['name' => auth()->user()->name]) }}
        </h1>
        <p class="text-muted mb-2">{{ __('onboarding.welcome.message') }}</p>
        <p class="text-muted small mb-4">{{ __('onboarding.welcome.time') }}</p>
        <form method="post" action="{{ route('platform.onboarding.start') }}">
            @csrf
            <button type="submit" class="btn btn-accent onboarding-cta">{{ __('onboarding.welcome.cta') }}</button>
        </form>
    </div>
</div>
@endsection
