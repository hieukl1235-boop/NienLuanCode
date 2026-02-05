<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SellerController;
use function Symfony\Component\String\u;
use App\Http\Controllers\UserController;
use App\Models\User;
use App\Http\Controllers\AddressController;

Route::get('/address', [AddressController::class, 'create']);
Route::post('/address', [AddressController::class, 'store']);


Route::controller(ProductsController::class)->group(function () {
    Route::get('/',  'index')->name('home');
    Route::get('/products/{id}', 'productDetail')->name('product.detail');
});

Route::controller(UserController::class)->group(function () {
    Route::get('/register', 'showregister')->name('user.register');
    Route::post('/register', 'store')->name('user.register.post');
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login',  'loginpost')->name(name: 'user.login.post');
    Route::post('/logout', 'logout')->name('user.logout');
});

Route::controller(SellerController::class)->middleware('auth')->group(function () {
    Route::get('/cart', 'index')->name('cart');
    Route::get('/cart-item/{id}', 'cartItem')->name('cart_item');
    Route::post('/insert-to-cart', 'insertToCart')->name('insert_to_cart');
    Route::put('/update-cart-item', 'updateCartItem')->name('cart.update');
    Route::delete('/delete-cart-item/{id}', 'deleteCartItem')->name('cart.delete');
});
