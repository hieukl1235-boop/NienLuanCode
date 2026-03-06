<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_profile extends Model
{
    protected $table = 'user_profiles';
    protected $fillable = ['user_id', 'full_name', 'phone'];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
