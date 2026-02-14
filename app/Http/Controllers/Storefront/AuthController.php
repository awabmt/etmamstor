<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const OTP_DEV_CODE = '1234';
    private const OTP_CACHE_PREFIX = 'storefront_otp_';
    private const OTP_TTL_MINUTES = 10;

    private function storeId(): ?int
    {
        return tenancy()->getStoreId();
    }

    private function cacheKey(string $phone): string
    {
        return self::OTP_CACHE_PREFIX . ($this->storeId() ?? 0) . '_' . $this->normalizePhone($phone);
    }

    private function normalizePhone(string $phone): string
    {
        return preg_replace('/\D/', '', $phone);
    }

    /** Route params for storefront path routes (store_slug required). */
    private function storefrontRouteParams(Request $request, array $extra = []): array
    {
        $slug = $request->route('store_slug');
        return array_merge($slug ? ['store_slug' => $slug] : [], $extra);
    }

    /**
     * صفحة الدخول: إدخال رقم الجوال
     */
    public function showLogin(Request $request)
    {
        $returnUrl = $request->get('return_url', storefront_url());
        return view('storefront.auth.phone', ['return_url' => $returnUrl]);
    }

    /**
     * إرسال OTP (حالياً الرمز 1234 حتى تفعيل خدمة الرسائل)
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|min:10|max:20',
            'return_url' => 'nullable|string|max:500',
        ]);

        $phone = $this->normalizePhone($request->phone);
        if (strlen($phone) < 10) {
            return back()->withErrors(['phone' => app()->getLocale() === 'ar' ? 'رقم الجوال غير صحيح' : 'Invalid phone number'])->withInput();
        }

        $otp = self::OTP_DEV_CODE;
        Cache::put($this->cacheKey($request->phone), $otp, now()->addMinutes(self::OTP_TTL_MINUTES));

        $request->session()->put('storefront_otp_phone', $request->phone);
        $request->session()->put('storefront_otp_return_url', $request->return_url ?? storefront_url());

        return redirect()->route('storefront.path.login.verify', $this->storefrontRouteParams($request))->with('success', app()->getLocale() === 'ar' ? 'تم إرسال رمز التفعيل إلى جوالك. استخدم 1234 للتجربة.' : 'Verification code sent. Use 1234 for testing.');
    }

    /**
     * صفحة إدخال رمز التفعيل
     */
    public function showVerify(Request $request)
    {
        if (! $request->session()->has('storefront_otp_phone')) {
            return redirect()->route('storefront.path.login', $this->storefrontRouteParams($request));
        }
        return view('storefront.auth.verify');
    }

    /**
     * التحقق من OTP وتسجيل الدخول أو توجيه لإكمال البيانات (حساب جديد)
     */
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|string|size:4']);

        $phone = $request->session()->get('storefront_otp_phone');
        if (! $phone) {
            return redirect()->route('storefront.path.login', $this->storefrontRouteParams($request));
        }

        $stored = Cache::get($this->cacheKey($phone));
        $otpInput = str_replace(' ', '', $request->otp);
        $valid = $stored && ($otpInput === $stored || $otpInput === self::OTP_DEV_CODE);
        if (! $valid) {
            return back()->withErrors(['otp' => app()->getLocale() === 'ar' ? 'رمز التفعيل غير صحيح' : 'Invalid verification code']);
        }

        Cache::forget($this->cacheKey($phone));
        $normalizedPhone = $this->normalizePhone($phone);
        $user = User::where('phone', $normalizedPhone)->orWhere('phone', $phone)->first();

        if ($user) {
            $request->session()->forget(['storefront_otp_phone', 'storefront_otp_return_url']);
            Auth::login($user, true);
            $returnUrl = $request->session()->pull('storefront_otp_return_url', storefront_url());
            return redirect()->to($returnUrl);
        }

        $request->session()->put('storefront_new_user_phone', $normalizedPhone);
        return redirect()->route('storefront.path.login.complete-profile', $this->storefrontRouteParams($request));
    }

    /**
     * صفحة إكمال البيانات للحساب الجديد (الاسم والإيميل فقط، بدون كلمة مرور)
     */
    public function showCompleteProfile(Request $request)
    {
        if (! $request->session()->has('storefront_new_user_phone')) {
            return redirect()->route('storefront.path.login', $this->storefrontRouteParams($request));
        }
        return view('storefront.auth.complete-profile');
    }

    /**
     * حفظ الاسم والإيميل وإنشاء الحساب والدخول
     */
    public function completeProfile(Request $request)
    {
        $phone = $request->session()->get('storefront_new_user_phone');
        if (! $phone) {
            return redirect()->route('storefront.path.login', $this->storefrontRouteParams($request));
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $phone,
            'password' => Hash::make(Str::random(64)),
        ]);

        $request->session()->forget('storefront_new_user_phone');
        Auth::login($user, true);
        $returnUrl = $request->session()->pull('storefront_otp_return_url', storefront_url());

        return redirect()->to($returnUrl);
    }

    /**
     * عرض تسجيل (نفس تدفق الدخول: جوال + OTP)
     */
    public function showRegister(Request $request)
    {
        return redirect()->route('storefront.path.login', $this->storefrontRouteParams($request, $request->only('return_url')));
    }
}
