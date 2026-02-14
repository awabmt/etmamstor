<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    public function setLocale(Request $request, string $locale)
    {
        if (! in_array($locale, ['ar', 'en'], true)) {
            $locale = config('app.locale', 'ar');
        }
        Session::put('locale', $locale);
        App::setLocale($locale);

        // Redirect to explicit return URL (same host only) so language switch works from store-admin/path pages
        $return = $request->query('return_url') ?? $request->query('return');
        if ($return && is_string($return)) {
            $return = trim($return);
            $appUrl = rtrim(config('app.url', ''), '/') ?: $request->getSchemeAndHttpHost();
            $allowedHost = parse_url($appUrl, PHP_URL_HOST) ?: $request->getHost();
            $returnHost = parse_url($return, PHP_URL_HOST);
            if ($returnHost === $allowedHost || $returnHost === $request->getHost()) {
                return redirect()->to($return);
            }
        }

        return redirect()->back();
    }
}
