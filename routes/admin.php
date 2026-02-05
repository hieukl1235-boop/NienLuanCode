<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\IsAdmin;

use function Pest\Laravel\delete;

Route::middleware('auth', 'isAdmin')->prefix ('admin')->controller(AdminController::class)->name('admin.')->group(function () {
    Route::get('/', 'index')->name('admin.index');
    Route::get('/manage-products', 'manageProducts')->name('manage_products');
    Route::get('/insert-products', 'insertProducts')->name('insert_products');
    Route::post('/insert-products', 'PostInsertProducts')->name('post_insert_products');
    Route::get('/update-product/{id}','updateProduct')->name('updateProduct');
    Route::put('/post-update-product/{id}','postUpdateProduct')->name('postUdProduct');
    Route::delete('/test/{id}','deleteVariant')->name('test');
    Route::delete('deleteProduct/{id}', 'deleteProduct')->name('deleteProduct');
});