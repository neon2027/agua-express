<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Gallons (sealed/bottled gallon containers)
            [
                'name' => '5-Liter Purified Water',
                'description' => 'Sealed 5-liter purified drinking water. Perfect for personal use.',
                'type' => 'gallon',
                'size_label' => '5L',
                'price' => 25.00,
                'image' => 'images/products/5l-purified.jpg',
            ],
            [
                'name' => '10-Liter Purified Water',
                'description' => 'Sealed 10-liter purified drinking water. Great for families.',
                'type' => 'gallon',
                'size_label' => '10L',
                'price' => 45.00,
                'image' => 'images/products/10l-purified.webp',
            ],
            [
                'name' => '20-Liter Purified Water',
                'description' => 'Standard 20-liter purified water dispenser gallon.',
                'type' => 'gallon',
                'size_label' => '20L',
                'price' => 80.00,
                'image' => 'images/products/20l-round-gallon.jpg',
            ],

            // Jugs (reusable empty containers for purchase)
            [
                'name' => 'Standard Round Jug',
                'description' => 'Standard 20-liter round plastic water jug for refilling.',
                'type' => 'jug',
                'size_label' => '20L Round',
                'price' => 150.00,
                'image' => 'images/products/jug-round-standard.jpg',
            ],
            [
                'name' => 'Slim Square Jug',
                'description' => 'Slim 20-liter square plastic water jug, easy to carry.',
                'type' => 'jug',
                'size_label' => '20L Slim',
                'price' => 170.00,
                'image' => 'images/products/20l-slim-jug.jpg',
            ],

            // Refills (bring your own empty jug, pay for refill only)
            [
                'name' => 'Purified Water Refill',
                'description' => 'Refill your empty 20-liter jug with purified drinking water.',
                'type' => 'refill',
                'size_label' => '20L Purified',
                'price' => 35.00,
                'image' => 'images/products/5gal-round-jug.jpg',
            ],
            [
                'name' => 'Mineral Water Refill',
                'description' => 'Refill your empty 20-liter jug with mineral enriched water.',
                'type' => 'refill',
                'size_label' => '20L Mineral',
                'price' => 45.00,
                'image' => 'images/products/10l-jug-empty.jpg',
            ],
            [
                'name' => 'Alkaline Water Refill',
                'description' => 'Refill your empty 20-liter jug with alkaline water (pH 8+).',
                'type' => 'refill',
                'size_label' => '20L Alkaline',
                'price' => 55.00,
                'image' => 'images/products/alkaline-water-gallon.png',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name'], 'type' => $product['type']],
                $product
            );
        }
    }
}
