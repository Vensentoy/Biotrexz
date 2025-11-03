<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class AdminOrderController extends Controller
{


public function index()
{
    $orders = Order::with(['user', 'orderItems.product'])
        ->latest()
        ->get();

    return view('admin.orders', compact('orders'));
}



    // ✅ Update order status
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:Pending,To Pay,To Ship,To Receive,To Rate,Completed',
        ]);

        $orderItem = OrderItem::findOrFail($id);
        $orderItem->update(['status' => $validated['status']]);

        return back()->with('success', 'Order status updated successfully!');
    }

    // ✅ Update or verify payment method
    public function updatePayment(Request $request, OrderItem $orderItem)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string|in:COD,Gcash,Bank',
            'payment_proof' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('payment_proof')) {
            $filename = $request->file('payment_proof')->store('payment_proofs', 'public');
            $validated['payment_proof'] = $filename;
        }

        $orderItem->update($validated);

        return back()->with('success', 'Payment method updated successfully!');
    }

    // ✅ Confirm / mark order as paid
    public function confirm($id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'status' => 'paid',
            'payment_status' => 'paid',
        ]);

        if (method_exists($order, 'orderItems')) {
            $order->orderItems()->update(['status' => 'paid']);
        }

        return redirect()->back()->with('success', 'Order marked as paid successfully.');
    }

    
}
