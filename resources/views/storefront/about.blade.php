@extends('layouts.storefront')

@section('title', (app()->getLocale() === 'ar' ? 'من نحن' : 'About') . ' - ' . ($store->name ?? ''))

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ storefront_url() }}">{{ __('Home') }}</a></li>
            <li class="breadcrumb-item active">{{ app()->getLocale() === 'ar' ? 'من نحن' : 'About' }}</li>
        </ol>
    </nav>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="text-primary mb-4">{{ app()->getLocale() === 'ar' ? 'من نحن' : 'About' }} {{ $store->name }}</h1>
            @if(app()->getLocale() === 'ar')
            <p class="lead text-secondary mb-4">نسعى لتقديم أفضل تجربة تسوق عبر تشكيلة متنوعة من المنتجات وجودة عالية وخدمة عملاء متميزة.</p>
            <p class="mb-4">مرحباً بكم في <strong>{{ $store->name }}</strong>. نحن نؤمن بأن راحتك ورضاك هما أولويتنا، لذلك نختار بعناية كل منتج نقدمه لكم. نعمل على توفير تشكيلة واسعة تلبي احتياجاتكم اليومية بأسعار منافسة وجودة مضمونة.</p>
            <h2 class="h5 text-primary mt-5 mb-3">رؤيتنا</h2>
            <p class="mb-4">أن نكون الخيار الأول للعملاء في مجالنا من خلال تقديم قيمة حقيقية، شفافية في التعامل، وتوصيل سريع وموثوق.</p>
            <h2 class="h5 text-primary mt-4 mb-3">قيمنا</h2>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>الجودة أولاً في كل منتج وخدمة</li>
                <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>الشفافية والمصداقية مع عملائنا</li>
                <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>خدمة عملاء متواصلة وسريعة الاستجابة</li>
                <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>التطوير المستمر لتحسين تجربة التسوق</li>
            </ul>
            <p class="mt-4 text-muted small">{{ app()->getLocale() === 'ar' ? 'نشكركم لثقتكم بنا. لأي استفسار أو اقتراح، لا تترددوا في' : 'Thank you for your trust. For any inquiry or suggestion, feel free to' }} <a href="{{ storefront_url('contact') }}">{{ app()->getLocale() === 'ar' ? 'التواصل معنا' : 'contact us' }}</a>.</p>
            @else
            <p class="lead text-secondary mb-4">We strive to deliver the best shopping experience with a diverse range of products, high quality, and excellent customer service.</p>
            <p class="mb-4">Welcome to <strong>{{ $store->name }}</strong>. We believe your comfort and satisfaction are our priority, so we carefully select every product we offer. We work to provide a wide range that meets your daily needs at competitive prices and guaranteed quality.</p>
            <h2 class="h5 text-primary mt-5 mb-3">Our Vision</h2>
            <p class="mb-4">To be the first choice for customers in our field by delivering real value, transparency in dealing, and fast, reliable delivery.</p>
            <h2 class="h5 text-primary mt-4 mb-3">Our Values</h2>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Quality first in every product and service</li>
                <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Transparency and credibility with our customers</li>
                <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Ongoing, responsive customer service</li>
                <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Continuous improvement of the shopping experience</li>
            </ul>
            <p class="mt-4 text-muted small">Thank you for your trust. For any inquiry or suggestion, feel free to <a href="{{ storefront_url('contact') }}" class="text-primary">contact us</a>.</p>
            @endif
        </div>
    </div>
</div>
@endsection
