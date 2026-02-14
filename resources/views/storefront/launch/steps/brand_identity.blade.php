<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}">
    @csrf
    <input type="hidden" name="step" value="brand_identity">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'تميز بهويتك التجارية' : 'Commercial identity' }}</label>
    <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'امنح متجرك هوية قوية عبر الاسم والوصف والشعار.' : 'Give your store a strong identity with name, description, and logo.' }}</p>
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم المتجر' : 'Store name' }} <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $store->name) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'وصف المتجر (اختياري)' : 'Store description (optional)' }}</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $store->settings['description'] ?? '') }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'شعار المتجر' : 'Store logo' }}</label>
        <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'أفضل مقاس: 260×260 بكسل.' : 'Best size: 260×260 px.' }}</p>
        <input type="text" name="logo" class="form-control" value="{{ old('logo', $settings['logo'] ?? '') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'رابط الصورة أو ارفع من لوحة التحكم' : 'Image URL or upload from dashboard' }}">
    </div>
    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ التغييرات' : 'Save changes' }}</button>
</form>
