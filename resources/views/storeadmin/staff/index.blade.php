@extends('layouts.storeadmin')

@section('title', __('storeadmin.staff.manage'))

@section('content')
<h1 class="text-primary mb-4">{{ __('storeadmin.staff.manage') }}</h1>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>{{ __('Name') }}</th><th>{{ app()->getLocale() === 'ar' ? 'البريد' : 'Email' }}</th><th>{{ app()->getLocale() === 'ar' ? 'الدور' : 'Role' }}</th></tr></thead>
            <tbody>
                @forelse($memberships as $m)
                <tr>
                    <td>{{ $m->user->name ?? '-' }}</td>
                    <td>{{ $m->user->email ?? '-' }}</td>
                    <td><span class="badge bg-secondary">{{ $m->role }}</span></td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted">{{ app()->getLocale() === 'ar' ? 'لا موظفين' : 'No staff.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
