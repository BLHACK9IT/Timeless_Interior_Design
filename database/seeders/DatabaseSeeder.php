<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Regular Users (Excluding Admin)[cite: 1]
        User::create([
            'name' => 'Standard User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user', // Explicitly setting role[cite: 1]
        ]);

        // 2. Seed Categories[cite: 5]
        $categories = [
            ['name' => 'Web Templates', 'slug' => 'web-templates', 'description' => 'Full-stack Laravel & React templates.'],
            ['name' => 'Brand Assets', 'slug' => 'brand-assets', 'description' => 'Logos and thematic palettes for Flux and BLHACK.'],
            ['name' => 'Trading Tools', 'slug' => 'trading-tools', 'description' => 'Scripts for VIX75 and automated trading.'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // 3. Seed Products[cite: 6]
        $catId = Category::first()->id;
        
        $products = [
            [
                'name' => 'Easy Find Pro',
                'slug' => 'easy-find-pro',
                'description' => 'Comprehensive business listing platform.',
                'price' => 15000.00,
                'category_id' => $catId,
                'stock_quantity' => 50,
                'sku' => 'EF-001',
            ],
            [
                'name' => 'Flux UI Kit',
                'slug' => 'flux-ui-kit',
                'description' => 'Modern dashboard components for React.',
                'price' => 5000.00,
                'category_id' => $catId,
                'stock_quantity' => 100,
                'sku' => 'FLUX-01',
            ],
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }

        // 4. Seed Product Images[cite: 8]
        $firstProduct = Product::first();
        $firstProduct->images()->create([
            'image_url' => 'https://via.placeholder.com/640x480.png/004466?text=EasyFind',
            'is_primary' => true,
            'alt_text' => 'Easy Find Main Image',
        ]);
    }
}