@extends('layouts.storefront')

@section('title', app()->getLocale() === 'ar' ? 'إكمال البيانات' : 'Complete your profile')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-person-plus text-primary" style="font-size: 2.5rem;"></i>
                        <h2 class="h5 mt-2">{{ $isAr ? 'إنشاء حساب جديد' : 'Create your account' }}</h2>
                        <p class="text-muted small mb-0">{{ $isAr ? 'أدخل اسمك وإيميلك. لا حاجة لكلمة مرور — الدخول دائماً برقم الجوال ورمز التفعيل.' : 'Enter your name and email. No password needed — login with phone and OTP only.' }}</p>
                    </div>
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small">
                            @foreach($errors->all() as $e){{ $e }}@endforeach
                        </div>
                    @endif
                    <form method="post" action="{{ route('storefront.path.login.complete-profile.post', ['store_slug' => $storeSlug]) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ $isAr ? 'الاسم' : 'Name' }}</label>
                            <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ $isAr ? 'الإيميل' : 'Email' }}</label>
                            <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill">
                            <i class="bi bi-check2 me-2"></i>{{ $isAr ? 'إنشاء الحساب والدخول' : 'Create account and login' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
