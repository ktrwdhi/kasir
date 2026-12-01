<?php

use App\Http\Controllers\admin\activityLogController;
use App\Http\Controllers\admin\authController;
use App\Http\Controllers\admin\categoryController;
use App\Http\Controllers\admin\dashboardController;
use App\Http\Controllers\admin\outletController;
use App\Http\Controllers\admin\productController;
use App\Http\Controllers\admin\transactionController;
use App\Http\Controllers\admin\userController;
use Illuminate\Support\Facades\Route;

Route::get('/contoh',function(){
    return view('welcome');
});
Route::get('/',[authController::class,'isLoggedIn']);
Route::get('/login',[authController::class,'showLogin'])->name('login');
Route::post('/login',[authController::class,'login'])->name('login.store');
Route::get('/user-edit/{uuid}',[userController::class,'edit'])->name('user.edit');
Route::put('/user-update',[userController::class,'update'])->name('user.update');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['role:owner'])->group(function () {        
        Route::get('/outlets',[outletController::class,'index'])->name('outlet.index');
        Route::post('/outlet',[outletController::class,'store'])->name('outlet.store');
        Route::get('/outlet/{uuid}',[outletController::class,'show'])->name('outlet.show');
        Route::get('/activity-log', [activityLogController::class, 'index'])
        ->name('activity-log.index');

        Route::get('/activity-log/{id}', [activityLogController::class, 'show'])
        ->name('activity-log.show');
    });
    Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard');
    Route::get('/products',[productController::class,'index'])->name('products.index');
    Route::post('/logout',[authController::class,'logout'])->name('logout');
    Route::post('/product',[productController::class,'store'])->name('products.store');
    Route::get('/product/{id}',[outletController::class,'showOutletByProduct'])->name('product.show');
    Route::patch('/products/{id}', [productController::class, 'update'])->name('products.update');
    Route::post('/admin/products/attach', [productController::class, 'attach'])->name('products.attach');
    Route::get('/transactions', [transactionController::class,'index'])->name('transactions.index');
    Route::get('/users', [userController::class,'index'])->name('users.index');
    Route::post('/varian/store',[productController::class,'storeVarian'])->name('varian.store');
    Route::post('/users',[userController::class,'store'])->name('users.store');
    Route::put('/outlet/{id}',[outletController::class,'update'])->name('outlet.update');
    Route::delete('/outlet/{id}',[outletController::class,'delete'])->name('outlet.delete');
    Route::delete('/product/{id}/detach', [productController::class, 'deleteFromOutlet'])
    ->name('products.detach');
    Route::delete('/product/{id}/delete', [productController::class, 'delete'])
    ->name('products.delete');
    Route::resource('categories', categoryController::class)
    ->names('categories');
    Route::delete('/users/{id}', [userController::class, 'destroy'])
    ->name('users.destroy');
    Route::get('/my-outlet/products', [outletController::class, 'showProduct'])
            ->name('outlet.products');
    Route::get('/transaction/{invoice}', [transactionController::class, 'show'])
    ->name('transactions.show');
});
