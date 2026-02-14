<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}">
    @csrf
    <input type="hidden" name="step" value="identity">
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم المتجر' : 'Store name' }} <span class="text-danger">*</span></label>
        <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'اختر اسما مميزا لعلامتك التجارية.' : 'Choose a distinctive name for your brand.' }}</p>
        <input type="text" name="name" class="form-control" value="{{ old('name', $store->name) }}" placeholder="{{ app()->getLocale() === 'ar' ? 'أضف اسم متجرك' : 'Add your store name' }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'وصف المتجر' : 'Store description' }} <span class="badge bg-secondary">{{ app()->getLocale() === 'ar' ? 'اختياري' : 'Optional' }}</span></label>
        <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'أضف وصفًا موجزا وجذابا يظهر لزوار متجرك.' : 'Add a short, attractive description for your store visitors.' }}</p>
        <textarea name="description" class="form-control" rows="3" maxlength="2000" placeholder="{{ app()->getLocale() === 'ar' ? 'اكتب وصف متجرك' : 'Write your store description' }}">{{ old('description', $store->settings['description'] ?? $launchData['description'] ?? '') }}</textarea>
        <small class="text-muted"><span id="desc-count">0</span>/2000</small>
    </div>
    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
</form>
<script>var t=document.getElementById('identity-desc');var c=document.getElementById('desc-count');if(t&&c)t.addEventListener('input',function(){c.textContent=this.value.length;});</script>
