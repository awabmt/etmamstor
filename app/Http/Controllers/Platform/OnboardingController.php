<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Services\StoreSubscriptionService;
use App\Models\Plan;
use App\Models\Store;
use App\Models\StoreDomain;
use App\Models\StoreMembership;
use App\Models\StoreUsage;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OnboardingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function getOnboardingSession(): array
    {
        return session('onboarding', []);
    }

    protected function putOnboardingSession(array $data): void
    {
        session(['onboarding' => array_merge($this->getOnboardingSession(), $data)]);
    }

    public function welcome()
    {
        if (auth()->user()->memberships()->exists()) {
            return redirect()->route('platform.dashboard');
        }
        return view('platform.onboarding.welcome');
    }

    public function startQuestionnaire()
    {
        $this->putOnboardingSession(['step' => 1]);
        return redirect()->route('platform.onboarding.step1');
    }

    public function step1(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate(['business_established' => 'required|in:yes,no']);
            $this->putOnboardingSession([
                'business_established' => $request->business_established === 'yes',
                'step' => 2,
            ]);
            return redirect()->route('platform.onboarding.step2');
        }
        $session = $this->getOnboardingSession();
        if (empty($session['step']) || $session['step'] < 1) {
            $this->putOnboardingSession(['step' => 1]);
        }
        return view('platform.onboarding.step1', [
            'currentStep' => 1,
            'totalSteps' => config('onboarding.questionnaire_steps', 5),
            'selected' => isset($session['business_established']) ? ($session['business_established'] ? 'yes' : 'no') : null,
        ]);
    }

    public function step2(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate(['products_type' => 'required|in:ready,dropshipping,discover,print_on_demand']);
            $this->putOnboardingSession([
                'products_type' => $request->products_type,
                'step' => 3,
            ]);
            return redirect()->route('platform.onboarding.step3');
        }
        $session = $this->getOnboardingSession();
        if (empty($session['step']) || $session['step'] < 2) {
            return redirect()->route('platform.onboarding.step1');
        }
        return view('platform.onboarding.step2', [
            'currentStep' => 2,
            'totalSteps' => config('onboarding.questionnaire_steps', 5),
            'selected' => $session['products_type'] ?? null,
        ]);
    }

    public function step3(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate(['legal_entity' => 'required|in:individual,establishment,company,charity']);
            $this->putOnboardingSession([
                'legal_entity' => $request->legal_entity,
                'step' => 4,
            ]);
            return redirect()->route('platform.onboarding.step4');
        }
        $session = $this->getOnboardingSession();
        if (empty($session['step']) || $session['step'] < 3) {
            return redirect()->route('platform.onboarding.step2');
        }
        return view('platform.onboarding.step3', [
            'currentStep' => 3,
            'totalSteps' => config('onboarding.questionnaire_steps', 5),
            'selected' => $session['legal_entity'] ?? null,
        ]);
    }

    public function step4(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate(['registration_country' => 'required|in:SA,AE,other']);
            $this->putOnboardingSession([
                'registration_country' => $request->registration_country,
                'step' => 5,
            ]);
            return redirect()->route('platform.onboarding.step5');
        }
        $session = $this->getOnboardingSession();
        if (empty($session['step']) || $session['step'] < 4) {
            return redirect()->route('platform.onboarding.step3');
        }
        return view('platform.onboarding.step4', [
            'currentStep' => 4,
            'totalSteps' => config('onboarding.questionnaire_steps', 5),
            'selected' => $session['registration_country'] ?? null,
        ]);
    }

    public function step5(Request $request)
    {
        if ($request->isMethod('post')) {
            $keys = config('onboarding.business_activity_keys', []);
            $request->validate([
                'business_activity' => 'nullable|array',
                'business_activity.*' => 'string|in:' . implode(',', $keys),
            ]);
            $this->putOnboardingSession([
                'business_activity' => $request->input('business_activity', []),
                'step' => 6,
            ]);
            $planSlug = session('onboarding.plan_slug');
            return redirect()->route('platform.onboarding.plan', $planSlug ? ['plan' => $planSlug] : []);
        }
        $session = $this->getOnboardingSession();
        if (empty($session['step']) || $session['step'] < 5) {
            return redirect()->route('platform.onboarding.step4');
        }
        $keys = config('onboarding.business_activity_keys', []);
        return view('platform.onboarding.step5', [
            'currentStep' => 5,
            'totalSteps' => config('onboarding.questionnaire_steps', 5),
            'selected' => $session['business_activity'] ?? [],
            'businessActivityKeys' => $keys,
        ]);
    }

    public function stepPlan(Request $request)
    {
        $session = $this->getOnboardingSession();
        if (empty($session['step']) || $session['step'] < 5) {
            $this->putOnboardingSession(array_merge($session, ['step' => 5]));
        }
        $returnUrl = $this->validateReturnUrl($request->query('return_url'));
        if ($returnUrl) {
            session(['onboarding.return_url' => $returnUrl]);
        }
        $planSlug = $request->get('plan') ?? session('onboarding.plan_slug');
        $plan = $planSlug ? Plan::where('slug', $planSlug)->where('is_active', true)->first() : null;
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->with('features')->get();
        if ($plans->isEmpty()) {
            \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => \Database\Seeders\PlansSeeder::class]);
            $plans = Plan::where('is_active', true)->orderBy('sort_order')->with('features')->get();
        }
        return view('platform.onboarding.plan', compact('plan', 'plans'));
    }

    public function stepPayment(Request $request)
    {
        $request->validate(['plan_id' => 'required|exists:plans,id']);
        $returnUrl = $this->validateReturnUrl($request->query('return_url') ?? session('onboarding.return_url'));
        if ($returnUrl) {
            session(['onboarding.return_url' => $returnUrl]);
        }
        $plan = Plan::findOrFail($request->plan_id);
        return view('platform.onboarding.payment', compact('plan'));
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'payment_method' => 'required|in:cod,stub',
        ]);
        $returnUrl = $this->validateReturnUrl($request->input('return_url') ?? session('onboarding.return_url'));
        if ($returnUrl) {
            session()->put('onboarding.return_url', $returnUrl);
        }
        $plan = Plan::findOrFail($request->plan_id);
        $subscription = Subscription::create([
            'user_id' => auth()->id(),
            'plan_id' => $plan->id,
            'store_id' => null,
            'status' => Subscription::STATUS_ACTIVE,
            'starts_at' => now(),
            'ends_at' => now()->addMonth(),
            'gateway' => 'stub',
        ]);
        session()->put('onboarding.subscription_id', $subscription->id);
        return redirect()->route('platform.onboarding.store');
    }

    public function stepStore(Request $request)
    {
        if (! session('onboarding.subscription_id')) {
            return redirect()->route('platform.onboarding.plan');
        }
        $session = $this->getOnboardingSession();
        $defaultCountry = $session['registration_country'] ?? 'SA';
        if ($defaultCountry === 'other') {
            $defaultCountry = 'SA';
        }
        return view('platform.onboarding.store', [
            'defaultCountry' => $defaultCountry,
            'defaultLanguage' => $defaultCountry === 'AE' ? 'en' : 'ar',
        ]);
    }

    public function checkSlug(Request $request)
    {
        $slug = Str::lower(trim((string) $request->query('slug', '')));
        if ($slug === '' || ! preg_match('/^[a-z0-9\-]+$/', $slug)) {
            return response()->json(['available' => false, 'slug' => $slug, 'reason' => 'invalid']);
        }
        $exists = Store::where('slug', $slug)->exists();
        return response()->json(['available' => ! $exists, 'slug' => $slug]);
    }

    public function processStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:100|regex:/^[a-z0-9\-]+$/|unique:stores,slug',
            'language' => 'required|in:ar,en',
            'currency' => 'required|string|max:5',
            'country' => 'required|string|max:5',
            'phone' => 'nullable|string|max:20',
        ]);

        $subscriptionId = session('onboarding.subscription_id');
        if (! $subscriptionId) {
            return redirect()->route('platform.onboarding.plan');
        }

        $subscription = Subscription::where('id', $subscriptionId)->where('user_id', auth()->id())->firstOrFail();
        $onboardingSession = $this->getOnboardingSession();

        $store = Store::create([
            'name' => $request->name,
            'slug' => Str::lower($request->slug),
            'language' => $request->language,
            'currency' => $request->currency,
            'country' => $request->country,
            'phone' => $request->phone,
            'settings' => [],
            'onboarding_data' => [
                'business_established' => $onboardingSession['business_established'] ?? null,
                'products_type' => $onboardingSession['products_type'] ?? null,
                'legal_entity' => $onboardingSession['legal_entity'] ?? null,
                'registration_country' => $onboardingSession['registration_country'] ?? null,
                'business_activity' => $onboardingSession['business_activity'] ?? [],
            ],
            'theme_config' => ['primary' => '#1E3A5F', 'accent' => '#F97316'],
            'is_active' => true,
        ]);

        StoreMembership::create([
            'user_id' => auth()->id(),
            'store_id' => $store->id,
            'role' => StoreMembership::ROLE_OWNER,
            'status' => StoreMembership::STATUS_ACTIVE,
            'joined_at' => now(),
        ]);

        StoreDomain::create([
            'store_id' => $store->id,
            'domain' => $store->slug . '.' . config('app.platform_domain', 'etmamstore.com'),
            'type' => StoreDomain::TYPE_TRIAL_SUBDOMAIN,
            'status' => StoreDomain::STATUS_ACTIVE,
            'verified_at' => now(),
        ]);

        $subscription->update(['store_id' => $store->id]);
        StoreUsage::getOrCreateForStore($store->id);
        StoreSubscriptionService::clearCacheForStore($store->id);

        $returnUrl = $this->validateReturnUrl(session('onboarding.return_url'));
        session()->forget('onboarding.subscription_id');
        session()->forget('onboarding.return_url');
        session()->forget('onboarding');

        if ($returnUrl) {
            return redirect()->to($returnUrl)->with('success', __('Store created successfully.'));
        }
        return redirect()->route('platform.onboarding.complete', ['store' => $store->id])
            ->with('success', __('Store created successfully.'));
    }

    protected function validateReturnUrl(?string $url): ?string
    {
        if (empty($url) || ! is_string($url)) {
            return null;
        }
        $parsed = parse_url($url);
        $path = $parsed['path'] ?? '';
        if ($path === '' || $path[0] !== '/') {
            return null;
        }
        $host = isset($parsed['host']) ? strtolower($parsed['host']) : request()->getHost();
        $allowedHosts = [request()->getHost(), '127.0.0.1', 'localhost'];
        if (! in_array($host, $allowedHosts, true)) {
            return null;
        }
        return $url;
    }

    public function complete(Request $request)
    {
        $storeId = $request->get('store');
        $store = Store::findOrFail($storeId);
        if ($store->memberships()->where('user_id', auth()->id())->doesntExist()) {
            abort(403);
        }
        return view('platform.onboarding.complete', compact('store'));
    }
}
