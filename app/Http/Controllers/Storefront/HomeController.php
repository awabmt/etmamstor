<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Storefront\StoreLaunchController;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\StorePage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $store = tenancy()->getStore();
        if (! $store->hasLaunchCompleted()) {
            return app(StoreLaunchController::class)->index();
        }
        $banners = Banner::where('store_id', $store->id)->where('is_active', true)->orderBy('sort_order')->get();
        $categories = Category::where('store_id', $store->id)->where('is_active', true)->whereNull('parent_id')->orderBy('sort_order')->take(8)->get();
        $featuredProducts = Product::with('images')->where('store_id', $store->id)->where('is_active', true)->latest()->take(12)->get();
        return view('storefront.home', compact('store', 'banners', 'categories', 'featuredProducts'));
    }

    public function categories()
    {
        $store = tenancy()->getStore();
        $categories = Category::where('store_id', $store->id)->where('is_active', true)->whereNull('parent_id')->orderBy('sort_order')->get();
        return view('storefront.categories', compact('store', 'categories'));
    }

    public function page(StorePage $page)
    {
        $store = tenancy()->getStore();
        if ($page->store_id !== $store->id || ! $page->is_active) {
            abort(404);
        }
        return view('storefront.page', compact('store', 'page'));
    }

    public function about()
    {
        $store = tenancy()->getStore();
        return view('storefront.about', compact('store'));
    }

    public function contact()
    {
        $store = tenancy()->getStore();
        return view('storefront.contact', compact('store'));
    }
}
