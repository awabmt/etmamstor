<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Plan;

class HomeController extends Controller
{
    public function index()
    {
        return view('platform.home');
    }

    public function pricing()
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->with('features')->get();
        return view('platform.pricing', compact('plans'));
    }
}
