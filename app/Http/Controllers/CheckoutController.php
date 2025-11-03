<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    /**
     * ✅ Unified checkout page (handles single product & cart checkout)
     */
    public function show(Request $request, $id = null)
    {
        $user = auth()->user();

        // ✅ SINGLE PRODUCT CHECKOUT
        if ($id) {
            $product = Product::findOrFail($id);
            $color = $request->query('color');
            $size  = $request->query('size');

            $items = [[
                'id'       => $product->id,
                'name'     => $product->name,
                'image'    => $product->image,
                'price'    => $product->price,
                'quantity' => 1,
                'color'    => $color,
                'size'     => $size,
            ]];
        }
        // ✅ MULTI-ITEM CHECKOUT (from cart)
        else {
            $items = session('checkout_items', []);
            if (empty($items)) {
                return redirect()->route('cart.view')->with('error', 'Your cart is empty.');
            }
        }

        // ✅ Totals
        $subtotal   = collect($items)->sum(fn($i) => $i['price'] * $i['quantity']);
        $shipping   = $subtotal < 3000 ? 150 : ($subtotal < 8000 ? 50 : 0);
        $grandTotal = $subtotal + $shipping;
if ($id) {
    session()->forget('checkout_items'); // add this line
}

        return view('checkout', compact('items', 'subtotal', 'shipping', 'grandTotal', 'user'));
    }

    /**
     * ✅ AJAX: “Checkout All” from Cart
     */
    public function storeCart(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Login required.'], 403);
        }

        $items = $request->input('items');
        if (empty($items) || !is_array($items)) {
            return response()->json(['success' => false, 'message' => 'Cart is empty.'], 400);
        }

        // ✅ Save selected cart items in session
        session(['checkout_items' => $items]);

        return response()->json(['success' => true]);
    }

    /**
     * ✅ Non-AJAX single product checkout
     */
    public function checkoutSingle($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $product = Product::findOrFail($id);
        $items = [[
            'id'       => $product->id,
            'name'     => $product->name,
            'image'    => $product->image,
            'price'    => $product->price,
            'quantity' => 1,
        ]];

        $subtotal   = $product->price;
        $shipping   = $subtotal < 3000 ? 150 : ($subtotal < 8000 ? 50 : 0);
        $grandTotal = $subtotal + $shipping;

        return view('checkout', compact('items', 'subtotal', 'shipping', 'grandTotal', 'product'));
    }

    /**
     * ✅ Place order (from checkout page)
     */
  public function complete(Request $request)
{
    $user = Auth::user();
    $items = $request->input('items', []);

    if (empty($items)) {
        return back()->with('error', 'No items found for checkout.');
    }

    $subtotal = 0;
    $validatedItems = [];

    foreach ($items as $item) {
        $productId = $item['id'] ?? null;
        $product = $productId ? Product::find($productId) : null;

        // ✅ Always pull actual product details from DB
        if (!$product) {
            continue;
        }

        $qty = isset($item['quantity']) ? (int)$item['quantity'] : 1;
        $subtotal += $product->price * $qty;

        $validatedItems[] = [
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'image'        => $product->image,
            'quantity'     => $qty,
            'color'        => $item['color'] ?? null,
            'size'         => $item['size'] ?? null,
            'price'        => $product->price,
        ];
    }

    if (empty($validatedItems)) {
        return back()->with('error', 'No valid items found for checkout.');
    }

    $shipping   = $subtotal < 3000 ? 150 : ($subtotal < 8000 ? 50 : 0);
    $grandTotal = $subtotal + $shipping;

    // ✅ Create order
    $order = Order::create([
    'user_id' => auth()->id(),
    'total' => $grandTotal,
    'status' => 'pending',
    'shipping_fee' => $shipping,
    'payment_method' => $request->input('payment_method', 'cod'),
    'payment_status' => $request->input('payment_method') === 'cod' ? 'unpaid' : 'pending',
]);
    // ✅ Save each order item with real product info
    foreach ($validatedItems as $item) {
        OrderItem::create([
            'order_id'     => $order->id,
            'product_id'   => $item['product_id'],
            'product_name' => $item['product_name'],
            'image'        => $item['image'],
            'quantity'     => $item['quantity'],
            'color'        => $item['color'],
            'size'         => $item['size'],
            'price'        => $item['price'],
        ]);
    }

    // ✅ Clear sessions
    session()->forget(['cart', 'checkout_items']);

    return redirect()->route('orders.list')->with('success', 'Order placed successfully!');
}





    /**
     * ✅ Show order list
     */
    public function list()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('listoforder', compact('orders'));
    }

    /**
     * ✅ Cancel pending order
     */
    public function cancel($id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'You must be logged in.'], 401);
            }

            $order = Order::find($id);
            if (!$order) {
                return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
            }

            if ($order->user_id !== $user->id) {
                return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
            }

            if (strtolower($order->status) !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only pending orders can be cancelled.',
                    'order_status' => $order->status
                ], 400);
            }

            $order->delete();

            return response()->json([
                'success' => true,
                'message' => 'Order cancelled successfully.',
                'order_status' => 'cancelled'
            ]);
        } catch (\Throwable $e) {
            \Log::error('Order cancel error: '.$e->getMessage());
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }
}
