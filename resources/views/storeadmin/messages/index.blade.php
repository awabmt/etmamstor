@extends('layouts.storeadmin')

@section('title', __('storeadmin.messages'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-welcome mb-4">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <div class="sa-page-icon-wrap" style="width:56px;height:56px;border-radius:14px;background:var(--sa-accent,#f97316);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
            <i class="bi bi-chat-dots-fill"></i>
        </div>
        <div>
            <h1 class="sa-page-title mb-1">{{ __('storeadmin.messages') }}</h1>
            <p class="sa-page-subtitle mb-0">{{ $isAr ? 'محادثات العملاء والرسائل' : 'Customer conversations and messages' }}</p>
        </div>
    </div>
</div>

<div class="sa-card border-0 shadow-sm">
    <div class="card-body text-center py-5">
        <i class="bi bi-chat-left-text display-4 text-muted"></i>
        <p class="text-muted mt-3 mb-0">{{ $isAr ? 'لا توجد محادثات بعد. ستظهر هنا رسائل العملاء عند تفعيل قناة المحادثات.' : 'No conversations yet. Customer messages will appear here when chat is enabled.' }}</p>
        <a href="{{ $sa('dashboard') }}" class="btn btn-outline-primary mt-3 rounded-pill">{{ $isAr ? 'العودة للوحة التحكم' : 'Back to dashboard' }}</a>
    </div>
</div>
@endsection
