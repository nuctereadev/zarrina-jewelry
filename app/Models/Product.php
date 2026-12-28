<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'brand_id', 'name', 'meta', 'price', 'old_price', 'badge', 'rating', 'votes',
        'colors', 'image', 'stock', 'description', 'is_best', 'is_new', 'is_mini', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'colors' => 'array',
        'is_best' => 'boolean',
        'is_new' => 'boolean',
        'is_mini' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
