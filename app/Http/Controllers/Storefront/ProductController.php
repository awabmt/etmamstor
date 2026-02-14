<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qry) use ($q) {
                $qry->where('name_ar', 'like', "%{$q}%")
                    ->orWhere('name_en', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        $store = tenancy()->getStore();
        $products = $query->with('images')->latest()->paginate(24);
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('storefront.products', compact('store', 'products', 'categories'));
    }

    public function show(Product $product)
    {
        if (! $product->is_active) {
            abort(404);
        }
        $store = tenancy()->getStore();
        $product->load('images', 'variants', 'category');
        return view('storefront.product', compact('store', 'product'));
    }
}
