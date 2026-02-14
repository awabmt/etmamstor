<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

class PlaceholderController extends Controller
{
    /**
     * Show a feature page. Title from route default; content and add-on link from config.
     */
    public function show(Request $request)
    {
        $defaults = $request->route()->getAction('defaults') ?? [];
        $titleKey = $defaults['title_key'] ?? 'storeadmin.page';
        $path = $defaults['placeholder_path'] ?? '';
        $title = __($titleKey);
        $addon = $this->findAddonForPath($path);
        $store = tenancy()->getStore();
        $hasAddon = true;
        $segment = explode('/', $path)[0] ?? 'settings';
        $icons = config('storeadmin.placeholder_icons', []);
        $pageIcon = $icons[$segment] ?? 'gear-wide-connected';
        return view('storeadmin.pages.placeholder', compact('title', 'titleKey', 'path', 'addon', 'hasAddon', 'store', 'pageIcon'));
    }

    private function findAddonForPath(string $path): ?array
    {
        $addons = config('addons.addons', []);
        foreach ($addons as $slug => $config) {
            $unlocks = $config['unlocks'] ?? [];
            if (in_array($path, $unlocks, true)) {
                return array_merge(['slug' => $slug], $config);
            }
        }
        return null;
    }
}
