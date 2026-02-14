@extends('layouts.storeadmin')

@section('title', __('storeadmin.orders.options'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="sa-orders-pro">
    <div class="sa-welcome mb-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="sa-page-icon-wrap"><i class="bi bi-toggles"></i></div>
            <div>
                <h1 class="sa-page-title mb-1">{{ __('storeadmin.orders.options') }}</h1>
                <p class="sa-page-subtitle mb-0">{{ $isAr ? 'خيارات إضافية عند الطلب مثل تغليف هدية أو وقت توصيل مفضّل' : 'Extra options at checkout such as gift wrap or preferred delivery time' }}</p>
            </div>
        </div>
    </div>

    <form action="{{ storeadmin_url('orders/options') }}" method="post">
        @csrf
        <div class="sa-card sa-settings-card mb-4">
            <div class="sa-settings-card-header">
                <i class="bi bi-plus-circle"></i>
                <div>
                    <h2 class="sa-settings-card-title">{{ $isAr ? 'خيارات الطلب' : 'Order options' }}</h2>
                    <p class="sa-settings-card-desc">{{ $isAr ? 'كل خيار يمكن أن يكون له سعر إضافي. الاسم يظهر حسب لغة المتجر.' : 'Each option can have an extra price. Name is shown by store language.' }}</p>
                </div>
            </div>
            <div class="sa-settings-card-body">
                <div class="table-responsive">
                    <table class="table table-align-middle" id="options-table">
                        <thead>
                            <tr>
                                <th>{{ $isAr ? 'الاسم (عربي)' : 'Name (AR)' }}</th>
                                <th>{{ $isAr ? 'الاسم (إنجليزي)' : 'Name (EN)' }}</th>
                                <th>{{ $isAr ? 'السعر الإضافي' : 'Extra price' }}</th>
                                <th>{{ $isAr ? 'مفعّل' : 'Enabled' }}</th>
                                <th width="60"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(old('options', $options) as $idx => $opt)
                            <tr>
                                <td><input type="text" name="options[{{ $idx }}][name_ar]" class="form-control form-control-sm" value="{{ $opt['name_ar'] ?? '' }}" placeholder="{{ $isAr ? 'تغليف هدية' : 'Gift wrap' }}" maxlength="100"></td>
                                <td><input type="text" name="options[{{ $idx }}][name_en]" class="form-control form-control-sm" value="{{ $opt['name_en'] ?? '' }}" placeholder="Gift wrap" maxlength="100"></td>
                                <td><input type="number" name="options[{{ $idx }}][price]" class="form-control form-control-sm" step="0.01" min="0" value="{{ $opt['price'] ?? 0 }}" placeholder="0"></td>
                                <td><div class="form-check"><input class="form-check-input" type="checkbox" name="options[{{ $idx }}][enabled]" value="1" {{ ($opt['enabled'] ?? true) ? 'checked' : '' }></div></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-option-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            @endforeach
                            <tr id="option-row-template" class="d-none">
                                <td><input type="text" name="options[__i__][name_ar]" class="form-control form-control-sm" maxlength="100"></td>
                                <td><input type="text" name="options[__i__][name_en]" class="form-control form-control-sm" maxlength="100"></td>
                                <td><input type="number" name="options[__i__][price]" class="form-control form-control-sm" step="0.01" min="0" value="0"></td>
                                <td><div class="form-check"><input class="form-check-input" type="checkbox" name="options[__i__][enabled]" value="1" checked></div></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-option-row"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-option-row"><i class="bi bi-plus-lg me-1"></i>{{ $isAr ? 'إضافة خيار' : 'Add option' }}</button>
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
    var tbody = document.querySelector('#options-table tbody');
    var template = document.getElementById('option-row-template');
    var idx = {{ count(old('options', $options)) }};
    document.getElementById('add-option-row').addEventListener('click', function() {
        var tr = template.cloneNode(true);
        tr.classList.remove('d-none');
        tr.removeAttribute('id');
        tr.innerHTML = tr.innerHTML.replace(/__i__/g, idx);
        tbody.insertBefore(tr, template);
        idx++;
    });
    tbody.addEventListener('click', function(e) {
        if (e.target.closest('.remove-option-row')) e.target.closest('tr').remove();
    });
})();
</script>
@endpush
@endsection
