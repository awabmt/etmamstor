@php $social = $launchData['social'] ?? $settings['social_links'] ?? []; @endphp
<form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}">
    @csrf
    <input type="hidden" name="step" value="trust">
    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اكسب ثقة زوارك' : 'Gain your visitors\' trust' }}</label>
    <p class="small text-muted">{{ app()->getLocale() === 'ar' ? 'عزز مصداقية متجرك عبر سياسة الاستبدال وحسابات التواصل.' : 'Enhance credibility with return policy and social links.' }}</p>
    <div class="mb-3">
        <label class="form-label small">{{ app()->getLocale() === 'ar' ? 'مدة الاستبدال أو الاسترجاع (أيام)' : 'Return/exchange period (days)' }}</label>
        <input type="number" name="return_days" class="form-control" min="0" max="365" value="{{ old('return_days', $launchData['return_days'] ?? $settings['return_policy_days'] ?? '') }}" placeholder="5">
    </div>
    <label class="form-label small">{{ app()->getLocale() === 'ar' ? 'حسابات التواصل الاجتماعي' : 'Social media' }}</label>
    <div class="mb-2">
        <input type="url" name="instagram" class="form-control mb-1" value="{{ old('instagram', $social['instagram'] ?? '') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'رابط انستجرام' : 'Instagram URL' }}">
        <input type="url" name="twitter" class="form-control mb-1" value="{{ old('twitter', $social['twitter'] ?? '') }}" placeholder="X (Twitter) URL">
        <input type="url" name="snapchat" class="form-control mb-1" value="{{ old('snapchat', $social['snapchat'] ?? '') }}" placeholder="Snapchat URL">
        <input type="url" name="tiktok" class="form-control mb-1" value="{{ old('tiktok', $social['tiktok'] ?? '') }}" placeholder="TikTok URL">
        <input type="url" name="youtube" class="form-control mb-1" value="{{ old('youtube', $social['youtube'] ?? '') }}" placeholder="YouTube URL">
        <input type="url" name="facebook" class="form-control mb-1" value="{{ old('facebook', $social['facebook'] ?? '') }}" placeholder="Facebook URL">
    </div>
    <button type="submit" class="btn btn-primary">{{ app()->getLocale() === 'ar' ? 'حفظ التغييرات' : 'Save changes' }}</button>
</form>
