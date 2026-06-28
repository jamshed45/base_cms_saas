<?php

namespace Database\Seeders;

use App\Enums\ProductCategoryEnum;
use App\Enums\ProductStatusEnum;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'          => 'MacBook Pro 16"',
                'sku'           => 'MBP-16-2024',
                'description'   => 'The most powerful MacBook Pro ever, featuring the M3 Max chip with 40-core GPU and 128GB unified memory.',
                'price'         => 2499.00,
                'compare_price' => 2799.00,
                'cost'          => 1800.00,
                'stock'         => 45,
                'category'      => ProductCategoryEnum::Electronics->value,
                'status'        => ProductStatusEnum::Active->value,
                'is_featured'   => true,
            ],
            [
                'name'          => 'Wireless Noise-Cancelling Headphones',
                'sku'           => 'WNC-HP-001',
                'description'   => 'Premium over-ear headphones with active noise cancellation and 30-hour battery life.',
                'price'         => 299.99,
                'compare_price' => 399.99,
                'cost'          => 120.00,
                'stock'         => 150,
                'category'      => ProductCategoryEnum::Electronics->value,
                'status'        => ProductStatusEnum::Active->value,
                'is_featured'   => true,
            ],
            [
                'name'          => 'Classic Oxford Shirt',
                'sku'           => 'CLO-OXFD-BLU-M',
                'description'   => 'Premium 100% cotton Oxford shirt with slim fit cut. Machine washable.',
                'price'         => 59.99,
                'compare_price' => null,
                'cost'          => 18.00,
                'stock'         => 320,
                'category'      => ProductCategoryEnum::Clothing->value,
                'status'        => ProductStatusEnum::Active->value,
                'is_featured'   => false,
            ],
            [
                'name'          => 'Clean Code: A Handbook of Agile Software',
                'sku'           => 'BK-CLEANCODE',
                'description'   => 'A must-read for every software developer. Learn to write readable, maintainable code.',
                'price'         => 34.99,
                'compare_price' => null,
                'cost'          => 12.00,
                'stock'         => 88,
                'category'      => ProductCategoryEnum::Books->value,
                'status'        => ProductStatusEnum::Active->value,
                'is_featured'   => false,
            ],
            [
                'name'          => 'Premium Yoga Mat',
                'sku'           => 'SPT-YOGA-001',
                'description'   => 'Eco-friendly non-slip yoga mat, 6mm thick with carrying strap.',
                'price'         => 49.99,
                'compare_price' => 69.99,
                'cost'          => 15.00,
                'stock'         => 3,
                'category'      => ProductCategoryEnum::Sports->value,
                'status'        => ProductStatusEnum::Active->value,
                'is_featured'   => false,
            ],
            [
                'name'          => 'Smart Home Hub Gen 3',
                'sku'           => null,
                'description'   => null,
                'price'         => 149.99,
                'compare_price' => null,
                'cost'          => null,
                'stock'         => 0,
                'category'      => ProductCategoryEnum::Electronics->value,
                'status'        => ProductStatusEnum::Draft->value,
                'is_featured'   => false,
            ],
        ];

        foreach ($products as $data) {
            $slug = Str::slug($data['name']);

            Product::firstOrCreate(
                ['slug' => $slug],
                array_merge($data, ['slug' => $slug])
            );
        }

        $this->command->info('✓ Sample products seeded.');
    }
}
