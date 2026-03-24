<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $table = 'product_variants';
    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'status',
    ];

    public function price()
    {
        return $this->hasOne(Price::class, 'variant_id');
    }

    public function discount()
    {
        return $this->hasOne(Discount::class, 'variant_id');
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class, 'variant_id');
    }

    public function inventory()
    {
        return $this->hasOne(Inventory::class, 'variant_id');
    }

    public function variantImages()
    {
        return $this->hasMany(VariantImage::class, 'variant_id');
    }

    public function variantAttributes()
    {
        return $this->hasMany(VariantAttribute::class, 'variant_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class, 'variant_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function Attribute()
    {
        return $this->belongsTo(Attribute::class);
    }
     public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'variant_id');
    }

    public function getPriceVarAttribute()
    {
        $price = $this->price->cost_price ?? 0;
        $discountPercent = optional($this->discount)->discount_percent ?? 0;
        $finalPrice = $price - ($price * $discountPercent / 100);
        return $finalPrice;
    }
}
