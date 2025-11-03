<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class AdminOrderController extends Controller
{
    /**
     * Show all orders
     */
    public function index()
    {
        $orders = Order::with(['user', 'orderItems'])->latest()->get();

        return view('admin.orders', compact('orders'));
    }

    /**
     * Update order status (monitored by admin)
     * Flow: pending → to pay → to ship → to receive → to rate
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,to pay,to ship,to receive,to rate',
        ]);

        $order = Order::findOrFail($id);

        // Update order
        $order->update(['status' => $request->status]);

        // Reflect on all related order items
        $order->orderItems()->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully!',
        ]);
    }

    /**
     * Optional: confirm payment (admin action)
     */
    public function confirm(Order $order)
    {
        $order->update([
            'status' => 'to ship',
            'payment_status' => 'paid',
        ]);

        $order->orderItems()->update(['status' => 'to ship']);

        return redirect()->back()->with('success', 'Order marked as paid and ready to ship!');
    }
}
