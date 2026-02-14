<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\StoreMembership;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $memberships = StoreMembership::where('user_id', auth()->id())
            ->where('status', 'active')
            ->with('store')
            ->get()
            ->filter(fn ($m) => $m->store !== null);
        if ($memberships->isEmpty()) {
            return redirect()->route('platform.onboarding.welcome');
        }
        return view('platform.dashboard', compact('memberships'));
    }

    public function stores()
    {
        $memberships = StoreMembership::where('user_id', auth()->id())
            ->where('status', 'active')
            ->with('store')
            ->get()
            ->filter(fn ($m) => $m->store !== null);
        if ($memberships->isEmpty()) {
            return redirect()->route('platform.onboarding.welcome');
        }
        return view('platform.stores', compact('memberships'));
    }

    /** إيقاف المتجر (تحت الصيانة) — للمالك فقط */
    public function pauseStore(Request $request, Store $store)
    {
        $this->authorizeStoreOwner($store);
        $store->update(['is_active' => false]);
        $msg = app()->getLocale() === 'ar' ? 'تم إيقاف المتجر. الزوار سيرون صفحة تحت الصيانة.' : 'Store paused. Visitors will see an under-maintenance page.';
        return redirect()->route('platform.dashboard')->with('success', $msg);
    }

    /** تفعيل المتجر مرة أخرى — للمالك فقط */
    public function unpauseStore(Request $request, Store $store)
    {
        $this->authorizeStoreOwner($store);
        $store->update(['is_active' => true]);
        $msg = app()->getLocale() === 'ar' ? 'تم تفعيل المتجر.' : 'Store is now active.';
        return redirect()->route('platform.dashboard')->with('success', $msg);
    }

    /** حذف المتجر — للمالك فقط، ولا يُسمح إلا إذا كان المتجر موقوفاً */
    public function deleteStore(Request $request, Store $store)
    {
        $this->authorizeStoreOwner($store);
        if ($store->is_active) {
            $msg = app()->getLocale() === 'ar' ? 'يجب إيقاف المتجر أولاً قبل الحذف.' : 'You must pause the store before deleting it.';
            return redirect()->route('platform.dashboard')->with('error', $msg);
        }
        $store->delete();
        $msg = app()->getLocale() === 'ar' ? 'تم حذف المتجر.' : 'Store has been deleted.';
        return redirect()->route('platform.dashboard')->with('success', $msg);
    }

    private function authorizeStoreOwner(Store $store): void
    {
        $m = StoreMembership::where('store_id', $store->id)
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->first();
        if (! $m || $m->role !== StoreMembership::ROLE_OWNER) {
            abort(403, __('You do not have permission to perform this action.'));
        }
    }
}
