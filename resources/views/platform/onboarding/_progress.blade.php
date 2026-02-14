@props(['currentStep', 'totalSteps', 'previousUrl'])

<div class="onboarding-progress">
    <div class="onboarding-progress-fill" style="width: {{ $totalSteps > 0 ? round(($currentStep / $totalSteps) * 100) : 0 }}%;"></div>
</div>
@if($previousUrl ?? null)
    <a href="{{ $previousUrl }}" class="onboarding-previous">
        <span aria-hidden="true">↑</span>
        {{ __('onboarding.previous') }}
    </a>
@endif
