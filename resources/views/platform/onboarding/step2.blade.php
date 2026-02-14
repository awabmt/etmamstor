@extends('layouts.platform')

@section('title', __('onboarding.step2.title'))

@section('content')
<div class="container py-5">
    <div class="onboarding-wrap">
        @include('platform.onboarding._progress', [
            'currentStep' => $currentStep,
            'totalSteps' => $totalSteps,
            'previousUrl' => route('platform.onboarding.step1'),
        ])
        <h2 class="onboarding-question">{{ __('onboarding.step2.title') }}</h2>
        <p class="onboarding-subtitle">{{ __('onboarding.step2.subtitle') }}</p>
        <form method="post" action="{{ route('platform.onboarding.step2') }}">
            @csrf
            <label class="onboarding-option {{ $selected === 'ready' ? 'selected' : '' }}">
                <input type="radio" name="products_type" value="ready" {{ $selected === 'ready' ? 'checked' : '' }}>
                {{ __('onboarding.step2.option_ready') }}
            </label>
            <label class="onboarding-option {{ $selected === 'dropshipping' ? 'selected' : '' }}">
                <input type="radio" name="products_type" value="dropshipping" {{ $selected === 'dropshipping' ? 'checked' : '' }}>
                {{ __('onboarding.step2.option_dropshipping') }}
            </label>
            <label class="onboarding-option {{ $selected === 'discover' ? 'selected' : '' }}">
                <input type="radio" name="products_type" value="discover" {{ $selected === 'discover' ? 'checked' : '' }}>
                {{ __('onboarding.step2.option_discover') }}
            </label>
            <label class="onboarding-option {{ $selected === 'print_on_demand' ? 'selected' : '' }}">
                <input type="radio" name="products_type" value="print_on_demand" {{ $selected === 'print_on_demand' ? 'checked' : '' }}>
                {{ __('onboarding.step2.option_print') }}
            </label>
            <button type="submit" class="btn btn-primary onboarding-cta">{{ __('onboarding.welcome.cta') }}</button>
        </form>
    </div>
</div>
@push('scripts')
<script>
document.querySelectorAll('.onboarding-option').forEach(function(el) {
    el.addEventListener('click', function() {
        document.querySelectorAll('.onboarding-option').forEach(function(o) { o.classList.remove('selected'); });
        this.classList.add('selected');
        this.querySelector('input').checked = true;
    });
});
</script>
@endpush
@endsection
