<?php

use App\Http\Controllers\Frontend\homeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\CartController;
Route::get('/', function () {
    return view('/Fe/home   ');
});


Route::get('/user/login',[App\Http\Controllers\HomeController::class, 'index']);


// Route::get('/Admin/Dashcode',[App\Http\Controllers\PostApiController::class, 'index_dash']);
Route::middleware(['auth', 'admin'])->prefix('Admin')->group(function () {
    Route::get('/Dashcode', [App\Http\Controllers\PostApiController::class, 'index_dash'])->name('admin.dashboard');
    // Route::get('/users', [App\Http\Controllers\PostApiController::class, 'users'])->name('admin.users');
    // Thêm các route admin khác ở đây

    Route::post('/logout', function(){
        Auth::logout();
        return redirect('/Admin/Dashcode');
    })->name('logout');

    // product admin 
    Route::get('/Create_Product',[App\Http\Controllers\admin\ProductController::class, 'create'])->name(name: 'create.product');
    Route::post('/Create_Product', [App\Http\Controllers\admin\ProductController::class, 'insert']);

    Route::get('/index_product', [App\Http\Controllers\admin\ProductController::class, 'index'])->name(name: 'product');
    Route::get('/XemProduct/{id}',[App\Http\Controllers\admin\ProductController::class, 'show'])->name(name: 'XemProduct');
    Route::get('/xoaproduct/{id}',[App\Http\Controllers\admin\ProductController::class, 'delete'])->name(name: 'xoaproduct');
    Route::get('/quan-ly_user/user',[homeController::class, 'sss_user'])->name('quan_ly_ngdung');
    Route::get('/quan-ly_user/themsodu/{id}',[App\Http\Controllers\admin\UserController::class, 'add_sodu'])->name('add_sodu');
    Route::post('/quan-ly_user/themsodu/{id}',[App\Http\Controllers\admin\UserController::class, 'update_sodu'])->name('update_sodu');
});




Route::get('/user/login', [App\Http\Controllers\admin\loginController::class, 'showLoginForm'])->name('login');
Route::post('/user/login', [App\Http\Controllers\admin\loginController::class, 'loginform']);


Route::get('/user/register', [App\Http\Controllers\admin\loginController::class, 'showRegisterForm'])->name('register');
Route::post('/user/register', [App\Http\Controllers\admin\loginController::class, 'post_regis']);




Route::get('/Fe/mail/emails',[App\Http\Controllers\MailController::class, 'index']);



Route::post('/Fe/home',[App\Http\Controllers\Frontend\homeController::class, 'regmaikl']);

Route::get('/Fe/home',[App\Http\Controllers\Frontend\homeController::class, 'index']);




Route::middleware(['auth', 'user',])->prefix('Fe')->group(function () {
    // log out trang FE
   Route::post('/logout', function(){
        Auth::logout();
        return redirect('/Fe/home');
    })->name('log');

    //
    Route::get('/thanh_toan/{id}',[App\Http\Controllers\Frontend\CartController::class, 'index'])->name('index');
    Route::post('/buy_cart/{id}',[App\Http\Controllers\Frontend\CartController::class, 'buy_cart'])->name('buy');
    Route::post('/checkout/{id}',[CartController::class, 'checkout' ])->name('out_product');
    Route::get('/lich_su_mua',[CartController::class, 'lich_su_mua_acc'])->name('lichsumuacc');

});