<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Billing\PlanGate;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $store = tenancy()->getStore();
        $query = Product::where('store_id', $store->id);
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qry) use ($q) {
                $qry->where('name_ar', 'like', "%{$q}%")->orWhere('name_en', 'like', "%{$q}%")->orWhere('sku', 'like', "%{$q}%");
            });
        }
        $products = $query->with('images')->latest()->paginate(20);
        return view('storeadmin.products.index', compact('products'));
    }

    public function create()
    {
        $store = tenancy()->getStore();
        if (! PlanGate::forStore($store)->canCreateProduct()) {
            return redirect()->route('storeadmin.products.index')->with('error', __('Plan limit reached.') . ' ' . __('Upgrade Plan'));
        }
        $categories = Category::where('store_id', $store->id)->orderBy('sort_order')->get();
        return view('storeadmin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $store = tenancy()->getStore();
        if (! PlanGate::forStore($store)->canCreateProduct()) {
            return redirect()->back()->with('error', __('Plan limit reached.'));
        }
        $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'sku' => 'nullable|string|max:50',
            'barcode' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'compare_at_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'track_quantity' => 'boolean',
            'allow_backorder' => 'boolean',
            'is_active' => 'boolean',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);
        $data = $request->only([
            'name_ar', 'name_en', 'description_ar', 'description_en', 'category_id', 'sku', 'barcode',
            'price', 'compare_at_price', 'quantity', 'low_stock_threshold', 'track_quantity', 'allow_backorder', 'is_active'
        ]);
        $data['store_id'] = $store->id;
        $data['slug'] = $request->slug ?: Str::slug($request->name_en ?: $request->name_ar);
        $data['track_quantity'] = $request->boolean('track_quantity', true);
        $data['allow_backorder'] = $request->boolean('allow_backorder', false);
        $data['is_active'] = $request->boolean('is_active', true);
        $product = Product::withoutGlobalScopes()->create($data);

        if ($request->hasFile('images')) {
            $dir = 'product-images/' . $store->id;
            foreach ($request->file('images') as $index => $file) {
                if (! $file->isValid()) {
                    continue;
                }
                $path = $file->store($dir, 'public');
                $product->images()->create([
                    'path' => $path,
                    'sort_order' => $index,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        \App\Models\StoreUsage::syncCounts($store->id);
        return redirect()->route('storeadmin.products.index')->with('success', __('Product created.'));
    }

    public function edit(Product $product)
    {
        $store = tenancy()->getStore();
        if ($product->store_id !== $store->id) {
            abort(404);
        }
        $product->load('variants', 'images');
        $categories = Category::where('store_id', $store->id)->orderBy('sort_order')->get();
        return view('storeadmin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $store = tenancy()->getStore();
        if ($product->store_id !== $store->id) {
            abort(404);
        }
        $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'sku' => 'nullable|string|max:50',
            'barcode' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'compare_at_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'track_quantity' => 'boolean',
            'allow_backorder' => 'boolean',
            'is_active' => 'boolean',
        ]);
        $data = $request->only([
            'name_ar', 'name_en', 'description_ar', 'description_en', 'category_id', 'sku', 'barcode',
            'price', 'compare_at_price', 'quantity', 'low_stock_threshold', 'track_quantity', 'allow_backorder', 'is_active'
        ]);
        $data['slug'] = $request->slug ?: Str::slug($request->name_en ?: $request->name_ar);
        $data['track_quantity'] = $request->boolean('track_quantity', true);
        $data['allow_backorder'] = $request->boolean('allow_backorder', false);
        $data['is_active'] = $request->boolean('is_active', true);
        $product->update($data);
        return redirect()->route('storeadmin.products.index')->with('success', __('Product updated.'));
    }

    public function destroy(Product $product)
    {
        $store = tenancy()->getStore();
        if ($product->store_id !== $store->id) {
            abort(404);
        }
        $product->delete();
        \App\Models\StoreUsage::syncCounts($store->id);
        return redirect()->route('storeadmin.products.index')->with('success', __('Product deleted.'));
    }
}
