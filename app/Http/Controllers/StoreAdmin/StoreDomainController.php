<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;
use App\Models\DomainOrder;
use App\Models\StoreDomain;
use App\Services\ErtibatDomainService;
use Illuminate\Http\Request;

class StoreDomainController extends Controller
{
    public function index()
    {
        $store = tenancy()->getStore();
        $storeDomains = StoreDomain::where('store_id', $store->id)->orderByDesc('id')->get();
        $ertibatConfigured = app(ErtibatDomainService::class)->isConfigured();

        return view('storeadmin.store.domain', [
            'store' => $store,
            'storeDomains' => $storeDomains,
            'ertibatConfigured' => $ertibatConfigured,
        ]);
    }

    public function checkDomain(Request $request)
    {
        $request->validate([
            'domain_name' => 'required|string|max:100|regex:/^[a-z0-9\-]+$/',
            'tld' => 'nullable|string|max:10',
            'domain_category' => 'nullable|string|in:saudi,global',
        ]);
        $domainName = $request->domain_name;
        $tld = $request->tld ?: config('ertibat.default_tld', '.sa');
        if (! str_starts_with($tld, '.')) {
            $tld = '.' . $tld;
        }
        $category = $request->domain_category ?: config('ertibat.default_domain_category', 'saudi');
        $service = app(ErtibatDomainService::class);
        if (! $service->isConfigured()) {
            return response()->json(['success' => false, 'error' => __('Domain API is not configured.')]);
        }
        $result = $service->checkAvailability($domainName, $tld, $category);
        return response()->json([
            'success' => ! isset($result['error']),
            'domain' => $result['domain'],
            'isAvailable' => $result['isAvailable'],
            'tld' => $result['tld'],
            'error' => $result['error'] ?? null,
        ]);
    }

    /**
     * Check availability for multiple TLDs at once (.sa, .com, .com.sa, .net.sa, .org.sa).
     */
    public function checkDomainsBulk(Request $request)
    {
        $request->validate([
            'domain_name' => 'required|string|max:100|regex:/^[a-z0-9\-]+$/',
            'domain_category' => 'nullable|string|in:saudi,global',
        ]);
        $domainName = $request->domain_name;
        $category = $request->domain_category ?: config('ertibat.default_domain_category', 'saudi');
        $service = app(ErtibatDomainService::class);
        if (! $service->isConfigured()) {
            return response()->json(['success' => false, 'error' => __('Domain API is not configured.')]);
        }
        $tlds = ['.sa', '.com', '.com.sa', '.net.sa', '.org.sa'];
        $result = $service->checkAvailabilityBulk($domainName, $tlds, $category);
        return response()->json([
            'success' => true,
            'results' => $result['results'],
        ]);
    }

    public function createDomain(Request $request)
    {
        $store = tenancy()->getStore();
        $request->validate([
            'domain_name' => 'required|string|max:100|regex:/^[a-z0-9\-]+$/',
            'tld' => 'nullable|string|max:10',
            'years' => 'nullable|integer|min:1|max:10',
            'registrant_name' => 'required|string|max:255',
            'registrant_email' => 'required|email',
            'registrant_phone' => ['required', 'string', 'max:20', 'regex:/^(\+966|966|0)?5[0-9]{8}$/'],
            'registrant_street' => 'required|string|max:255',
            'registrant_city' => 'required|string|max:100',
            'registrant_postal_code' => 'required|string|max:20',
            'registrant_country' => 'required|string|size:2|alpha',
        ], [
            'registrant_phone.regex' => __('validation.domain_mobile_format'),
        ]);
        $tld = $request->tld ?: config('ertibat.default_tld', '.sa');
        if (! str_starts_with($tld, '.')) {
            $tld = '.' . $tld;
        }
        $fullDomain = $request->domain_name . $tld;
        $contacts = [
            'registrant' => [
                'name' => $request->registrant_name,
                'email' => $request->registrant_email,
                'phone' => $request->registrant_phone,
                'address' => [
                    'street' => $request->registrant_street ?? '',
                    'city' => $request->registrant_city ?? '',
                    'postal_code' => $request->registrant_postal_code ?? '',
                    'country' => strtoupper($request->registrant_country ?: 'SA'),
                ],
            ],
        ];
        $service = app(ErtibatDomainService::class);
        if (! $service->isConfigured()) {
            return redirect()->back()->with('error', __('Domain API is not configured.'));
        }
        $result = $service->createDomain([
            'domain_name' => $request->domain_name,
            'tld' => $tld,
            'years' => $request->integer('years', 1),
            'domain_category' => 'Saudi',
            'contacts' => $contacts,
        ]);
        if (($result['status'] ?? '') !== 'success') {
            return redirect()->back()->with('error', $result['error'] ?? __('Domain creation failed.'));
        }
        $createdDomain = $result['full_domain'] ?? $fullDomain;
        $price = isset($result['price']) ? (float) $result['price'] : 0;
        $storeDomain = StoreDomain::create([
            'store_id' => $store->id,
            'domain' => $createdDomain,
            'type' => StoreDomain::TYPE_CUSTOM_DOMAIN,
            'status' => StoreDomain::STATUS_PENDING,
        ]);
        DomainOrder::create([
            'store_id' => $store->id,
            'store_domain_id' => $storeDomain->id,
            'domain' => $createdDomain,
            'type' => 'purchase',
            'amount' => $price,
            'status' => 'completed',
        ]);
        $successMsg = ($result['message'] ?? __('Domain created successfully.')) . ' — ' . $createdDomain;
        if ($price > 0) {
            $successMsg .= ' (' . number_format($price, 2) . ' ' . (app()->getLocale() === 'ar' ? 'ر.س' : 'SAR') . ')';
        }
        return redirect()->back()->with('success', $successMsg);
    }
}
