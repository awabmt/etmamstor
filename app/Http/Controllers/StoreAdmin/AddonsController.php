<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddonsController extends Controller
{
    /**
     * List available add-ons and current store's active add-ons.
     */
    public function index(): View
    {
        $store = tenancy()->getStore();
        $addons = config('addons.addons', []);
        $active = $store ? $store->getActiveAddons() : [];
        $fromPlan = [];
        if ($store) {
            $plan = $store->plan();
            $included = $plan ? $plan->getFeature('included_addons') : null;
            if ($included !== null && $included !== '') {
                $fromPlan = array_map('trim', explode(',', (string) $included));
                $fromPlan = array_filter($fromPlan);
            }
        }

        $isAr = app()->getLocale() === 'ar';
        $title = $isAr ? 'متجر الإضافات' : 'Add-ons Store';

        return view('storeadmin.addons.index', compact('store', 'addons', 'active', 'fromPlan', 'title', 'isAr'));
    }

    /**
     * Activate an add-on for the current store (stored in settings; payment flow can be added later).
     * Restricted to owner/admin for safety.
     */
    public function activate(Request $request): RedirectResponse
    {
        $slug = $request->validate(['slug' => 'required|string|max:64'])['slug'];
        $addons = config('addons.addons', []);
        if (! isset($addons[$slug])) {
            return redirect()->back()->with('error', __('addons.invalid'));
        }

        $store = tenancy()->getStore();
        if (! $store) {
            return redirect()->back()->with('error', __('addons.store_required'));
        }

        $store->activateAddon($slug);

        return redirect()->back()->with('success', __('addons.activated'));
    }

    /**
     * Deactivate an add-on (removes from store settings).
     */
    public function deactivate(Request $request): RedirectResponse
    {
        $slug = $request->validate(['slug' => 'required|string|max:64'])['slug'];
        $store = tenancy()->getStore();
        if (! $store) {
            return redirect()->back()->with('error', __('addons.store_required'));
        }

        $store->deactivateAddon($slug);

        return redirect()->back()->with('success', __('addons.deactivated'));
    }
}
