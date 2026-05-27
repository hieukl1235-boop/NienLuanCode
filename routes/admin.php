<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\IsAdmin;

use function Pest\Laravel\delete;

Route::middleware('auth', 'isAdmin')->prefix('admin')->controller(AdminController::class)->name('admin.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/manage-products', 'manageProducts')->name('manage_products');
    Route::get('/insert-products', 'insertProducts')->name('insert_products');
    Route::post('/insert-products', 'PostInsertProducts')->name('post_insert_products');
    Route::get('/update-product/{id}', 'updateProduct')->name('updateProduct');
    Route::put('/post-update-product/{id}', 'postUpdateProduct')->name('postUdProduct');
    Route::delete('/test/{id}', 'deleteVariant')->name('test');
    Route::delete('deleteProduct/{id}', 'deleteProduct')->name('deleteProduct');
    Route::get('/manage-category', 'getProductsByCategory')->name('manage_category');
    Route::get('/form-insert-category', 'insertCategory')->name('insert_category');
    Route::post('/insert-category', 'addCategory')->name('store_category');
    Route::get('/form-update-category/{id}', 'updateCategory')->name('update_category');
    Route::post('/update-category/{id}', 'postUpdateCategory')->name('post_update_category');
    Route::post('/delete-category/{id}', 'deleteCategory')->name('delete_category');
    Route::get('/manage-orders', 'manageOrders')->name('manage_orders');
    Route::post('/confirm-order/{id}', 'confirmOrder')->name('confirm_order');
    Route::post('/cancel-order/{id}', 'rejectOrder')->name('cancel_order');
    Route::post('/delivery-success/{id}', 'deliverySuccess')->name('delivery_success');
    Route::get('/order-items/{id}', 'orderDetails')->name('order_items');
    Route::get('/manage-users', 'showUser')->name('manage_users');
    Route::post('/insert-user', 'insertUser')->name('insert_user');
    Route::post('/update-role/{id}', 'changeUserRole')->name('update_role');
    Route::post('/lock-user/{id}', 'lockUser')->name('lock_user');
    Route::post('/unlock-user/{id}', 'unlockUser')->name('unlock_user');
    Route::post('/delete-user/{id}', 'deleteUser')->name('delete_user');
    Route::get('/statistical', 'statistical')->name('statistical');
    Route::get('/manage-discount', 'manageDiscounts')->name('manage_discount');
    Route::post('/insert-discount', 'insertDiscount')->name('insert_discount');
    Route::post('/delete-discount/{id}', 'deleteDiscount')->name('delete_discount');
    Route::get('/form-create-notification', 'formCreateNotification')->name('form_create_notification');
    Route::post('/create-notification', 'createNotification')->name('create_notification');
    Route::get('/form-insert-variant/{id}', 'formAddVariant')->name('formAddVariant');
    Route::post('/post-insert-variant/{id}','storeVariant')->name('post_insert_variant');
    Route::get('/manage-trademark','viewtrademark')->name('trademark');
    Route::get('/up-brand/{id}','viewUdbrand')->name('viewupbrand');
    Route::post('/up-brand/{id}','upbrand')->name('upbrand');
    Route::get('/insert-brand','viewInsertBrand')->name('viewInsertbrand');
    Route::post('/post-insert-brand','insertBrand')->name('insertBrand');
    Route::post('/deleteBrand/{id}','deleteBrand')->name('delete-brand');
    Route::get('/potential-customers', 'potentialCustomers')->name('potential_customers');
});
