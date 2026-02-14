<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Billing\PlanGate;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $store = tenancy()->getStore();
        $banners = Banner::where('store_id', $store->id)->orderBy('sort_order')->paginate(20);
        return view('storeadmin.banners.index', compact('banners'));
    }

    public function create()
    {
        $store = tenancy()->getStore();
        if (! PlanGate::forStore($store)->canCreateBanner()) {
            return redirect()->route('storeadmin.banners.index')->with('error', __('Plan limit reached.'));
        }
        return view('storeadmin.banners.create');
    }

    public function store(Request $request)
    {
        $store = tenancy()->getStore();
        if (! PlanGate::forStore($store)->canCreateBanner()) {
            return redirect()->back()->with('error', __('Plan limit reached.'));
        }
        $request->validate([
            'title_ar' => 'nullable|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'subtitle_ar' => 'nullable|string|max:255',
            'subtitle_en' => 'nullable|string|max:255',
            'image' => 'required|string|max:500',
            'link' => 'nullable|string|max:500',
            'link_text_ar' => 'nullable|string|max:100',
            'link_text_en' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
        $data = $request->only([
            'title_ar', 'title_en', 'subtitle_ar', 'subtitle_en', 'image', 'link', 'link_text_ar', 'link_text_en', 'sort_order', 'is_active'
        ]);
        $data['store_id'] = $store->id;
        $data['is_active'] = $request->boolean('is_active', true);
        Banner::create($data);
        \App\Models\StoreUsage::syncCounts($store->id);
        return redirect()->route('storeadmin.banners.index')->with('success', __('Banner created.'));
    }

    public function edit(Banner $banner)
    {
        $store = tenancy()->getStore();
        if ($banner->store_id !== $store->id) {
            abort(404);
        }
        return view('storeadmin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $store = tenancy()->getStore();
        if ($banner->store_id !== $store->id) {
            abort(404);
        }
        $request->validate([
            'title_ar' => 'nullable|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'subtitle_ar' => 'nullable|string|max:255',
            'subtitle_en' => 'nullable|string|max:255',
            'image' => 'required|string|max:500',
            'link' => 'nullable|string|max:500',
            'link_text_ar' => 'nullable|string|max:100',
            'link_text_en' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
        $banner->update($request->only([
            'title_ar', 'title_en', 'subtitle_ar', 'subtitle_en', 'image', 'link', 'link_text_ar', 'link_text_en', 'sort_order', 'is_active'
        ]) + ['is_active' => $request->boolean('is_active', true)]);
        return redirect()->route('storeadmin.banners.index')->with('success', __('Banner updated.'));
    }

    public function destroy(Banner $banner)
    {
        $store = tenancy()->getStore();
        if ($banner->store_id !== $store->id) {
            abort(404);
        }
        $banner->delete();
        \App\Models\StoreUsage::syncCounts($store->id);
        return redirect()->route('storeadmin.banners.index')->with('success', __('Banner deleted.'));
    }
}
