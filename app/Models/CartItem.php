<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $table = 'cart_items';
    protected $fillable = ['cart_id', 'variant_id', 'product_id', 'quantity'];

    public function cart()
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function getCostProductAttribute()
    {
        $price = optional($this->productVariant?->price)->cost_price ?? 0;
        $discount = optional($this->productVariant?->discount)->discount_percent ?? 0;
        return $price - ($price * $discount / 100);
    }
}

