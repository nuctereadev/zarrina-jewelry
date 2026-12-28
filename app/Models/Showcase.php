<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Showcase extends Model
{
    protected $fillable = ['slot', 'kicker', 'title', 'latin', 'product_id', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public static function slot(string $slot): ?self
    {
        return static::with('product')->where('slot', $slot)->where('is_active', true)->first();
    }
}
