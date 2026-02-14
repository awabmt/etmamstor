@extends('layouts.storeadmin')

@section('title', __('storeadmin.customers.manage'))

@section('content')
<h1 class="text-primary mb-4">{{ __('storeadmin.customers.manage') }}</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <p class="text-muted mb-0">{{ app()->getLocale() === 'ar' ? 'إدارة العملاء والمجموعات — قريباً.' : 'Manage customers and groups — coming soon.' }}</p>
    </div>
</div>
@endsection
