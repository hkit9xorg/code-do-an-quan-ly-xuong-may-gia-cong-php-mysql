<?php
// Code mẫu minh họa cấu trúc đồ án để tham khảo cách tổ chức thư mục, không phải source đầy đủ của sản phẩm. Bản đầy đủ kèm báo cáo Word, slide và hướng dẫn cài đặt xem tại https://hotrolaptrinh.github.io/

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DonHangMayController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/dang-nhap', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/dang-xuat', [LoginController::class, 'logout'])->name('logout');
    Route::resource('don-hang-may', DonHangMayController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});
