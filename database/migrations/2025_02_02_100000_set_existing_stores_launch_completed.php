<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $stores = DB::table('stores')->get();
        foreach ($stores as $store) {
            $settings = $store->settings ? (is_string($store->settings) ? json_decode($store->settings, true) : $store->settings) : [];
            if (! is_array($settings)) {
                $settings = [];
            }
            $settings['launch_completed'] = true;
            DB::table('stores')->where('id', $store->id)->update([
                'settings' => json_encode($settings),
            ]);
        }
    }

    public function down(): void
    {
        $stores = DB::table('stores')->get();
        foreach ($stores as $store) {
            $settings = $store->settings ? (is_string($store->settings) ? json_decode($store->settings, true) : $store->settings) : [];
            if (! is_array($settings)) {
                $settings = [];
            }
            unset($settings['launch_completed']);
            DB::table('stores')->where('id', $store->id)->update([
                'settings' => json_encode($settings),
            ]);
        }
    }
};
