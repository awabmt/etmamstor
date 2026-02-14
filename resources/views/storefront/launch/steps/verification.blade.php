<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}">
    @csrf
    <input type="hidden" name="step" value="verification">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'شهادة توثيق منصة الأعمال' : 'Business platform verification' }}</label>
    <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'أضف رقم التوثيق إن وجد (اختياري).' : 'Add verification number if applicable (optional).' }}</p>
    <div class="mb-3">
        <label class="form-label small">{{ app()->getLocale() === 'ar' ? 'رقم التوثيق' : 'Verification number' }}</label>
        <input type="text" name="verification_number" class="form-control" value="{{ old('verification_number', $launchData['verification_number'] ?? '') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل رقم التوثيق' : 'Enter verification number' }}">
    </div>
    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
</form>
