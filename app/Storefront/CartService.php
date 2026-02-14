<?php

namespace App\Storefront;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Tenancy\Tenancy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartService
{
    public function __construct(
        protected Tenancy $tenancy
    ) {}

    public function getCart(): ?Cart
    {
        $store = $this->tenancy->getStore();
        if (! $store) {
            return null;
        }

        if (Auth::check()) {
            $cart = Cart::withoutGlobalScopes()
                ->where('store_id', $store->id)
                ->where('user_id', Auth::id())
                ->where('status', Cart::STATUS_ACTIVE)
                ->with('items.product', 'items.productVariant')
                ->first();
        } else {
            $sessionId = session()->getId();
            $cart = Cart::withoutGlobalScopes()
                ->where('store_id', $store->id)
                ->where('session_id', $sessionId)
                ->where('status', Cart::STATUS_ACTIVE)
                ->with('items.product', 'items.productVariant')
                ->first();
        }

        return $cart;
    }

    public function getOrCreateCart(): Cart
    {
        $cart = $this->getCart();
        if ($cart) {
            return $cart;
        }

        $store = $this->tenancy->getStore();
        if (! $store) {
            throw new \RuntimeException('Store context required for cart.');
        }

        return DB::transaction(function () use ($store) {
            $cart = new Cart([
                'store_id' => $store->id,
                'user_id' => Auth::id(),
                'session_id' => Auth::check() ? null : session()->getId(),
                'status' => Cart::STATUS_ACTIVE,
            ]);
            $cart->save();
            return $cart;
        });
    }

    public function addItem(int $productId, int $quantity = 1, ?int $variantId = null): Cart
    {
        $cart = $this->getOrCreateCart();
        $product = Product::withoutGlobalScopes()->where('store_id', $cart->store_id)->findOrFail($productId);

        $price = $product->price;
        if ($variantId) {
            $variant = ProductVariant::where('product_id', $productId)->findOrFail($variantId);
            $price = $variant->price;
        }

        $existing = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->first();

        if ($existing) {
            $existing->quantity += $quantity;
            $existing->price_snapshot = $price;
            $existing->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'product_variant_id' => $variantId,
                'quantity' => $quantity,
                'price_snapshot' => $price,
            ]);
        }

        return $cart->fresh(['items.product', 'items.productVariant']);
    }

    public function updateQty(int $productId, int $quantity, ?int $variantId = null): Cart
    {
        $cart = $this->getCart();
        if (! $cart) {
            throw new \RuntimeException('No cart found.');
        }

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->firstOrFail();

        if ($quantity <= 0) {
            $item->delete();
        } else {
            $item->quantity = $quantity;
            $item->save();
        }

        return $cart->fresh(['items.product', 'items.productVariant']);
    }

    public function removeItem(int $productId, ?int $variantId = null): Cart
    {
        return $this->updateQty($productId, 0, $variantId);
    }

    public function mergeGuestCartIntoUser(int $userId): void
    {
        $store = $this->tenancy->getStore();
        if (! $store) {
            return;
        }

        $sessionId = session()->getId();
        $guestCart = Cart::withoutGlobalScopes()
            ->where('store_id', $store->id)
            ->where('session_id', $sessionId)
            ->where('status', Cart::STATUS_ACTIVE)
            ->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::withoutGlobalScopes()
            ->where('store_id', $store->id)
            ->where('user_id', $userId)
            ->where('status', Cart::STATUS_ACTIVE)
            ->first();

        if ($userCart && $userCart->id !== $guestCart->id) {
            foreach ($guestCart->items as $item) {
                $this->addItem($item->product_id, $item->quantity, $item->product_variant_id);
            }
            $guestCart->update(['status' => Cart::STATUS_CONVERTED]);
        } else {
            $guestCart->update(['user_id' => $userId, 'session_id' => null]);
        }
    }

    public function markAsConverted(Cart $cart): void
    {
        $cart->update(['status' => Cart::STATUS_CONVERTED]);
    }
}
