@extends('layouts.platform')

@section('title', __('onboarding.step3.title'))

@section('content')
<div class="container py-5">
    <div class="onboarding-wrap">
        @include('platform.onboarding._progress', [
            'currentStep' => $currentStep,
            'totalSteps' => $totalSteps,
            'previousUrl' => route('platform.onboarding.step2'),
        ])
        <h2 class="onboarding-question">{{ __('onboarding.step3.title') }}</h2>
        <p class="onboarding-subtitle">{{ __('onboarding.step3.subtitle') }}</p>
        <form method="post" action="{{ route('platform.onboarding.step3') }}">
            @csrf
            <label class="onboarding-option {{ $selected === 'individual' ? 'selected' : '' }}">
                <input type="radio" name="legal_entity" value="individual" {{ $selected === 'individual' ? 'checked' : '' }}>
                {{ __('onboarding.step3.individual') }}
            </label>
            <label class="onboarding-option {{ $selected === 'establishment' ? 'selected' : '' }}">
                <input type="radio" name="legal_entity" value="establishment" {{ $selected === 'establishment' ? 'checked' : '' }}>
                {{ __('onboarding.step3.establishment') }}
            </label>
            <label class="onboarding-option {{ $selected === 'company' ? 'selected' : '' }}">
                <input type="radio" name="legal_entity" value="company" {{ $selected === 'company' ? 'checked' : '' }}>
                {{ __('onboarding.step3.company') }}
            </label>
            <label class="onboarding-option {{ $selected === 'charity' ? 'selected' : '' }}">
                <input type="radio" name="legal_entity" value="charity" {{ $selected === 'charity' ? 'checked' : '' }}>
                {{ __('onboarding.step3.charity') }}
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
