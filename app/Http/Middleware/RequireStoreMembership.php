<?php

namespace App\Http\Middleware;

use App\Models\StoreMembership;
use App\Tenancy\Tenancy;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RequireStoreMembership
{
    public function __construct(
        protected Tenancy $tenancy
    ) {}

    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            $returnUrl = $request->fullUrl();
            if (request()->is('s/*') && valid_store_return_url($returnUrl)) {
                $slug = request()->route('store_slug');
                return redirect()->route('storefront.path.login', array_filter(['store_slug' => $slug, 'return_url' => $returnUrl]));
            }
            return redirect()->route('platform.login', valid_store_return_url($returnUrl) ? ['return_url' => $returnUrl] : []);
        }

        $store = $this->tenancy->getStore();
        if (! $store) {
            abort(404, __('Store not found.'));
        }

        $membership = StoreMembership::where('store_id', $store->id)
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->first();

        // تطوير محلي: على localhost إذا لم يكن المستخدم عضواً في المتجر، أضفه تلقائياً كمالك
        if (! $membership && in_array($request->getHost(), ['127.0.0.1', 'localhost'], true)) {
            $membership = StoreMembership::create([
                'user_id' => Auth::id(),
                'store_id' => $store->id,
                'role' => StoreMembership::ROLE_OWNER,
                'status' => StoreMembership::STATUS_ACTIVE,
                'joined_at' => now(),
            ]);
        }

        if (! $membership) {
            if ($request->expectsJson()) {
                return response()->json(['message' => __('You do not have access to this store.')], 403);
            }
            abort(403, __('You do not have access to this store.'));
        }

        if (count($roles) > 0 && ! in_array($membership->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => __('Insufficient role for this action.')], 403);
            }
            abort(403, __('Insufficient role for this action.'));
        }

        $request->attributes->set('store_membership', $membership);

        return $next($request);
    }
}
