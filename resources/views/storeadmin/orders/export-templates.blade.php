@extends('layouts.storeadmin')

@section('title', __('storeadmin.orders.export_templates'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-orders-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-file-earmark-spreadsheet"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.orders.export_templates') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'قوالب جاهزة لتصدير الطلبات (CSV/Excel) مع أعمدة محددة مسبقاً' : 'Predefined templates for exporting orders (CSV/Excel) with chosen columns' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('orders/export-templates') }}" method="post">
        @csrf
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-collection"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'القوالب' : 'Templates' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'كل قالب له اسم وقائمة أعمدة. اختر الأعمدة التي تريد تصديرها مع كل قالب.' : 'Each template has a name and column list. Choose which columns to export with each template.' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                @php
                    $allColumns = ['number', 'customer_name', 'customer_email', 'customer_phone', 'total', 'status', 'payment_method', 'created_at', 'notes'];
                    $columnLabels = [
                        'number' => ['ar' => 'رقم الطلب', 'en' => 'Order number'],
                        'customer_name' => ['ar' => 'اسم العميل', 'en' => 'Customer name'],
                        'customer_email' => ['ar' => 'البريد الإلكتروني', 'en' => 'Customer email'],
                        'customer_phone' => ['ar' => 'جوال العميل', 'en' => 'Customer phone'],
                        'total' => ['ar' => 'الإجمالي', 'en' => 'Total'],
                        'status' => ['ar' => 'الحالة', 'en' => 'Status'],
                        'payment_method' => ['ar' => 'طريقة الدفع', 'en' => 'Payment method'],
                        'created_at' => ['ar' => 'تاريخ الطلب', 'en' => 'Order date'],
                        'notes' => ['ar' => 'ملاحظات', 'en' => 'Notes'],
                    ];
                    $templates = old('templates', $templates ?? []);
                    if (empty($templates)) { $templates = [['name' => $isAr ? 'افتراضي' : 'Default', 'columns' => ['number', 'customer_name', 'total', 'status', 'created_at']]]; }
                    $columnLabelsForJs = collect($columnLabels)->mapWithKeys(fn($v, $k) => [$k => $v[$isAr ? 'ar' : 'en']])->all();
                @endphp
                <div id="templates-container">
                    @foreach($templates as $idx => $t)
                    <div class="sa-card border mb-3 p-3 template-block">
                        <div class="row g-2 align-items-center mb-2">
                            <div class="col-md-4">
                                <label class="form-label small mb-0">{{ $isAr ? 'اسم القالب' : 'Template name' }}</label>
                                <input type="text" name="templates[{{ $idx }}][name]" class="form-control form-control-sm" value="{{ $t['name'] ?? 'Export' }}" maxlength="100">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small mb-0">{{ $isAr ? 'الأعمدة' : 'Columns' }}</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($allColumns as $col)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="templates[{{ $idx }}][columns][]" value="{{ $col }}" id="t{{ $idx }}_{{ $col }}" {{ in_array($col, $t['columns'] ?? []) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="t{{ $idx }}_{{ $col }}">{{ $columnLabels[$col][$isAr ? 'ar' : 'en'] }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-template-block">{{ $isAr ? 'حذف القالب' : 'Remove template' }}</button>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm" id="add-template-block"><i class="bi bi-plus-lg me-1"></i>{{ $isAr ? 'إضافة قالب' : 'Add template' }}</button>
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
    var allCols = @json($allColumns);
    var columnLabels = @json($columnLabelsForJs);
    var isAr = {{ $isAr ? 'true' : 'false' }};
    var labelTemplateName = isAr ? 'اسم القالب' : 'Template name';
    var labelColumns = isAr ? 'الأعمدة' : 'Columns';
    var labelRemove = isAr ? 'حذف القالب' : 'Remove template';
    var defaultName = isAr ? 'تصدير' : 'Export';
    var container = document.getElementById('templates-container');
    var idx = {{ count($templates) }};
    document.getElementById('add-template-block').addEventListener('click', function() {
        var block = document.createElement('div');
        block.className = 'sa-card border mb-3 p-3 template-block';
        var colsHtml = allCols.map(function(c) {
            var label = columnLabels[c] || c;
            return '<div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="templates[' + idx + '][columns][]" value="' + c + '" id="t' + idx + '_' + c + '"><label class="form-check-label small" for="t' + idx + '_' + c + '">' + label + '</label></div>';
        }).join('');
        block.innerHTML = '<div class="row g-2 align-items-center mb-2"><div class="col-md-4"><label class="form-label small mb-0">' + labelTemplateName + '</label><input type="text" name="templates[' + idx + '][name]" class="form-control form-control-sm" value="' + defaultName + '" maxlength="100"></div><div class="col-md-8"><label class="form-label small mb-0">' + labelColumns + '</label><div class="d-flex flex-wrap gap-2">' + colsHtml + '</div></div></div><button type="button" class="btn btn-sm btn-outline-danger remove-template-block">' + labelRemove + '</button>';
        container.appendChild(block);
        idx++;
    });
    container.addEventListener('click', function(e) {
        if (e.target.closest('.remove-template-block')) e.target.closest('.template-block').remove();
    });
})();
</script>
@endpush
@endsection
