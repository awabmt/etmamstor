<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DomainOrder;
use App\Models\Product;
use App\Models\StoreDomain;
use App\Services\ErtibatDomainService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class StoreLaunchController extends Controller
{
    /** Ordered steps for تدشين المتجر (same order as in the design). */
    public const STEPS = [
        'identity'       => ['title_ar' => 'هوية المتجر', 'title_en' => 'Store Identity'],
        'color'          => ['title_ar' => 'لون المتجر', 'title_en' => 'Store Color'],
        'customer_phone' => ['title_ar' => 'رقم خدمة العملاء', 'title_en' => 'Customer Service Number'],
        'domain'         => ['title_ar' => 'دومين المتجر', 'title_en' => 'Store Domain'],
        'first_product'  => ['title_ar' => 'إضافة أول منتج', 'title_en' => 'Add First Product'],
        'shipping'       => ['title_ar' => 'موقع استلام الشحنات', 'title_en' => 'Shipment Pickup Location'],
        'design'         => ['title_ar' => 'تصميم المتجر', 'title_en' => 'Store Design'],
        'verification'   => ['title_ar' => 'توثيق المتجر', 'title_en' => 'Store Verification'],
        'storefront_ui'  => ['title_ar' => 'واجهة المتجر', 'title_en' => 'Storefront'],
        'trust'          => ['title_ar' => 'الموثوقية', 'title_en' => 'Trust'],
        'brand_identity' => ['title_ar' => 'الهوية التجارية', 'title_en' => 'Commercial Identity'],
        'important_links'=> ['title_ar' => 'روابط مهمة', 'title_en' => 'Important Links'],
        'contact'        => ['title_ar' => 'تواصل معنا', 'title_en' => 'Contact Us'],
    ];

    public function index()
    {
        $store = tenancy()->getStore();
        $launchData = $store->getLaunchData();
        $settings = $store->settings ?? [];
        $productCount = Product::withoutGlobalScopes()->where('store_id', $store->id)->count();
        $categories = Category::where('store_id', $store->id)->orderBy('sort_order')->get();

        $ertibatConfigured = app(ErtibatDomainService::class)->isConfigured();
        $storeDomains = \App\Models\StoreDomain::where('store_id', $store->id)->orderByDesc('id')->get();

        return view('storefront.launch.index', [
            'store'              => $store,
            'launchData'         => $launchData,
            'settings'           => $settings,
            'steps'              => self::STEPS,
            'productCount'       => $productCount,
            'categories'         => $categories,
            'ertibatConfigured'  => $ertibatConfigured,
            'storeDomains'       => $storeDomains,
        ]);
    }

    /** Save a launch step (requires store membership - caller must attach middleware). */
    public function saveStep(Request $request)
    {
        $store = tenancy()->getStore();
        $step = $request->input('step');
        if (! isset(self::STEPS[$step])) {
            return redirect()->back()->with('error', __('Invalid step.'));
        }

        $launchData = [];
        $directStore = [];

        switch ($step) {
            case 'identity':
                $request->validate([
                    'name' => 'required|string|max:255',
                    'description' => 'nullable|string|max:2000',
                ]);
                $store->name = $request->name;
                $store->save();
                $launchData['description'] = $request->description;
                $directStore = ['description' => $request->description];
                break;

            case 'color':
                $request->validate(['primary_color' => 'nullable|string|max:20']);
                $launchData['primary_color'] = $request->primary_color;
                $directStore = ['primary_color' => $request->primary_color];
                break;

            case 'customer_phone':
                $request->validate(['phone' => 'nullable|string|max:50']);
                $store->phone = $request->phone;
                $store->save();
                $launchData['customer_phone_done'] = true;
                break;

            case 'domain':
                $request->validate([
                    'slug' => 'nullable|string|max:100|regex:/^[a-z0-9\-]+$/',
                    'custom_domain' => 'nullable|string|max:255',
                    'domain_id' => 'nullable|string|max:100',
                ]);
                if ($request->filled('slug')) {
                    $exists = \App\Models\Store::withoutGlobalScopes()
                        ->where('slug', $request->slug)
                        ->where('id', '!=', $store->id)
                        ->exists();
                    if ($exists) {
                        return redirect()->back()->with('error', __('This domain is already in use.'));
                    }
                    $store->slug = $request->slug;
                    $store->save();
                }
                if ($request->filled('custom_domain')) {
                    $launchData['custom_domain'] = $request->custom_domain;
                    $launchData['ertibat_domain_id'] = $request->domain_id;
                }
                $launchData['domain_done'] = true;
                break;

            case 'first_product':
                $request->validate([
                    'name_ar' => 'required|string|max:255',
                    'name_en' => 'nullable|string|max:255',
                    'price' => 'required|numeric|min:0',
                    'quantity' => 'nullable|integer|min:0',
                ]);
                $nameEn = $request->name_en ?: $request->name_ar;
                $product = Product::withoutGlobalScopes()->create([
                    'store_id' => $store->id,
                    'name_ar' => $request->name_ar,
                    'name_en' => $nameEn,
                    'slug' => Str::slug($nameEn),
                    'price' => $request->price,
                    'quantity' => $request->integer('quantity', 0),
                    'track_quantity' => true,
                    'allow_backorder' => false,
                    'is_active' => true,
                    'category_id' => $request->category_id,
                ]);
                if ($request->hasFile('image')) {
                    $path = $request->file('image')->store('product-images/' . $store->id, 'public');
                    $product->images()->create(['path' => $path, 'sort_order' => 0, 'is_primary' => true]);
                }
                \App\Models\StoreUsage::syncCounts($store->id);
                $launchData['first_product_done'] = true;
                break;

            case 'shipping':
                $request->validate(['address' => 'nullable|string|max:500']);
                $store->address = $request->address;
                $store->save();
                $launchData['shipping_done'] = true;
                break;

            case 'design':
                $request->validate([
                    'theme' => 'nullable|string|max:50',
                    'homepage_layout' => 'nullable|array',
                ]);
                $launchData['theme'] = $request->theme;
                $launchData['homepage_layout'] = $request->homepage_layout ?? [];
                $launchData['design_done'] = true;
                break;

            case 'verification':
                $request->validate(['verification_number' => 'nullable|string|max:100']);
                $launchData['verification_number'] = $request->verification_number;
                $launchData['verification_done'] = true;
                break;

            case 'storefront_ui':
                $request->validate([
                    'primary_color' => 'nullable|string|max:20',
                    'favicon' => 'nullable|string|max:500',
                    'font' => 'nullable|string|max:50',
                ]);
                $launchData['favicon'] = $request->favicon;
                $launchData['font'] = $request->font;
                $directStore = ['primary_color' => $request->primary_color ?: ($store->settings['primary_color'] ?? null)];
                if ($request->hasFile('favicon_file')) {
                    $path = $request->file('favicon_file')->store('stores/' . $store->id, 'public');
                    $launchData['favicon'] = $path;
                }
                $launchData['storefront_ui_done'] = true;
                break;

            case 'trust':
                $request->validate([
                    'return_days' => 'nullable|integer|min:0|max:365',
                    'instagram' => 'nullable|url|max:255',
                    'twitter' => 'nullable|url|max:255',
                    'snapchat' => 'nullable|url|max:255',
                    'tiktok' => 'nullable|url|max:255',
                    'youtube' => 'nullable|url|max:255',
                    'facebook' => 'nullable|url|max:255',
                ]);
                $launchData['return_days'] = $request->return_days;
                $launchData['social'] = [
                    'instagram' => $request->instagram,
                    'twitter' => $request->twitter,
                    'snapchat' => $request->snapchat,
                    'tiktok' => $request->tiktok,
                    'youtube' => $request->youtube,
                    'facebook' => $request->facebook,
                ];
                $directStore = [
                    'return_policy_days' => $request->return_days,
                    'social_links' => [
                        'instagram' => $request->instagram,
                        'twitter' => $request->twitter,
                        'snapchat' => $request->snapchat,
                        'tiktok' => $request->tiktok,
                        'youtube' => $request->youtube,
                        'facebook' => $request->facebook,
                    ],
                ];
                $launchData['trust_done'] = true;
                break;

            case 'brand_identity':
                $request->validate([
                    'name' => 'required|string|max:255',
                    'description' => 'nullable|string|max:2000',
                    'logo' => 'nullable|string|max:500',
                ]);
                $store->name = $request->name;
                $store->save();
                $launchData['description'] = $request->description;
                $directStore = ['description' => $request->description];
                if ($request->filled('logo')) {
                    $directStore['logo'] = $request->logo;
                }
                $launchData['brand_identity_done'] = true;
                break;

            case 'important_links':
                $request->validate([
                    'links' => 'nullable|array',
                    'links.*.title' => 'nullable|string|max:100',
                    'links.*.url' => 'nullable|url|max:255',
                ]);
                $launchData['important_links'] = $request->links ?? [];
                $directStore = ['footer_links' => $request->links ?? []];
                $launchData['important_links_done'] = true;
                break;

            case 'contact':
                $request->validate([
                    'phone' => 'nullable|string|max:50',
                    'address' => 'nullable|string|max:500',
                ]);
                $store->phone = $request->phone;
                $store->address = $request->address;
                $store->save();
                $launchData['contact_done'] = true;
                break;
        }

        $store->updateLaunchData($launchData);
        if (! empty($directStore)) {
            $store->mergeSettings($directStore);
        }

        return redirect()->back()->with('success', __('Saved successfully.'));
    }

    /** Check domain availability via Ertibat API (JSON). */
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

    /** Create (purchase) domain via Ertibat and attach to store. */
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
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'error' => __('Domain API is not configured.')]);
            }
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
            $error = $result['error'] ?? __('Domain creation failed.');
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'error' => $error]);
            }
            return redirect()->back()->with('error', $error);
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
        $store->updateLaunchData([
            'custom_domain' => $createdDomain,
            'ertibat_domain_id' => $result['domainId'] ?? null,
            'domain_done' => true,
        ]);
        $successMsg = ($result['message'] ?? __('Domain created successfully.')) . ' — ' . $createdDomain;
        if ($price > 0) {
            $successMsg .= ' (' . number_format($price, 2) . ' ' . (app()->getLocale() === 'ar' ? 'ر.س' : 'SAR') . ')';
        }
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'domain' => $createdDomain,
                'price' => $price,
                'message' => $result['message'] ?? __('Domain created successfully.'),
            ]);
        }
        return redirect()->back()->with('success', $successMsg);
    }

    /** Mark launch as complete and redirect to storefront. */
    public function complete(Request $request)
    {
        $store = tenancy()->getStore();
        $store->setLaunchCompleted();
        return redirect(storefront_url())->with('success', app()->getLocale() === 'ar' ? 'تم تدشين متجرك بنجاح. مرحباً بك!' : 'Your store is now launched. Welcome!');
    }
}
