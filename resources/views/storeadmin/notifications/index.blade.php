@extends('layouts.storeadmin')

@section('title', __('storeadmin.notifications'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-welcome mb-4">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <div class="sa-page-icon-wrap" style="width:56px;height:56px;border-radius:14px;background:var(--sa-accent,#f97316);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
            <i class="bi bi-bell-fill"></i>
        </div>
        <div>
            <h1 class="sa-page-title mb-1">{{ __('storeadmin.notifications') }}</h1>
            <p class="sa-page-subtitle mb-0">{{ $isAr ? 'آخر إشعارات المتجر والطلبات' : 'Latest store and order notifications' }}</p>
        </div>
    </div>
</div>

<div class="sa-card border-0 shadow-sm">
    <div class="list-group list-group-flush">
        @forelse($notifications as $n)
        <div class="list-group-item list-group-item-action {{ empty($n['read_at']) ? 'bg-light' : '' }}">
            <div class="d-flex w-100 justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <h6 class="mb-1">{{ $isAr ? ($n['title_ar'] ?? $n['title_en']) : ($n['title_en'] ?? $n['title_ar']) }}</h6>
                    <p class="mb-0 text-muted small">{{ $isAr ? ($n['body_ar'] ?? $n['body_en']) : ($n['body_en'] ?? $n['body_ar']) }}</p>
                </div>
                <small class="text-muted">{{ $n['created_at']->diffForHumans() }}</small>
            </div>
        </div>
        @empty
        <div class="list-group-item text-center py-5 text-muted">
            <i class="bi bi-bell display-4 d-block mb-2"></i>
            {{ $isAr ? 'لا توجد إشعارات' : 'No notifications yet' }}
        </div>
        @endforelse
    </div>
</div>
@endsection
