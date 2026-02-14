<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;

class MarketingController extends Controller
{
    public function coupons()
    {
        return view('storeadmin.marketing.coupons');
    }

    public function abandonedCarts()
    {
        return view('storeadmin.marketing.abandoned-carts');
    }
}
