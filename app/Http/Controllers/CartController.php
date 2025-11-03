<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class CartController extends Controller
{
    /**
     * 🛒 Display the current user's cart.
     */
    public function viewCart()
    {
        $cart = Cart::where('user_id', Auth::id())->get();
        $total = $cart->sum(fn($item) => $item->price * $item->quantity);

        return view('cart', compact('cart', 'total'));
    }

    /**
     * ➕ Add item to cart (based on product_id + variant).
     */
    public function add(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add items.'
            ]);
        }

        $validated = $request->validate([
            'product_id'   => 'required|integer|exists:products,id',
            'product_name' => 'required|string',
            'price'        => 'required|numeric',
            'color'        => 'nullable|string',
            'size'         => 'nullable|string',
            'image'        => 'nullable|string',
        ]);

        $exists = Cart::where('user_id', $user->id)
            ->where('product_id', $validated['product_id'])
            ->where('color', $validated['color'])
            ->where('size', $validated['size'])
            ->first();

        if ($exists) {
            $exists->increment('quantity');
        } else {
            Cart::create([
                'user_id'      => $user->id,
                'product_id'   => $validated['product_id'],
                'product_name' => $validated['product_name'],
                'price'        => $validated['price'],
                'color'        => $validated['color'],
                'size'         => $validated['size'],
                'quantity'     => 1,
                'image'        => $validated['image'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Added to cart!'
        ]);
    }

    /**
     * ➖ Update quantity.
     */
    public function update(Request $request, $id)
    {
        $cart = Cart::where('user_id', Auth::id())->find($id);

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found.'
            ]);
        }

        $cart->update(['quantity' => (int) $request->quantity]);

        return response()->json(['success' => true]);
    }

    /**
     * 🗑 Remove item.
     */
    public function remove($id)
    {
        Cart::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();

        return response()->json(['success' => true]);
    }

    /**
     * ⚡ Buy Now (session-based single checkout).
     */
    public function buyNow(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please sign in.'
            ], 401);
        }

        $validated = $request->validate([
            'product_id'   => 'required|integer|exists:products,id',
            'product_name' => 'required|string',
            'price'        => 'required|numeric',
            'color'        => 'nullable|string',
            'size'         => 'nullable|string',
            'image'        => 'nullable|string',
        ]);

        session(['buy_now_item' => $validated]);

        return response()->json([
            'success'  => true,
            'redirect' => route('cart.singleCheckout', [
                'id' => $validated['product_id']
            ]),
        ]);
    }

    /**
     * 🧾 Checkout page for Buy Now.
     */
    public function singleCheckout($id)
    {
        $item = session('buy_now_item');

        if (!$item || (string)$item['product_id'] !== (string)$id) {
            return redirect()
                ->route('cart.view')
                ->with('error', 'Invalid Buy Now item.');
        }

        $items = collect([[
            'product_id'   => $item['product_id'],
            'product_name' => $item['product_name'],
            'price'        => $item['price'],
            'quantity'     => 1,
            'color'        => $item['color'],
            'size'         => $item['size'],
            'image'        => $item['image'] ?? 'default.png',
        ]]);

        $total = $item['price'];

        return view('checkout', [
            'items'      => $items,
            'total'      => $total,
            'is_buy_now' => true,
        ]);
    }

    /**
     * ✅ Confirm Buy Now Order.
     */
    public function confirmSingleOrder()
    {
        $item = session('buy_now_item');
        $user = Auth::user();

        if (!$item || !$user) {
            return redirect()
                ->route('cart.view')
                ->with('error', 'Invalid or missing item.');
        }

        DB::transaction(function () use ($item, $user) {
            $order = Order::create([
                'user_id' => $user->id,
                'total'   => $item['price'],
                'status'  => 'Pending',
            ]);

            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item['product_id'],
                'product_name' => $item['product_name'],
                'price'        => $item['price'],
                'quantity'     => 1,
                'color'        => $item['color'],
                'size'         => $item['size'],
                'image'        => $item['image'] ?? null,
            ]);
        });

        session()->forget('buy_now_item');

        return redirect()
            ->route('orders.list')
            ->with('success', 'Order placed successfully!');
    }

    /**
     * 🧾 Checkout all items in cart.
     */
    public function checkout()
    {
        $cart = Cart::where('user_id', Auth::id())->get();

        if ($cart->isEmpty()) {
            return redirect()
                ->route('cart.view')
                ->with('error', 'Your cart is empty.');
        }

        $total = $cart->sum(fn($i) => $i->price * $i->quantity);

        return view('checkout', [
            'items'      => $cart,
            'total'      => $total,
            'is_buy_now' => false,
        ]);
    }

    /**
     * 💳 Process checkout (DB cart).
     */
    public function processCheckout()
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->get();

        if ($cart->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.'
            ]);
        }

        DB::transaction(function () use ($cart, $user) {
            $order = Order::create([
                'user_id' => $user->id,
                'total'   => $cart->sum(fn($i) => $i->price * $i->quantity),
                'status'  => 'Pending',
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $item->product_id,
                    'product_name' => $item->product_name,
                    'price'        => $item->price,
                    'quantity'     => $item->quantity,
                    'color'        => $item->color,
                    'size'         => $item->size,
                    'image'        => $item->image,
                ]);
            }

            Cart::where('user_id', $user->id)->delete();
        });

        return response()->json([
            'success'  => true,
            'message'  => 'Order placed successfully!',
            'redirect' => route('orders.list'),
        ]);
    }

    /**
     * 🧹 Clear entire cart.
     */
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();

        return response()->json(['success' => true]);
    }
}
