<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;



Route::get('/Admin/quan-ly_user/user',[UserController::class, 'user_main'])->name('quan_ly_ngdung');
