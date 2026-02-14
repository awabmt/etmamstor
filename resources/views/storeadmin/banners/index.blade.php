@extends('layouts.storeadmin')

@section('title', __('Banners'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="text-primary mb-0">{{ __('Banners') }}</h1>
    <a href="{{ $sa('banners.create') }}" class="btn btn-accent">{{ app()->getLocale() === 'ar' ? 'إضافة بانر' : 'Add banner' }}</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>{{ app()->getLocale() === 'ar' ? 'العنوان' : 'Title' }}</th><th>{{ app()->getLocale() === 'ar' ? 'الرابط' : 'Link' }}</th><th>{{ app()->getLocale() === 'ar' ? 'الترتيب' : 'Order' }}</th><th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th><th></th></tr></thead>
            <tbody>
                @forelse($banners as $b)
                <tr>
                    <td>{{ $b->title_ar ?? $b->title_en ?? '-' }}</td>
                    <td>{{ $b->link ?: '-' }}</td>
                    <td>{{ $b->sort_order }}</td>
                    <td>@if($b->is_active)<span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</span>@else<span class="badge bg-secondary">{{ app()->getLocale() === 'ar' ? 'معطل' : 'Inactive' }}</span>@endif</td>
                    <td>
                        <a href="{{ $sa('banners.edit', ['banner' => $b]) }}" class="btn btn-sm btn-outline-primary me-1">{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</a>
                        <form action="{{ $sa('banners.destroy', ['banner' => $b]) }}" method="post" class="d-inline" onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'حذف؟' : 'Delete?' }}');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger">{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}</button></form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">{{ app()->getLocale() === 'ar' ? 'لا بانرات' : 'No banners.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $banners->links() }}</div>
@endsection
