<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}">
    @csrf
    <input type="hidden" name="step" value="shipping">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'موقع استلام الشحنات' : 'Shipment pickup location' }}</label>
    <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'حدد عنوان استلام الشحنات لتفعيل التوصيل مع شركات الشحن.' : 'Specify pickup location to activate shipping with carriers.' }}</p>
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</label>
        <textarea name="address" class="form-control" rows="2" placeholder="{{ app()->getLocale() === 'ar' ? 'العنوان الكامل' : 'Full address' }}">{{ old('address', $store->address) }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
</form>
