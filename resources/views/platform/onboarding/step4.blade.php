@extends('layouts.platform')

@section('title', __('onboarding.step4.title'))

@section('content')
<div class="container py-5">
    <div class="onboarding-wrap">
        @include('platform.onboarding._progress', [
            'currentStep' => $currentStep,
            'totalSteps' => $totalSteps,
            'previousUrl' => route('platform.onboarding.step3'),
        ])
        <div class="onboarding-info-banner">
            <span class="icon">ℹ</span>
            <span>{{ __('onboarding.step4.info') }}</span>
        </div>
        <h2 class="onboarding-question">{{ __('onboarding.step4.title') }}</h2>
        <p class="onboarding-subtitle">{{ __('onboarding.step4.subtitle') }}</p>
        <form method="post" action="{{ route('platform.onboarding.step4') }}">
            @csrf
            <label class="onboarding-option {{ $selected === 'SA' ? 'selected' : '' }}">
                <input type="radio" name="registration_country" value="SA" {{ $selected === 'SA' ? 'checked' : '' }}>
                {{ __('onboarding.step4.sa') }}
            </label>
            <label class="onboarding-option {{ $selected === 'AE' ? 'selected' : '' }}">
                <input type="radio" name="registration_country" value="AE" {{ $selected === 'AE' ? 'checked' : '' }}>
                {{ __('onboarding.step4.ae') }}
            </label>
            <label class="onboarding-option {{ $selected === 'other' ? 'selected' : '' }}">
                <input type="radio" name="registration_country" value="other" {{ $selected === 'other' ? 'checked' : '' }}>
                {{ __('onboarding.step4.other') }}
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
