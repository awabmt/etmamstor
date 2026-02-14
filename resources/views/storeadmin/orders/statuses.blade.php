@extends('layouts.storeadmin')

@section('title', __('storeadmin.orders.statuses'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-orders-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-flag"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.orders.statuses') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'إضافة وتعديل حالات الطلب المخصصة لمتجرك' : 'Add and manage custom order statuses for your store' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('orders/statuses') }}" method="post">
        @csrf
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-list-ul"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'الحالات المخصصة' : 'Custom statuses' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'المفتاح بالإنجليزية (مثل: preparing أو on_hold). الاسم يظهر للعميل حسب اللغة.' : 'Key in English (e.g. preparing, on_hold). Name is shown to customer by language.' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="table-responsive">
                    <table class="table table-align-middle" id="statuses-table">
                        <thead>
                            <tr>
                                <th>{{ $isAr ? 'المفتاح' : 'Key' }}</th>
                                <th>{{ $isAr ? 'الاسم (عربي)' : 'Name (AR)' }}</th>
                                <th>{{ $isAr ? 'الاسم (إنجليزي)' : 'Name (EN)' }}</th>
                                <th>{{ $isAr ? 'اللون' : 'Color' }}</th>
                                <th width="60"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $statusList = old('statuses', $customStatuses); if (empty($statusList)) { $statusList = [['key' => '', 'name_ar' => '', 'name_en' => '', 'color' => '#6b7280']]; } @endphp
                            @foreach($statusList as $idx => $s)
                            <tr>
                                <td><input type="text" name="statuses[{{ $idx }}][key]" class="form-control form-control-sm" value="{{ $s['key'] ?? '' }}" placeholder="e.g. preparing" maxlength="50"></td>
                                <td><input type="text" name="statuses[{{ $idx }}][name_ar]" class="form-control form-control-sm" value="{{ $s['name_ar'] ?? '' }}" placeholder="{{ $isAr ? 'قيد التجهيز' : 'Preparing' }}" maxlength="100"></td>
                                <td><input type="text" name="statuses[{{ $idx }}][name_en]" class="form-control form-control-sm" value="{{ $s['name_en'] ?? '' }}" placeholder="Preparing" maxlength="100"></td>
                                <td><input type="text" name="statuses[{{ $idx }}][color]" class="form-control form-control-sm" value="{{ $s['color'] ?? '#6b7280' }}" placeholder="#6b7280" maxlength="20"></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-status-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            @endforeach
                            <tr id="status-row-template" class="d-none">
                                <td><input type="text" name="statuses[__i__][key]" class="form-control form-control-sm" placeholder="e.g. preparing" maxlength="50"></td>
                                <td><input type="text" name="statuses[__i__][name_ar]" class="form-control form-control-sm" maxlength="100"></td>
                                <td><input type="text" name="statuses[__i__][name_en]" class="form-control form-control-sm" maxlength="100"></td>
                                <td><input type="text" name="statuses[__i__][color]" class="form-control form-control-sm" value="#6b7280" maxlength="20"></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-status-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-status-row"><i class="bi bi-plus-lg me-1"></i>{{ $isAr ? 'إضافة حالة' : 'Add status' }}</button>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="bi bi-check2 me-2"></i>{{ __('storeadmin.save') }}</button>
            <a href="{{ storeadmin_url('orders') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ $isAr ? 'العودة للطلبات' : 'Back to orders' }}</a>
        </div>
    </form>
</div>

@push('styles') @include('storeadmin.orders.partials.pro-page-styles') @endpush
@push('scripts')
<script>
(function() {
    var tbody = document.querySelector('#statuses-table tbody');
    var template = document.getElementById('status-row-template');
    var idx = {{ count($statusList) }};
    document.getElementById('add-status-row').addEventListener('click', function() {
        var tr = template.cloneNode(true);
        tr.classList.remove('d-none');
        tr.removeAttribute('id');
        tr.innerHTML = tr.innerHTML.replace(/__i__/g, idx);
        tbody.insertBefore(tr, template);
        idx++;
    });
    tbody.addEventListener('click', function(e) {
        if (e.target.closest('.remove-status-row')) e.target.closest('tr').remove();
    });
})();
</script>
@endpush
@endsection
