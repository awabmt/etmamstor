@extends('layouts.platform')

@section('title', __('Home'))

@section('content')
{{-- Hero --}}
<section class="etmam-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0 order-2 order-lg-1">
                <h1 class="display-4 fw-bold mb-3">{{ __('platform.hero.title') }}</h1>
                <p class="lead opacity-90 mb-3">{{ __('platform.hero.subtitle') }}</p>
                <p class="opacity-75 small mb-4">{{ __('platform.hero.for_merchants') }}</p>
                <a href="{{ route('platform.register') }}" class="btn btn-lg btn-accent {{ app()->getLocale() === 'ar' ? 'me-2' : 'me-2' }}">{{ __('Create your store for free') }}</a>
                <a href="{{ route('platform.pricing') }}" class="btn btn-lg btn-outline-light">{{ __('Try the platform') }}</a>
            </div>
            <div class="col-lg-6 text-center order-1 order-lg-2">
                <div class="d-inline-block p-4 rounded-3 bg-white bg-opacity-10">
                    <svg width="140" height="140" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M40 50L60 35L80 50V85H40V50Z" stroke="currentColor" stroke-width="2" fill="rgba(255,255,255,0.2)"/>
                        <path d="M50 45L60 38L70 45" stroke="var(--etmam-orange)" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="60" cy="70" r="8" fill="var(--etmam-orange)"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats strip --}}
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center text-primary mb-2">{{ __('platform.stats.heading') }}</h2>
        <p class="text-center text-muted mb-5">{{ __('platform.stats.subheading') }}</p>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100 text-center py-4">
                    <div class="card-body">
                        <div class="platform-stat-value">68,000+</div>
                        <div class="text-muted small">{{ __('platform.stats.stores') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100 text-center py-4">
                    <div class="card-body">
                        <div class="platform-stat-value">50B+</div>
                        <div class="text-muted small">{{ __('platform.stats.sales') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Sector highlight (fashion / home) --}}
<section class="py-5">
    <div class="container">
        <h2 class="text-center text-primary mb-5">{{ __('platform.sector.heading') }}</h2>
        <div class="row align-items-center bg-light rounded-4 p-4 p-lg-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h3 class="h4 text-primary mb-3">{{ __('platform.sector.fashion') }}</h3>
                <ul class="list-unstyled mb-0">
                    <li class="platform-bullet mb-2">{{ __('platform.bullet.1') }}</li>
                    <li class="platform-bullet mb-2">{{ __('platform.bullet.2') }}</li>
                    <li class="platform-bullet mb-2">{{ __('platform.bullet.3') }}</li>
                </ul>
                <a href="{{ route('platform.register') }}" class="btn btn-accent mt-3">{{ __('Create your store for free') }}</a>
            </div>
            <div class="col-lg-6 text-center">
                <div class="rounded-3 bg-white border p-4 d-inline-block">
                    <div class="row g-2">
                        <div class="col-4"><div class="bg-secondary bg-opacity-25 rounded" style="aspect-ratio:1"></div></div>
                        <div class="col-4"><div class="bg-secondary bg-opacity-25 rounded" style="aspect-ratio:1"></div></div>
                        <div class="col-4"><div class="bg-secondary bg-opacity-25 rounded" style="aspect-ratio:1"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Solutions --}}
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center text-primary mb-5">{{ __('platform.solutions.heading') }}</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card platform-solution-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px"><span class="small fw-bold">1</span></div>
                        <h5 class="text-primary">{{ __('platform.solution.store_launch.title') }}</h5>
                        <h6 class="text-muted small fw-normal">{{ __('platform.solution.store_launch.subtitle') }}</h6>
                        <p class="small text-muted mb-3">{{ __('platform.solution.store_launch.desc') }}</p>
                        <a href="{{ route('platform.register') }}" class="btn btn-sm btn-outline-primary">{{ __('Create your store for free') }}</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card platform-solution-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px"><span class="small fw-bold">2</span></div>
                        <h5 class="text-primary">{{ __('platform.solution.design.title') }}</h5>
                        <h6 class="text-muted small fw-normal">{{ __('platform.solution.design.subtitle') }}</h6>
                        <p class="small text-muted mb-3">{{ __('platform.solution.design.desc') }}</p>
                        <a href="{{ route('platform.register') }}" class="btn btn-sm btn-outline-primary">{{ __('Create your store for free') }}</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card platform-solution-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px"><span class="small fw-bold">3</span></div>
                        <h5 class="text-primary">{{ __('platform.solution.payments.title') }}</h5>
                        <h6 class="text-muted small fw-normal">{{ __('platform.solution.payments.subtitle') }}</h6>
                        <p class="small text-muted mb-3">{{ __('platform.solution.payments.desc') }}</p>
                        <a href="{{ route('platform.register') }}" class="btn btn-sm btn-outline-primary">{{ __('Create your store for free') }}</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card platform-solution-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px"><span class="small fw-bold">4</span></div>
                        <h5 class="text-primary">{{ __('platform.solution.shipping.title') }}</h5>
                        <h6 class="text-muted small fw-normal">{{ __('platform.solution.shipping.subtitle') }}</h6>
                        <p class="small text-muted mb-3">{{ __('platform.solution.shipping.desc') }}</p>
                        <a href="{{ route('platform.register') }}" class="btn btn-sm btn-outline-primary">{{ __('Create your store for free') }}</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card platform-solution-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px"><span class="small fw-bold">5</span></div>
                        <h5 class="text-primary">{{ __('platform.solution.marketing.title') }}</h5>
                        <h6 class="text-muted small fw-normal">{{ __('platform.solution.marketing.subtitle') }}</h6>
                        <p class="small text-muted mb-3">{{ __('platform.solution.marketing.desc') }}</p>
                        <a href="{{ route('platform.register') }}" class="btn btn-sm btn-outline-primary">{{ __('Create your store for free') }}</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card platform-solution-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px"><span class="small fw-bold">6</span></div>
                        <h5 class="text-primary">{{ __('platform.solution.expansion.title') }}</h5>
                        <h6 class="text-muted small fw-normal">{{ __('platform.solution.expansion.subtitle') }}</h6>
                        <p class="small text-muted mb-3">{{ __('platform.solution.expansion.desc') }}</p>
                        <a href="{{ route('platform.register') }}" class="btn btn-sm btn-outline-primary">{{ __('Create your store for free') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Experience / social proof --}}
<section class="py-5">
    <div class="container">
        <h2 class="text-center text-primary mb-5">{{ __('platform.experience.heading') }}</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="text-accent mb-2" style="font-size:2rem">1:3</div>
                        <p class="small text-muted mb-0">{{ __('platform.experience.stat1') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="text-accent mb-2" style="font-size:2rem">✓</div>
                        <p class="small text-muted mb-0">{{ __('platform.experience.stat2') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="text-accent mb-2" style="font-size:2rem">82%</div>
                        <p class="small text-muted mb-0">{{ __('platform.experience.stat3') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="h3 mb-3">{{ __('platform.cta.heading') }}</h2>
        <p class="opacity-90 mb-4">{{ __('platform.cta.subheading') }}</p>
        <a href="{{ route('platform.register') }}" class="btn btn-lg btn-accent">{{ __('Create your store for free') }}</a>
    </div>
</section>
@endsection
