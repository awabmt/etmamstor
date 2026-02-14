@extends('layouts.platform')

@section('title', __('Login'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-body p-4 p-lg-5">
                    @php $returnUrl = $return_url ?? request()->get('return_url'); @endphp
                    <div class="d-flex mb-4 rounded-2 overflow-hidden" style="background: #f8f9fa;">
                        <a href="{{ route('platform.login') . ($returnUrl ? '?return_url=' . urlencode($returnUrl) : '') }}" class="flex-grow-1 text-center py-3 fw-semibold text-white text-decoration-none bg-primary">{{ __('auth.login.tab') }}</a>
                        <a href="{{ route('platform.register') . ($returnUrl ? '?return_url=' . urlencode($returnUrl) : '') }}" class="flex-grow-1 text-center py-3 text-muted text-decoration-none">{{ __('auth.register.tab') }}</a>
                    </div>
                    <h2 class="h4 text-primary mb-4">{{ __('auth.login.tab') }}</h2>
                    <form method="POST" action="{{ route('platform.login.post') }}">
                        @csrf
                        @if(!empty($returnUrl))<input type="hidden" name="return_url" value="{{ $returnUrl }}">@endif
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('auth.register.email') }}</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="{{ __('auth.register.enter_email') }}" required autofocus>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('auth.register.password') }}</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="{{ __('auth.register.enter_password') }}" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="remember" id="remember">
                            <label class="form-check-label" for="remember">{{ __('Remember me') }}</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-2">{{ __('Login') }}</button>
                    </form>
                    <p class="mt-4 text-center text-muted small">
                        {{ __('Don\'t have an account?') }}
                        <a href="{{ route('platform.register') . (!empty($returnUrl) ? '?return_url=' . urlencode($returnUrl) : '') }}">{{ __('Register') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
