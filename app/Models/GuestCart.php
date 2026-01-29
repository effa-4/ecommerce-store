<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuestCart extends Model
{
    protected $table = 'guest_carts';

    protected $fillable = [
        'ip_address',
        'cart_data'
    ];

    protected $casts = [
        'cart_data' => 'array'
    ];
}
