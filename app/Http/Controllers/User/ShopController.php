<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // Get filter parameters
        $category = $request->get('category');
        $search = $request->get('search');
        $sort = $request->get('sort', 'latest');

        // Start query
        $products = Product::where('is_active', true)
            ->with(['category']);

        // Apply category filter
        if ($category && $category !== 'all') {
            $products->whereHas('category', function($query) use ($category) {
                $query->where('slug', $category);
            });
        }

        // Apply search filter
        if ($search) {
            $products->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        // Apply sorting
        switch ($sort) {
            case 'price_low':
                $products->orderBy('price', 'asc');
                break;
            case 'price_high':
                $products->orderBy('price', 'desc');
                break;
            case 'name':
                $products->orderBy('name', 'asc');
                break;
            case 'featured':
                $products->orderBy('is_featured', 'desc')->orderBy('created_at', 'desc');
                break;
            default: // latest
                $products->orderBy('created_at', 'desc');
                break;
        }

        $products = $products->paginate(12);

        // Get favorites status for each product if user is logged in to avoid N+1 queries
        $favoriteProductIds = [];
        if (Auth::check()) {
            try {
                $favoriteProductIds = Favorite::where('user_id', Auth::id())
                    ->pluck('product_id')
                    ->toArray();
            } catch (\Exception $e) {
                // If the favorites table doesn't exist yet (migration not run) or any DB error,
                // fail gracefully and continue with an empty favorites array.
                \Log::warning('Could not load favorite product ids: ' . $e->getMessage());
                $favoriteProductIds = [];
            }
        }

        // Get all active categories for filter
        $categories = Category::where('is_active', true)->get();

    return view('user.shop.index', compact('products', 'categories', 'category', 'search', 'sort', 'favoriteProductIds'));
    }

    public function show(Product $product)
    {
        // Ensure product is active
        if (!$product->is_active) {
            abort(404);
        }

        // Load relationships
        $product->load(['category']);

        // Check if product is in user's favorites
        $isInFavorite = false;
        if (Auth::check()) {
            $isInFavorite = Favorite::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->exists();
        }

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(4)
            ->get();

    return view('user.shop.show', compact('product', 'relatedProducts', 'isInFavorite'));
    }

    // public function show(Product $product)
    // {
    //     // Get related products (same category, excluding current product)
    //     $relatedProducts = Product::where('category_id', $product->category_id)
    //         ->where('id', '!=', $product->id)
    //         ->where('in_stock', true)
    //         ->inRandomOrder()
    //         ->limit(4)
    //         ->get();

    //     return view('user.shop.show', [
    //         'product' => $product,
    //         'relatedProducts' => $relatedProducts
    //     ]);
    // }
}