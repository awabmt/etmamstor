<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $store = tenancy()->getStore();
        if (! $store) {
            abort(404, __('Store not found.'));
        }
        $query = Order::withoutGlobalScopes()->where('store_id', $store->id)->with('items');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $orders = $query->latest()->paginate(20);
        return view('storeadmin.orders.index', compact('store', 'orders'));
    }

    public function show(Order $order)
    {
        $store = tenancy()->getStore();
        if (! $store || $order->store_id != $store->id) {
            abort(404, __('Order not found.'));
        }
        $order->load('items.product', 'payments');
        $orderSettings = $store->settings['orders'] ?? [];
        $customStatuses = $orderSettings['custom_statuses'] ?? [];
        $defaultStatuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
        $statusKeys = array_unique(array_merge(
            $defaultStatuses,
            array_column($customStatuses, 'key')
        ));
        $statusKeys = array_values(array_filter($statusKeys));
        return view('storeadmin.orders.show', compact('order', 'store', 'statusKeys', 'customStatuses'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $store = tenancy()->getStore();
        if (! $store || $order->store_id != $store->id) {
            abort(404, __('Order not found.'));
        }
        $orderSettings = $store->settings['orders'] ?? [];
        $customStatuses = $orderSettings['custom_statuses'] ?? [];
        $defaultStatuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
        $allowed = array_unique(array_merge(
            $defaultStatuses,
            array_column($customStatuses, 'key')
        ));
        $request->validate([
            'status' => ['required', 'string', 'max:30', Rule::in($allowed)],
        ]);
        $order->update(['status' => $request->status]);
        return redirect()->back()->with('success', __('Status updated successfully.'));
    }
}
