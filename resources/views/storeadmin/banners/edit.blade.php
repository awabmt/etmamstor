@extends('layouts.storeadmin')

@section('title', app()->getLocale() === 'ar' ? 'تعديل بانر' : 'Edit banner')

@section('content')
<h1 class="text-primary mb-4">{{ app()->getLocale() === 'ar' ? 'تعديل بانر' : 'Edit banner' }}</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('storeadmin.banners.update', $banner) }}" method="post">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان (عربي)' : 'Title (Arabic)' }}</label><input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', $banner->title_ar) }}"></div>
                <div class="col-md-6 mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'العنوان (إنجليزي)' : 'Title (English)' }}</label><input type="text" name="title_en" class="form-control" value="{{ old('title_en', $banner->title_en) }}"></div>
            </div>
            <div class="mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'صورة (مسار)' : 'Image (path)' }}</label><input type="text" name="image" class="form-control" value="{{ old('image', $banner->image) }}" required></div>
            <div class="mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'الرابط' : 'Link' }}</label><input type="url" name="link" class="form-control" value="{{ old('link', $banner->link) }}"></div>
            <div class="mb-3"><label class="form-label">{{ app()->getLocale() === 'ar' ? 'الترتيب' : 'Sort order' }}</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $banner->sort_order) }}"></div>
            <div class="mb-3 form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="active" {{ old('is_active', $banner->is_active) ? 'checked' : '' }}><label class="form-check-label" for="active">{{ app()->getLocale() === 'ar' ? 'نشط' : 'Active' }}</label></div>
            <button type="submit" class="btn btn-accent">{{ app()->getLocale() === 'ar' ? 'حفظ' : 'Save' }}</button>
            <a href="{{ $sa('banners.index') }}" class="btn btn-outline-secondary">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</a>
        </form>
    </div>
</div>
@endsection
