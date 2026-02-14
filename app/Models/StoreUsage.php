<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class StoreUsage extends Model
{
    protected $table = 'store_usage';

    protected $fillable = [
        'store_id', 'period',
        'products_count', 'staff_count', 'orders_this_month', 'sales_this_month',
        'coupons_count', 'banners_count',
    ];

    protected $casts = [
        'sales_this_month' => 'decimal:2',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public static function currentPeriod(): string
    {
        return now()->format('Y-m');
    }

    public static function getOrCreateForStore(int $storeId): self
    {
        $period = self::currentPeriod();
        $usage = self::firstOrCreate(
            ['store_id' => $storeId, 'period' => $period],
            [
                'products_count' => 0,
                'staff_count' => 0,
                'orders_this_month' => 0,
                'sales_this_month' => 0,
                'coupons_count' => 0,
                'banners_count' => 0,
            ]
        );
        if ($usage->wasRecentlyCreated) {
            self::syncCounts($storeId, $usage);
        }
        return $usage;
    }

    public static function syncCounts(int $storeId, ?self $usage = null): void
    {
        $usage = $usage ?? self::getOrCreateForStore($storeId);
        $period = $usage->period;
        [$year, $month] = explode('-', $period);

        $usage->products_count = Product::withoutGlobalScopes()->where('store_id', $storeId)->count();
        $usage->staff_count = StoreMembership::where('store_id', $storeId)->whereIn('role', ['owner', 'admin', 'staff', 'marketer'])->where('status', 'active')->count();
        $usage->orders_this_month = Order::withoutGlobalScopes()
            ->where('store_id', $storeId)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count();
        $usage->sales_this_month = Order::withoutGlobalScopes()
            ->where('store_id', $storeId)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->whereNotIn('status', ['cancelled'])
            ->sum('total');
        $usage->coupons_count = Coupon::withoutGlobalScopes()->where('store_id', $storeId)->count();
        $usage->banners_count = Banner::withoutGlobalScopes()->where('store_id', $storeId)->count();
        $usage->save();
    }
}
