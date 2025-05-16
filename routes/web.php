<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/welcome',[App\Http\Controllers\PostApiController::class, 'index']);


// Route::get('/Admin/Dashcode',[App\Http\Controllers\PostApiController::class, 'index_dash']);
Route::middleware('auth')->prefix('Admin')->group(function () {
    Route::get('/Dashcode', [App\Http\Controllers\PostApiController::class, 'index_dash'])->name('admin.dashboard');
    // Route::get('/users', [App\Http\Controllers\PostApiController::class, 'users'])->name('admin.users');
    // Thêm các route admin khác ở đây
});

Route::get('/user/login', [App\Http\Controllers\admin\loginController::class, 'showLoginForm'])->name('login');
Route::post('/user/login', [App\Http\Controllers\admin\loginController::class, 'loginform']);


Route::get('/user/register', [App\Http\Controllers\admin\loginController::class, 'showRegisterForm'])->name('register');
Route::post('/user/register', [App\Http\Controllers\admin\loginController::class, 'post_regis']);


