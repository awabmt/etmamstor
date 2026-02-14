<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductProController extends Controller
{
    private function getStore()
    {
        $store = tenancy()->getStore();
        if (! $store) {
            abort(404, __('Store not found.'));
        }
        return $store;
    }

    private function getProductsSettings($store): array
    {
        return $store->settings['products'] ?? [];
    }

    private function saveProductsSettings($store, array $products): void
    {
        $settings = $store->settings ?? [];
        $settings['products'] = array_merge($this->getProductsSettings($store), $products);
        $store->settings = $settings;
        $store->save();
    }

    public function settings()
    {
        $store = $this->getStore();
        $p = $this->getProductsSettings($store);
        return view('storeadmin.products.settings', compact('store', 'p'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'decimal_places' => 'nullable|integer|min:0|max:4',
            'show_sku' => 'nullable|in:0,1',
            'show_barcode' => 'nullable|in:0,1',
            'products_per_page' => 'nullable|integer|min:6|max:48',
        ]);
        $store = $this->getStore();
        $this->saveProductsSettings($store, [
            'decimal_places' => (int) ($request->decimal_places ?? 2),
            'show_sku' => (bool) $request->boolean('show_sku'),
            'show_barcode' => (bool) $request->boolean('show_barcode'),
            'products_per_page' => (int) ($request->products_per_page ?? 24),
        ]);
        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    public function categories()
    {
        $store = $this->getStore();
        $categories = Category::withoutGlobalScopes()->where('store_id', $store->id)
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name_ar')
            ->get();
        return view('storeadmin.products.categories', compact('store', 'categories'));
    }

    public function editor()
    {
        $store = $this->getStore();
        $p = $this->getProductsSettings($store);
        $editor = $p['editor'] ?? [];
        return view('storeadmin.products.editor', compact('store', 'editor'));
    }

    public function updateEditor(Request $request)
    {
        $request->validate([
            'rich_text_default' => 'nullable|in:0,1',
            'image_max_width' => 'nullable|integer|min:400|max:2000',
            'image_quality' => 'nullable|integer|min:50|max:100',
        ]);
        $store = $this->getStore();
        $settings = $this->getProductsSettings($store);
        $settings['editor'] = [
            'rich_text_default' => (bool) $request->boolean('rich_text_default'),
            'image_max_width' => (int) ($request->image_max_width ?: 1200),
            'image_quality' => (int) ($request->image_quality ?: 85),
        ];
        $this->saveProductsSettings($store, $settings);
        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    public function inventory()
    {
        $store = $this->getStore();
        $p = $this->getProductsSettings($store);
        $inv = $p['inventory'] ?? [];
        $lowStockThreshold = (int) ($inv['low_stock_threshold'] ?? 5);
        $lowStockProducts = Product::withoutGlobalScopes()
            ->where('store_id', $store->id)
            ->where('track_quantity', true)
            ->whereRaw('quantity <= COALESCE(NULLIF(low_stock_threshold, 0), ?)', [$lowStockThreshold])
            ->orderBy('quantity')
            ->limit(20)
            ->get();
        return view('storeadmin.products.inventory', compact('store', 'inv', 'lowStockProducts'));
    }

    public function updateInventory(Request $request)
    {
        $request->validate([
            'low_stock_threshold' => 'nullable|integer|min:0|max:999',
            'allow_backorder_default' => 'nullable|in:0,1',
            'track_quantity_default' => 'nullable|in:0,1',
        ]);
        $store = $this->getStore();
        $settings = $this->getProductsSettings($store);
        $settings['inventory'] = [
            'low_stock_threshold' => (int) ($request->low_stock_threshold ?? 5),
            'allow_backorder_default' => (bool) $request->boolean('allow_backorder_default'),
            'track_quantity_default' => (bool) $request->boolean('track_quantity_default'),
        ];
        $this->saveProductsSettings($store, $settings);
        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    public function transfer()
    {
        $store = $this->getStore();
        return view('storeadmin.products.transfer', compact('store'));
    }

    public function multiMarket()
    {
        $store = $this->getStore();
        return view('storeadmin.products.multi-market', compact('store'));
    }

    public function preorder()
    {
        $store = $this->getStore();
        $p = $this->getProductsSettings($store);
        return view('storeadmin.products.preorder', compact('store', 'p'));
    }

    public function restrictions()
    {
        $store = $this->getStore();
        $p = $this->getProductsSettings($store);
        return view('storeadmin.products.restrictions', compact('store', 'p'));
    }

    public function count()
    {
        $store = $this->getStore();
        return view('storeadmin.products.count', compact('store'));
    }

    public function importPlatforms()
    {
        $store = $this->getStore();
        return view('storeadmin.products.import-platforms', compact('store'));
    }

    public function importExport()
    {
        $store = $this->getStore();
        return view('storeadmin.products.import-export', compact('store'));
    }

    public function exportTemplates()
    {
        $store = $this->getStore();
        $p = $this->getProductsSettings($store);
        $templates = $p['export_templates'] ?? [];
        return view('storeadmin.products.export-templates', compact('store', 'templates'));
    }

    public function branches()
    {
        $store = $this->getStore();
        return view('storeadmin.products.branches', compact('store'));
    }

    public function retail()
    {
        $store = $this->getStore();
        return view('storeadmin.products.retail', compact('store'));
    }
}
