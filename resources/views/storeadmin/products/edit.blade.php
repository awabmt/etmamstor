@extends('layouts.storeadmin')

@section('title', app()->getLocale() === 'ar' ? 'تعديل منتج' : 'Edit product')

@section('content')
<h1 class="text-primary mb-4">{{ app()->getLocale() === 'ar' ? 'تعديل منتج' : 'Edit product' }}</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('storeadmin.products.update', $product) }}" method="post">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم (عربي)' : 'Name (Arabic)' }}</label><input type="text" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror" value="{{ old('name_ar', $product->name_ar) }}" required>@error('name_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6 mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم (إنجليزي)' : 'Name (English)' }}</label><input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror" value="{{ old('name_en', $product->name_en) }}" required>@error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Slug</label><input type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug) }}"></div>
                <div class="col-md-6 mb-3"><label class="form-label">{{ __('Categories') }}</label><select name="category_id" class="form-select"><option value="">{{ app()->getLocale() === 'ar' ? '-- اختر --' : '-- Select --' }}</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name() }}</option>@endforeach</select></div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">SKU</label><input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}"></div>
                <div class="col-md-4 mb-3"><label class="form-label">{{ __('Price') }}</label><input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price) }}" required></div>
                <div class="col-md-4 mb-3"><label class="form-label">{{ __('Quantity') }}</label><input type="number" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity) }}" required></div>
            </div>
            <div class="mb-3">
                <div class="form-check form-check-inline"><input type="checkbox" name="track_quantity" value="1" class="form-check-input" id="track" {{ old('track_quantity', $product->track_quantity) ? 'checked' : '' }}><label class="form-check-label" for="track">{{ app()->getLocale() === 'ar' ? 'تتبع الكمية' : 'Track quantity' }}</label></div>
                <div class="form-check form-check-inline"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="active" {{ old('is_active', $product->is_active) ? 'checked' : '' }}><label class="form-check-label" for="active">{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</label></div>
            </div>
            <button type="submit" class="btn btn-accent">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
            <a href="{{ $sa('products.index') }}" class="btn btn-outline-secondary">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</a>
        </form>
    </div>
</div>
@endsection
