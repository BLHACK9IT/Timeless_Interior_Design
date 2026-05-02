<?php
// app/Http/Controllers/Admin/ProductImageController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Store multiple images for a product
     */
    public function store(Request $request, Product $product)
    {
        \Log::info('=== IMAGE UPLOAD STARTED ===');
        \Log::info('Product ID: ' . $product->id);
        \Log::info('Files received:', $request->allFiles());

        $request->validate([
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $uploadedImages = [];

        foreach ($request->file('images') as $key => $image) {
            try {
                \Log::info("Processing image {$key}: " . $image->getClientOriginalName());

                // Store image
                $imagePath = $image->store('products', 'public');
                
                // Create image record
                $productImage = $product->images()->create([
                    'image_url' => '/storage/' . $imagePath,
                    'alt_text' => $product->name . ' - Image ' . ($key + 1),
                    'is_primary' => $key === 0 && $product->images()->count() === 0, // First image becomes primary
                    'order_index' => $product->images()->count() + $key
                ]);

                $uploadedImages[] = $productImage;
                \Log::info("Image stored successfully: {$imagePath}");

            } catch (\Exception $e) {
                \Log::error("Failed to upload image: " . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload one or more images: ' . $e->getMessage()
                ], 500);
            }
        }

        \Log::info('=== IMAGE UPLOAD COMPLETED ===');

        return response()->json([
            'success' => true,
            'message' => 'Images uploaded successfully',
            'images' => $uploadedImages
        ]);
    }

    /**
     * Set primary image
     */
    public function setPrimary(ProductImage $image)
    {
        // Remove primary from all other images of this product
        ProductImage::where('product_id', $image->product_id)
                   ->update(['is_primary' => false]);

        // Set this image as primary
        $image->update(['is_primary' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Primary image updated successfully'
        ]);
    }

    /**
     * Delete a product image
     */
    public function destroy(ProductImage $image)
    {
        try {
            \Log::info('Deleting image:', ['image_id' => $image->id]);

            // Delete physical file
            if ($image->image_url) {
                $filePath = str_replace('/storage/', '', $image->image_url);
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                    \Log::info('File deleted: ' . $filePath);
                }
            }

            // Delete database record
            $image->delete();

            // If this was the primary image, set a new primary
            if ($image->is_primary) {
                $newPrimary = ProductImage::where('product_id', $image->product_id)->first();
                if ($newPrimary) {
                    $newPrimary->update(['is_primary' => true]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error('Image deletion failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error deleting image: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reorder images
     */
    public function reorder(Request $request, Product $product)
    {
        $request->validate([
            'order' => 'required|array'
        ]);

        foreach ($request->order as $position => $imageId) {
            ProductImage::where('id', $imageId)
                       ->where('product_id', $product->id)
                       ->update(['order_index' => $position]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Images reordered successfully'
        ]);
    }
}