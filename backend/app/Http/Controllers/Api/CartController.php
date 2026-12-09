<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Get the logged-in user's cart
    public function index(Request $request)
    {
        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        $cart->load([
            'items.product.images',
            'items.variant',
        ]);

        return response()->json([
            'success' => true,
            'data' => $cart,
            'total' => $cart->items->sum(
                fn ($item) => $item->product->price * $item->quantity
            ),
        ]);
    }

    // Add product to cart
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request, $validated) {

            $product = Product::where('status', 'active')
                ->findOrFail($validated['product_id']);

            $variant = null;

            if (!empty($validated['product_variant_id'])) {
                $variant = ProductVariant::where('product_id', $product->id)
                    ->findOrFail($validated['product_variant_id']);
            }

            $stock = $variant ? $variant->stock : $product->stock;

            if ($validated['quantity'] > $stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Requested quantity exceeds available stock.',
                ], 422);
            }

            $cart = Cart::firstOrCreate([
                'user_id' => $request->user()->id,
            ]);

            $item = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->where('product_variant_id', $variant?->id)
                ->first();

            $newQuantity = $validated['quantity']
                + ($item?->quantity ?? 0);

            if ($newQuantity > $stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not enough stock available.',
                ], 422);
            }

            if ($item) {
                $item->update(['quantity' => $newQuantity]);
            } else {
                $item = CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'quantity' => $validated['quantity'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully.',
                'data' => $item->load(['product', 'variant']),
            ], 201);
        });
    }

    // Update cart item quantity
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $item = CartItem::whereHas('cart', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->findOrFail($id);

        $stock = $item->variant
            ? $item->variant->stock
            : $item->product->stock;

        if ($validated['quantity'] > $stock) {
            return response()->json([
                'success' => false,
                'message' => 'Requested quantity exceeds available stock.',
            ], 422);
        }

        $item->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cart quantity updated.',
            'data' => $item,
        ]);
    }

    // Remove item from cart
    public function destroy(Request $request, $id)
    {
        $item = CartItem::whereHas('cart', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->findOrFail($id);

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart.',
        ]);
    }
}
