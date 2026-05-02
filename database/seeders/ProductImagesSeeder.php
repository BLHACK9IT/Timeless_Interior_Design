<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class ProductImagesSeeder extends Seeder
{
    public function run()
    {
        // Get all products
        $products = Product::all();
        
        // Sample image URLs (using placeholder images for demo)
        $sampleImages = [
            '/images/placeholder-product.png',
            '/images/placeholder-product.png', 
            '/images/placeholder-product.png',
            '/images/placeholder-product.png'
        ];
        
        foreach ($products as $product) {
            // Add 2-4 sample images for each product
            $imageCount = rand(2, 4);
            
            for ($i = 0; $i < $imageCount; $i++) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $sampleImages[$i] ?? '/images/placeholder-product.jpg',
                    'alt_text' => "{$product->name} - View " . ($i + 1),
                    'is_primary' => $i === 0, // First image is primary
                    'order_index' => $i
                ]);
            }
        }
        
        $this->command->info('Sample product images created successfully!');
    }
}