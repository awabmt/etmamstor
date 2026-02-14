@extends('layouts.storefront')

@section('title', $page->title() . ' - ' . ($store->name ?? ''))

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ storefront_url() }}">{{ __('Home') }}</a></li><li class="breadcrumb-item active">{{ $page->title() }}</li></ol></nav>
    <article>
        <h1 class="text-primary mb-4">{{ $page->title() }}</h1>
        <div class="content prose">{!! $page->content() !!}</div>
    </article>
</div>
@endsection
