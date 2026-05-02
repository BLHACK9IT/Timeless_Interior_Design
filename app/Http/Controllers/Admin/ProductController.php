<?php
namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\ProductImageController;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->checkAdmin();
    }

    private function checkAdmin()
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login first.');
        }
        
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Access denied: Admins only.');
        }
    }
    /**
     * Display a listing of the products.
     */
    public function index()
    {
        $products = Product::with(['category', 'images'])->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        \Log::info('=== PRODUCT CREATION STARTED ===');

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|unique:products,sku',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:1|max:50',
            'category_id' => 'required|exists:categories,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Ensure slug is unique. If the generated slug already exists, append -1, -2, ...
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $i = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $i++;
        }

        try {
            $product = Product::create([
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'short_description' => $request->short_description,
                'price' => $request->price,
                'sale_price' => $request->sale_price,
                'sku' => $request->sku ?? $this->generateSKU(),
                'stock_quantity' => $request->stock_quantity,
                'low_stock_threshold' => $request->low_stock_threshold ?? 5,
                'track_inventory' => $request->has('track_inventory'),
                'in_stock' => $request->stock_quantity > 0,
                'is_featured' => $request->has('is_featured'),
                'is_active' => $request->has('is_active'),
                'category_id' => $request->category_id,
            ]);

            \Log::info('Product created with ID: ' . $product->id);

            // Handle uploaded images (if any). Use ProductImage::storeImage helper so storage path
            // and DB column ('image_url') are populated consistently.
            if ($request->hasFile('images')) {
                $files = $request->file('images');
                foreach ($files as $index => $file) {
                    // mark first uploaded image as primary if there is no primary yet
                    $isPrimary = ($index === 0);
                    try {
                        ProductImage::storeImage($file, $product->id, $isPrimary);
                    } catch (\Exception $e) {
                        // log and continue — the product was created, but an image failed to save
                        \Log::error('Failed storing product image: ' . $e->getMessage());
                    }
                }
            }

            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully! You can now add images.');

        } catch (\Illuminate\Database\QueryException $e) {
            // Handle duplicate / unique constraint at DB level as a fallback
            \Log::error('Product create failed: ' . $e->getMessage());
            return back()
                ->withInput()
                ->withErrors(['name' => 'Failed creating product. It may already exist or there was a database error. Please try a different name.']);
        }
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:1|max:50',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'short_description' => $request->short_description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'sku' => $request->sku ?? $product->sku,
            'stock_quantity' => $request->stock_quantity,
            'low_stock_threshold' => $request->low_stock_threshold ?? 5,
            'track_inventory' => $request->has('track_inventory'),
            'in_stock' => $request->stock_quantity > 0,
            'is_featured' => $request->has('is_featured'),
            'is_active' => $request->has('is_active'),
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        // Delete associated images first
        foreach ($product->images as $image) {
            // This will trigger the ProductImageController destroy logic
            app(ProductImageController::class)->destroy($image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    /**
     * Generate automatic SKU
     */
    private function generateSKU()
    {
        return 'TL-' . strtoupper(Str::random(8));
    }

    /**
     * Quick stock update method
     */
    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock_quantity' => 'required|integer|min:0'
        ]);

        $product->update([
            'stock_quantity' => $request->stock_quantity,
            'in_stock' => $request->stock_quantity > 0
        ]);

        return back()->with('success', 'Stock quantity updated successfully!');
    }

    /**
     * Get low stock products
     */
    public function lowStock()
    {
        $lowStockProducts = Product::whereRaw('stock_quantity <= low_stock_threshold')
            ->where('stock_quantity', '>', 0)
            ->with('category')
            ->latest()
            ->get();

        $outOfStockProducts = Product::where('stock_quantity', 0)
            ->with('category')
            ->latest()
            ->get();

        return view('admin.products.low-stock', compact('lowStockProducts', 'outOfStockProducts'));
    }
}