<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}">
    @csrf
    <input type="hidden" name="step" value="contact">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact us' }}</label>
    <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف والعنوان يظهران في تذييل المتجر.' : 'Phone and address appear in the store footer.' }}</p>
    <div class="mb-3">
        <label class="form-label small">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف' : 'Phone' }}</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $store->phone) }}" placeholder="+966...">
    </div>
    <div class="mb-3">
        <label class="form-label small">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</label>
        <textarea name="address" class="form-control" rows="2">{{ old('address', $store->address) }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
</form>
