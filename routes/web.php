<?php

use App\Http\Controllers\Frontend\homeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('/user/register');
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
   
});



Route::get('/user/login', [App\Http\Controllers\admin\loginController::class, 'showLoginForm'])->name('login');
Route::post('/user/login', [App\Http\Controllers\admin\loginController::class, 'loginform']);


Route::get('/user/register', [App\Http\Controllers\admin\loginController::class, 'showRegisterForm'])->name('register');
Route::post('/user/register', [App\Http\Controllers\admin\loginController::class, 'post_regis']);


Route::get('/Fe/home',[App\Http\Controllers\Frontend\homeController::class, 'index']);

Route::get('/Fe/mail/emails',[App\Http\Controllers\MailController::class, 'index']);



Route::post('/Fe/home',[App\Http\Controllers\Frontend\homeController::class, 'regmaikl']);





Route::middleware(['auth', 'user'])->prefix('Fe')->group(function () {
    // log out trang FE
   Route::post('/logout', function(){
        Auth::logout();
        return redirect('/Fe/home');
    })->name('log');




});