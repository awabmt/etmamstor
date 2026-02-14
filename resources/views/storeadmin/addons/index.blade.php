@extends('layouts.storeadmin')

@section('title', __('addons.store_title'))

@section('content')
@php
    $isAr = app()->getLocale() === 'ar';
    $currency = $store->currency ?? 'SAR';
@endphp

{{-- Page header --}}
<div class="sa-addons-header mb-4">
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="sa-addons-header-icon">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('addons.store_title') }}</h1>
                <p class="sa-addons-subtitle text-muted mb-0">{{ __('addons.store_subtitle') }}</p>
            </div>
        </div>
        @if(count($active) > 0)
        <div class="sa-addons-badge-pill">
            <i class="bi bi-check2-circle me-1"></i>
            <span>{{ count($active) }} {{ $isAr ? 'مفعّل' : 'active' }}</span>
        </div>
        @endif
    </div>
</div>

{{-- Active add-ons strip --}}
@if(count($active) > 0)
<div class="sa-card sa-addons-active-strip mb-4">
    <div class="card-body py-3">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-stars text-primary"></i>
            <span class="fw-semibold text-body">{{ __('addons.my_addons') }}</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @foreach($addons as $slug => $config)
                @if(in_array($slug, $active, true))
                    @php $fromPlanThis = in_array($slug, $fromPlan ?? [], true); @endphp
                    <div class="sa-addon-pill {{ $fromPlanThis ? 'sa-addon-pill-plan' : 'sa-addon-pill-active' }}">
                        <i class="bi {{ $config['icon'] ?? 'bi-box' }} me-1"></i>
                        <span>{{ $isAr ? ($config['name_ar'] ?? $config['name_en']) : ($config['name_en'] ?? $config['name_ar']) }}</span>
                        @if(!$fromPlanThis)
                        <form action="{{ $sa('addons.deactivate') }}" method="post" class="d-inline ms-1" onsubmit="return confirm('{{ $isAr ? 'إلغاء تفعيل هذه الإضافة؟' : 'Deactivate this add-on?' }}');">
                            @csrf
                            <input type="hidden" name="slug" value="{{ $slug }}">
                            <button type="submit" class="sa-addon-pill-remove btn btn-link p-0" title="{{ __('addons.deactivate') }}"><i class="bi bi-x"></i></button>
                        </form>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Add-ons grid --}}
<div class="row g-4">
    @foreach($addons as $slug => $config)
        @php
            $isActive = in_array($slug, $active, true);
            $includedInPlan = in_array($slug, $fromPlan ?? [], true);
            $canDeactivate = $isActive && !$includedInPlan;
        @endphp
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="sa-addon-card sa-card h-100 {{ $isActive ? 'sa-addon-card-active' : '' }}">
                <div class="card-body d-flex flex-column p-4">
                    {{-- Icon + badge --}}
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="sa-addon-card-icon sa-addon-icon-{{ $slug }}">
                            <i class="bi {{ $config['icon'] ?? 'bi-box' }}"></i>
                        </div>
                        @if($includedInPlan)
                            <span class="badge sa-badge-plan"><i class="bi bi-gem me-1"></i>{{ __('addons.included_in_plan') }}</span>
                        @elseif($isActive)
                            <span class="badge sa-badge-active"><i class="bi bi-check-lg me-1"></i>{{ __('addons.active_badge') }}</span>
                        @else
                            <span class="badge sa-badge-available">{{ $config['price'] ?? 0 }} {{ $currency }}</span>
                        @endif
                    </div>
                    {{-- Title --}}
                    <h3 class="sa-addon-card-title mb-2">{{ $isAr ? ($config['name_ar'] ?? $config['name_en']) : ($config['name_en'] ?? $config['name_ar']) }}</h3>
                    {{-- Description --}}
                    <p class="sa-addon-card-desc text-secondary flex-grow-1 mb-4">
                        {{ $isAr ? ($config['description_ar'] ?? $config['description_en']) : ($config['description_en'] ?? $config['description_ar']) }}
                    </p>
                    {{-- Price + CTA --}}
                    <div class="d-flex align-items-center justify-content-between mt-auto pt-3 border-top border-light">
                        <div class="sa-addon-price">
                            <span class="sa-addon-price-value">{{ $config['price'] ?? 0 }}</span>
                            <span class="sa-addon-price-currency">{{ $currency }}</span>
                            <span class="sa-addon-price-interval text-muted">/ {{ $config['interval'] === 'monthly' ? __('addons.per_month') : ($config['interval'] ?? '') }}</span>
                        </div>
                        @if($canDeactivate)
                            <form action="{{ $sa('addons.deactivate') }}" method="post" class="d-inline" onsubmit="return confirm('{{ $isAr ? 'إلغاء تفعيل هذه الإضافة؟' : 'Deactivate this add-on?' }}');">
                                @csrf
                                <input type="hidden" name="slug" value="{{ $slug }}">
                                <button type="submit" class="btn btn-outline-secondary btn-sm rounded-pill px-3">{{ __('addons.deactivate') }}</button>
                            </form>
                        @elseif(!$isActive)
                            <form action="{{ $sa('addons.activate') }}" method="post" class="d-inline">
                                @csrf
                                <input type="hidden" name="slug" value="{{ $slug }}">
                                <button type="submit" class="btn btn-accent rounded-pill px-4">
                                    <i class="bi bi-plus-lg me-1"></i>{{ __('addons.activate') }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if(count($addons) === 0)
    <div class="sa-card text-center py-5 px-4">
        <div class="sa-addons-empty-icon mb-3">
            <i class="bi bi-box-seam"></i>
        </div>
        <h5 class="text-muted mb-2">{{ $isAr ? 'لا توجد إضافات متاحة' : 'No add-ons available' }}</h5>
        <p class="text-muted small mb-0">{{ $isAr ? 'سيتم إضافة إضافات جديدة قريباً.' : 'New add-ons will be added soon.' }}</p>
    </div>
@endif

@push('styles')
<style>
/* Add-ons page */
.sa-addons-header-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    background: linear-gradient(135deg, var(--sa-primary), #334155);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    flex-shrink: 0;
}
.sa-addons-subtitle { font-size: 0.95rem; max-width: 480px; }
.sa-addons-badge-pill {
    background: rgba(34, 197, 94, 0.12);
    color: #16a34a;
    padding: 0.5rem 1rem;
    border-radius: 999px;
    font-size: 0.875rem;
    font-weight: 600;
}
.sa-addons-active-strip .card-body { padding: 1rem 1.25rem; }
.sa-addon-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.4rem 0.85rem;
    border-radius: 999px;
    font-size: 0.8125rem;
    font-weight: 500;
}
.sa-addon-pill-active {
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
}
.sa-addon-pill-plan {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}
.sa-addon-pill-remove {
    color: #b91c1c !important;
    font-size: 1rem;
    line-height: 1;
    text-decoration: none;
    opacity: 0.8;
}
.sa-addon-pill-remove:hover { opacity: 1; color: #dc2626 !important; }

/* Add-on cards */
.sa-addon-card { transition: transform 0.2s ease, box-shadow 0.2s ease; border: 1px solid rgba(0,0,0,0.04); }
.sa-addon-card:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -8px rgba(0,0,0,0.12); }
.sa-addon-card-active { border-color: rgba(34, 197, 94, 0.3); background: linear-gradient(to bottom, rgba(240, 253, 244, 0.5), #fff); }
.sa-addon-card-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #fff;
    flex-shrink: 0;
}
.sa-addon-icon-warehouse { background: linear-gradient(135deg, #0ea5e9, #0284c7); }
.sa-addon-icon-orders_pro { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
.sa-addon-icon-products_pro { background: linear-gradient(135deg, #f59e0b, #d97706); }
.sa-addon-icon-payments_pro { background: linear-gradient(135deg, #10b981, #059669); }
.sa-addon-card-icon:not([class*="sa-addon-icon-"]) { background: linear-gradient(135deg, var(--sa-primary), #475569); }
.sa-addon-card-title { font-size: 1.125rem; font-weight: 700; color: var(--sa-primary); margin: 0; line-height: 1.35; }
.sa-addon-card-desc { font-size: 0.9rem; line-height: 1.5; margin: 0; }
.sa-addon-price { font-size: 0.95rem; }
.sa-addon-price-value { font-weight: 800; color: var(--sa-primary); font-size: 1.1rem; }
.sa-addon-price-currency { font-weight: 600; color: var(--sa-primary); margin-left: 2px; }
[dir="rtl"] .sa-addon-price-currency { margin-left: 0; margin-right: 2px; }
.sa-badge-plan { background: #dbeafe; color: #1d4ed8; font-weight: 600; font-size: 0.7rem; padding: 0.35rem 0.6rem; }
.sa-badge-active { background: #dcfce7; color: #166534; font-weight: 600; font-size: 0.7rem; padding: 0.35rem 0.6rem; }
.sa-badge-available { background: #f1f5f9; color: #475569; font-weight: 600; font-size: 0.75rem; padding: 0.4rem 0.65rem; }
.sa-addons-empty-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto;
    border-radius: 20px;
    background: #f1f5f9;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
}
</style>
@endpush
@endsection
