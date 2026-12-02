<?php
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ShopController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::post('/order', [ShopController::class, 'order'])->middleware('throttle:10,1')->name('order');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminController::class, 'loginForm'])->name('login');
    Route::post('login', [AdminController::class, 'login'])->middleware('throttle:5,1');
    Route::middleware(AdminAuth::class)->group(function () {
        Route::post('logout', [AdminController::class, 'logout'])->name('logout');
        Route::get('/', [AdminController::class, 'orders'])->name('orders');
        Route::post('orders/{order}', [AdminController::class, 'orderStatus'])->name('orders.status');
        Route::get('poll', [AdminController::class, 'poll'])->name('poll');
        Route::get('products', [AdminController::class, 'products'])->name('products');
        Route::post('products/{product}', [AdminController::class, 'productUpdate'])->name('products.update');
        Route::post('products', [AdminController::class, 'productStore'])->name('products.store');
        Route::post('products/{product}/toggle', [AdminController::class, 'productToggle'])->name('products.toggle');
        Route::delete('products/{product}', [AdminController::class, 'productDestroy'])->name('products.destroy');
    });
});
