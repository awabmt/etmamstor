@extends('layouts.storeadmin')
@section('title', __('storeadmin.products.export_templates'))
@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-file-earmark-text"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.export_templates') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'قوالب جاهزة لتصدير المنتجات (CSV/Excel) بالأعمدة المطلوبة' : 'Predefined templates for exporting products (CSV/Excel) with the columns you need' }}</p>
            </div>
        </div>
    </div>
    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-collection"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'القوالب' : 'Templates' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'احفظ إعدادات التصدير (الأعمدة المختارة) كقالب لاستخدامها لاحقاً عند تصدير المنتجات.' : 'Save export settings (selected columns) as a template to use when exporting products later.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            @if(empty($templates))
            <p class="text-muted mb-0">{{ $isAr ? 'لا توجد قوالب محفوظة. عند أول تصدير للمنتجات يمكنك اختيار الأعمدة وحفظها كقالب.' : 'No saved templates. On your first product export you can choose columns and save as a template.' }}</p>
            @else
            <ul class="list-group list-group-flush">
                @foreach($templates as $t)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ $t['name'] ?? 'Export' }}</span>
                    <span class="badge bg-primary rounded-pill">{{ count($t['columns'] ?? []) }} {{ $isAr ? 'أعمدة' : 'columns' }}</span>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <a href="{{ storeadmin_url('products/import-export') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-file-earmark-arrow-down me-2"></i>{{ $isAr ? 'الاستيراد والتصدير' : 'Import & Export' }}</a>
        <a href="{{ storeadmin_url('products') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ $isAr ? 'المنتجات' : 'Products' }}</a>
    </div>
</div>
@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
