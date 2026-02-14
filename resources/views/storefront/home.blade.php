@extends('layouts.storefront')

@section('title', ($store->name ?? __('Home')))

@section('content')
@php $store = $store ?? tenancy()->getStore(); $isAr = app()->getLocale() === 'ar'; @endphp

{{-- Hero: gradient, shapes, animated content --}}
<section class="sf-hero position-relative overflow-hidden rounded-3 rounded-lg mb-5">
    <div class="sf-hero-bg"></div>
    <div class="sf-hero-shape sf-hero-shape-1"></div>
    <div class="sf-hero-shape sf-hero-shape-2"></div>
    <div class="sf-hero-shape sf-hero-shape-3"></div>
    <div class="container position-relative py-5 py-lg-6">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="sf-hero-badge mb-3 animate-fade-in">
                    <i class="bi bi-stars me-1"></i>
                    <span>{{ $isAr ? 'متجرك الموثوق' : 'Your Trusted Store' }}</span>
                </div>
                <h1 class="display-5 fw-bold mb-3 text-white animate-slide-up">{{ $isAr ? 'مرحباً بكم في' : 'Welcome to' }} <span class="text-warning">{{ $store->name }}</span></h1>
                <p class="lead text-white opacity-90 mb-4 animate-slide-up delay-1">{{ $isAr ? 'اكتشف تشكيلة متنوعة من المنتجات بجودة عالية وأسعار منافسة. تسوق الآن واستمتع بتوصيل سريع وخدمة عملاء متميزة.' : 'Discover a wide range of quality products at competitive prices. Shop now and enjoy fast delivery and excellent customer service.' }}</p>
                <div class="d-flex flex-wrap gap-3 animate-slide-up delay-2">
                    <a href="{{ storefront_url('products') }}" class="btn btn-light btn-lg px-4 rounded-pill fw-semibold shadow-sm sf-btn-cta">
                        <i class="bi bi-bag-check me-2"></i>{{ $isAr ? 'تسوق الآن' : 'Shop Now' }}
                    </a>
                    <a href="{{ storefront_url('categories') }}" class="btn btn-outline-light btn-lg px-4 rounded-pill fw-semibold">
                        <i class="bi bi-grid-3x3-gap me-2"></i>{{ __('Categories') }}
                    </a>
                </div>
            </div>
            @if($banners->isNotEmpty() && $banners->first()->image)
            <div class="col-lg-5 text-center animate-float">
                <div class="sf-hero-img-wrap position-relative">
                    <img src="{{ asset('storage/' . $banners->first()->image) }}" alt="" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
            @else
            <div class="col-lg-5 text-center animate-float">
                <div class="sf-hero-placeholder rounded-3 d-inline-flex align-items-center justify-content-center">
                    <i class="bi bi-shop display-1 text-white opacity-50"></i>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- Trust badges: icons + motion --}}
<section class="sf-trust py-4 mb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="sf-trust-card h-100">
                    <div class="sf-trust-icon"><i class="bi bi-truck"></i></div>
                    <span class="sf-trust-label">{{ $isAr ? 'توصيل سريع' : 'Fast Delivery' }}</span>
                    <span class="sf-trust-desc small text-muted">{{ $isAr ? 'لجميع المناطق' : 'Nationwide' }}</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="sf-trust-card h-100">
                    <div class="sf-trust-icon"><i class="bi bi-shield-check"></i></div>
                    <span class="sf-trust-label">{{ $isAr ? 'دفع آمن' : 'Secure Payment' }}</span>
                    <span class="sf-trust-desc small text-muted">{{ $isAr ? 'معاملات محمية' : 'Protected' }}</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="sf-trust-card h-100">
                    <div class="sf-trust-icon"><i class="bi bi-arrow-repeat"></i></div>
                    <span class="sf-trust-label">{{ $isAr ? 'إرجاع سهل' : 'Easy Returns' }}</span>
                    <span class="sf-trust-desc small text-muted">{{ $isAr ? 'خلال 14 يوم' : 'Within 14 days' }}</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="sf-trust-card h-100">
                    <div class="sf-trust-icon"><i class="bi bi-headset"></i></div>
                    <span class="sf-trust-label">{{ $isAr ? 'دعم 24/7' : '24/7 Support' }}</span>
                    <span class="sf-trust-desc small text-muted">{{ $isAr ? 'نحن هنا لمساعدتك' : 'We\'re here' }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Banners carousel (if multiple) --}}
@if($banners->count() > 1)
<section class="mb-5">
    <div id="storefrontCarousel" class="carousel slide carousel-fade sf-carousel" data-bs-ride="carousel">
        <div class="carousel-inner rounded-3 overflow-hidden shadow">
            @foreach($banners as $i => $b)
            @if($b->isCurrentlyActive())
            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                <div class="bg-primary bg-opacity-10 py-5 text-center">
                    @if($b->image)<img src="{{ asset('storage/' . $b->image) }}" alt="{{ $b->title() }}" class="img-fluid rounded" style="max-height: 260px; object-fit: contain;">@endif
                    <div class="container py-3">
                        <h3 class="text-primary">{{ $b->title() }}</h3>
                        @if($b->subtitle_ar || $b->subtitle_en)<p class="text-muted mb-3">{{ $isAr ? ($b->subtitle_ar ?? $b->subtitle_en) : ($b->subtitle_en ?? $b->subtitle_ar) }}</p>@endif
                        @if($b->link)<a href="{{ $b->link }}" class="btn btn-accent"><i class="bi bi-arrow-right me-1"></i>{{ $b->link_text_ar ?? $b->link_text_en ?? __('View') }}</a>@endif
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>
        @if($banners->count() > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#storefrontCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#storefrontCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        @endif
    </div>
</section>
@endif

<div class="container">
    {{-- Categories --}}
    @if($categories->isNotEmpty())
    <section class="mb-5">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <h2 class="h4 text-primary mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-grid-3x3-gap-fill"></i>{{ __('Categories') }}
            </h2>
            <a href="{{ storefront_url('categories') }}" class="btn btn-outline-primary btn-sm rounded-pill">{{ $isAr ? 'عرض الكل' : 'View all' }} <i class="bi bi-arrow-{{ $isAr ? 'right' : 'left' }} {{ $isAr ? 'me-1' : 'ms-1' }}"></i></a>
        </div>
        <div class="row g-3">
            @foreach($categories as $cat)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ storefront_url('products?category=' . $cat->id) }}" class="sf-cat-card card border-0 shadow-sm text-decoration-none text-dark h-100">
                    <div class="card-body text-center d-flex flex-column justify-content-center py-4">
                        <div class="sf-cat-icon mb-2"><i class="bi bi-tag-fill"></i></div>
                        <span class="fw-semibold">{{ $cat->name() }}</span>
                        <span class="small text-muted mt-1">{{ $isAr ? 'استكشف' : 'Explore' }} <i class="bi bi-chevron-left small"></i></span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Featured Products --}}
    <section class="mb-5">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <h2 class="h4 text-primary mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-stars"></i>{{ $isAr ? 'منتجات مميزة' : 'Featured Products' }}
            </h2>
            @if($featuredProducts->isNotEmpty())
            <a href="{{ storefront_url('products') }}" class="btn btn-primary btn-sm rounded-pill">{{ $isAr ? 'عرض الكل' : 'View all' }} <i class="bi bi-arrow-{{ $isAr ? 'right' : 'left' }} {{ $isAr ? 'me-1' : 'ms-1' }}"></i></a>
            @endif
        </div>
        <div class="row g-4">
            @forelse($featuredProducts as $p)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card sf-product-card h-100 border-0 shadow-sm overflow-hidden">
                    <a href="{{ storefront_url('products/' . $p->slug) }}" class="text-decoration-none text-dark">
                        <div class="sf-product-img position-relative overflow-hidden">
                            @if($p->primaryImage())
                                <img src="{{ $p->primaryImage()->url }}" alt="{{ $p->name() }}" loading="lazy">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center h-100"><i class="bi bi-image text-muted display-4"></i></div>
                            @endif
                            <span class="sf-product-badge">{{ $store->currency }} {{ number_format($p->price, 0) }}</span>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title h6 mb-1 text-primary">{{ $p->name() }}</h3>
                            <p class="mb-0 small text-muted">{{ $isAr ? 'أضف للسلة' : 'Add to cart' }}</p>
                        </div>
                    </a>
                    <div class="card-footer bg-transparent border-0 pt-0 pb-3">
                        <form action="{{ storefront_url('cart/add') }}" method="post" class="d-inline w-100">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $p->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-accent btn-sm w-100 rounded-pill">
                                <i class="bi bi-cart-plus me-1"></i>{{ __('Add to Cart') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <div class="sf-empty-state rounded-3 py-5 px-3">
                    <i class="bi bi-box-seam display-4 text-muted mb-3"></i>
                    <p class="text-muted mb-0">{{ $isAr ? 'لا توجد منتجات حالياً. قريباً!' : 'No products yet. Coming soon!' }}</p>
                </div>
            </div>
            @endforelse
        </div>
    </section>

    {{-- Why us CTA: wave shape, icons --}}
    <section class="sf-cta position-relative py-5 mb-5 rounded-3 overflow-hidden">
        <div class="sf-cta-wave"></div>
        <div class="position-relative">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <h2 class="h4 text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-patch-check-fill text-warning"></i>{{ $isAr ? 'لماذا تتسوق معنا؟' : 'Why Shop With Us?' }}
                    </h2>
                    <ul class="list-unstyled mb-0 row g-2">
                        <li class="col-md-6 d-flex align-items-center gap-2">
                            <span class="sf-cta-check"><i class="bi bi-check-lg"></i></span>
                            <span>{{ $isAr ? 'منتجات أصلية وجودة مضمونة' : 'Original products & guaranteed quality' }}</span>
                        </li>
                        <li class="col-md-6 d-flex align-items-center gap-2">
                            <span class="sf-cta-check"><i class="bi bi-check-lg"></i></span>
                            <span>{{ $isAr ? 'أسعار منافسة وخصومات دورية' : 'Competitive prices & regular discounts' }}</span>
                        </li>
                        <li class="col-md-6 d-flex align-items-center gap-2">
                            <span class="sf-cta-check"><i class="bi bi-check-lg"></i></span>
                            <span>{{ $isAr ? 'توصيل لجميع المناطق' : 'Delivery to all regions' }}</span>
                        </li>
                        <li class="col-md-6 d-flex align-items-center gap-2">
                            <span class="sf-cta-check"><i class="bi bi-check-lg"></i></span>
                            <span>{{ $isAr ? 'خدمة عملاء على مدار الساعة' : '24/7 customer service' }}</span>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-5 text-center">
                    <a href="{{ storefront_url('contact') }}" class="btn btn-warning btn-lg px-4 rounded-pill fw-semibold shadow-sm sf-btn-cta">
                        <i class="bi bi-chat-heart me-2"></i>{{ $isAr ? 'تواصل معنا' : 'Get in Touch' }}
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
