<?php

namespace App\Models;

use App\Tenancy\BelongsToStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use BelongsToStore;

    protected $fillable = [
        'store_id', 'category_id', 'name_ar', 'name_en', 'slug',
        'description_ar', 'description_en', 'sku', 'barcode', 'price', 'compare_at_price',
        'quantity', 'low_stock_threshold', 'track_quantity', 'allow_backorder',
        'is_active', 'has_variants',
        'meta_title_ar', 'meta_title_en', 'meta_description_ar', 'meta_description_en',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'track_quantity' => 'boolean',
        'allow_backorder' => 'boolean',
        'is_active' => 'boolean',
        'has_variants' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Product $model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name_en ?: $model->name_ar);
            }
            $model->slug = $model->ensureUniqueSlugForStore();
        });
    }

    /**
     * Ensure slug is unique within the same store (avoids duplicate key on products_store_id_slug_unique).
     */
    protected function ensureUniqueSlugForStore(): string
    {
        $storeId = $this->store_id;
        $slug = $this->slug;
        if (! $storeId || ! $slug) {
            return $slug ?: 'product';
        }
        $base = $slug;
        $n = 1;
        while (true) {
            $exists = self::withoutGlobalScopes()
                ->where('store_id', $storeId)
                ->where('slug', $slug)
                ->exists();
            if (! $exists) {
                return $slug;
            }
            $n++;
            $slug = $base . '-' . $n;
        }
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage(): ?ProductImage
    {
        return $this->images()->where('is_primary', true)->first()
            ?? $this->images()->orderBy('sort_order')->first();
    }

    public function name(string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return $locale === 'ar' ? $this->name_ar : $this->name_en;
    }

    public function getTotalQuantityAttribute(): int
    {
        if ($this->has_variants) {
            return $this->variants->sum('quantity');
        }
        return $this->quantity;
    }

    public function isLowStock(): bool
    {
        $threshold = $this->low_stock_threshold ?? 0;
        return $threshold > 0 && $this->total_quantity <= $threshold;
    }
}
