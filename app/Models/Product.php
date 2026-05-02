<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // In your Product model, make sure you have:
protected $fillable = [
    'name', 'slug', 'description', 'short_description', 
    'price', 'sale_price', 'stock_quantity', 'in_stock',
    'low_stock_threshold', 'sku', 'is_featured', 'is_active', 'category_id'
];
    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Updated image relationships
    public function images()
    {
        return $this->hasMany(ProductImage::class)->ordered();
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    // Helper methods
    public function getDiscountedPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    public function isOnSale()
    {
        return !is_null($this->sale_price) && $this->sale_price < $this->price;
    }

    public function getDiscountPercentageAttribute()
    {
        if (!$this->isOnSale()) return 0;
        return round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    // Image helper methods
    public function getMainImageUrlAttribute()
    {
        $primaryImage = $this->primaryImage;
        if ($primaryImage) {
            return $primaryImage->image_url;
        }

        $firstImage = $this->images->first();
        return $firstImage ? $firstImage->image_url : '/images/placeholder-product.jpg';
    }

    public function getHasImagesAttribute()
    {
        return $this->images->count() > 0;
    }

    // Keep this for backward compatibility
    public function getFirstImageAttribute()
    {
        return $this->images->first();
    }
}