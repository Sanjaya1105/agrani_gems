<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = ['product_code', 'name', 'gem_type', 'category_id', 'subcategory', 'weight_carats', 'certificate_path', 'video_url', 'description', 'price', 'stock', 'image_url', 'selling_type', 'bidding_ends_at', 'images', 'video_path'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'stock' => 'integer', 'images' => 'array', 'bidding_ends_at' => 'datetime'];
    }
}
