<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class notifications extends Model
{
    //
    protected $table = 'notifications';
    protected $fillable = ['content', 'user_id'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
