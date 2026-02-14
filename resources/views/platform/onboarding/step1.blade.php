@extends('layouts.platform')

@section('title', __('onboarding.step1.title'))

@section('content')
<div class="container py-5">
    <div class="onboarding-wrap">
        @include('platform.onboarding._progress', [
            'currentStep' => $currentStep,
            'totalSteps' => $totalSteps,
            'previousUrl' => route('platform.onboarding.welcome'),
        ])
        <h2 class="onboarding-question">{{ __('onboarding.step1.title') }}</h2>
        <p class="onboarding-subtitle">{{ __('onboarding.step1.subtitle') }}</p>
        <form method="post" action="{{ route('platform.onboarding.step1') }}">
            @csrf
            <label class="onboarding-option {{ $selected === 'yes' ? 'selected' : '' }}">
                <input type="radio" name="business_established" value="yes" {{ $selected === 'yes' ? 'checked' : '' }}>
                {{ __('onboarding.step1.option_established') }}
            </label>
            <label class="onboarding-option {{ $selected === 'no' ? 'selected' : '' }}">
                <input type="radio" name="business_established" value="no" {{ $selected === 'no' ? 'checked' : '' }}>
                {{ __('onboarding.step1.option_new') }}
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
