@extends('layouts.platform')

@section('title', __('Dashboard'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="container py-5">
    <h1 class="text-primary mb-4">{{ __('Dashboard') }}</h1>
    <p class="text-muted mb-4">{{ $isAr ? 'مرحباً، ' : 'Hello, ' }}{{ auth()->user()->name }}</p>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <h5 class="mb-3">{{ $isAr ? 'متاجري' : 'My Stores' }}</h5>
    @if($memberships->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <p class="text-muted">{{ $isAr ? 'لم تنشئ أي متجر بعد.' : "You haven't created any store yet." }}</p>
                <a href="{{ route('platform.onboarding.plan') }}" class="btn btn-accent">{{ __('Get Started') }}</a>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($memberships as $m)
            @php $store = $m->store; $isOwner = $m->role === 'owner'; @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title text-primary mb-0">{{ $store->name }}</h5>
                            @if($store->is_active)
                                <span class="badge bg-success">{{ $isAr ? 'نشط' : 'Active' }}</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ $isAr ? 'متوقف' : 'Paused' }}</span>
                            @endif
                        </div>
                        <p class="small text-muted mb-3">{{ store_url_use_path_mode() ? 's/'.$store->slug : $store->default_domain }}</p>
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <a href="{{ store_storeadmin_url($store) }}" class="btn btn-sm btn-outline-primary" target="_blank">{{ $isAr ? 'لوحة المتجر' : 'Store Admin' }}</a>
                            <a href="{{ store_storefront_url($store) }}" class="btn btn-sm btn-outline-secondary" target="_blank">{{ $isAr ? 'المتجر' : 'Storefront' }}</a>
                        </div>
                        @if($isOwner)
                            <div class="border-top pt-2 mt-2">
                                @if($store->is_active)
                                    <form action="{{ route('platform.stores.pause', $store) }}" method="post" class="d-inline" onsubmit="return confirm('{{ $isAr ? 'إيقاف المتجر؟ الزوار سيرون صفحة تحت الصيانة.' : 'Pause store? Visitors will see an under-maintenance page.' }}');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning">{{ $isAr ? 'إيقاف المتجر' : 'Pause store' }}</button>
                                    </form>
                                @else
                                    <form action="{{ route('platform.stores.unpause', $store) }}" method="post" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success me-1">{{ $isAr ? 'تفعيل المتجر' : 'Resume store' }}</button>
                                    </form>
                                    <form action="{{ route('platform.stores.delete', $store) }}" method="post" class="d-inline" onsubmit="return confirm('{{ $isAr ? 'حذف المتجر نهائياً؟ لا يمكن التراجع.' : 'Delete this store permanently? This cannot be undone.' }}');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">{{ $isAr ? 'حذف المتجر' : 'Delete store' }}</button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-3">
            <a href="{{ route('platform.onboarding.plan') }}" class="btn btn-accent">{{ $isAr ? 'إنشاء متجر جديد' : 'Create New Store' }}</a>
        </div>
    @endif
</div>
@endsection
