@extends('layouts.platform')

@section('title', __('Payment'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="text-primary mb-4">{{ app()->getLocale() === 'ar' ? 'الدفع' : 'Payment' }}</h2>
                    <p class="mb-3"><strong>{{ $plan->name(app()->getLocale()) }}</strong> — {{ number_format($plan->price, 0) }} SAR / {{ $plan->billing_interval === 'yearly' ? __('per year') : __('per month') }}</p>
                    @php $returnUrl = request()->query('return_url') ?? session('onboarding.return_url'); @endphp
                    <form method="POST" action="{{ route('platform.onboarding.payment.process') }}">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                        @if($returnUrl)<input type="hidden" name="return_url" value="{{ e($returnUrl) }}">@endif
                        <div class="mb-3">
                            <label class="form-label">{{ app()->getLocale() === 'ar' ? 'طريقة الدفع (MVP تجريبي)' : 'Payment method (MVP stub)' }}</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="stub">{{ app()->getLocale() === 'ar' ? 'محاكاة الدفع' : 'Stub payment' }}</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">{{ app()->getLocale() === 'ar' ? 'متابعة لإنشاء المتجر' : 'Continue to create store' }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
