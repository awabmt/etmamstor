@extends('layouts.storeadmin')

@section('title', $title)

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-placeholder-page">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-{{ $pageIcon }}"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ $title }}</h1>
                <p class="sa-page-subtitle mb-0">
                    @if($hasAddon)
                        {{ $isAr ? 'الميزة مفعّلة. استخدم الأدوات أدناه أو انتظر التحديثات القادمة.' : 'Feature is active. Use the tools below or look for upcoming updates.' }}
                    @else
                        {{ $isAr ? 'ميزة احترافية — فعّلها من متجر الإضافات أو من خطتك.' : 'Professional feature — activate from the Add-ons store or your plan.' }}
                    @endif
                </p>
            </div>
        </div>
    </div>

    @if($addon && !$hasAddon)
    <div class="sa-card border-primary mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-accent mb-2">{{ $isAr ? 'إضافة مدفوعة' : 'Paid Add-on' }}</span>
                    <p class="mb-0 text-secondary">{{ $isAr ? ($addon['description_ar'] ?? $addon['description_en']) : ($addon['description_en'] ?? $addon['description_ar']) }}</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ $sa('addons.index') }}" class="btn btn-accent">{{ $isAr ? 'تفعيل من متجر الإضافات' : 'Activate from Add-ons' }}</a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-{{ $pageIcon }}"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'حول هذه الصفحة' : 'About this page' }}</h2>
                <p class="sa-settings-card-desc">
                    {{ $isAr ? 'هذه الصفحة جزء من لوحة تحكم المتجر. المحتوى الكامل والإعدادات ستُضاف مع التحديثات.' : 'This page is part of the store admin. Full content and settings will be added with updates.' }}
                </p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <ul class="list-unstyled mb-0">
                <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>{{ $isAr ? 'واجهة إدارة احترافية' : 'Professional management interface' }}</li>
                <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>{{ $isAr ? 'متوافق مع اشتراكك' : 'Works with your subscription' }}</li>
                <li class="mb-0"><i class="bi bi-check2 text-success me-2"></i>{{ $isAr ? 'دعم فني متواصل' : 'Ongoing technical support' }}</li>
            </ul>
            <div class="mt-4 d-flex flex-wrap gap-2">
                <a href="{{ $sa('addons.index') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-box-seam me-2"></i>{{ $isAr ? 'متجر الإضافات' : 'Add-ons Store' }}</a>
                <a href="{{ $sa('dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4"><i class="bi bi-house me-2"></i>{{ $isAr ? 'الرئيسية' : 'Dashboard' }}</a>
            </div>
        </div>
    </div>
</div>
@push('styles')
<style>.sa-placeholder-page .sa-page-icon-wrap { width: 56px; height: 56px; border-radius: 14px; background: var(--sa-accent, #f97316); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }</style>
@endpush
@endsection
