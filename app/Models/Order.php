<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    // Tên bảng (không bắt buộc nếu đúng chuẩn số nhiều)
    protected $table = 'orders';

    // Các cột cho phép mass assignment
    protected $fillable = [
        'user_id',
        'total_price',
        'status',
    ];

    /**
     * 1 đơn hàng thuộc về 1 user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 1 đơn hàng có nhiều order items
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
