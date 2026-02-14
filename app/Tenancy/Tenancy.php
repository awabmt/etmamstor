<?php

namespace App\Tenancy;

use App\Models\Store;
use Illuminate\Support\Facades\Cache;

class Tenancy
{
    protected ?Store $store = null;

    protected ?int $storeId = null;

    public function setStore(?Store $store): self
    {
        $this->store = $store;
        $this->storeId = $store?->id;
        return $this;
    }

    public function setStoreId(?int $storeId): self
    {
        $this->storeId = $storeId;
        $this->store = $storeId ? Store::find($storeId) : null;
        return $this;
    }

    public function getStore(): ?Store
    {
        return $this->store;
    }

    public function getStoreId(): ?int
    {
        return $this->storeId;
    }

    public function clear(): self
    {
        $this->store = null;
        $this->storeId = null;
        return $this;
    }

    public function isResolved(): bool
    {
        return $this->storeId !== null;
    }

    /**
     * Resolve store from host (subdomain or custom domain).
     */
    public function resolveFromHost(string $host, string $platformDomain): ?Store
    {
        $host = strtolower($host);

        // Subdomain: slug.etmamstore.com
        if (str_ends_with($host, '.' . $platformDomain)) {
            $subdomain = substr($host, 0, -strlen('.' . $platformDomain));
            if ($subdomain !== 'www' && $subdomain !== '') {
                return $this->resolveBySlug($subdomain);
            }
        }

        // Path mode: etmamstore.com/s/slug - handled in route
        // Custom domain: mybrand.com - lookup in store_domains
        return Cache::remember("store_domain:{$host}", 300, function () use ($host) {
            $domain = \App\Models\StoreDomain::where('domain', $host)
                ->where('status', 'active')
                ->first();
            return $domain?->store;
        });
    }

    /** Resolve store by slug (active or paused; excludes soft-deleted). */
    public function resolveBySlug(string $slug): ?Store
    {
        return Store::where('slug', $slug)->first();
    }
}
