<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'slug', 'name_ar', 'name_en', 'description_ar', 'description_en',
        'price', 'billing_interval', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function features(): HasMany
    {
        return $this->hasMany(PlanFeature::class);
    }

    public function getFeature(string $key): ?string
    {
        $f = $this->features()->where('feature_key', $key)->first();
        return $f?->feature_value;
    }

    public function getFeatureInt(string $key): int
    {
        $v = $this->getFeature($key);
        if ($v === null || $v === 'unlimited') {
            return PHP_INT_MAX;
        }
        return (int) $v;
    }

    public function getFeatureBool(string $key): bool
    {
        $v = strtolower((string) $this->getFeature($key));
        return in_array($v, ['yes', '1', 'true'], true);
    }

    public function name(string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return $locale === 'ar' ? $this->name_ar : $this->name_en;
    }
}
