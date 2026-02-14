<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $returnUrl = $request->get('return_url');
        return view('platform.auth.login', ['return_url' => $returnUrl]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            $returnUrl = $request->input('return_url');
            if (valid_store_return_url($returnUrl)) {
                return redirect()->to($returnUrl);
            }
            $membership = auth()->user()->memberships()->where('status', 'active')->with('store')->first();
            if ($membership && $membership->store) {
                return redirect()->intended(url('s/' . $membership->store->slug . '/store-admin'));
            }
            if (! auth()->user()->memberships()->exists()) {
                return redirect()->intended(route('platform.onboarding.welcome'));
            }
            return redirect()->intended(route('platform.dashboard'));
        }

        return back()->withErrors(['email' => __('Invalid credentials.')])->withInput($request->only('email', 'return_url'));
    }

    public function showRegister(Request $request)
    {
        $planSlug = $request->get('plan');
        $returnUrl = $request->get('return_url');
        return view('platform.auth.register', ['planSlug' => $planSlug, 'return_url' => $returnUrl]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $planSlug = $request->get('plan');
        if ($planSlug) {
            session()->put('onboarding.plan_slug', $planSlug);
        }

        $returnUrl = $request->input('return_url');
        if (valid_store_return_url($returnUrl)) {
            return redirect()->to($returnUrl);
        }
        return redirect()->route('platform.onboarding.welcome');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $returnUrl = $request->get('return_url');
        if (valid_store_return_url($returnUrl)) {
            return redirect()->to($returnUrl);
        }
        return redirect()->route('platform.home');
    }
}
