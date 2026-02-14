@extends('layouts.storeadmin')

@section('title', __('storeadmin.store.domain'))

@section('content')
@php
    $ar = app()->getLocale() === 'ar';
@endphp

<div class="sa-welcome mb-4">
    <h1 class="sa-page-title">{{ __('storeadmin.store.domain') }}</h1>
    <p class="sa-page-subtitle mb-0">
        {{ $ar ? 'تحقق من توفر نطاق، اشترِ دومينك عبر منصة Ertibat، ثم وجّهه لمتجرك حتى يعمل الرابط الجديد.' : 'Check availability, purchase your domain via Ertibat, then point it to your store so your new URL works.' }}
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <span>{{ session('error') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- الخطوة 0: رابط المتجر الحالي --}}
<section class="mb-4">
    <div class="card border-0 shadow-sm sa-card">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="bi bi-link-45deg"></i>
                </span>
                <div>
                    <h2 class="h6 mb-0">{{ $ar ? 'رابط المتجر على المنصة' : 'Store link on platform' }}</h2>
                    <p class="text-muted small mb-0">{{ $ar ? 'رابطك الحالي (يمكن تغييره من إعدادات التدشين)' : 'Your current link (change in launch settings)' }}</p>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                <code class="bg-light px-3 py-2 rounded border flex-grow-1" style="font-size: 0.9rem;">{{ request()->getSchemeAndHttpHost() }}/s/{{ $store->slug }}</code>
                <a href="{{ storefront_url() }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i>{{ $ar ? 'فتح المتجر' : 'Open store' }}
                </a>
            </div>
        </div>
    </div>
</section>

@if(!$ertibatConfigured)
    <div class="card border-0 shadow-sm sa-card">
        <div class="card-body p-4">
            <div class="alert alert-warning mb-0 d-flex align-items-start">
                <i class="bi bi-info-circle-fill me-2 mt-1"></i>
                <div>
                    <strong>{{ $ar ? 'ربط Ertibat غير مفعّل' : 'Ertibat not configured' }}</strong>
                    <p class="mb-0 small">{{ $ar ? 'أضف ERTIBAT_API_KEY في ملف .env لتفعيل التحقق من النطاقات وشرائها.' : 'Add ERTIBAT_API_KEY in .env to enable domain check and purchase.' }}</p>
                </div>
            </div>
        </div>
    </div>
@else
    {{-- الخطوة 1: البحث عن نطاق --}}
    <section class="mb-4">
        <div class="card border-0 shadow-sm sa-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">1</span>
                    <div>
                        <h2 class="h6 mb-0">{{ $ar ? 'ابحث عن اسم نطاق' : 'Search for a domain' }}</h2>
                        <p class="text-muted small mb-0">{{ $ar ? 'أدخل الاسم فقط؛ نتحقق من .sa و .com و .com.sa و .net.sa و .org.sa' : 'Enter the name only; we check .sa, .com, .com.sa, .net.sa, .org.sa' }}</p>
                    </div>
                </div>
                <div class="row align-items-end g-2">
                    <div class="col-auto">
                        <label for="domain-name" class="form-label small text-muted mb-1">{{ $ar ? 'اسم النطاق' : 'Domain name' }}</label>
                        <input type="text" id="domain-name" class="form-control" placeholder="mystore" pattern="[a-z0-9\-]+" maxlength="63" style="min-width: 200px;">
                    </div>
                    <div class="col-auto">
                        <button type="button" id="btn-check-domain" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>{{ $ar ? 'بحث' : 'Search' }}
                        </button>
                    </div>
                </div>
                <div id="domain-check-status" class="mt-3 small text-muted" style="display: none;"></div>
                <div id="domain-results-list" class="mt-3" style="display: none;"></div>
            </div>
        </div>
    </section>

    {{-- الخطوة 2: إتمام الشراء --}}
    <section class="mb-4" id="domain-purchase-section" style="display: none;">
        <div class="card border-0 shadow-sm sa-card border-primary border-2">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">2</span>
                    <div>
                        <h2 class="h6 mb-0">{{ $ar ? 'إتمام شراء الدومين' : 'Complete domain purchase' }}</h2>
                        <p class="text-muted small mb-0" id="purchase-domain-label"></p>
                    </div>
                </div>
                <p class="small text-muted mb-3">
                    {{ $ar ? 'معلومات جهة الاتصال (المسجّل) مطلوبة لتسجيل النطاق وفق منصة Ertibat. الجوال بصيغة سعودية: +9665xxxxxxxx' : 'Registrant contact details are required for registration. Mobile in Saudi format: +9665xxxxxxxx' }}
                </p>
                <form id="form-create-domain" method="post" action="{{ $sa('store.domain.create') }}">
                    @csrf
                    <input type="hidden" name="domain_name" id="input-domain-name">
                    <input type="hidden" name="tld" id="input-tld">
                    <input type="hidden" name="years" value="1">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">{{ $ar ? 'الاسم الكامل' : 'Full name' }} <span class="text-danger">*</span></label>
                            <input type="text" name="registrant_name" class="form-control" required value="{{ auth()->user()?->name }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ $ar ? 'البريد الإلكتروني' : 'Email' }} <span class="text-danger">*</span></label>
                            <input type="email" name="registrant_email" class="form-control" required value="{{ auth()->user()?->email }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ $ar ? 'الجوال' : 'Mobile' }} <span class="text-danger">*</span></label>
                            <input type="text" name="registrant_phone" class="form-control" required placeholder="+9665xxxxxxxx أو 05xxxxxxxx" value="{{ $store->phone ?? '' }}">
                            <small class="text-muted">{{ $ar ? 'صيغة سعودية فقط' : 'Saudi format only' }}</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ $ar ? 'الشارع / العنوان' : 'Street address' }} <span class="text-danger">*</span></label>
                            <input type="text" name="registrant_street" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ $ar ? 'المدينة' : 'City' }} <span class="text-danger">*</span></label>
                            <input type="text" name="registrant_city" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ $ar ? 'الرمز البريدي' : 'Postal code' }} <span class="text-danger">*</span></label>
                            <input type="text" name="registrant_postal_code" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ $ar ? 'الدولة' : 'Country' }} <span class="text-danger">*</span></label>
                            <input type="text" name="registrant_country" class="form-control" value="SA" maxlength="2" required placeholder="SA">
                        </div>
                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-cart-check me-1"></i>{{ $ar ? 'شراء الدومين' : 'Purchase domain' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endif

{{-- الخطوة 3: دومينات المتجر --}}
<section>
    <div class="card border-0 shadow-sm sa-card">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="bi bi-list-ul"></i>
                </span>
                <div>
                    <h2 class="h6 mb-0">{{ $ar ? 'دومينات هذا المتجر' : 'Domains for this store' }}</h2>
                    <p class="text-muted small mb-0">{{ $ar ? 'بعد الشراء، قم بتوجيه الدومين إلى متجرك عبر إعداد سجلات DNS عند مزود النطاق.' : 'After purchase, point your domain to the store by setting DNS records at your registrar.' }}</p>
                </div>
            </div>
            @if($storeDomains->isEmpty())
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-globe2 display-6"></i>
                    <p class="mb-0 mt-2">{{ $ar ? 'لا توجد دومينات مشتراة بعد. ابحث واشترِ من الأعلى.' : 'No domains purchased yet. Search and purchase above.' }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ $ar ? 'الدومين' : 'Domain' }}</th>
                                <th>{{ $ar ? 'النوع' : 'Type' }}</th>
                                <th>{{ $ar ? 'الحالة' : 'Status' }}</th>
                                <th>{{ $ar ? 'الخطوة التالية' : 'Next step' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($storeDomains as $d)
                                <tr>
                                    <td><strong>{{ $d->domain }}</strong></td>
                                    <td>
                                        @if($d->type === \App\Models\StoreDomain::TYPE_CUSTOM_DOMAIN)
                                            <span class="badge bg-primary">{{ $ar ? 'مخصص' : 'Custom' }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $ar ? 'تجريبي' : 'Trial' }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($d->status === 'active')
                                            <span class="badge bg-success"><i class="bi bi-check-lg me-1"></i>{{ $ar ? 'نشط' : 'Active' }}</span>
                                        @elseif($d->status === 'pending_verification')
                                            <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>{{ $ar ? 'بانتظار التحقق' : 'Pending verification' }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $d->status }}</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">
                                        @if($d->status !== 'active')
                                            {{ $ar ? 'إعداد سجلات DNS عند مزود النطاق ثم تفعيل SSL' : 'Set DNS records at registrar, then enable SSL' }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</section>

@if($ertibatConfigured)
<script>
(function(){
    var btn = document.getElementById('btn-check-domain');
    var nameInput = document.getElementById('domain-name');
    var statusEl = document.getElementById('domain-check-status');
    var resultsListEl = document.getElementById('domain-results-list');
    var purchaseSection = document.getElementById('domain-purchase-section');
    var purchaseLabel = document.getElementById('purchase-domain-label');
    var inputDomainName = document.getElementById('input-domain-name');
    var inputTld = document.getElementById('input-tld');
    var checkBulkUrl = '{{ $sa("store.domain.check-bulk") }}';
    var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var ar = {{ $ar ? 'true' : 'false' }};

    function showPurchaseSection(name, tld) {
        var full = name + (tld.charAt(0) === '.' ? tld : '.' + tld);
        purchaseSection.style.display = 'block';
        if (purchaseLabel) purchaseLabel.textContent = full;
        if (inputDomainName) inputDomainName.value = name;
        if (inputTld) inputTld.value = tld.charAt(0) === '.' ? tld : '.' + tld;
        purchaseSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    if (btn) {
        btn.addEventListener('click', function(){
            var name = (nameInput && nameInput.value) ? nameInput.value.trim().toLowerCase().replace(/[^a-z0-9\-]/g, '') : '';
            if (!name) {
                statusEl.style.display = 'block';
                statusEl.className = 'mt-3 small text-danger';
                statusEl.innerHTML = ar ? 'أدخل اسم النطاق.' : 'Enter domain name.';
                resultsListEl.style.display = 'none';
                purchaseSection.style.display = 'none';
                return;
            }
            statusEl.style.display = 'block';
            statusEl.className = 'mt-3 small text-muted';
            statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>' + (ar ? 'جاري التحقق من الامتدادات...' : 'Checking extensions...');
            resultsListEl.style.display = 'none';
            resultsListEl.innerHTML = '';
            purchaseSection.style.display = 'none';

            var formData = new FormData();
            formData.append('_token', token);
            formData.append('domain_name', name);
            fetch(checkBulkUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                body: formData
            }).then(function(r){ return r.json(); }).then(function(data){
                if (data.error) {
                    statusEl.className = 'mt-3 small text-danger';
                    statusEl.innerHTML = data.error;
                    return;
                }
                statusEl.className = 'mt-3 small text-success';
                statusEl.textContent = ar ? 'النتائج:' : 'Results:';
                var results = data.results || [];
                var listHtml = '<div class="table-responsive"><table class="table table-hover mb-0"><thead class="table-light"><tr><th>' + (ar ? 'النطاق' : 'Domain') + '</th><th>' + (ar ? 'الحالة' : 'Status') + '</th><th></th></tr></thead><tbody>';
                results.forEach(function(r){
                    var fullDomain = r.domain || (name + (r.tld || ''));
                    var ok = r.isAvailable;
                    listHtml += '<tr><td><strong>' + fullDomain + '</strong></td><td>';
                    if (ok) {
                        listHtml += '<span class="badge bg-success">' + (ar ? 'متاح' : 'Available') + '</span>';
                        listHtml += '</td><td><button type="button" class="btn btn-sm btn-success btn-purchase-domain" data-name="' + name + '" data-tld="' + (r.tld || '') + '"><i class="bi bi-cart-plus me-1"></i>' + (ar ? 'شراء' : 'Purchase') + '</button></td></tr>';
                    } else {
                        listHtml += '<span class="badge bg-secondary">' + (ar ? 'غير متاح' : 'Not available') + '</span></td><td></td></tr>';
                    }
                });
                listHtml += '</tbody></table></div>';
                resultsListEl.innerHTML = listHtml;
                resultsListEl.style.display = 'block';

                resultsListEl.querySelectorAll('.btn-purchase-domain').forEach(function(bt){
                    bt.addEventListener('click', function(){
                        showPurchaseSection(bt.getAttribute('data-name'), bt.getAttribute('data-tld'));
                    });
                });
            }).catch(function(){
                statusEl.className = 'mt-3 small text-danger';
                statusEl.textContent = ar ? 'حدث خطأ في الاتصال.' : 'Connection error.';
            });
        });
    }
})();
</script>
@endif
@endsection
