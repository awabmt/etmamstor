<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Storefront\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cart
    ) {}

    public function index()
    {
        $cart = $this->cart->getCart();
        if (! $cart || $cart->items->isEmpty()) {
            return redirect(storefront_url())->with('error', __('Your cart is empty.'));
        }
        $store = tenancy()->getStore();
        return view('storefront.checkout', compact('store', 'cart'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'nullable|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:cod',
        ]);

        $cart = $this->cart->getCart();
        if (! $cart || $cart->items->isEmpty()) {
            return redirect(storefront_url())->with('error', __('Your cart is empty.'));
        }

        $store = tenancy()->getStore();

        DB::transaction(function () use ($request, $cart, $store) {
            $order = Order::withoutGlobalScopes()->create([
                'store_id' => $store->id,
                'user_id' => Auth::id(),
                'number' => Order::generateNumber(),
                'status' => 'pending',
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'billing_address' => $request->shipping_address,
                'subtotal' => $cart->subtotal,
                'shipping_amount' => 0,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'total' => $cart->subtotal,
                'currency' => $store->currency,
                'payment_method' => 'cod',
                'payment_status' => 'pending',
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name' => $item->product->name(),
                    'variant_name' => $item->productVariant?->name,
                    'sku' => $item->product->sku ?? $item->productVariant?->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->price_snapshot,
                    'total' => $item->quantity * $item->price_snapshot,
                ]);
            }

            OrderPayment::create([
                'order_id' => $order->id,
                'amount' => $order->total,
                'method' => 'cod',
                'status' => 'pending',
            ]);

            $this->cart->markAsConverted($cart);
        });

        return redirect(storefront_url())->with('success', __('Order placed successfully.'));
    }
}
