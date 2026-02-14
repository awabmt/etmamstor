@extends('layouts.storeadmin')
@section('title', __('storeadmin.products.import_export'))
@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-file-earmark-spreadsheet"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.import_export') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'استيراد وتصدير المنتجات عبر ملفات CSV أو Excel' : 'Import and export products via CSV or Excel files' }}</p>
            </div>
        </div>
    </div>
    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-download"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'تصدير المنتجات' : 'Export products' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'تحميل قائمة المنتجات الحالية بصيغة CSV لاستخدامها كنسخة احتياطية أو للتعديل وإعادة الاستيراد.' : 'Download your current product list as CSV for backup or to edit and re-import.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <p class="mb-2">{{ $isAr ? 'استخدم قوالب التصدير لاختيار الأعمدة المطلوبة ثم قم بالتصدير.' : 'Use export templates to choose the columns you need, then export.' }}</p>
            <a href="{{ storeadmin_url('products/export-templates') }}" class="btn btn-outline-primary btn-sm">{{ $isAr ? 'قوالب التصدير' : 'Export templates' }}</a>
        </div>
    </div>
    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-upload"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'استيراد المنتجات' : 'Import products' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'رفع ملف CSV أو Excel يحتوي على أعمدة مطابقة (اسم، سعر، كمية، تصنيف، إلخ) لإنشاء أو تحديث المنتجات.' : 'Upload a CSV or Excel file with matching columns (name, price, quantity, category, etc.) to create or update products.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            <p class="mb-0">{{ $isAr ? 'سيتم تفعيل معالج الاستيراد مع التحقق من البيانات ومعاينة النتائج قريباً. يمكنك إضافة المنتجات يدوياً من قائمة المنتجات حالياً.' : 'The import wizard with data validation and result preview will be available soon. You can add products manually from the products list for now.' }}</p>
        </div>
    </div>
    <a href="{{ storeadmin_url('products') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-bag me-2"></i>{{ $isAr ? 'قائمة المنتجات' : 'Products list' }}</a>
</div>
@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
