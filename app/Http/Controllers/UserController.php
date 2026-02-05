<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function showregister()
    {
        return view('users.register');
    }
    public function store (RegisterRequest $request)
    {
        // Xử lý đăng ký người dùng
         User::create(
            [
                'name'=>$request->input('name'),
                'email'=>$request->input('email'),
                'password'=>Hash::make($request->input('password'))
            ]
        );
        return redirect()->route('home')->with('success', 'Đăng ký thành công!');
    }
    public function showLoginForm()
    {
        return view('users.login');
    }
    public function loginpost(LoginRequest $request)
    {
        $login = $request->only('email', 'password');
        if(Auth::attempt($login))
        {
            $request->session()->regenerate();
            return redirect()->route('home')->with('success', 'Đăng nhập thành công!');
        }
        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ]);
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
