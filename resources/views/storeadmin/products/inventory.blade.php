@extends('layouts.storeadmin')

@section('title', __('storeadmin.products.inventory'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-boxes"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.inventory') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'إعدادات المخزون الافتراضية ومنتجات قاربت على النفاد' : 'Default inventory settings and low stock alerts' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('products/inventory') }}" method="post">
        @csrf
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-sliders"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'الإعدادات الافتراضية' : 'Default settings' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'تُطبّق على المنتجات الجديدة. يمكن تغييرها لكل منتج عند التحرير.' : 'Applied to new products. Can be overridden per product when editing.' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-600">{{ $isAr ? 'حد التنبيه (نفاد المخزون)' : 'Low stock threshold' }}</label>
                        <input type="number" name="low_stock_threshold" class="form-control" min="0" max="999" value="{{ old('low_stock_threshold', $inv['low_stock_threshold'] ?? 5) }}" placeholder="5">
                        <p class="form-text small text-muted mb-0">{{ $isAr ? 'تنبيه عندما الكمية أقل أو تساوي' : 'Alert when quantity is at or below' }}</p>
                        @error('low_stock_threshold')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-600 d-block">{{ $isAr ? 'تتبع الكمية' : 'Track quantity' }}</label>
                        <div class="form-check form-switch form-check-lg mt-2">
                            <input class="form-check-input" type="checkbox" name="track_quantity_default" value="1" id="track_quantity_default" {{ old('track_quantity_default', $inv['track_quantity_default'] ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-500" for="track_quantity_default">{{ $isAr ? 'تفعيل افتراضي' : 'On by default' }}</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-600 d-block">{{ $isAr ? 'الطلب المسبق' : 'Allow backorder' }}</label>
                        <div class="form-check form-switch form-check-lg mt-2">
                            <input class="form-check-input" type="checkbox" name="allow_backorder_default" value="1" id="allow_backorder_default" {{ old('allow_backorder_default', $inv['allow_backorder_default'] ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label fw-500" for="allow_backorder_default">{{ $isAr ? 'السماح افتراضياً' : 'Allow by default' }}</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-exclamation-triangle"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'منتجات قاربت على النفاد' : 'Low stock products' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'منتجات وصلت كميتها إلى حد التنبيه أو أقل' : 'Products at or below the low stock threshold' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                @if($lowStockProducts->isEmpty())
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-check-circle display-4 text-success d-block mb-2"></i>
                    <p class="mb-0">{{ $isAr ? 'لا توجد منتجات تحت حد التنبيه حالياً.' : 'No products below threshold at the moment.' }}</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>{{ $isAr ? 'المنتج' : 'Product' }}</th>
                                <th>{{ $isAr ? 'الكمية' : 'Quantity' }}</th>
                                <th>{{ $isAr ? 'حد التنبيه' : 'Threshold' }}</th>
                                <th width="100"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockProducts as $prod)
                            <tr>
                                <td class="fw-semibold">{{ $prod->name() }}</td>
                                <td><span class="badge bg-warning text-dark">{{ $prod->quantity }}</span></td>
                                <td>{{ $prod->low_stock_threshold ?? ($inv['low_stock_threshold'] ?? 5) }}</td>
                                <td><a href="{{ storeadmin_url('products/' . $prod->id . '/edit') }}" class="btn btn-sm btn-outline-primary">{{ $isAr ? 'تعديل' : 'Edit' }}</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($lowStockProducts->count() >= 20)
                <p class="small text-muted mb-0 mt-2">{{ $isAr ? 'عرض أول 20 منتجاً. راجع قائمة المنتجات لتصفية حسب المخزون.' : 'Showing first 20. Use products list to filter by stock.' }}</p>
                @endif
                @endif
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 flex-wrap">
            <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="bi bi-check2 me-2"></i>{{ __('storeadmin.save') }}</button>
            <a href="{{ storeadmin_url('products') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ $isAr ? 'العودة للمنتجات' : 'Back to products' }}</a>
        </div>
    </form>
</div>

@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
