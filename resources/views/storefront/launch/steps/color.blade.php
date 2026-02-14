@php
    $primary = old('primary_color', $settings['primary_color'] ?? $launchData['primary_color'] ?? '#1E3A5F');
    $presetColors = ['#1E3A5F', '#0d9488', '#b91c1c', '#ea580c', '#f97316', '#22c55e', '#0ea5e9', '#a855f7'];
@endphp
<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}">
    @csrf
    <input type="hidden" name="step" value="color">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'لون المتجر' : 'Store color' }} <span class="badge bg-secondary">{{ app()->getLocale() === 'ar' ? 'اختياري' : 'Optional' }}</span></label>
    <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'اختر اللون الرئيسي لواجهة متجرك.' : 'Choose the main color for your store interface.' }}</p>
    <div class="d-flex flex-wrap gap-2 mb-2">
        @foreach($presetColors as $c)
            <label class="launch-color-swatch rounded-circle border {{ $primary === $c ? 'border-3 border-primary' : '' }}" style="width:36px;height:36px;background:{{ $c }};cursor:pointer" data-color="{{ $c }}">
                <input type="radio" class="d-none" value="{{ $c }}" {{ $primary === $c ? 'checked' : '' }}>
            </label>
        @endforeach
    </div>
    <div class="input-group mb-3" style="max-width:180px">
        <input type="color" id="customColor" class="form-control form-control-color p-1" value="{{ $primary }}" title="{{ app()->getLocale() === 'ar' ? 'لون مخصص' : 'Custom color' }}">
        <input type="text" id="primaryColorHex" class="form-control" value="{{ $primary }}" placeholder="#1E3A5F" maxlength="20">
        <input type="hidden" name="primary_color" id="primaryColorSubmit" value="{{ $primary }}">
    </div>
    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
</form>
<script>
(function(){
    var colorInput = document.getElementById('customColor');
    var hexInput = document.getElementById('primaryColorHex');
    var submitInput = document.getElementById('primaryColorSubmit');
    function sync() {
        var v = hexInput && hexInput.value ? hexInput.value : (colorInput ? colorInput.value : '');
        if (submitInput) submitInput.value = v;
    }
    if (colorInput) colorInput.addEventListener('input', function(){ if (hexInput) hexInput.value = this.value; sync(); });
    if (hexInput) { hexInput.addEventListener('input', function(){ if (/^#[0-9A-Fa-f]{6}$/.test(this.value) && colorInput) colorInput.value = this.value; sync(); }); sync(); }
    document.querySelectorAll('.launch-color-swatch').forEach(function(el){
        el.addEventListener('click', function(){
            var v = this.getAttribute('data-color') || this.querySelector('input[type=radio]').value;
            if (hexInput) hexInput.value = v; if (colorInput) colorInput.value = v; if (submitInput) submitInput.value = v;
            document.querySelectorAll('.launch-color-swatch').forEach(function(s){ s.classList.remove('border-3','border-primary'); }); this.classList.add('border-3','border-primary');
        });
    });
})();
</script>
