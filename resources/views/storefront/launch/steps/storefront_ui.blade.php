@php
    $primary = old('primary_color', $settings['primary_color'] ?? $launchData['primary_color'] ?? '#1E3A5F');
@endphp
<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="step" value="storefront_ui">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'واجهة المتجر' : 'Storefront' }}</label>
    <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'لون رئيسي وأيقونة تبويب المتصفح وخط.' : 'Primary color, favicon, and font.' }}</p>
    <div class="mb-3">
        <label class="form-label small">{{ app()->getLocale() === 'ar' ? 'أيقونة تبويب المتصفح' : 'Browser tab icon' }}</label>
        <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'أفضل مقاس: 32×32 بكسل.' : 'Best size: 32×32 px.' }}</p>
        <input type="file" name="favicon_file" class="form-control" accept=".png,.jpg,.jpeg,.webp">
    </div>
    <div class="mb-3">
        <label class="form-label small">{{ app()->getLocale() === 'ar' ? 'لون المتجر' : 'Store color' }}</label>
        <div class="d-flex gap-2 align-items-center">
            <input type="color" id="storefrontColorPicker" class="form-control form-control-color p-1" value="{{ $primary }}">
            <input type="hidden" name="primary_color" id="storefrontColorHex" value="{{ $primary }}">
            <input type="text" class="form-control" value="{{ $primary }}" style="max-width:100px" readonly>
        </div>
    </div>
    <script>document.getElementById('storefrontColorPicker')&&document.getElementById('storefrontColorHex')&&document.getElementById('storefrontColorPicker').addEventListener('input',function(){document.getElementById('storefrontColorHex').value=this.value;});</script>
    <div class="mb-3">
        <label class="form-label small">{{ app()->getLocale() === 'ar' ? 'خط المتجر' : 'Store font' }}</label>
        <select name="font" class="form-select">
            <option value="cairo" {{ ($launchData['font'] ?? 'cairo') === 'cairo' ? 'selected' : '' }}>Cairo</option>
            <option value="inter" {{ ($launchData['font'] ?? '') === 'inter' ? 'selected' : '' }}>Inter</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ التغييرات' : 'Save changes' }}</button>
</form>
