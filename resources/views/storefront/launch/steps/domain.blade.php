@php
    $ar = app()->getLocale() === 'ar';
    $customDomain = $launchData['custom_domain'] ?? null;
@endphp

{{-- رابط المتجر على المنصة (/s/slug) --}}
<div class="mb-4">
    <label class="form-label">{{ $ar ? 'رابط المتجر على المنصة' : 'Store link on platform' }}</label>
    <p class="small text-muted">{{ $ar ? 'هذا الرابط يستخدمه العملاء لزيارة متجرك عبر المنصة.' : 'This is the link customers use to visit your store on the platform.' }}</p>
    <form method="post" action="{{ route('storefront.path.launch.save', ['store_slug' => $store->slug]) }}" class="d-flex flex-wrap gap-2 align-items-end">
        @csrf
        <input type="hidden" name="step" value="domain">
        <input type="hidden" name="custom_domain" value="{{ $customDomain }}">
        <input type="hidden" name="domain_id" value="{{ $launchData['ertibat_domain_id'] ?? '' }}">
        <div class="input-group" style="max-width: 280px;">
            <span class="input-group-text text-muted small">{{ parse_url(config('app.url'), PHP_URL_HOST) ?: request()->getHost() }}/s/</span>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $store->slug) }}" placeholder="brand-name" pattern="[a-z0-9\-]+" maxlength="100">
        </div>
        <button type="submit" class="btn btn-outline-primary">{{ $ar ? 'حفظ الرابط' : 'Save link' }}</button>
    </form>
</div>

<hr class="my-4">

{{-- دومين فعلي عبر Ertibat --}}
<h6 class="mb-3">{{ $ar ? 'دومين فعلي (اشتراك من Ertibat)' : 'Real domain (Ertibat)' }}</h6>

@if(!($ertibatConfigured ?? false))
    <div class="alert alert-warning small">
        {{ $ar ? 'ربط منصة Ertibat غير مفعّل. أضف ERTIBAT_API_KEY في ملف .env لتفعيل التحقق وشراء الدومينات.' : 'Ertibat integration is not configured. Add ERTIBAT_API_KEY in .env to enable domain check and purchase.' }}
    </div>
@else
    {{-- التحقق من التوفر --}}
    <div class="mb-3">
        <label class="form-label small">{{ $ar ? 'تحقق من توفر دومين' : 'Check domain availability' }}</label>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <input type="text" id="domain-name" class="form-control" style="width: 140px;" placeholder="mystore" pattern="[a-z0-9\-]+" maxlength="63">
            <select id="domain-tld" class="form-select" style="width: 90px;">
                <option value=".sa">.sa</option>
                <option value=".com">.com</option>
                <option value=".com.sa">.com.sa</option>
                <option value=".net.sa">.net.sa</option>
                <option value=".org.sa">.org.sa</option>
            </select>
            <button type="button" id="btn-check-domain" class="btn btn-primary">{{ $ar ? 'تحقق' : 'Check' }}</button>
        </div>
        <div id="domain-check-result" class="mt-2 small" style="display: none;"></div>
    </div>

    {{-- شراء الدومين (يظهر بعد التحقق إذا كان متاحاً) --}}
    <div id="domain-purchase-section" class="border rounded-3 p-3 bg-light mb-3" style="display: none;">
        <h6 class="mb-2">{{ $ar ? 'إتمام شراء الدومين' : 'Complete domain purchase' }}</h6>
        <p class="small text-muted mb-3" id="purchase-domain-label"></p>
        <form id="form-create-domain" method="post" action="{{ route('storefront.path.launch.domain.create', ['store_slug' => $store->slug]) }}">
            @csrf
            <input type="hidden" name="domain_name" id="input-domain-name">
            <input type="hidden" name="tld" id="input-tld">
            <input type="hidden" name="years" value="1">
            <div class="row g-2 mb-2">
                <div class="col-12"><label class="form-label small mb-0">{{ $ar ? 'الاسم الكامل' : 'Full name' }} *</label><input type="text" name="registrant_name" class="form-control form-control-sm" required value="{{ auth()->user()?->name }}"></div>
                <div class="col-md-6"><label class="form-label small mb-0">{{ $ar ? 'البريد' : 'Email' }} *</label><input type="email" name="registrant_email" class="form-control form-control-sm" required value="{{ auth()->user()?->email }}"></div>
                <div class="col-md-6"><label class="form-label small mb-0">{{ $ar ? 'الجوال' : 'Mobile' }} *</label><input type="text" name="registrant_phone" class="form-control form-control-sm" required placeholder="+9665xxxxxxxx أو 05xxxxxxxx" value="{{ $store->phone }}"></div>
                <div class="col-12"><label class="form-label small mb-0">{{ $ar ? 'الشارع' : 'Street' }} *</label><input type="text" name="registrant_street" class="form-control form-control-sm" required></div>
                <div class="col-6"><label class="form-label small mb-0">{{ $ar ? 'المدينة' : 'City' }} *</label><input type="text" name="registrant_city" class="form-control form-control-sm" required></div>
                <div class="col-3"><label class="form-label small mb-0">{{ $ar ? 'الرمز البريدي' : 'Postal code' }} *</label><input type="text" name="registrant_postal_code" class="form-control form-control-sm" required></div>
                <div class="col-3"><label class="form-label small mb-0">{{ $ar ? 'الدولة' : 'Country' }} *</label><input type="text" name="registrant_country" class="form-control form-control-sm" value="SA" maxlength="2" required placeholder="SA"></div>
            </div>
            <button type="submit" class="btn btn-success btn-sm">{{ $ar ? 'شراء الدومين' : 'Purchase domain' }}</button>
        </form>
    </div>

    {{-- قائمة دومينات المتجر --}}
    @if(($storeDomains ?? collect())->isNotEmpty())
        <div class="mt-3">
            <label class="form-label small">{{ $ar ? 'دومينات هذا المتجر' : 'Domains for this store' }}</label>
            <ul class="list-group list-group-flush small">
                @foreach($storeDomains as $d)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <span><strong>{{ $d->domain }}</strong> <span class="badge bg-{{ $d->status === 'active' ? 'success' : ($d->status === 'pending_verification' ? 'warning' : 'secondary') }}">{{ $d->status }}</span></span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <script>
    (function(){
        var btn = document.getElementById('btn-check-domain');
        var nameInput = document.getElementById('domain-name');
        var tldSelect = document.getElementById('domain-tld');
        var resultEl = document.getElementById('domain-check-result');
        var purchaseSection = document.getElementById('domain-purchase-section');
        var purchaseLabel = document.getElementById('purchase-domain-label');
        var formCreate = document.getElementById('form-create-domain');
        var inputDomainName = document.getElementById('input-domain-name');
        var inputTld = document.getElementById('input-tld');
        var checkUrl = '{{ route("storefront.path.launch.domain.check", ["store_slug" => $store->slug]) }}';
        var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var ar = {{ $ar ? 'true' : 'false' }};

        function showResult(html, isOk) {
            resultEl.style.display = 'block';
            resultEl.innerHTML = html;
            resultEl.className = 'mt-2 small ' + (isOk ? 'text-success' : 'text-danger');
        }

        if (btn) {
            btn.addEventListener('click', function(){
                var name = (nameInput && nameInput.value) ? nameInput.value.trim().toLowerCase().replace(/[^a-z0-9\-]/g, '') : '';
                var tld = tldSelect ? tldSelect.value : '.sa';
                if (!name) {
                    showResult(ar ? 'أدخل اسم الدومين.' : 'Enter domain name.', false);
                    purchaseSection.style.display = 'none';
                    return;
                }
                resultEl.textContent = ar ? 'جاري التحقق...' : 'Checking...';
                resultEl.style.display = 'block';
                resultEl.className = 'mt-2 small text-muted';
                purchaseSection.style.display = 'none';

                var formData = new FormData();
                formData.append('_token', token);
                formData.append('domain_name', name);
                formData.append('tld', tld.replace(/^\./, ''));
                fetch(checkUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                    body: formData
                }).then(function(r){ return r.json(); }).then(function(data){
                    var full = (data.domain || name + tld);
                    if (data.error) {
                        showResult(data.error, false);
                        return;
                    }
                    if (data.isAvailable) {
                        showResult((ar ? 'الدومين متاح: ' : 'Available: ') + full, true);
                        purchaseSection.style.display = 'block';
                        purchaseLabel.textContent = full;
                        if (inputDomainName) inputDomainName.value = name;
                        if (inputTld) inputTld.value = tld;
                    } else {
                        showResult((ar ? 'الدومين غير متاح: ' : 'Not available: ') + full, false);
                    }
                }).catch(function(){
                    showResult(ar ? 'حدث خطأ في الاتصال.' : 'Connection error.', false);
                });
            });
        }

        if (formCreate) {
            formCreate.addEventListener('submit', function(e){
                if (!inputDomainName || !inputDomainName.value) { e.preventDefault(); return false; }
            });
        }
    })();
    </script>
@endif
