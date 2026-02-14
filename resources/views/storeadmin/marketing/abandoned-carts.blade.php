@extends('layouts.storeadmin')

@section('title', __('storeadmin.marketing.abandoned_carts'))

@section('content')
<h1 class="text-primary mb-4">{{ __('storeadmin.marketing.abandoned_carts') }}</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'السلات المتروكة — إرسال تذكيرات للعملاء — قريباً.' : 'Abandoned carts — send reminders to customers — coming soon.' }}</p>
    </div>
</div>
@endsection
