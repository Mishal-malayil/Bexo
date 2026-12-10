<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string|max:1000',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|size:6',
        ]);

        return DB::transaction(function () use ($request, $validated) {

            $cart = Cart::with([
                'items.product',
                'items.variant'
            ])->where('user_id', $request->user()->id)
              ->first();

            if (!$cart || $cart->items->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your cart is empty.',
                ], 422);
            }

            $subtotal = 0;

            foreach ($cart->items as $item) {
                $product = $item->product;
                $variant = $item->variant;

                if (!$product || $product->status !== 'active') {
                    abort(422, 'A product in your cart is unavailable.');
                }

                $stock = $variant ? $variant->stock : $product->stock;

                if ($item->quantity > $stock) {
                    abort(422, 'Insufficient stock for ' . $product->name);
                }

                $subtotal += (float) $product->price * $item->quantity;
            }

            $shippingCharge = 0;

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'BEXO-' . strtoupper(Str::random(10)),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'pincode' => $validated['pincode'],
                'subtotal' => $subtotal,
                'shipping_charge' => $shippingCharge,
                'total_amount' => $subtotal + $shippingCharge,
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'order_status' => 'pending',
            ]);

            foreach ($cart->items as $item) {
                $product = $item->product;
                $variant = $item->variant;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item->quantity,
                    'subtotal' => (float) $product->price * $item->quantity,
                ]);

                if ($variant) {
                    $variant->decrement('stock', $item->quantity);
                } else {
                    $product->decrement('stock', $item->quantity);
                }
            }

            $cart->items()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully.',
                'data' => $order->load('items'),
            ], 201);
        });
    }
    public function index(Request $request)
{
    $orders = Order::with([
        'items.product.images',
        'items.variant'
    ])
    ->where('user_id', $request->user()->id)
    ->latest()
    ->get();

    return response()->json([
        'success' => true,
        'message' => 'Orders retrieved successfully.',
        'data' => $orders
    ]);
}

public function show(Request $request, $id)
{
    $order = Order::with([
        'items.product.images',
        'items.variant'
    ])
    ->where('user_id', $request->user()->id)
    ->where('id', $id)
    ->firstOrFail();

    return response()->json([
        'success' => true,
        'message' => 'Order details retrieved successfully.',
        'data' => $order
    ]);
}
}