<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;

class CustomersController extends Controller
{
    public function index()
    {
        return view('storeadmin.customers.index');
    }
}
