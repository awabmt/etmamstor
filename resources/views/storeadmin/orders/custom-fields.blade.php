@extends('layouts.storeadmin')

@section('title', __('storeadmin.orders.custom_fields'))

@section('content')
@php
    $isAr = app()->getLocale() === 'ar';
    $typeOptions = [
        'text' => $isAr ? 'نص' : 'Text',
        'textarea' => $isAr ? 'نص طويل' : 'Textarea',
        'select' => $isAr ? 'قائمة' : 'Select',
        'checkbox' => $isAr ? 'مربع اختيار' : 'Checkbox',
    ];
    $subtitle = $isAr ? 'إضافة حقول مخصصة في صفحة إتمام الطلب (مثل: رقم الهوية، تعليمات التوصيل)' : 'Add custom fields at checkout (e.g. ID number, delivery instructions)';
    $labelAr = $isAr ? 'التسمية (عربي)' : 'Label (AR)';
    $labelEn = $isAr ? 'التسمية (إنجليزي)' : 'Label (EN)';
@endphp

<div class="sa-orders-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-input-cursor-text"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.orders.custom_fields') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $subtitle }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('orders/custom-fields') }}" method="post">
        @csrf
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-list-check"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'الحقول المخصصة' : 'Custom fields' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'يظهر الحقل للعميل عند إتمام الطلب حسب لغة المتجر.' : 'Field label is shown to customer at checkout based on store language.' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="table-responsive">
                    <table class="table table-align-middle" id="fields-table">
                        <thead>
                            <tr>
                                <th>{{ $labelAr }}</th>
                                <th>{{ $labelEn }}</th>
                                <th>{{ $isAr ? 'النوع' : 'Type' }}</th>
                                <th>{{ $isAr ? 'إلزامي' : 'Required' }}</th>
                                <th width="60"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(old('fields', $customFields) as $idx => $f)
                            <tr>
                                <td><input type="text" name="fields[{{ $idx }}][label_ar]" class="form-control form-control-sm" value="{{ $f['label_ar'] ?? '' }}" maxlength="100"></td>
                                <td><input type="text" name="fields[{{ $idx }}][label_en]" class="form-control form-control-sm" value="{{ $f['label_en'] ?? '' }}" maxlength="100"></td>
                                <td>
                                    <select name="fields[{{ $idx }}][type]" class="form-select form-select-sm">
                                        @foreach($typeOptions as $v => $l)
                                            @php $sel = ($f['type'] ?? 'text') === $v ? 'selected' : ''; @endphp
                                            <option value="{{ $v }}" {{ $sel }}>{{ $l }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                @php $reqChecked = !empty($f['required']) ? 'checked' : ''; @endphp
                                <td><div class="form-check"><input class="form-check-input" type="checkbox" name="fields[{{ $idx }}][required]" value="1" {{ $reqChecked }}></div></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-field-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            @endforeach
                            <tr id="field-row-template" class="d-none">
                                <td><input type="text" name="fields[__i__][label_ar]" class="form-control form-control-sm" maxlength="100"></td>
                                <td><input type="text" name="fields[__i__][label_en]" class="form-control form-control-sm" maxlength="100"></td>
                                <td>
                                    <select name="fields[__i__][type]" class="form-select form-select-sm">
                                        <option value="text">{{ $isAr ? 'نص' : 'Text' }}</option>
                                        <option value="textarea">{{ $isAr ? 'نص طويل' : 'Textarea' }}</option>
                                        <option value="select">{{ $isAr ? 'قائمة' : 'Select' }}</option>
                                        <option value="checkbox">{{ $isAr ? 'مربع اختيار' : 'Checkbox' }}</option>
                                    </select>
                                </td>
                                <td><div class="form-check"><input class="form-check-input" type="checkbox" name="fields[__i__][required]" value="1"></div></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-field-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-field-row"><i class="bi bi-plus-lg me-1"></i>{{ $isAr ? 'إضافة حقل' : 'Add field' }}</button>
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
    var tbody = document.querySelector('#fields-table tbody');
    var template = document.getElementById('field-row-template');
    var idx = {{ count(old('fields', $customFields)) }};
    document.getElementById('add-field-row').addEventListener('click', function() {
        var tr = template.cloneNode(true);
        tr.classList.remove('d-none');
        tr.removeAttribute('id');
        tr.innerHTML = tr.innerHTML.replace(/__i__/g, idx);
        tbody.insertBefore(tr, template);
        idx++;
    });
    tbody.addEventListener('click', function(e) {
        if (e.target.closest('.remove-field-row')) e.target.closest('tr').remove();
    });
})();
</script>
@endpush
@endsection
