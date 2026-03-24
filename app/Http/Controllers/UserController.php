<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAddressRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Address;
use App\Http\Requests\UpdateUserProfile;
use App\Models\notifications;

class UserController extends Controller
{
    public function showregister()
    {
        return view('users.register');
    }
    public function store(RegisterRequest $request)
    {
        // Xử lý đăng ký người dùng
        User::create(
            [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password'))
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

        if (!Auth::attempt($login)) {
            return back()->withErrors([
                'email' => 'Thông tin đăng nhập không chính xác.',
            ]);
        }

        $user = Auth::user();

        // kiểm tra tài khoản bị khóa
        if ($user->status === 0) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Tài khoản của bạn đã bị khóa.',
            ]);
        }

        $request->session()->regenerate();

        // phân quyền
        if ($user->role === 'admin') {
            return redirect()->route('admin.index')->with('success', 'Đăng nhập thành công!');
        }

        return redirect()->route('home')->with('success', 'Đăng nhập thành công!');
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    // thêm địa chỉ 
    public function addAddressView()
    {
        return view('address.create');
    }
    public function addAddress(StoreAddressRequest  $request)
    {
        $checK = Address::where('user_id', Auth::id())->first();
        if ($checK) {
            DB::table('addresses')->where('user_id', Auth::id())->update([
                'user_id' => Auth::id(),
                'province' => $request->input('province'),
                'district' => $request->input('district'),
                'ward' => $request->input('ward'),
            ]);
        } else {
            DB::table('addresses')->insert([
                'user_id' => Auth::id(),
                'province' => $request->input('province'),
                'district' => $request->input('district'),
                'ward' => $request->input('ward'),
            ]);
        }
        return redirect()->route('user.profile')->with('success', 'Cập nhật địa chỉ thành công!');
    }

    public function userProfile()
    {
        $user = Auth::user();

        $profile = $user->userProfile;
        $address = Address::where('user_id', Auth::id())->first();
        return view('users.userProfile', compact('user', 'profile', 'address'));
    }

    public function updateUserProfile(UpdateUserProfile $request)
    {
        DB::table('user_profiles')->updateOrInsert(
            ['user_id' => Auth::id()],
            ['phone' => $request->phone]
        );
        DB::table('users')->where('id', Auth::id())->update([
            'name' => $request->input('name'),
        ]);
        return redirect()->route('user.profile')->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }
    // hiển thị thông báo
    public function showNotifications()
    {
        $notifications = notifications::where('user_id', Auth::id())->orderBy('created_at','desc')->get();
        // số lưong thông báo chưa đọc
        $unreadCount = notifications::where('user_id', Auth::id())->where('is_read', false)->count();
        // đánh dấu tất cả thông báo là đã đọc

        DB::table('notifications')
            ->where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true
            ]);
            // da gui bao lau;
        return view('users.notifications', compact('notifications', 'unreadCount'));
    }
}
