<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia {

    use InteractsWithMedia;
    use HasFactory;
    protected $table = 'products';

    protected $fillable =
    [
        'name',
        'description',
        'price',
        'stock',
        'category_id'
    ];

    protected $casts = [
        'price' => 'decimal:2'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class,'product_id', 'order_products');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('product-images')
            ->singleFile();
    }

}
