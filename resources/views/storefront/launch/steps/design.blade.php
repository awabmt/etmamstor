@php $layout = $launchData['homepage_layout'] ?? []; @endphp
<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}">
    @csrf
    <input type="hidden" name="step" value="design">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'تصميم المتجر' : 'Store design' }}</label>
    <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'اختر طريقة العرض وترتيب الصفحة الرئيسية.' : 'Choose display and homepage layout.' }}</p>
    <div class="mb-3">
        <label class="form-label small">{{ app()->getLocale() === 'ar' ? 'الثيم' : 'Theme' }}</label>
        <select name="theme" class="form-select">
            <option value="default" {{ ($launchData['theme'] ?? '') === 'default' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'الافتراضي' : 'Default' }}</option>
            <option value="simple" {{ ($launchData['theme'] ?? '') === 'simple' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'بسيطة' : 'Simple' }}</option>
        </select>
    </div>
    <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'ترتيب الصفحة الرئيسية: بانر، صور متحركة، مميزات المتجر.' : 'Homepage order: banner, carousel, store features.' }}</p>
    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
</form>
