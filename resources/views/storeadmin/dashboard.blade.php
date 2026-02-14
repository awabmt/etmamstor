@extends('layouts.storeadmin')

@section('title', __('storeadmin.dashboard'))

@section('content')
{{-- Page header --}}
<div class="sa-dash-header">
    <div class="sa-dash-header-inner">
        <div>
            <h1 class="sa-dash-title">{{ __('storeadmin.summary') }}</h1>
            <p class="sa-dash-subtitle">{{ __('storeadmin.continue_steps') }}</p>
        </div>
        <div class="sa-dash-progress">
            <span class="sa-dash-progress-pill">1/7</span>
            <a href="#" class="btn btn-sm sa-dash-help"><i class="bi bi-question-circle"></i> {{ __('storeadmin.help') }}</a>
        </div>
    </div>
</div>

@if(auth()->user() && !auth()->user()->email_verified_at)
<div class="sa-dash-alert sa-dash-alert-warning">
    <i class="bi bi-envelope-exclamation-fill"></i>
    <div class="sa-dash-alert-body">
        <strong>{{ __('storeadmin.confirm_email_title') }}</strong>
        <p class="mb-0 small opacity-90">{{ __('storeadmin.confirm_email_msg') }}</p>
    </div>
    <a href="#" class="btn btn-sm btn-warning rounded-pill px-3">{{ __('storeadmin.resend_email') }}</a>
</div>
@endif

{{-- Quick stats --}}
<div class="sa-dash-stats row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a href="{{ $sa('orders.index') }}" class="sa-dash-stat sa-dash-stat-orders">
            <span class="sa-dash-stat-icon"><i class="bi bi-bag-check-fill"></i></span>
            <span class="sa-dash-stat-value">{{ $ordersCount }}</span>
            <span class="sa-dash-stat-label">{{ __('Orders') }}</span>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <div class="sa-dash-stat sa-dash-stat-month">
            <span class="sa-dash-stat-icon"><i class="bi bi-calendar3"></i></span>
            <span class="sa-dash-stat-value">{{ $ordersThisMonth }}</span>
            <span class="sa-dash-stat-label">{{ app()->getLocale() === 'ar' ? 'طلبات هذا الشهر' : 'Orders this month' }}</span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="sa-dash-stat sa-dash-stat-sales">
            <span class="sa-dash-stat-icon"><i class="bi bi-currency-dollar"></i></span>
            <span class="sa-dash-stat-value">{{ number_format($salesThisMonth, 0) }}</span>
            <span class="sa-dash-stat-label">{{ app()->getLocale() === 'ar' ? 'مبيعات الشهر' : 'Sales this month' }}</span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <a href="{{ $sa('products.index') }}" class="sa-dash-stat sa-dash-stat-products">
            <span class="sa-dash-stat-icon"><i class="bi bi-box-seam-fill"></i></span>
            <span class="sa-dash-stat-value">{{ $productsCount }}</span>
            <span class="sa-dash-stat-label">{{ __('Products') }}</span>
            @if($lowStockCount > 0)
            <span class="sa-dash-stat-badge">{{ $lowStockCount }} {{ app()->getLocale() === 'ar' ? 'منخفض' : 'low' }}</span>
            @endif
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Main: Recent orders --}}
    <div class="col-lg-8">
        <div class="sa-dash-card">
            <div class="sa-dash-card-header">
                <h2 class="sa-dash-card-title">{{ app()->getLocale() === 'ar' ? 'أحدث الطلبات' : 'Recent orders' }}</h2>
                <a href="{{ $sa('orders.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">{{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View all' }}</a>
            </div>
            <div class="sa-dash-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover sa-dash-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'العميل' : 'Customer' }}</th>
                                <th>{{ __('Total') }}</th>
                                <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $o)
                            <tr>
                                <td class="fw-600 text-primary">{{ $o->number }}</td>
                                <td>{{ $o->customer_name }}</td>
                                <td class="fw-600">{{ number_format($o->total, 2) }}</td>
                                <td><span class="sa-dash-badge sa-dash-badge-{{ $o->status === 'completed' ? 'success' : ($o->status === 'cancelled' ? 'danger' : 'secondary') }}">{{ $o->status }}</span></td>
                                <td><a href="{{ $sa('orders.show', ['order' => $o->id]) }}" class="btn btn-sm btn-light rounded-pill">{{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}</a></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox d-block fs-1 mb-2 opacity-50"></i>
                                    {{ app()->getLocale() === 'ar' ? 'لا طلبات بعد' : 'No orders yet.' }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Sidebar: Store identity + Quick actions --}}
    <div class="col-lg-4">
        <div class="sa-dash-card sa-dash-card-identity mb-4">
            <div class="sa-dash-card-header">
                <h2 class="sa-dash-card-title"><i class="bi bi-star-fill text-warning me-1"></i> {{ __('storeadmin.identity') }}</h2>
            </div>
            <div class="sa-dash-card-body">
                <form action="{{ storeadmin_url('settings/identity') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-600">{{ __('storeadmin.store_name') }}</label>
                        <input type="text" name="name" class="form-control form-control-sm" value="{{ old('name', $store->name ?? '') }}" placeholder="{{ __('storeadmin.store_name_placeholder') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-600">{{ __('storeadmin.store_description') }} <span class="text-muted">({{ __('storeadmin.optional') }})</span></label>
                        <textarea name="description" class="form-control form-control-sm" rows="2" maxlength="200">{{ old('description', $store->settings['description'] ?? '') }}</textarea>
                        <div class="small text-muted text-end"><span id="desc-count">0</span>/200</div>
                    </div>
                    <input type="hidden" name="logo" value="{{ $store->settings['logo'] ?? '' }}">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">{{ __('storeadmin.save') }}</button>
                        <a href="{{ $sa('settings.identity') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">{{ app()->getLocale() === 'ar' ? 'تعديل كامل' : 'Full edit' }}</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- شراء النطاق للمتجر --}}
        <div class="sa-dash-card mb-4 border-primary border-2">
            <div class="sa-dash-card-body d-flex align-items-center justify-content-between flex-wrap gap-3 p-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="sa-dash-stat-icon rounded-3 bg-primary bg-opacity-10 text-primary p-2"><i class="bi bi-globe fs-4"></i></span>
                    <div>
                        <h3 class="h6 mb-0">{{ app()->getLocale() === 'ar' ? 'شراء النطاق للمتجر' : 'Purchase domain for store' }}</h3>
                        <p class="small text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'تحقق من التوفر واشترِ دومين فعلي عبر Ertibat' : 'Check availability and buy a real domain via Ertibat' }}</p>
                    </div>
                </div>
                <a href="{{ $sa('store.domain') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-link-45deg me-1"></i>{{ app()->getLocale() === 'ar' ? 'اشتراك اسم نطاق' : 'Domain subscription' }}
                </a>
            </div>
        </div>

        {{-- Quick actions --}}
        <div class="sa-dash-quick">
            <h3 class="sa-dash-quick-title">{{ app()->getLocale() === 'ar' ? 'إجراءات سريعة' : 'Quick actions' }}</h3>
            <div class="sa-dash-quick-grid">
                <a href="{{ $sa('products.create') }}" class="sa-dash-quick-item">
                    <i class="bi bi-plus-lg"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'إضافة منتج' : 'Add product' }}</span>
                </a>
                <a href="{{ $sa('orders.index') }}" class="sa-dash-quick-item">
                    <i class="bi bi-bag-check"></i>
                    <span>{{ __('Orders') }}</span>
                </a>
                <a href="{{ $sa('store.domain') }}" class="sa-dash-quick-item">
                    <i class="bi bi-globe"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'شراء النطاق' : 'Purchase domain' }}</span>
                </a>
                <a href="{{ $sa('store.design') }}" class="sa-dash-quick-item">
                    <i class="bi bi-brush"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'تصميم المتجر' : 'Store design' }}</span>
                </a>
                <a href="{{ $sa('reports.index') }}" class="sa-dash-quick-item">
                    <i class="bi bi-bar-chart"></i>
                    <span>{{ __('storeadmin.reports') }}</span>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function(){
 var ta = document.querySelector('textarea[name="description"]');
 if (ta) {
   ta.addEventListener('input', function(){ var el = document.getElementById('desc-count'); if (el) el.textContent = this.value.length; });
   var ev = new Event('input'); ta.dispatchEvent(ev);
 }
})();
</script>
@endpush
@endsection
