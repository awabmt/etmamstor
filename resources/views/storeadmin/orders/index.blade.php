@extends('layouts.storeadmin')

@section('title', __('Orders'))

@section('content')
<h1 class="text-primary mb-4">{{ __('Orders') }}</h1>
<form action="{{ $sa('orders.index') }}" method="get" class="row g-2 mb-4">
    <div class="col-md-3"><select name="status" class="form-select"><option value="">{{ app()->getLocale() === 'ar' ? 'كل الحالات' : 'All statuses' }}</option><option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option><option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option><option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option><option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option><option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option></select></div>
    <div class="col-md-2"><button type="submit" class="btn btn-primary">{{ __('Search') }}</button></div>
</form>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>{{ app()->getLocale() === 'ar' ? 'الرقم' : 'Number' }}</th><th>{{ app()->getLocale() === 'ar' ? 'العميل' : 'Customer' }}</th><th>{{ __('Total') }}</th><th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th><th>{{ app()->getLocale() === 'ar' ? 'التاريخ' : 'Date' }}</th><th></th></tr></thead>
            <tbody>
                @forelse($orders as $o)
                <tr>
                    <td>{{ $o->number }}</td>
                    <td>{{ $o->customer_name }}<br><small class="text-muted">{{ $o->customer_email }}</small></td>
                    <td>{{ number_format($o->total, 2) }}</td>
                    <td><span class="badge bg-secondary">{{ $o->status }}</span></td>
                    <td>{{ $o->created_at ? $o->created_at->format('Y-m-d H:i') : '—' }}</td>
                    <td><a href="{{ $sa('orders.show', ['order' => $o->id]) }}" class="btn btn-sm btn-outline-primary">{{ app()->getLocale() === 'ar' ? 'عرض' : 'View' }}</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">{{ app()->getLocale() === 'ar' ? 'لا طلبات' : 'No orders.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->withQueryString()->links() }}</div>
@endsection
