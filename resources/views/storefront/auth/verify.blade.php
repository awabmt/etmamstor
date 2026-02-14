@extends('layouts.storefront')

@section('title', app()->getLocale() === 'ar' ? 'رمز التفعيل' : 'Verification code')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; $storeSlug = request()->route('store_slug'); @endphp
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-check text-primary" style="font-size: 2.5rem;"></i>
                        <h2 class="h5 mt-2">{{ $isAr ? 'أدخل رمز التفعيل' : 'Enter verification code' }}</h2>
                        <p class="text-muted small mb-0">{{ $isAr ? 'أدخل الرمز المرسل إلى جوالك (للتجربة: 1234)' : 'Enter the code sent to your phone (for testing: 1234)' }}</p>
                    </div>
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                    @endif
                    <form method="post" action="{{ route('storefront.path.login.verify.post', ['store_slug' => $storeSlug]) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="otp" class="form-label">{{ $isAr ? 'رمز التفعيل (4 أرقام)' : 'Verification code (4 digits)' }}</label>
                            <input type="text" class="form-control form-control-lg text-center @error('otp') is-invalid @enderror" id="otp" name="otp" value="{{ old('otp') }}" placeholder="1234" maxlength="4" pattern="[0-9]*" inputmode="numeric" required autofocus>
                            @error('otp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill">
                            <i class="bi bi-check2 me-2"></i>{{ $isAr ? 'تأكيد والدخول' : 'Verify and continue' }}
                        </button>
                    </form>
                    <p class="text-center mt-3 mb-0">
                        <a href="{{ route('storefront.path.login', ['store_slug' => $storeSlug]) }}" class="small text-muted">{{ $isAr ? 'تغيير رقم الجوال' : 'Change phone number' }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
