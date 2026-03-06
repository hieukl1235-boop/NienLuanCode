<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   
    protected $fillable = [
        'name',
        'description',
        'brand_id',
        'category_id'
    ];


    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    public function productVariants()
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function attributes()
    {
        return $this->hasMany(Attribute::class, 'product_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class, 'product_id');
    }

    public function reviews()
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

  public function getPriceAttribute()
{
    $temp = [];

    foreach ($this->productVariants as $v) {
        $cost = optional($v->price)->price ?? 0;
        $discount = optional($v->discount)->discount_percent ?? 0;

        if ($cost > 0) {
            $final = $cost - ($cost * $discount / 100);

            $temp[] = [
                'original' => $cost,
                'final' => $final,
                'discount' => $discount
            ];
        }
    }

    // nếu không có biến thể hoặc không có giá hợp lệ
    if (empty($temp)) {
        return (object)[
            'original' => 0,
            'final' => 0,
            'discount' => 0
        ];
    }

    $kq = collect($temp)->sortBy('final')->first();

    return (object)$kq;
}

}
