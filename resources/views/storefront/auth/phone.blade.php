@extends('layouts.storefront')

@section('title', app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Login')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; $storeSlug = request()->route('store_slug'); @endphp
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-phone text-primary" style="font-size: 2.5rem;"></i>
                        <h2 class="h5 mt-2">{{ $isAr ? 'تسجيل الدخول برقم الجوال' : 'Login with phone number' }}</h2>
                        <p class="text-muted small mb-0">{{ $isAr ? 'سنرسل لك رمز تفعيل (OTP) على جوالك' : 'We will send you a verification code (OTP) to your phone' }}</p>
                    </div>
                    @if(session('success'))
                        <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                    @endif
                    <form method="post" action="{{ route('storefront.path.login.send-otp', ['store_slug' => $storeSlug]) }}">
                        @csrf
                        <input type="hidden" name="return_url" value="{{ $return_url ?? storefront_url() }}">
                        <div class="mb-3">
                            <label for="phone" class="form-label">{{ $isAr ? 'رقم الجوال' : 'Phone number' }}</label>
                            <input type="tel" class="form-control form-control-lg @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="{{ $isAr ? '05xxxxxxxx' : '05xxxxxxxx' }}" required autofocus>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill">
                            <i class="bi bi-send me-2"></i>{{ $isAr ? 'إرسال رمز التفعيل' : 'Send verification code' }}
                        </button>
                    </form>
                    <p class="text-center text-muted small mt-4 mb-0">{{ $isAr ? 'حالياً استخدم الرمز 1234 للتجربة حتى تفعيل خدمة الرسائل' : 'For now use code 1234 for testing until SMS is enabled' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
