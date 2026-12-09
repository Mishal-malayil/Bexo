<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;

class BexoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create or update the four active categories
        $categories = [
            [
                'name' => 'Shoes',
                'slug' => 'shoes',
                'description' => 'Fashionable and comfortable shoes',
            ],
            [
                'name' => 'Chappals',
                'slug' => 'chappals',
                'description' => 'Comfortable and stylish chappals',
            ],
            [
                'name' => 'Sunglasses',
                'slug' => 'sunglasses',
                'description' => 'Trendy sunglasses',
            ],
            [
                'name' => 'Bracelets',
                'slug' => 'bracelets',
                'description' => 'Fashion bracelets',
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::updateOrCreate(
                ['slug' => $categoryData['slug']],
                array_merge($categoryData, ['is_active' => true])
            );
        }

        // 2. Rename the existing Sandals category
        $oldSandals = Category::where('slug', 'sandals')->first();

        if ($oldSandals) {
            $chappals = Category::where('slug', 'chappals')->first();

            if ($chappals) {
                Product::where('category_id', $oldSandals->id)
                    ->update(['category_id' => $chappals->id]);

                $oldSandals->delete();
            } else {
                $oldSandals->update([
                    'name' => 'Chappals',
                    'slug' => 'chappals',
                    'description' => 'Comfortable and stylish chappals',
                    'is_active' => true,
                ]);
            }
        }

        // 3. Deactivate Bags and Watches
        Category::whereIn('slug', ['bags', 'watches'])
            ->update(['is_active' => false]);

        // 4. Update existing Sandals product category
        Product::where('slug', 'brown-casual-sandals')
            ->update([
                'category_id' => Category::where('slug', 'chappals')->value('id')
            ]);

        // 5. Create or update sample products
        $products = [
            [
                'category' => 'shoes',
                'name' => 'Black Sports Shoes',
                'slug' => 'black-sports-shoes',
                'description' => 'Comfortable black sports shoes for daily use.',
                'price' => 1499,
                'compare_price' => 1999,
                'sku' => 'BEXO-SHOE-001',
                'stock' => 20,
            ],
            [
                'category' => 'shoes',
                'name' => 'White Casual Shoes',
                'slug' => 'white-casual-shoes',
                'description' => 'Stylish white casual shoes.',
                'price' => 1299,
                'compare_price' => 1699,
                'sku' => 'BEXO-SHOE-002',
                'stock' => 15,
            ],
            [
                'category' => 'chappals',
                'name' => 'Brown Casual Sandals',
                'slug' => 'brown-casual-sandals',
                'description' => 'Lightweight brown chappals.',
                'price' => 699,
                'compare_price' => 899,
                'sku' => 'BEXO-SAND-001',
                'stock' => 25,
            ],
            [
                'category' => 'sunglasses',
                'name' => 'Black Aviator Sunglasses',
                'slug' => 'black-aviator-sunglasses',
                'description' => 'Classic black aviator sunglasses.',
                'price' => 499,
                'compare_price' => 699,
                'sku' => 'BEXO-SUN-001',
                'stock' => 30,
            ],
            [
                'category' => 'bracelets',
                'name' => 'Silver Fashion Bracelet',
                'slug' => 'silver-fashion-bracelet',
                'description' => 'Simple silver fashion bracelet.',
                'price' => 299,
                'compare_price' => 399,
                'sku' => 'BEXO-BRACE-001',
                'stock' => 40,
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where(
                'slug',
                $productData['category']
            )->firstOrFail();

            $product = Product::updateOrCreate(
                ['slug' => $productData['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                    'slug' => $productData['slug'],
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'compare_price' => $productData['compare_price'],
                    'sku' => $productData['sku'],
                    'stock' => $productData['stock'],
                    'is_featured' => false,
                    'status' => 'active',
                ]
            );

            if ($productData['category'] === 'shoes') {
                foreach (['7', '8', '9'] as $size) {
                    ProductVariant::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'size' => $size,
                            'color' => 'Black',
                        ],
                        [
                            'stock' => 5,
                            'sku' => $productData['sku'] . '-' . $size,
                        ]
                    );
                }
            }
        }

        $this->command->info('Bexo categories and products updated!');
    }
}
