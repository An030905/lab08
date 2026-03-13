<?php

use Illuminate\Support\Facades\Route;

// 1. Khai báo (Import) các Controller
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| BÀI TẬP: CONTROLLER & BLADE ENGINE
|--------------------------------------------------------------------------
*/

// Bài 1: Route trang chủ trỏ đến HomeController để truyền dữ liệu cá nhân
// URL: http://127.0.0.1:8000/
Route::get('/', [HomeController::class, 'index']);

// Bài 2: Route sản phẩm trỏ đến ProductController để hiển thị danh sách
// URL: http://127.0.0.1:8000/products
Route::get('/products', [ProductController::class, 'list']);
Route::get('/master-home', function () {
    return view('home');
});

Route::get('/master-contact', function () {
    return view('contact');
});

Route::get('/bang-cuu-chuong/{n}', [HomeController::class, 'multiplication']);