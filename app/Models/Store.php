<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class Store extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'language', 'currency', 'country', 'phone', 'address',
        'settings', 'onboarding_data', 'theme_config', 'is_active',
    ];

    protected $casts = [
        'settings' => 'array',
        'onboarding_data' => 'array',
        'theme_config' => 'array',
        'is_active' => 'boolean',
    ];

    public function domains(): HasMany
    {
        return $this->hasMany(StoreDomain::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(StoreMembership::class);
    }

    public function users(): HasManyThrough
    {
        return $this->hasManyThrough(User::class, StoreMembership::class, 'store_id', 'id', 'id', 'user_id');
    }

    public function subscription(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Subscription::class)->ofMany(['id' => 'max'], fn ($q) => $q->where('status', 'active'));
    }

    public function plan(): ?Plan
    {
        try {
            $sub = $this->subscription;
            return $sub?->plan;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getDefaultDomainAttribute(): string
    {
        $platformDomain = config('app.platform_domain', 'etmamstore.com');
        return $this->slug . '.' . $platformDomain;
    }

    public function getStorefrontUrlAttribute(): string
    {
        return 'https://' . $this->default_domain;
    }

    public function trans(string $key, array $replace = []): string
    {
        $locale = $this->language ?? App::getLocale();
        return __($key, $replace, $locale);
    }

    /** Active add-ons (from store settings + plan-included add-ons when subscription is active). Safe when no subscription/plan. */
    public function getActiveAddons(): array
    {
        $settings = $this->settings ?? [];
        $addons = $settings['addons'] ?? [];
        $fromSettings = is_array($addons) ? array_keys(array_filter($addons)) : [];

        $fromPlan = [];
        try {
            $plan = $this->plan();
            if ($plan) {
                $included = $plan->getFeature('included_addons');
                if ($included !== null && $included !== '') {
                    $fromPlan = array_map('trim', explode(',', (string) $included));
                    $fromPlan = array_filter($fromPlan);
                }
            }
        } catch (\Throwable $e) {
            // If subscription/plan fails, rely only on settings add-ons
        }

        return array_values(array_unique(array_merge($fromPlan, $fromSettings)));
    }

    public function hasAddon(string $slug): bool
    {
        return in_array($slug, $this->getActiveAddons(), true);
    }

    /**
     * Check if store has add-on by reading settings directly from DB (for placeholder pages).
     * Use this when the in-memory store might be stale after activate/deactivate.
     */
    public static function hasStoreAddon(int $storeId, string $slug): bool
    {
        $raw = DB::table('stores')->where('id', $storeId)->value('settings');
        if ($raw === null) {
            return false;
        }
        $settings = is_string($raw) ? json_decode($raw, true) : (is_array($raw) ? $raw : []);
        $addons = $settings['addons'] ?? [];
        return is_array($addons) && ! empty($addons[$slug]);
    }

    public function activateAddon(string $slug): void
    {
        $current = $this->getSettingsArray();
        $addons = $current['addons'] ?? [];
        if (! is_array($addons)) {
            $addons = [];
        }
        $addons[$slug] = true;
        $this->persistSettings(array_merge($current, ['addons' => $addons]));
    }

    /** Remove add-on from store settings. Persists to DB so cancel/resubscribe works. */
    public function deactivateAddon(string $slug): void
    {
        $current = $this->getSettingsArray();
        $addons = $current['addons'] ?? [];
        if (is_array($addons)) {
            unset($addons[$slug]);
            $this->persistSettings(array_merge($current, ['addons' => $addons]));
        }
    }

    /** Get settings as a new array (no reference to model attribute). */
    private function getSettingsArray(): array
    {
        $s = $this->settings ?? [];
        return is_array($s) ? $s : [];
    }

    /** Persist settings to DB so Laravel dirty-check / JSON cast cannot skip the update. */
    private function persistSettings(array $settings): void
    {
        static::withoutGlobalScopes()->where('id', $this->id)->update([
            'settings' => json_encode($settings),
        ]);
        $this->refresh();
    }

    /** Whether store has completed the launch (تدشين المتجر) wizard. */
    public function hasLaunchCompleted(): bool
    {
        $settings = $this->settings ?? [];
        return ! empty($settings['launch_completed']);
    }

    /** Mark store launch as completed and persist. */
    public function setLaunchCompleted(): void
    {
        $current = $this->getSettingsArray();
        $this->persistSettings(array_merge($current, ['launch_completed' => true]));
    }

    /** Get launch wizard data from settings for the تدشين المتجر UI. */
    public function getLaunchData(): array
    {
        $s = $this->settings ?? [];
        $launch = $s['launch'] ?? [];
        return is_array($launch) ? $launch : [];
    }

    /** Merge and persist launch step data. */
    public function updateLaunchData(array $data): void
    {
        $current = $this->getSettingsArray();
        $launch = $current['launch'] ?? [];
        $current['launch'] = array_merge(is_array($launch) ? $launch : [], $data);
        $this->persistSettings($current);
    }

    /** Merge key-value into settings and persist (for use from controllers). */
    public function mergeSettings(array $keyValue): void
    {
        $current = $this->getSettingsArray();
        foreach ($keyValue as $k => $v) {
            $current[$k] = $v;
        }
        $this->persistSettings($current);
    }
}
