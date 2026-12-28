<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'number', 'customer_name', 'phone', 'city', 'postal_code', 'address', 'note',
        'subtotal', 'shipping', 'total', 'status',
    ];

    public const STATUSES = [
        'pending' => 'در انتظار تأیید',
        'paid' => 'پرداخت‌شده',
        'sent' => 'ارسال‌شده',
        'done' => 'تحویل‌شده',
        'canceled' => 'لغوشده',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
