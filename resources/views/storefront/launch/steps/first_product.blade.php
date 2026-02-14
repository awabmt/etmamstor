<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="step" value="first_product">
    <p class="small text-muted mb-3">{{ app()->getLocale() === 'ar' ? 'أضف أول منتج لمعاينة ظهوره في المتجر.' : 'Add your first product to see it on the store.' }}</p>
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'صورة المنتج' : 'Product image' }}</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم المنتج' : 'Product name' }} <span class="text-danger">*</span></label>
        <input type="text" name="name_ar" class="form-control" value="{{ old('name_ar') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل اسم المنتج' : 'Enter product name' }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم المنتج (إنجليزي)' : 'Product name (English)' }}</label>
        <input type="text" name="name_en" class="form-control" value="{{ old('name_en') }}" placeholder="Product name">
    </div>
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'التصنيف' : 'Category' }}</label>
        <select name="category_id" class="form-select">
            <option value="">{{ app()->getLocale() === 'ar' ? '— بدون تصنيف —' : '— No category —' }}</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name_ar ?? $cat->name_en ?? $cat->id }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'السعر' : 'Price' }} <span class="text-danger">*</span></label>
        <input type="number" name="price" class="form-control" step="0.01" min="0" value="{{ old('price', '0') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الكمية' : 'Quantity' }}</label>
        <input type="number" name="quantity" class="form-control" min="0" value="{{ old('quantity', '0') }}">
    </div>
    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'إضافة المنتج' : 'Add product' }}</button>
</form>
@if(isset($productCount) && $productCount > 0)
    <p class="small text-success mt-2"><i class="bi bi-check-circle"></i> {{ app()->getLocale() === 'ar' ? 'تم إضافة منتج.' : 'Product added.' }}</p>
@endif
