<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}">
    @csrf
    <input type="hidden" name="step" value="customer_phone">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'رقم خدمة العملاء' : 'Customer service number' }}</label>
    <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'أضف الرقم الذي تود استخدامه لتلقي استفسارات عملائك.' : 'Add the number you want to use for customer inquiries.' }}</p>
    <div class="mb-3">
        <label class="form-label small">{{ app()->getLocale() === 'ar' ? 'رقم الجوال' : 'Mobile number' }}</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $store->phone) }}" placeholder="+966...">
    </div>
    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
</form>
<p class="small text-muted mt-2">{{ app()->getLocale() === 'ar' ? 'يظهر رقم خدمة العملاء في تذييل صفحة المتجر.' : 'Customer service number appears in the store footer.' }}</p>
