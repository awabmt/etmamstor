<?php

namespace App\Http\Middleware;

use App\Tenancy\Tenancy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireStore
{
    public function __construct(
        protected Tenancy $tenancy
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->tenancy->isResolved() || $this->tenancy->getStore() === null) {
            $host = $request->getHost();
            $hint = in_array($host, ['127.0.0.1', 'localhost'], true)
                ? ' ' . __('Create a store via') . ' /onboarding ' . __('or run') . ': php artisan db:seed'
                : '';
            if ($request->expectsJson()) {
                return response()->json(['message' => __('Store not found.') . $hint], 404);
            }
            abort(404, __('Store not found.') . $hint);
        }

        return $next($request);
    }
}
