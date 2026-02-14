@extends('layouts.storeadmin')

@section('title', __('storeadmin.products.categories_options'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-products-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-grid-3x3-gap"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.products.categories_options') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'التصنيفات والخيارات: تنظيم منتجاتك وتسهيل تصفح العملاء' : 'Categories & options: organize your products and make browsing easier for customers' }}</p>
            </div>
        </div>
    </div>

    <div class="sa-card sa-settings-card mb-4">
        <div class="sa-settings-card-header">
            <i class="bi bi-tags"></i>
            <div>
                <h2 class="sa-settings-card-title">{{ $isAr ? 'التصنيفات' : 'Categories' }}</h2>
                <p class="sa-settings-card-desc">{{ $isAr ? 'قائمة تصنيفات المتجر وعدد المنتجات في كل تصنيف. يمكنك ربط المنتجات بالتصنيفات عند إنشاء أو تعديل المنتج.' : 'Your store categories and product count per category. You can assign products to categories when creating or editing a product.' }}</p>
            </div>
        </div>
        <div class="sa-settings-card-body">
            @if($categories->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-folder2-open display-4 d-block mb-3"></i>
                <p class="mb-3">{{ $isAr ? 'لا توجد تصنيفات بعد. أضف تصنيفات عند إنشاء المنتجات أو من إعدادات المتجر.' : 'No categories yet. Add categories when creating products or from store settings.' }}</p>
                <a href="{{ storeadmin_url('products/create') }}" class="btn btn-primary rounded-pill"><i class="bi bi-plus-lg me-1"></i>{{ $isAr ? 'إضافة منتج' : 'Add product' }}</a>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>{{ $isAr ? 'التصنيف' : 'Category' }}</th>
                            <th>{{ $isAr ? 'عدد المنتجات' : 'Products' }}</th>
                            <th width="120"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $cat)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($cat->image)
                                        <img src="{{ asset('storage/' . $cat->image) }}" alt="" class="rounded" style="width:36px;height:36px;object-fit:cover">
                                    @else
                                        <span class="bg-light rounded d-flex align-items-center justify-content-center" style="width:36px;height:36px"><i class="bi bi-tag text-muted"></i></span>
                                    @endif
                                    <span class="fw-semibold">{{ $cat->name() }}</span>
                                </div>
                            </td>
                            <td><span class="badge bg-primary rounded-pill">{{ $cat->products_count }}</span></td>
                            <td>
                                <a href="{{ storeadmin_url('products?category=' . $cat->id) }}" class="btn btn-sm btn-outline-primary">{{ $isAr ? 'عرض المنتجات' : 'View products' }}</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    <div class="d-flex align-items-center gap-3 flex-wrap">
        <a href="{{ storeadmin_url('products/create') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-plus-lg me-2"></i>{{ $isAr ? 'إضافة منتج' : 'Add product' }}</a>
        <a href="{{ storeadmin_url('products') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ $isAr ? 'قائمة المنتجات' : 'Products list' }}</a>
    </div>
</div>

@push('styles') @include('storeadmin.products.partials.pro-page-styles') @endpush
@endsection
