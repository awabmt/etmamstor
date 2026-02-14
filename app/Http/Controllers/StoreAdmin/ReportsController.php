<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;

class ReportsController extends Controller
{
    public function index()
    {
        return view('storeadmin.reports.index');
    }
}
