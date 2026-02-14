@extends('layouts.storeadmin')

@section('title', __('storeadmin.orders.auto_tags'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-orders-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-tags"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.orders.auto_tags') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'وسوم تُضاف تلقائياً للطلب عند تحقق شرط (مثل: إجمالي أعلى من، طريقة دفع، منتج معيّن)' : 'Tags added automatically to orders when a condition is met (e.g. total above, payment method, specific product)' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('orders/auto-tags') }}" method="post">
        @csrf
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-diagram-3"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'قواعد الوسوم التلقائية' : 'Auto-tag rules' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'عند تطابق الشرط يُضاف الوسم للطلب لتسهيل التصفية والتقارير.' : 'When the condition matches, the tag is added to the order for filtering and reports.' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="table-responsive">
                    <table class="table table-align-middle" id="tags-table">
                        <thead>
                            <tr>
                                <th>{{ $isAr ? 'الوسم' : 'Tag' }}</th>
                                <th>{{ $isAr ? 'الشرط' : 'Condition' }}</th>
                                <th>{{ $isAr ? 'القيمة' : 'Value' }}</th>
                                <th width="60"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(old('rules', $rules) as $idx => $r)
                            <tr>
                                <td><input type="text" name="rules[{{ $idx }}][tag]" class="form-control form-control-sm" value="{{ $r['tag'] ?? '' }}" placeholder="{{ $isAr ? 'vip أو جملة' : 'vip or wholesale' }}" maxlength="50"></td>
                                <td>
                                    <select name="rules[{{ $idx }}][condition]" class="form-select form-select-sm">
                                        <option value="total_above" {{ ($r['condition'] ?? '') === 'total_above' ? 'selected' : '' }}>{{ $isAr ? 'الإجمالي أكبر من' : 'Total above' }}</option>
                                        <option value="total_below" {{ ($r['condition'] ?? '') === 'total_below' ? 'selected' : '' }}>{{ $isAr ? 'الإجمالي أقل من' : 'Total below' }}</option>
                                        <option value="payment_method" {{ ($r['condition'] ?? '') === 'payment_method' ? 'selected' : '' }}>{{ $isAr ? 'طريقة الدفع' : 'Payment method' }}</option>
                                        <option value="product_contains" {{ ($r['condition'] ?? '') === 'product_contains' ? 'selected' : '' }}>{{ $isAr ? 'المنتج يحتوي' : 'Product contains' }}</option>
                                    </select>
                                </td>
                                <td><input type="text" name="rules[{{ $idx }}][value]" class="form-control form-control-sm" value="{{ $r['value'] ?? '' }}" placeholder="{{ $isAr ? 'مبلغ أو نص' : 'Amount or text' }}" maxlength="255"></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-tag-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            @endforeach
                            <tr id="tag-row-template" class="d-none">
                                <td><input type="text" name="rules[__i__][tag]" class="form-control form-control-sm" maxlength="50"></td>
                                <td>
                                    <select name="rules[__i__][condition]" class="form-select form-select-sm">
                                        <option value="total_above">{{ $isAr ? 'الإجمالي أكبر من' : 'Total above' }}</option>
                                        <option value="total_below">{{ $isAr ? 'الإجمالي أقل من' : 'Total below' }}</option>
                                        <option value="payment_method">{{ $isAr ? 'طريقة الدفع' : 'Payment method' }}</option>
                                        <option value="product_contains">{{ $isAr ? 'المنتج يحتوي' : 'Product contains' }}</option>
                                    </select>
                                </td>
                                <td><input type="text" name="rules[__i__][value]" class="form-control form-control-sm" maxlength="255"></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-tag-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-tag-row"><i class="bi bi-plus-lg me-1"></i>{{ $isAr ? 'إضافة قاعدة' : 'Add rule' }}</button>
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
    var tbody = document.querySelector('#tags-table tbody');
    var template = document.getElementById('tag-row-template');
    var idx = {{ count(old('rules', $rules)) }};
    document.getElementById('add-tag-row').addEventListener('click', function() {
        var tr = template.cloneNode(true);
        tr.classList.remove('d-none');
        tr.removeAttribute('id');
        tr.innerHTML = tr.innerHTML.replace(/__i__/g, idx);
        tbody.insertBefore(tr, template);
        idx++;
    });
    tbody.addEventListener('click', function(e) {
        if (e.target.closest('.remove-tag-row')) e.target.closest('tr').remove();
    });
})();
</script>
@endpush
@endsection
