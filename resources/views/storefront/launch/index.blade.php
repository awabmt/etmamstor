@extends('storefront.launch.layout')

@section('content')
<div class="container-fluid py-4">
    <div class="row g-4">
        {{-- معاينة المتجر (يسار / أعلى) --}}
        <div class="col-lg-7">
            <div class="launch-preview-card border rounded-3 bg-white shadow-sm overflow-hidden">
                <div class="p-3 border-bottom bg-light">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <input type="text" class="form-control form-control-sm" style="max-width:220px" placeholder="{{ app()->getLocale() === 'ar' ? 'ادخل كلمة البحث' : 'Enter search term' }}" readonly>
                        <i class="bi bi-search text-muted"></i>
                        <div class="d-flex ms-auto gap-2">
                            <i class="bi bi-cart3 text-muted"></i>
                            <i class="bi bi-lock text-muted"></i>
                            <i class="bi bi-person text-muted"></i>
                        </div>
                        <i class="bi bi-list fs-4 text-muted"></i>
                    </div>
                    <div class="mt-2 d-flex align-items-center gap-2">
                        @if(!empty($settings['logo']))
                            <img src="{{ Storage::url($settings['logo']) }}" alt="" class="rounded" style="height:32px">
                        @else
                            <span class="text-muted small">{{ app()->getLocale() === 'ar' ? 'شعار المتجر' : 'Store logo' }}</span>
                        @endif
                        <span class="fw-bold">{{ $store->name }}</span>
                    </div>
                </div>
                <div class="p-3 border-bottom">
                    <ul class="nav nav-tabs border-0 gap-2">
                        <li class="nav-item"><span class="nav-link active py-1 px-2 text-primary border-bottom border-primary border-2">{{ app()->getLocale() === 'ar' ? 'المتجر' : 'Store' }}</span></li>
                        <li class="nav-item"><span class="nav-link py-1 px-2 text-muted">{{ app()->getLocale() === 'ar' ? 'تخفيضات' : 'Discounts' }}</span></li>
                    </ul>
                </div>
                <div class="p-4 text-center">
                    <h5 class="text-start mb-3">{{ app()->getLocale() === 'ar' ? 'أحدث المنتجات' : 'Latest Products' }}</h5>
                    <div class="py-5">
                        <div class="launch-empty-icon rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-2" style="width:120px;height:120px">
                            <i class="bi bi-bag text-muted" style="font-size:3rem"></i>
                        </div>
                        <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'لا توجد منتجات' : 'No products found' }}</p>
                    </div>
                </div>
                <div class="p-3 border-top bg-light small text-muted d-flex justify-content-between flex-wrap gap-2">
                    <span>{{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact us' }}: @if($store->phone) {{ $store->phone }} @else — @endif</span>
                    <span>{{ app()->getLocale() === 'ar' ? 'روابط مهمة' : 'Important links' }}</span>
                </div>
            </div>
        </div>

        {{-- خطوات التدشين (يمين / أسفل) --}}
        <div class="col-lg-5" id="launch-steps">
            @guest
            <div class="alert alert-info py-2 mb-3 small">{{ app()->getLocale() === 'ar' ? 'سجّل الدخول كمالك أو مسؤول للمتجر لحفظ التغييرات وإكمال التدشين.' : 'Log in as store owner or admin to save changes and complete the launch.' }}</div>
            @endguest
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h4 class="mb-0">{{ app()->getLocale() === 'ar' ? 'واصل خطواتك الأولى لتدشين متجرك' : 'Complete your first steps to launch your store' }}</h4>
                <a href="#launch-steps" class="btn btn-primary btn-sm rounded-circle p-2"><i class="bi bi-arrow-up"></i></a>
            </div>

            <div class="accordion accordion-flush launch-accordion" id="launchAccordion">
                @foreach($steps as $stepKey => $stepInfo)
                    @php
                        $title = app()->getLocale() === 'ar' ? $stepInfo['title_ar'] : $stepInfo['title_en'];
                        $isFirst = $loop->first;
                    @endphp
                    <div class="accordion-item border rounded-3 mb-2 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $isFirst ? '' : 'collapsed' }} fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#step-{{ $stepKey }}" aria-expanded="{{ $isFirst ? 'true' : 'false' }}">
                                {{ $title }}
                            </button>
                        </h2>
                        <div id="step-{{ $stepKey }}" class="accordion-collapse collapse {{ $isFirst ? 'show' : '' }}" data-bs-parent="#launchAccordion">
                            <div class="accordion-body">
                                @include('storefront.launch.steps.' . $stepKey, ['store' => $store, 'launchData' => $launchData, 'settings' => $settings, 'stepKey' => $stepKey, 'categories' => $categories ?? collect(), 'ertibatConfigured' => $ertibatConfigured ?? false, 'storeDomains' => $storeDomains ?? collect()])
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 p-3 bg-success bg-opacity-10 border border-success rounded-3">
                <form method="post" action="{{ route('storefront.path.launch.complete', ['store_slug' => $store->slug]) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success px-4">
                        {{ app()->getLocale() === 'ar' ? 'إنهاء التدشين وإظهار المتجر' : 'Finish launch & show store' }}
                        <i class="bi bi-check-lg ms-1"></i>
                    </button>
                </form>
                <p class="small text-muted mt-2 mb-0">{{ app()->getLocale() === 'ar' ? 'بعد النقر سيختفي تدشين المتجر ويظهر متجرك للزوار.' : 'After clicking, the launch screen will disappear and your store will be visible to visitors.' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
