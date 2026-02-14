@extends('layouts.storeadmin')

@section('title', app()->getLocale() === 'ar' ? 'إضافة منتج' : 'Add product')

@section('content')
<h1 class="text-primary mb-4">{{ app()->getLocale() === 'ar' ? 'إضافة منتج' : 'Add product' }}</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ $sa('products.store') }}" method="post" enctype="multipart/form-data" id="product-create-form">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم (عربي)' : 'Name (Arabic)' }}</label><input type="text" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror" value="{{ old('name_ar') }}" required>@error('name_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6 mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم (إنجليزي)' : 'Name (English)' }}</label><input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror" value="{{ old('name_en') }}" required>@error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Slug</label><input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug') }}" placeholder="auto">@error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6 mb-3"><label class="form-label">{{ __('Categories') }}</label><select name="category_id" class="form-select"><option value="">{{ app()->getLocale() === 'ar' ? '-- اختر --' : '-- Select --' }}</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name() }}</option>@endforeach</select></div>
            </div>

            {{-- صور المنتج (أكثر من صورة) --}}
            <div class="mb-4">
                <label class="form-label">{{ __('storeadmin.product_images') }}</label>
                <p class="small text-muted mb-2">{{ __('storeadmin.product_images_hint') }}</p>
                <div class="sa-product-images-zone border rounded p-3 bg-light" id="product-images-zone" onclick="document.getElementById('product-images-input').click()">
                    <i class="bi bi-images fs-2 text-secondary d-block mb-2"></i>
                    <span class="small text-muted">{{ __('storeadmin.product_images_drop') }}</span>
                    <input type="file" id="product-images-input" name="images[]" accept="image/*" multiple class="d-none">
                </div>
                @error('images')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                @error('images.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                <div class="row g-2 mt-2" id="product-images-preview"></div>
            </div>

            <div class="mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'الوصف (عربي)' : 'Description (Arabic)' }}</label><textarea name="description_ar" class="form-control" rows="2">{{ old('description_ar') }}</textarea></div>
            <div class="mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'الوصف (إنجليزي)' : 'Description (English)' }}</label><textarea name="description_en" class="form-control" rows="2">{{ old('description_en') }}</textarea></div>
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">SKU</label><input type="text" name="sku" class="form-control" value="{{ old('sku') }}"></div>
                <div class="col-md-4 mb-3"><label class="form-label">Barcode</label><input type="text" name="barcode" class="form-control" value="{{ old('barcode') }}"></div>
                <div class="col-md-4 mb-3"><label class="form-label">{{ __('Price') }}</label><input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', 0) }}" required>@error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">{{ __('Quantity') }}</label><input type="number" name="quantity" class="form-control" value="{{ old('quantity', 0) }}" required></div>
                <div class="col-md-4 mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'حد التنبيه' : 'Low stock threshold' }}</label><input type="number" name="low_stock_threshold" class="form-control" value="{{ old('low_stock_threshold') }}"></div>
                <div class="col-md-4 mb-3 d-flex align-items-end">
                    <div class="form-check"><input type="checkbox" name="track_quantity" value="1" class="form-check-input" id="track" {{ old('track_quantity', true) ? 'checked' : '' }}><label class="form-check-label" for="track">{{ app()->getLocale() === 'ar' ? 'تتبع الكمية' : 'Track quantity' }}</label></div>
                    <div class="form-check ms-3"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="active" {{ old('is_active', true) ? 'checked' : '' }}><label class="form-check-label" for="active">{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</label></div>
                </div>
            </div>
            <button type="submit" class="btn btn-accent">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
            <a href="{{ $sa('products.index') }}" class="btn btn-outline-secondary">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</a>
        </form>
    </div>
</div>

@push('styles')
<style>
.sa-product-images-zone { min-height: 120px; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: background .2s; }
.sa-product-images-zone:hover { background: #e9ecef !important; }
.sa-product-image-preview { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
.sa-product-image-wrap { position: relative; width: fit-content; }
.sa-product-image-remove { position: absolute; top: 4px; right: 4px; width: 24px; height: 24px; padding: 0; border-radius: 50%; font-size: 14px; line-height: 1; }
</style>
@endpush
@push('scripts')
<script>
(function() {
    var zone = document.getElementById('product-images-zone');
    var input = document.getElementById('product-images-input');
    var preview = document.getElementById('product-images-preview');
    var primaryLabel = '{{ __("storeadmin.product_image_primary") }}';

    zone.addEventListener('dragover', function(e) { e.preventDefault(); this.classList.add('border-primary'); });
    zone.addEventListener('dragleave', function() { this.classList.remove('border-primary'); });
    zone.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('border-primary');
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            input.dispatchEvent(new Event('change'));
        }
    });

    input.addEventListener('change', function() {
        preview.innerHTML = '';
        if (!this.files || !this.files.length) return;
        for (var i = 0; i < this.files.length; i++) {
            var f = this.files[i];
            if (!f.type.startsWith('image/')) continue;
            var div = document.createElement('div');
            div.className = 'col-auto';
            div.innerHTML = '<div class="sa-product-image-wrap">' +
                '<img class="sa-product-image-preview border" src="' + URL.createObjectURL(f) + '" alt="">' +
                '<button type="button" class="btn btn-danger btn-sm sa-product-image-remove" aria-label="Remove" data-idx="' + i + '"><i class="bi bi-x"></i></button>' +
                (i === 0 ? '<span class="badge bg-primary position-absolute bottom-0 start-0 m-1">' + primaryLabel + '</span>' : '') +
                '</div>';
            preview.appendChild(div);
        }
    });
})();
</script>
@endpush
@endsection
