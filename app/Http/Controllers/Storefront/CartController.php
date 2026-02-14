<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Storefront\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cart
    ) {}

    public function index()
    {
        $store = tenancy()->getStore();
        $cart = $this->cart->getCart();
        return view('storefront.cart', compact('store', 'cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'nullable|integer|min:1',
            'variant_id' => 'nullable|integer',
        ]);
        $this->cart->addItem(
            (int) $request->product_id,
            (int) ($request->quantity ?? 1),
            $request->variant_id ? (int) $request->variant_id : null
        );
        if ($request->expectsJson()) {
            $cart = $this->cart->getCart();
            return response()->json([
                'success' => true,
                'message' => __('Added to cart.'),
                'cart_count' => $cart ? $cart->item_count : 0,
            ]);
        }
        return redirect(storefront_url('cart'))->with('success', __('Added to cart.'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:0',
            'variant_id' => 'nullable|integer',
        ]);
        $this->cart->updateQty(
            (int) $request->product_id,
            (int) $request->quantity,
            $request->variant_id ? (int) $request->variant_id : null
        );
        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect(storefront_url('cart'))->with('success', __('Cart updated.'));
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'variant_id' => 'nullable|integer',
        ]);
        $this->cart->removeItem(
            (int) $request->product_id,
            $request->variant_id ? (int) $request->variant_id : null
        );
        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect(storefront_url('cart'))->with('success', __('Item removed.'));
    }
}
