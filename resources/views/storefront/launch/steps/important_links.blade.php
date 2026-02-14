@php $links = $launchData['important_links'] ?? $settings['footer_links'] ?? []; @endphp
<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}">
    @csrf
    <input type="hidden" name="step" value="important_links">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'روابط مهمة' : 'Important links' }}</label>
    <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'أضف روابط تظهر في تذييل المتجر (سياسة الخصوصية، الشروط، إلخ).' : 'Add links for the store footer (privacy, terms, etc.).' }}</p>
    <div id="important-links-fields">
        @foreach(array_values($links) as $i => $link)
            <div class="row g-2 mb-2 link-row">
                <div class="col-5"><input type="text" name="links[{{ $i }}][title]" class="form-control form-control-sm" value="{{ $link['title'] ?? '' }}" placeholder="{{ app()->getLocale() === 'ar' ? 'النص' : 'Title' }}"></div>
                <div class="col-6"><input type="url" name="links[{{ $i }}][url]" class="form-control form-control-sm" value="{{ $link['url'] ?? '' }}" placeholder="URL"></div>
                <div class="col-1"><button type="button" class="btn btn-outline-danger btn-sm remove-link">&times;</button></div>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-outline-secondary btn-sm mb-2" id="add-important-link">+ {{ app()->getLocale() === 'ar' ? 'إضافة رابط' : 'Add link' }}</button>
    <div class="mt-2"><button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button></div>
</form>
<script>
(function(){
    var container = document.getElementById('important-links-fields');
    var addBtn = document.getElementById('add-important-link');
    if (!container || !addBtn) return;
    var index = container.querySelectorAll('.link-row').length;
    addBtn.addEventListener('click', function(){
        var row = document.createElement('div');
        row.className = 'row g-2 mb-2 link-row';
        row.innerHTML = '<div class="col-5"><input type="text" name="links['+index+'][title]" class="form-control form-control-sm" placeholder="{{ app()->getLocale() === "ar" ? "النص" : "Title" }}"></div><div class="col-6"><input type="url" name="links['+index+'][url]" class="form-control form-control-sm" placeholder="URL"></div><div class="col-1"><button type="button" class="btn btn-outline-danger btn-sm remove-link">&times;</button></div>';
        container.appendChild(row);
        index++;
        row.querySelector('.remove-link').addEventListener('click', function(){ row.remove(); });
    });
    container.querySelectorAll('.remove-link').forEach(function(btn){ btn.addEventListener('click', function(){ this.closest('.link-row').remove(); }); });
})();
</script>
