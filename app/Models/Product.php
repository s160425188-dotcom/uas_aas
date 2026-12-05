<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    // Perubahan stok dicatat lewat StockMovement (lihat ProductController)
    protected $fillable = [
        'category_id', 'sku', 'name', 'description', 'purchase_price',
        'selling_price', 'stock', 'min_stock', 'image', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}