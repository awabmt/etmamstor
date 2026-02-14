@extends('layouts.platform')

@section('title', __('Register'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-body p-4 p-lg-5">
                    @php $returnUrl = $return_url ?? request()->get('return_url'); @endphp
                    <div class="d-flex mb-4 rounded-2 overflow-hidden" style="background: #f8f9fa;">
                        <a href="{{ route('platform.login') . ($returnUrl ? '?return_url=' . urlencode($returnUrl) : '') }}" class="flex-grow-1 text-center py-3 text-muted text-decoration-none">{{ __('auth.login.tab') }}</a>
                        <a href="{{ route('platform.register') . ($returnUrl ? '?return_url=' . urlencode($returnUrl) : '') }}" class="flex-grow-1 text-center py-3 fw-semibold text-white text-decoration-none bg-primary">{{ __('auth.register.tab') }}</a>
                    </div>
                    <h2 class="h4 text-primary mb-4">{{ __('auth.create_account') }}</h2>
                    <form method="POST" action="{{ route('platform.register.post') }}">
                        @csrf
                        @if(!empty($returnUrl))<input type="hidden" name="return_url" value="{{ $returnUrl }}">@endif
                        @if($planSlug ?? null)<input type="hidden" name="plan" value="{{ $planSlug }}">@endif
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ __('auth.register.full_name') }}</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="{{ __('auth.register.enter_name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('auth.register.email') }}</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="{{ __('auth.register.enter_email') }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">{{ __('auth.register.phone') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">+966</span>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="{{ __('auth.register.enter_phone') }}">
                            </div>
                            @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('auth.register.password') }}</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="{{ __('auth.register.enter_password') }}" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-2">{{ __('auth.register.submit') }}</button>
                    </form>
                    <p class="mt-4 mb-0 text-center text-muted small">
                        {{ __('auth.register.terms') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
