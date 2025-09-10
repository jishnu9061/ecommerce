<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'title'       => 'Laptop Pro 15"',
                'slug'        => Str::slug('Laptop Pro 15'),
                'description' => 'High-performance laptop for developers and designers.',
                'price'       => 1500.00,
                'stock'       => 25,
                'sku'         => 'LAP-001',
                'image'       => 'products/laptop.png',
            ],
            [
                'title'       => 'Wireless Mouse',
                'slug'        => Str::slug('Wireless Mouse'),
                'description' => 'Ergonomic wireless mouse with long battery life.',
                'price'       => 25.99,
                'stock'       => 200,
                'sku'         => 'MOU-001',
                'image'       => 'products/mouse.png',
            ],
            [
                'title'       => 'E-book: Learn Laravel',
                'slug'        => Str::slug('E-book Learn Laravel'),
                'description' => 'Comprehensive guide to mastering the Laravel framework.',
                'price'       => 9.99,
                'stock'       => 999,
                'sku'         => 'EBK-001',
                'image'       => 'products/ebook.png',
            ],
            [
                'title'       => 'Noise Cancelling Headphones',
                'slug'        => Str::slug('Noise Cancelling Headphones'),
                'description' => 'Premium over-ear headphones with noise cancellation.',
                'price'       => 299.00,
                'stock'       => 50,
                'sku'         => 'HPH-001',
                'image'       => 'products/headphones.png',
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['sku' => $product['sku']],
                $product
            );
        }
    }
}
