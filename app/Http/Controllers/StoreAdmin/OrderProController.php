<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderProController extends Controller
{
    private function getStore()
    {
        $store = tenancy()->getStore();
        if (! $store) {
            abort(404, __('Store not found.'));
        }
        return $store;
    }

    private function getOrdersSettings($store): array
    {
        return $store->settings['orders'] ?? [];
    }

    private function saveOrdersSettings($store, array $orders): void
    {
        $settings = $store->settings ?? [];
        $settings['orders'] = array_merge($this->getOrdersSettings($store), $orders);
        $store->settings = $settings;
        $store->save();
    }

    public function statuses()
    {
        $store = $this->getStore();
        $o = $this->getOrdersSettings($store);
        $customStatuses = $o['custom_statuses'] ?? [];
        return view('storeadmin.orders.statuses', compact('store', 'customStatuses'));
    }

    public function updateStatuses(Request $request)
    {
        $request->validate([
            'statuses' => 'nullable|array',
            'statuses.*.key' => 'required|string|max:50',
            'statuses.*.name_ar' => 'nullable|string|max:100',
            'statuses.*.name_en' => 'nullable|string|max:100',
            'statuses.*.color' => 'nullable|string|max:20',
        ]);
        $store = $this->getStore();
        $list = [];
        foreach ($request->input('statuses', []) as $s) {
            if (empty($s['key'])) { continue; }
            $list[] = [
                'key' => preg_replace('/[^a-z0-9_-]/', '', strtolower($s['key'])),
                'name_ar' => $s['name_ar'] ?? '',
                'name_en' => $s['name_en'] ?? '',
                'color' => $s['color'] ?? '#6b7280',
            ];
        }
        $this->saveOrdersSettings($store, ['custom_statuses' => $list]);
        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    public function bulkStatus()
    {
        $store = $this->getStore();
        $o = $this->getOrdersSettings($store);
        $statuses = $o['custom_statuses'] ?? [];
        return view('storeadmin.orders.bulk-status', compact('store', 'statuses'));
    }

    public function autoAssign()
    {
        $store = $this->getStore();
        $o = $this->getOrdersSettings($store);
        $rules = $o['auto_assign_rules'] ?? [];
        return view('storeadmin.orders.auto-assign', compact('store', 'rules'));
    }

    public function updateAutoAssign(Request $request)
    {
        $request->validate([
            'rules' => 'nullable|array',
            'rules.*.name' => 'nullable|string|max:100',
            'rules.*.assign_to' => 'nullable|string|max:100',
            'rules.*.when' => 'nullable|string|max:50',
            'rules.*.value' => 'nullable|string|max:255',
        ]);
        $store = $this->getStore();
        $list = [];
        foreach ($request->input('rules', []) as $r) {
            if (empty($r['assign_to'])) { continue; }
            $list[] = [
                'name' => $r['name'] ?? '',
                'assign_to' => $r['assign_to'],
                'when' => $r['when'] ?? 'product_contains',
                'value' => $r['value'] ?? '',
            ];
        }
        $this->saveOrdersSettings($store, ['auto_assign_rules' => $list]);
        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    public function invoices()
    {
        $store = $this->getStore();
        $o = $this->getOrdersSettings($store);
        $invoice = $o['invoice'] ?? [];
        return view('storeadmin.orders.invoices', compact('store', 'invoice'));
    }

    public function updateInvoices(Request $request)
    {
        $request->validate([
            'logo_url' => 'nullable|string|max:500',
            'footer_text' => 'nullable|string|max:500',
            'show_logo' => 'nullable|in:0,1',
            'show_tax_id' => 'nullable|in:0,1',
        ]);
        $store = $this->getStore();
        $invoice = [
            'logo_url' => $request->logo_url,
            'footer_text' => $request->footer_text,
            'show_logo' => (bool) $request->boolean('show_logo'),
            'show_tax_id' => (bool) $request->boolean('show_tax_id'),
        ];
        $this->saveOrdersSettings($store, ['invoice' => $invoice]);
        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    public function reservations()
    {
        $store = $this->getStore();
        $o = $this->getOrdersSettings($store);
        $reservations = $o['reservations'] ?? [];
        return view('storeadmin.orders.reservations', compact('store', 'reservations'));
    }

    public function updateReservations(Request $request)
    {
        $request->validate([
            'enabled' => 'nullable|in:0,1',
            'minutes' => 'nullable|integer|min:5|max:1440',
        ]);
        $store = $this->getStore();
        $this->saveOrdersSettings($store, [
            'reservations' => [
                'enabled' => (bool) $request->boolean('enabled'),
                'minutes' => (int) ($request->minutes ?: 30),
            ],
        ]);
        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    public function customFields()
    {
        $store = $this->getStore();
        $o = $this->getOrdersSettings($store);
        $customFields = $o['checkout_custom_fields'] ?? [];
        return view('storeadmin.orders.custom-fields', compact('store', 'customFields'));
    }

    public function updateCustomFields(Request $request)
    {
        $request->validate([
            'fields' => 'nullable|array',
            'fields.*.label_ar' => 'nullable|string|max:100',
            'fields.*.label_en' => 'nullable|string|max:100',
            'fields.*.type' => 'nullable|string|in:text,textarea,select,checkbox',
            'fields.*.required' => 'nullable|in:0,1',
        ]);
        $store = $this->getStore();
        $list = [];
        foreach ($request->input('fields', []) as $i => $f) {
            $list[] = [
                'label_ar' => $f['label_ar'] ?? '',
                'label_en' => $f['label_en'] ?? '',
                'type' => $f['type'] ?? 'text',
                'required' => (bool) ($f['required'] ?? false),
            ];
        }
        $this->saveOrdersSettings($store, ['checkout_custom_fields' => $list]);
        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    public function options()
    {
        $store = $this->getStore();
        $o = $this->getOrdersSettings($store);
        $options = $o['order_options'] ?? [];
        return view('storeadmin.orders.options', compact('store', 'options'));
    }

    public function updateOptions(Request $request)
    {
        $request->validate([
            'options' => 'nullable|array',
            'options.*.name_ar' => 'nullable|string|max:100',
            'options.*.name_en' => 'nullable|string|max:100',
            'options.*.price' => 'nullable|numeric|min:0',
            'options.*.enabled' => 'nullable|in:0,1',
        ]);
        $store = $this->getStore();
        $list = [];
        foreach ($request->input('options', []) as $opt) {
            $list[] = [
                'name_ar' => $opt['name_ar'] ?? '',
                'name_en' => $opt['name_en'] ?? '',
                'price' => (float) ($opt['price'] ?? 0),
                'enabled' => (bool) ($opt['enabled'] ?? true),
            ];
        }
        $this->saveOrdersSettings($store, ['order_options' => $list]);
        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    public function exportTemplates()
    {
        $store = $this->getStore();
        $o = $this->getOrdersSettings($store);
        $templates = $o['export_templates'] ?? [];
        return view('storeadmin.orders.export-templates', compact('store', 'templates'));
    }

    public function updateExportTemplates(Request $request)
    {
        $request->validate([
            'templates' => 'nullable|array',
            'templates.*.name' => 'nullable|string|max:100',
            'templates.*.columns' => 'nullable|array',
        ]);
        $store = $this->getStore();
        $list = [];
        foreach ($request->input('templates', []) as $t) {
            $list[] = [
                'name' => $t['name'] ?? 'Export',
                'columns' => is_array($t['columns'] ?? null) ? $t['columns'] : ['number', 'customer_name', 'total', 'status', 'created_at'],
            ];
        }
        $this->saveOrdersSettings($store, ['export_templates' => $list]);
        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    public function autoTags()
    {
        $store = $this->getStore();
        $o = $this->getOrdersSettings($store);
        $rules = $o['auto_tag_rules'] ?? [];
        return view('storeadmin.orders.auto-tags', compact('store', 'rules'));
    }

    public function updateAutoTags(Request $request)
    {
        $request->validate([
            'rules' => 'nullable|array',
            'rules.*.tag' => 'nullable|string|max:50',
            'rules.*.condition' => 'nullable|string|max:50',
            'rules.*.value' => 'nullable|string|max:255',
        ]);
        $store = $this->getStore();
        $list = [];
        foreach ($request->input('rules', []) as $r) {
            if (empty($r['tag'])) { continue; }
            $list[] = [
                'tag' => $r['tag'],
                'condition' => $r['condition'] ?? 'total_above',
                'value' => $r['value'] ?? '',
            ];
        }
        $this->saveOrdersSettings($store, ['auto_tag_rules' => $list]);
        return redirect()->back()->with('success', __('Saved successfully.'));
    }
}
