<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;

class AdminController extends Controller
{
   public function dashboard()
{
    $totalOrders = \App\Models\Order::count();
    $pending = \App\Models\Order::where('payment_status', 'pending')->count();
    $toPay = \App\Models\Order::where('payment_status', 'To Pay')->count();
    $toShip = \App\Models\Order::where('payment_status', 'To Ship')->count();
    $toReceive = \App\Models\Order::where('payment_status', 'To Receive')->count();

    $orders = \App\Models\OrderItem::with(['product', 'order.user'])
                ->latest()
                ->take(5)
                ->get();

    return view('admin.dashboard', compact(
        'totalOrders', 'pending', 'toPay', 'toShip', 'toReceive', 'orders'
    ));
}

}
