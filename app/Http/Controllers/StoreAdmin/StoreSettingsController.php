<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StoreSettingsController extends Controller
{
    public function identity()
    {
        $store = tenancy()->getStore();
        return view('storeadmin.settings.identity', compact('store'));
    }

    public function updateIdentity(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'logo' => 'nullable|string|max:500',
        ]);
        $store = tenancy()->getStore();
        $store->name = $request->name;
        $settings = $store->settings ?? [];
        $settings['description'] = $request->description;
        if ($request->filled('logo')) {
            $settings['logo'] = $request->logo;
        }
        $store->settings = $settings;
        $store->save();
        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    public function design()
    {
        $store = tenancy()->getStore();
        return view('storeadmin.store.design', compact('store'));
    }

    public function updateDesign(Request $request)
    {
        $request->validate([
            'primary_color' => 'nullable|string|max:20',
            'banner_image' => 'nullable|string|max:500',
        ]);
        $store = tenancy()->getStore();
        $settings = $store->settings ?? [];
        if ($request->filled('primary_color')) {
            $settings['primary_color'] = $request->primary_color;
        }
        if ($request->filled('banner_image')) {
            $settings['banner_image'] = $request->banner_image;
        }
        $store->settings = $settings;
        $store->save();
        return redirect()->back()->with('success', __('Saved successfully.'));
    }
}
