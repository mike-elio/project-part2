<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProductController;

// الرئيسية = قائمة المهام
Route::get('/', [TaskController::class, 'index'])->name('home');

// مهام و منتجات (CRUD كامل)
Route::resource('tasks', TaskController::class);
Route::resource('products', ProductController::class);

// صفحات بسيطة ثابتة
Route::view('/welcome', 'welcome')->name('welcome');
Route::view('/about', 'about')->name('about');
