@extends('layouts.storefront')

@section('title', app()->getLocale() === 'ar' ? 'لوحة تحكم العميل' : 'My Account')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="container py-4">
    <h1 class="h4 text-primary mb-4">{{ $isAr ? 'لوحة تحكم العميل' : 'My Account' }}</h1>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-light">
                    <i class="bi bi-person-circle me-2"></i>
                    <strong>{{ $isAr ? 'بياناتي الشخصية' : 'Personal information' }}</strong>
                </div>
                <div class="card-body">
                    <p class="mb-1"><span class="text-muted small">{{ $isAr ? 'الاسم' : 'Name' }}:</span> {{ $user->name }}</p>
                    <p class="mb-1"><span class="text-muted small">{{ $isAr ? 'الإيميل' : 'Email' }}:</span> {{ $user->email }}</p>
                    <p class="mb-0"><span class="text-muted small">{{ $isAr ? 'رقم الجوال' : 'Phone' }}:</span> {{ $user->phone ?? '—' }}</p>
                </div>
            </div>
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-light">
                    <i class="bi bi-clock-history me-2"></i>
                    <strong>{{ $isAr ? 'آخر زيارة للمتجر' : 'Last store visit' }}</strong>
                </div>
                <div class="card-body">
                    @if($lastVisitAt)
                        <p class="mb-0">{{ \Carbon\Carbon::parse($lastVisitAt)->locale(app()->getLocale())->diffForHumans() }}</p>
                        <p class="text-muted small mb-0 mt-1">{{ \Carbon\Carbon::parse($lastVisitAt)->format('Y-m-d H:i') }}</p>
                    @else
                        <p class="mb-0 text-muted">{{ $isAr ? 'أول زيارة' : 'First visit' }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <strong><i class="bi bi-bag-check me-2"></i>{{ $isAr ? 'الطلبات السابقة' : 'Order history' }}</strong>
                </div>
                <div class="card-body p-0">
                    @if($orders->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-bag display-4 d-block mb-2"></i>
                            {{ $isAr ? 'لا توجد طلبات سابقة' : 'No orders yet' }}
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ $isAr ? 'رقم الطلب' : 'Order' }}</th>
                                        <th>{{ $isAr ? 'التاريخ' : 'Date' }}</th>
                                        <th>{{ $isAr ? 'المبلغ' : 'Total' }}</th>
                                        <th>{{ $isAr ? 'الحالة' : 'Status' }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                    <tr>
                                        <td>{{ $order->number }}</td>
                                        <td>{{ $order->created_at ? $order->created_at->format('Y-m-d H:i') : '—' }}</td>
                                        <td>{{ number_format((float) $order->total, 2) }} {{ $order->currency }}</td>
                                        <td><span class="badge bg-secondary">{{ $order->status }}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ storefront_url() }}" class="btn btn-outline-primary rounded-pill"><i class="bi bi-house me-1"></i>{{ $isAr ? 'العودة للمتجر' : 'Back to store' }}</a>
    </div>
</div>
@endsection
