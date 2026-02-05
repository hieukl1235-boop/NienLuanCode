<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VariantAttribute extends Model
{
    //
    protected $table = 'variant_attributes';
    protected $fillable = [
        'variant_id',
        'attribute_value_id',
        'created_at',
        'updated_at',   
    ];
    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }
    public function attributeValue()
    {
        return $this->belongsTo(Attribute_value::class, 'attribute_value_id');
    }
    

}
