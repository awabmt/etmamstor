@extends('layouts.storeadmin')

@section('title', __('storeadmin.orders.auto_assign'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-orders-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-person-gear"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.orders.auto_assign') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'قواعد إسناد الطلبات تلقائياً إلى موظف أو قسم حسب المنتج أو الشروط' : 'Rules to auto-assign orders to a staff member or department by product or conditions' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('orders/auto-assign') }}" method="post">
        @csrf
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-diagram-3"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'قواعد الإسناد' : 'Assignment rules' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'عند تطابق الشرط يُسنَد الطلب إلى الشخص أو القسم المحدد.' : 'When the condition matches, the order is assigned to the specified person or department.' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="table-responsive">
                    <table class="table table-align-middle" id="rules-table">
                        <thead>
                            <tr>
                                <th>{{ $isAr ? 'اسم القاعدة' : 'Rule name' }}</th>
                                <th>{{ $isAr ? 'الإسناد إلى' : 'Assign to' }}</th>
                                <th>{{ $isAr ? 'الشرط' : 'When' }}</th>
                                <th>{{ $isAr ? 'القيمة' : 'Value' }}</th>
                                <th width="60"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(old('rules', $rules) as $idx => $r)
                            <tr>
                                <td><input type="text" name="rules[{{ $idx }}][name]" class="form-control form-control-sm" value="{{ $r['name'] ?? '' }}" placeholder="{{ $isAr ? 'مثال: طلبات الجملة' : 'e.g. Wholesale orders' }}" maxlength="100"></td>
                                <td><input type="text" name="rules[{{ $idx }}][assign_to]" class="form-control form-control-sm" value="{{ $r['assign_to'] ?? '' }}" placeholder="{{ $isAr ? 'اسم الموظف أو القسم' : 'Staff or department name' }}" maxlength="100"></td>
                                <td>
                                    <select name="rules[{{ $idx }}][when]" class="form-select form-select-sm">
                                        <option value="product_contains" {{ ($r['when'] ?? '') === 'product_contains' ? 'selected' : '' }}>{{ $isAr ? 'المنتج يحتوي' : 'Product contains' }}</option>
                                        <option value="total_above" {{ ($r['when'] ?? '') === 'total_above' ? 'selected' : '' }}>{{ $isAr ? 'المجموع أكبر من' : 'Total above' }}</option>
                                        <option value="payment_method" {{ ($r['when'] ?? '') === 'payment_method' ? 'selected' : '' }}>{{ $isAr ? 'طريقة الدفع' : 'Payment method' }}</option>
                                    </select>
                                </td>
                                <td><input type="text" name="rules[{{ $idx }}][value]" class="form-control form-control-sm" value="{{ $r['value'] ?? '' }}" placeholder="{{ $isAr ? 'نص أو رقم' : 'Text or number' }}" maxlength="255"></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-rule-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            @endforeach
                            <tr id="rule-row-template" class="d-none">
                                <td><input type="text" name="rules[__i__][name]" class="form-control form-control-sm" maxlength="100"></td>
                                <td><input type="text" name="rules[__i__][assign_to]" class="form-control form-control-sm" maxlength="100"></td>
                                <td>
                                    <select name="rules[__i__][when]" class="form-select form-select-sm">
                                        <option value="product_contains">{{ $isAr ? 'المنتج يحتوي' : 'Product contains' }}</option>
                                        <option value="total_above">{{ $isAr ? 'المجموع أكبر من' : 'Total above' }}</option>
                                        <option value="payment_method">{{ $isAr ? 'طريقة الدفع' : 'Payment method' }}</option>
                                    </select>
                                </td>
                                <td><input type="text" name="rules[__i__][value]" class="form-control form-control-sm" maxlength="255"></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-rule-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-rule-row"><i class="bi bi-plus-lg me-1"></i>{{ $isAr ? 'إضافة قاعدة' : 'Add rule' }}</button>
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
    var tbody = document.querySelector('#rules-table tbody');
    var template = document.getElementById('rule-row-template');
    var idx = {{ count(old('rules', $rules)) }};
    document.getElementById('add-rule-row').addEventListener('click', function() {
        var tr = template.cloneNode(true);
        tr.classList.remove('d-none');
        tr.removeAttribute('id');
        tr.innerHTML = tr.innerHTML.replace(/__i__/g, idx);
        tbody.insertBefore(tr, template);
        idx++;
    });
    tbody.addEventListener('click', function(e) {
        if (e.target.closest('.remove-rule-row')) e.target.closest('tr').remove();
    });
})();
</script>
@endpush
@endsection
