<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MessagesController extends Controller
{
    public function index(Request $request)
    {
        $store = tenancy()->getStore();
        if (! $store) {
            abort(404, __('Store not found.'));
        }
        $conversations = [];
        return view('storeadmin.messages.index', compact('store', 'conversations'));
    }
}
