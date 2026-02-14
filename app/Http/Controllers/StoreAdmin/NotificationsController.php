<?php

namespace App\Http\Controllers\StoreAdmin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    public function index(Request $request)
    {
        $store = tenancy()->getStore();
        if (! $store) {
            abort(404, __('Store not found.'));
        }
        $notifications = [
            ['id' => 1, 'title_ar' => 'طلب جديد #ORD-DEMO001', 'title_en' => 'New order #ORD-DEMO001', 'body_ar' => 'تم استلام طلب جديد من العميل.', 'body_en' => 'A new order was received from customer.', 'read_at' => null, 'created_at' => Carbon::now()->subMinutes(5)],
            ['id' => 2, 'title_ar' => 'تحديث الطلبات', 'title_en' => 'Orders update', 'body_ar' => 'تم تحديث حالة الطلب بنجاح.', 'body_en' => 'Order status was updated successfully.', 'read_at' => true, 'created_at' => Carbon::now()->subHour()],
        ];
        $unreadCount = collect($notifications)->where('read_at', null)->count();
        return view('storeadmin.notifications.index', compact('store', 'notifications', 'unreadCount'));
    }
}
