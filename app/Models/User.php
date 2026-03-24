<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Http\Requests\RegisterRequest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    public $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }
    public function store(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => bcrypt($request->input('password')),
        ]);
    }
    public function addresses()
    {
        return $this->hasMany(Address::class, 'user_id');
    }
    public function userProfile()
    {
        return $this->hasOne(User_profile::class, 'user_id');
    }
    public function reviews()
    {
        return $this->hasMany(review::class, 'user_id');
    }
    public function notifications()
    {
        return $this->hasMany(notifications::class, 'user_id');
    }
}
