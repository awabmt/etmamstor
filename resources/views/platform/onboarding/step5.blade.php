@extends('layouts.platform')

@section('title', __('onboarding.step5.title'))

@section('content')
<div class="container py-5">
    <div class="onboarding-wrap">
        @include('platform.onboarding._progress', [
            'currentStep' => $currentStep,
            'totalSteps' => $totalSteps,
            'previousUrl' => route('platform.onboarding.step4'),
        ])
        <h2 class="onboarding-question">{{ __('onboarding.step5.title') }}</h2>
        <p class="onboarding-subtitle">{{ __('onboarding.step5.subtitle') }}</p>
        <form method="post" action="{{ route('platform.onboarding.step5') }}" id="step5-form">
            @csrf
            <div class="d-flex flex-wrap gap-1 mb-3" style="gap: 0.5rem;">
                @foreach($businessActivityKeys as $key)
                    <label class="onboarding-tag {{ in_array($key, $selected) ? 'selected' : '' }}">
                        <input type="checkbox" name="business_activity[]" value="{{ $key }}" {{ in_array($key, $selected) ? 'checked' : '' }}>
                        {{ __('onboarding.business.' . $key) }}
                    </label>
                @endforeach
            </div>
            <button type="submit" class="btn btn-accent onboarding-cta">{{ __('onboarding.step5.cta') }}</button>
        </form>
    </div>
</div>
@push('scripts')
<script>
document.querySelectorAll('.onboarding-tag').forEach(function(el) {
    el.addEventListener('click', function(e) {
        if (e.target.tagName === 'INPUT') return;
        var cb = this.querySelector('input');
        cb.checked = !cb.checked;
        this.classList.toggle('selected', cb.checked);
    });
});
</script>
@endpush
@endsection
