@extends('layouts.storefront')

@section('title', __('Categories') . ' - ' . ($store->name ?? ''))

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ storefront_url() }}">{{ __('Home') }}</a></li><li class="breadcrumb-item active">{{ __('Categories') }}</li></ol></nav>
    <h1 class="text-primary mb-4">{{ __('Categories') }}</h1>
    <p class="text-secondary mb-4">{{ app()->getLocale() === 'ar' ? 'اختر التصنيف الذي تبحث عنه لاستعراض المنتجات.' : 'Choose a category to browse products.' }}</p>
    <div class="row g-4">
        @forelse($categories as $cat)
        <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ storefront_url('products?category=' . $cat->id) }}" class="card border-0 shadow-sm text-decoration-none text-dark h-100 cat-card">
                <div class="card-body text-center d-flex flex-column justify-content-center py-5">
                    @if($cat->image)<img src="{{ asset('storage/' . $cat->image) }}" alt="{{ $cat->name() }}" class="rounded mb-2 mx-auto" style="width:64px;height:64px;object-fit:cover">@else<i class="bi bi-folder2 fs-1 text-primary mb-2"></i>@endif
                    <span class="fw-semibold">{{ $cat->name() }}</span>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">{{ app()->getLocale() === 'ar' ? 'لا تصنيفات حالياً.' : 'No categories yet.' }}</div>
        @endforelse
    </div>
</div>
@endsection
@push('styles')
<style>.cat-card { transition: transform 0.2s, box-shadow 0.2s; } .cat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(30,58,95,0.12) !important; }</style>
@endpush
