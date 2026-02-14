<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\StoreMembership;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class InventoryLowStockAlertJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $storeId
    ) {}

    public function handle(): void
    {
        $store = \App\Models\Store::find($this->storeId);
        if (! $store) {
            return;
        }

        $plan = $store->plan();
        if ($plan && ! $plan->getFeatureBool('inventory_alerts')) {
            return;
        }

        $products = Product::withoutGlobalScopes()
            ->where('store_id', $this->storeId)
            ->where('track_quantity', true)
            ->where(function ($q) {
                $q->whereColumn('quantity', '<=', 'low_stock_threshold')
                    ->orWhere(function ($q2) {
                        $q2->whereNull('low_stock_threshold')->where('quantity', '<=', 5);
                    });
            })
            ->get();

        if ($products->isEmpty()) {
            return;
        }

        $owners = StoreMembership::where('store_id', $this->storeId)
            ->where('role', 'owner')
            ->where('status', 'active')
            ->with('user')
            ->get();

        foreach ($owners as $m) {
            $user = $m->user;
            if ($user && $user->email) {
                try {
                    Mail::raw(
                        __('Low stock alert for :store. Products: :products', [
                            'store' => $store->name,
                            'products' => $products->map(fn ($p) => $p->name() . ' (qty: ' . $p->quantity . ')')->implode(', '),
                        ]),
                        function ($message) use ($user, $store) {
                            $message->to($user->email)->subject(__('Low stock alert') . ' - ' . $store->name);
                        }
                    );
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }
    }
}
