<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    //
    protected $fillable = [
        'variant_id',
        'discount_percent',
        'start_date',
        'end_date',
    ];
    public function productVariants(){
        return $this->belongsTo(ProductVariant::class,'variant_id');
    }
}
