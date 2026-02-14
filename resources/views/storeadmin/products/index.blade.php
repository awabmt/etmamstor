@extends('layouts.storeadmin')

@section('title', __('Products'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="text-primary mb-0">{{ __('Products') }}</h1>
    <a href="{{ $sa('products.create') }}" class="btn btn-accent">{{ app()->getLocale() === 'ar' ? 'إضافة منتج' : 'Add product' }}</a>
</div>
<form action="{{ $sa('products.index') }}" method="get" class="row g-2 mb-4">
    <div class="col-md-4"><input type="text" name="q" class="form-control" placeholder="{{ __('Search') }}" value="{{ request('q') }}"></div>
    <div class="col-md-2"><button type="submit" class="btn btn-primary">{{ __('Search') }}</button></div>
</form>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>{{ app()->getLocale() === 'ar' ? 'صورة' : 'Image' }}</th><th>{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</th><th>SKU</th><th>{{ __('Price') }}</th><th>{{ __('Quantity') }}</th><th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th><th></th></tr></thead>
            <tbody>
                @forelse($products as $p)
                <tr>
                    <td>
                        @if($p->primaryImage())
                            <img src="{{ $p->primaryImage()->url }}" alt="" class="rounded" style="width:48px;height:48px;object-fit:cover">
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td>{{ $p->name() }}</td>
                    <td>{{ $p->sku }}</td>
                    <td>{{ number_format($p->price, 2) }}</td>
                    <td>{{ $p->quantity }}</td>
                    <td>@if($p->is_active)<span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</span>@else<span class="badge bg-secondary">{{ app()->getLocale() === 'ar' ? 'معطل' : 'Inactive' }}</span>@endif</td>
                    <td>
                        <a href="{{ $sa('products.edit', ['product' => $p]) }}" class="btn btn-sm btn-outline-primary me-1">{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</a>
                        <form action="{{ $sa('products.destroy', ['product' => $p]) }}" method="post" class="d-inline" onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'حذف؟' : 'Delete?' }}');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger">{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}</button></form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">{{ app()->getLocale() === 'ar' ? 'لا منتجات' : 'No products.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $products->withQueryString()->links() }}</div>
@endsection
