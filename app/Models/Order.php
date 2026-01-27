<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_number',
        'customer_name',
        'shipping_fee',
        'discount_amount',
        'total',
        'shipping_address',
        'phone_number'
    ];

    protected $casts = [
        'shipping_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'order_products') -> withPivot('quantity','price');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
