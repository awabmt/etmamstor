@extends('layouts.storefront')

@section('title', __('Products') . ' - ' . ($store->name ?? ''))

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ storefront_url() }}">{{ __('Home') }}</a></li><li class="breadcrumb-item active">{{ __('Products') }}</li></ol></nav>
    <h1 class="text-primary mb-2">{{ __('Products') }}</h1>
    <p class="text-secondary mb-4">{{ app()->getLocale() === 'ar' ? 'استعرض تشكيلتنا من المنتجات واختر ما يناسبك.' : 'Browse our product range and find what suits you.' }}</p>
    <form action="{{ storefront_url('products') }}" method="get" class="row g-2 mb-4">
        <div class="col-md-4"><input type="text" name="q" class="form-control" placeholder="{{ __('Search') }}" value="{{ request('q') }}"></div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">{{ __('Categories') }}</option>
                @foreach($categories as $c)<option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>{{ $c->name() }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">{{ __('Search') }}</button></div>
    </form>
    <div class="row g-4">
        @forelse($products as $p)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card h-100 border-0 shadow-sm">
                <a href="{{ storefront_url('products/' . $p->slug) }}" class="text-decoration-none text-dark">
                    <div class="img-wrap">
                        @if($p->primaryImage())<img src="{{ $p->primaryImage()->url }}" alt="{{ $p->name() }}">@else<div class="bg-light d-flex align-items-center justify-content-center" style="height:100%"><span class="text-muted">-</span></div>@endif
                    </div>
                    <div class="card-body"><h6 class="card-title small">{{ $p->name() }}</h6><p class="mb-0 fw-bold text-primary">{{ number_format($p->price, 2) }} {{ $store->currency }}</p></div>
                </a>
                <div class="card-footer bg-transparent border-0">
                    <form action="{{ storefront_url('cart/add') }}" method="post">@csrf<input type="hidden" name="product_id" value="{{ $p->id }}"><input type="hidden" name="quantity" value="1"><button type="submit" class="btn btn-sm btn-accent">{{ __('Add to Cart') }}</button></form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">{{ app()->getLocale() === 'ar' ? 'لا توجد منتجات' : 'No products.' }}</div>
        @endforelse
    </div>
    <div class="d-flex justify-content-center mt-4">{{ $products->withQueryString()->links() }}</div>
</div>
@endsection
