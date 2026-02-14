<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id', 'product_variant_id', 'path', 'alt_ar', 'alt_en',
        'sort_order', 'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    /**
     * Public URL for the image (path is stored relative to storage/app/public).
     */
    public function getUrlAttribute(): string
    {
        return $this->path ? asset('storage/' . ltrim($this->path, '/')) : '';
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
