<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductImageController extends Controller
{
    // Upload product image
    public function store(Request $request, $productId)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_primary' => 'nullable|boolean',
        ]);

        $product = Product::findOrFail($productId);

        $path = $request->file('image')->store('products', 'public');

        $image = $product->images()->create([
            'image_path' => $path,
            'is_primary' => $request->boolean('is_primary'),
        ]);

        return response()->json([
            'message' => 'Product image uploaded successfully',
            'image' => $image,
        ], 201);
    }

    // Delete product image
    public function destroy($imageId)
    {
        $image = ProductImage::findOrFail($imageId);

        Storage::disk('public')->delete($image->image_path);

        $image->delete();

        return response()->json([
            'message' => 'Product image deleted successfully',
        ]);
    }
}
