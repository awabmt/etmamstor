<?php

namespace App\Tenancy;

use App\Models\Store;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToStore
{
    public static function bootBelongsToStore(): void
    {
        static::addGlobalScope('store', function (Builder $builder) {
            $storeId = tenancy()->getStoreId();
            if ($storeId !== null) {
                $builder->where($builder->getModel()->getTable() . '.store_id', $storeId);
            }
        });

        static::creating(function (Model $model) {
            if ($model->store_id === null && tenancy()->getStoreId() !== null) {
                $model->store_id = tenancy()->getStoreId();
            }
        });
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function getStoreIdColumn(): string
    {
        return 'store_id';
    }
}
