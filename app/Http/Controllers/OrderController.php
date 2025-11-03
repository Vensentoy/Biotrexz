<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    /**
     * Display all orders for the logged-in user.
     */
    public function index()
    {$orders = Order::with(['orderItems.product'])
    ->where('user_id', auth()->id())
    ->latest()
    ->get();


        return view('orders.listoforder', compact('orders'));
    }

    /**
     * Cancel an order.
     */
    public function cancel($id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found.']);
        }

        if ($order->status === 'cancelled') {
            return response()->json(['success' => false, 'message' => 'Order already cancelled.']);
        }

        if ($order->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Only pending orders can be cancelled.']);
        }

        $order->status = 'cancelled';
        $order->save();

        return response()->json(['success' => true, 'message' => 'Order cancelled successfully.']);
    }
    public function orders()
{
    $orders = Order::with('user')->latest()->get();
    return view('admin.orders', compact('orders'));
}
public function myOrders()
{
    $userId = auth()->id();

    $orders = \App\Models\OrderItem::whereHas('order', function ($q) use ($userId) {
        $q->where('user_id', $userId);
    })
    ->with(['product', 'order'])
    ->latest()
    ->get();

    return view('user.orders', compact('orders'));
}

}
