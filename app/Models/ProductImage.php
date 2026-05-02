<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image_url', 
        'is_primary',
        'alt_text',
        'order_index'
    ];

    protected $casts = [
        'is_primary' => 'boolean'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Scope for primary image
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    // Scope for ordering
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_index')->orderBy('id');
    }

    public static function storeImage($uploadedFile, $productId, $isPrimary = false)
{
    // Generate unique filename
    $filename = 'product-' . $productId . '-' . time() . '.' . $uploadedFile->getClientOriginalExtension();
    
    // Store the file
    $path = $uploadedFile->storeAs('products', $filename, 'public');
    
    // Create database record
    return self::create([
        'product_id' => $productId,
        'image_url' => '/storage/' . $path,
        'is_primary' => $isPrimary,
        'alt_text' => pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME),
        'order_index' => self::where('product_id', $productId)->count()
    ]);
}
}