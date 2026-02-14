@extends('layouts.storefront')

@section('title', $product->name() . ' - ' . ($store->name ?? ''))

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ storefront_url() }}">{{ __('Home') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ storefront_url('products') }}">{{ __('Products') }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name() }}</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="product-gallery rounded-3 overflow-hidden bg-light position-relative" style="aspect-ratio:1">
                @if($product->images->isNotEmpty())
                    <div id="productMainImage" class="w-100 h-100 position-relative">
                        <img src="{{ $product->primaryImage()->url }}" alt="{{ $product->name() }}" class="w-100 h-100 object-fit-cover" id="mainProductImg">
                    </div>
                    @if($product->images->count() > 1)
                    <div class="d-flex gap-2 mt-2 flex-wrap">
                        @foreach($product->images as $img)
                        <button type="button" class="product-thumb border rounded p-0 overflow-hidden {{ $loop->first ? 'border-primary border-2' : '' }}" style="width:56px;height:56px;" data-src="{{ $img->url }}">
                            <img src="{{ $img->url }}" alt="" class="w-100 h-100 object-fit-cover">
                        </button>
                        @endforeach
                    </div>
                    @endif
                @else
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">{{ __('Products') }}</div>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <h1 class="h2 text-primary mb-2">{{ $product->name() }}</h1>
            <p class="fs-4 fw-bold text-accent mb-4">{{ number_format($product->price, 2) }} {{ $store->currency }}</p>
            @if($product->sku)<p class="text-muted small mb-2">{{ __('SKU') }}: {{ $product->sku }}</p>@endif
            @if($product->description_ar || $product->description_en)
            <div class="mb-4">
                <h6 class="text-primary mb-2">{{ app()->getLocale() === 'ar' ? 'الوصف' : 'Description' }}</h6>
                <div class="text-secondary">{{ $product->description_ar ?? $product->description_en }}</div>
            </div>
            @endif
            <form action="{{ storefront_url('cart/add') }}" method="post" class="card border-0 shadow-sm p-4">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="row g-3 align-items-end">
                    <div class="col-auto">
                        <label for="qty" class="form-label mb-0">{{ __('Quantity') }}</label>
                        <input type="number" name="quantity" id="qty" value="1" min="1" class="form-control" style="width:90px">
                    </div>
                    @if($product->has_variants && $product->variants->isNotEmpty())
                    <div class="col-12 col-md">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الخيار' : 'Variant' }}</label>
                        <select name="variant_id" class="form-select">
                            @foreach($product->variants as $v)<option value="{{ $v->id }}">{{ $v->name }} - {{ number_format($v->price, 2) }} {{ $store->currency }}</option>@endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-12 col-md-auto">
                        <button type="submit" class="btn btn-accent btn-lg w-100">{{ __('Add to Cart') }}</button>
                    </div>
                </div>
            </form>
            <div class="mt-4 pt-3 border-top">
                <p class="small text-muted mb-0"><i class="bi bi-truck me-1"></i> {{ app()->getLocale() === 'ar' ? 'توصيل سريع لجميع المناطق' : 'Fast delivery to all regions' }}</p>
                <p class="small text-muted mb-0"><i class="bi bi-shield-check me-1"></i> {{ app()->getLocale() === 'ar' ? 'ضمان الجودة والاستبدال' : 'Quality guarantee and exchange' }}</p>
            </div>
        </div>
    </div>
</div>
@if($product->images->count() > 1)
@push('scripts')
<script>
document.querySelectorAll('.product-thumb').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var src = this.getAttribute('data-src');
        if (src) {
            document.getElementById('mainProductImg').src = src;
            document.querySelectorAll('.product-thumb').forEach(function(b) { b.classList.remove('border-primary', 'border-2'); });
            this.classList.add('border-primary', 'border-2');
        }
    });
});
</script>
@endpush
@endif
@endsection
