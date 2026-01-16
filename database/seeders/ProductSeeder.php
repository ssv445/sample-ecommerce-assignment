<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Bluetooth Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation and 30-hour battery life.',
                'price' => 79.99,
                'stock_quantity' => 50,
            ],
            [
                'name' => 'Smart Watch Pro',
                'description' => 'Advanced smartwatch with health monitoring, GPS, and water resistance.',
                'price' => 199.99,
                'stock_quantity' => 30,
            ],
            [
                'name' => 'Portable Power Bank 20000mAh',
                'description' => 'Fast-charging power bank with dual USB ports and LED display.',
                'price' => 39.99,
                'stock_quantity' => 100,
            ],
            [
                'name' => 'Mechanical Gaming Keyboard',
                'description' => 'RGB backlit mechanical keyboard with Cherry MX switches.',
                'price' => 129.99,
                'stock_quantity' => 25,
            ],
            [
                'name' => 'Wireless Gaming Mouse',
                'description' => 'Ergonomic gaming mouse with customizable DPI and RGB lighting.',
                'price' => 59.99,
                'stock_quantity' => 40,
            ],
            [
                'name' => 'USB-C Hub 7-in-1',
                'description' => 'Multi-port USB-C hub with HDMI, USB 3.0, SD card reader, and power delivery.',
                'price' => 49.99,
                'stock_quantity' => 60,
            ],
            [
                'name' => 'Laptop Stand Adjustable',
                'description' => 'Ergonomic aluminum laptop stand with adjustable height and angle.',
                'price' => 34.99,
                'stock_quantity' => 45,
            ],
            [
                'name' => 'Webcam 1080p HD',
                'description' => 'Full HD webcam with built-in microphone and privacy cover.',
                'price' => 69.99,
                'stock_quantity' => 35,
            ],
            [
                'name' => 'Wireless Charging Pad',
                'description' => '15W fast wireless charging pad compatible with all Qi-enabled devices.',
                'price' => 24.99,
                'stock_quantity' => 80,
            ],
            [
                'name' => 'Bluetooth Speaker Portable',
                'description' => 'Waterproof portable speaker with 360-degree sound and 12-hour playtime.',
                'price' => 89.99,
                'stock_quantity' => 55,
            ],
            [
                'name' => 'SSD External 1TB',
                'description' => 'Ultra-fast portable SSD with USB 3.2 and shock-resistant design.',
                'price' => 119.99,
                'stock_quantity' => 20,
            ],
            [
                'name' => 'Noise Cancelling Earbuds',
                'description' => 'True wireless earbuds with ANC and touch controls.',
                'price' => 149.99,
                'stock_quantity' => 3,  // Low stock for testing
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
