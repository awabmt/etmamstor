<?php

if (! function_exists('store_url_use_path_mode')) {
    /**
     * Whether to generate store links as path mode (/s/{slug}) instead of subdomain.
     * Use path when APP_URL host is localhost/127.0.0.1 or STORE_URL_MODE=path.
     */
    function store_url_use_path_mode(): bool
    {
        if (config('app.store_url_mode') === 'path') {
            return true;
        }
        $host = parse_url(config('app.url', 'http://localhost'), PHP_URL_HOST);
        return $host && in_array(strtolower($host), ['localhost', '127.0.0.1'], true);
    }
}

if (! function_exists('valid_store_return_url')) {
    /**
     * Check if a URL is a valid redirect target for store context (same host, path under /s/).
     */
    function valid_store_return_url(?string $url): bool
    {
        if (! $url || ! is_string($url)) {
            return false;
        }
        $parsed = parse_url($url);
        $appHost = parse_url(config('app.url', 'http://localhost'), PHP_URL_HOST);
        $requestHost = request()->getHost();
        $host = $parsed['host'] ?? null;
        if ($host !== $appHost && $host !== $requestHost) {
            return false;
        }
        $path = $parsed['path'] ?? '/';
        return str_starts_with($path, '/s/');
    }
}

if (! function_exists('store_storefront_url')) {
    /**
     * URL to open a store's storefront (for use in dashboard, emails, etc.).
     */
    function store_storefront_url(\App\Models\Store $store): string
    {
        if (store_url_use_path_mode()) {
            return url('s/' . $store->slug);
        }
        $scheme = request()->secure() ? 'https' : 'http';
        return $scheme . '://' . $store->default_domain;
    }
}

if (! function_exists('store_storeadmin_url')) {
    /**
     * URL to open a store's admin panel (for use in dashboard, emails, etc.).
     */
    function store_storeadmin_url(\App\Models\Store $store, string $path = ''): string
    {
        if (store_url_use_path_mode()) {
            return url('s/' . $store->slug . '/store-admin' . ($path ? '/' . ltrim($path, '/') : ''));
        }
        $scheme = request()->secure() ? 'https' : 'http';
        return $scheme . '://' . $store->default_domain . '/store-admin' . ($path ? '/' . ltrim($path, '/') : '');
    }
}

if (! function_exists('storefront_url')) {
    /**
     * Generate storefront URL (works for subdomain and path mode /s/{slug}).
     */
    function storefront_url(string $path = ''): string
    {
        $store = tenancy()->getStore();
        if (! $store) {
            return url($path);
        }
        if (request()->is('s/*')) {
            return url('s/' . $store->slug . ($path ? '/' . ltrim($path, '/') : ''));
        }
        return url($path);
    }
}

if (! function_exists('storeadmin_url')) {
    /**
     * Generate store admin URL. Uses current request mode: with slug (/s/{slug}/store-admin) or without (/store-admin).
     * When in path mode, preserves the slug from the current URL so links stay consistent regardless of store name.
     */
    function storeadmin_url(string $path = ''): string
    {
        $path = $path ? '/' . ltrim($path, '/') : '';
        if (! request()->is('s/*')) {
            return url('store-admin' . $path);
        }
        $slug = request()->route('store_slug') ?? tenancy()->getStore()?->slug;
        return $slug ? url('s/' . $slug . '/store-admin' . $path) : url('store-admin' . $path);
    }
}

if (! function_exists('store_admin_route_name')) {
    /**
     * Store admin route name (path mode vs subdomain).
     * e.g. store_admin_route_name('dashboard') => 'storeadmin.path.dashboard' or 'storeadmin.dashboard'
     */
    function store_admin_route_name(string $suffix): string
    {
        $base = request()->is('s/*') ? 'storeadmin.path.' : 'storeadmin.';
        return $base . $suffix;
    }
}

if (! function_exists('store_admin_route_params')) {
    /**
     * Params for store admin routes. In path mode uses slug from current URL so links stay consistent
     * when store name/slug varies (e.g. /s/awab/ always generates /s/awab/... links).
     */
    function store_admin_route_params(array $extra = []): array
    {
        if (! request()->is('s/*')) {
            return $extra;
        }
        $slug = request()->route('store_slug') ?? tenancy()->getStore()?->slug;
        return array_merge($slug ? ['store_slug' => $slug] : [], $extra);
    }
}
