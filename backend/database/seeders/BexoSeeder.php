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
        // 1. Create categories
        $categories = [
            [
                'name' => 'Shoes',
                'slug' => 'shoes',
                'description' => 'Fashionable and comfortable shoes',
            ],
            [
                'name' => 'Sandals',
                'slug' => 'sandals',
                'description' => 'Stylish sandals for everyday use',
            ],
            [
                'name' => 'Watches',
                'slug' => 'watches',
                'description' => 'Modern and classic watches',
            ],
            [
                'name' => 'Sunglasses',
                'slug' => 'sunglasses',
                'description' => 'Trendy sunglasses',
            ],
            [
                'name' => 'Bags',
                'slug' => 'bags',
                'description' => 'Fashion and travel bags',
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

        // 2. Create products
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
                'category' => 'sandals',
                'name' => 'Brown Casual Sandals',
                'slug' => 'brown-casual-sandals',
                'description' => 'Lightweight brown sandals.',
                'price' => 699,
                'compare_price' => 899,
                'sku' => 'BEXO-SAND-001',
                'stock' => 25,
            ],
            [
                'category' => 'watches',
                'name' => 'Classic Black Watch',
                'slug' => 'classic-black-watch',
                'description' => 'Elegant black wrist watch.',
                'price' => 999,
                'compare_price' => 1499,
                'sku' => 'BEXO-WATCH-001',
                'stock' => 12,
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
                'category' => 'bags',
                'name' => 'Black Travel Bag',
                'slug' => 'black-travel-bag',
                'description' => 'Spacious bag for travel and everyday use.',
                'price' => 1199,
                'compare_price' => 1599,
                'sku' => 'BEXO-BAG-001',
                'stock' => 10,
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

            // 3. Add sample variants for shoes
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

        $this->command->info('Bexo sample data created successfully!');
    }
}
