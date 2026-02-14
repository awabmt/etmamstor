<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;

class StaffController extends Controller
{
    public function index()
    {
        $store = tenancy()->getStore();
        $memberships = $store->memberships()->with('user')->get();
        return view('storeadmin.staff.index', compact('memberships'));
    }
}
