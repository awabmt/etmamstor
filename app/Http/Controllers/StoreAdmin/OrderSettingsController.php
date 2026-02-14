<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderSettingsController extends Controller
{
    public function index()
    {
        $store = tenancy()->getStore();
        if (! $store) {
            abort(404, __('Store not found.'));
        }
        $ordersSettings = $store->settings['orders'] ?? [];
        return view('storeadmin.orders.settings', compact('store', 'ordersSettings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'order_number_prefix' => 'nullable|string|max:20',
            'default_status' => 'nullable|string|in:pending,confirmed,processing,shipped,delivered,cancelled',
            'send_email_on_new_order' => 'nullable|in:0,1',
            'require_phone' => 'nullable|in:0,1',
            'allow_guest_checkout' => 'nullable|in:0,1',
            'order_notes_placeholder' => 'nullable|string|max:200',
        ]);

        $store = tenancy()->getStore();
        if (! $store) {
            abort(404, __('Store not found.'));
        }

        $settings = $store->settings ?? [];
        $orders = $settings['orders'] ?? [];
        $orders['number_prefix'] = $request->filled('order_number_prefix')
            ? trim($request->order_number_prefix)
            : null;
        $orders['default_status'] = $request->filled('default_status')
            ? $request->default_status
            : 'pending';
        $orders['send_email_on_new_order'] = (bool) $request->boolean('send_email_on_new_order');
        $orders['require_phone'] = (bool) $request->boolean('require_phone');
        $orders['allow_guest_checkout'] = (bool) $request->boolean('allow_guest_checkout');
        $orders['notes_placeholder'] = $request->filled('order_notes_placeholder')
            ? trim($request->order_notes_placeholder)
            : null;

        $settings['orders'] = $orders;
        $store->settings = $settings;
        $store->save();

        return redirect()->back()->with('success', __('Saved successfully.'));
    }
}
