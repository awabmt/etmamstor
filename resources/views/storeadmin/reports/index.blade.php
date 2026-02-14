@extends('layouts.storeadmin')

@section('title', __('storeadmin.reports'))

@section('content')
<h1 class="text-primary mb-4">{{ __('storeadmin.reports') }}</h1>
<ul class="nav nav-tabs mb-4">
    <li class="nav-item"><a class="nav-link active" href="#">{{ __('storeadmin.reports.performance') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="#">{{ __('storeadmin.reports.analytics') }}</a></li>
    <li class="nav-item"><a class="nav-link" href="#">{{ __('storeadmin.reports.reports') }}</a></li>
</ul>
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5">
        <i class="bi bi-bar-chart-line display-4 text-muted"></i>
        <p class="text-muted mt-2 mb-0">{{ app()->getLocale() === 'ar' ? 'اختر الفترة ونوع التقرير لعرض البيانات.' : 'Select period and report type to view data.' }}</p>
    </div>
</div>
@endsection
