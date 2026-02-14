@extends('layouts.storefront')

@section('title', (app()->getLocale() === 'ar' ? 'اتصل بنا' : 'Contact') . ' - ' . ($store->name ?? ''))

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ storefront_url() }}">{{ __('Home') }}</a></li>
            <li class="breadcrumb-item active">{{ app()->getLocale() === 'ar' ? 'اتصل بنا' : 'Contact' }}</li>
        </ol>
    </nav>
    <h1 class="text-primary mb-4">{{ app()->getLocale() === 'ar' ? 'اتصل بنا' : 'Contact Us' }}</h1>
    <div class="row g-4">
        <div class="col-lg-5">
            <p class="text-secondary mb-4">{{ app()->getLocale() === 'ar' ? 'نسعد بتواصلكم. يمكنكم الوصول إلينا عبر أي من الوسائل أدناه أو إرسال رسالة من النموذج.' : 'We are happy to hear from you. You can reach us via any of the means below or send a message from the form.' }}</p>
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-primary mb-2"><i class="bi bi-envelope me-2"></i>{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</h6>
                    <p class="mb-0 small">@if(!empty($store->settings['contact_email'])){{ $store->settings['contact_email'] }}@else {{ app()->getLocale() === 'ar' ? 'info@example.com' : 'info@example.com' }} @endif</p>
                </div>
            </div>
            @if(!empty($store->phone))
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-primary mb-2"><i class="bi bi-telephone me-2"></i>{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</h6>
                    <p class="mb-0 small">{{ $store->phone }}</p>
                </div>
            </div>
            @endif
            @if(!empty($store->address))
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="text-primary mb-2"><i class="bi bi-geo-alt me-2"></i>{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Address' }}</h6>
                    <p class="mb-0 small">{{ $store->address }}</p>
                </div>
            </div>
            @endif
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-primary mb-2"><i class="bi bi-clock me-2"></i>{{ app()->getLocale() === 'ar' ? 'أوقات العمل' : 'Working Hours' }}</h6>
                    <p class="mb-0 small">{{ app()->getLocale() === 'ar' ? 'السبت - الخميس: 9 ص - 9 م' : 'Sat - Thu: 9 AM - 9 PM' }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="card-title text-primary mb-4">{{ app()->getLocale() === 'ar' ? 'أرسل لنا رسالة' : 'Send us a message' }}</h5>
                    <form action="#" method="post" id="contact-form">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</label>
                                <input type="text" name="name" class="form-control" required placeholder="{{ app()->getLocale() === 'ar' ? 'اسمك الكامل' : 'Your full name' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</label>
                                <input type="email" name="email" class="form-control" required placeholder="{{ app()->getLocale() === 'ar' ? 'بريدك الإلكتروني' : 'Your email' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الموضوع' : 'Subject' }}</label>
                                <input type="text" name="subject" class="form-control" placeholder="{{ app()->getLocale() === 'ar' ? 'موضوع الرسالة' : 'Message subject' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الرسالة' : 'Message' }}</label>
                                <textarea name="message" class="form-control" rows="5" required placeholder="{{ app()->getLocale() === 'ar' ? 'اكتب رسالتك هنا...' : 'Write your message here...' }}"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-accent">{{ app()->getLocale() === 'ar' ? 'إرسال' : 'Send' }}</button>
                            </div>
                        </div>
                    </form>
                    <p class="text-muted small mt-3 mb-0">{{ app()->getLocale() === 'ar' ? 'سنرد على رسالتك في أقرب وقت ممكن.' : 'We will respond to your message as soon as possible.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
