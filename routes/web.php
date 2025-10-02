<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChuyenXeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ChuyenXeController::class, 'index'])->name('chuyenxe.search_form');
Route::post('/search', [ChuyenXeController::class, 'search'])->name('chuyenxe.search');
Route::post('/book', [ChuyenXeController::class, 'book'])->name('chuyenxe.book');
Route::get('/confirmation', [ChuyenXeController::class, 'confirmation'])->name('booking.confirmation');
// ... các routes hiện có

Route::get('/chuyen-xe', [ChuyenXeController::class, 'listAll'])->name('chuyenxe.list');
Route::get('/chuyen-xe/dat-ve/{id}', [ChuyenXeController::class, 'showBookingForm'])->name('chuyenxe.show_booking_form');
Route::post('/book', [ChuyenXeController::class, 'book'])->name('chuyenxe.book');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('chuyenxe.search_form');
    })->name('dashboard');

});
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Quản lý người dùng
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);

    // Quản lý chuyến xe
    Route::resource('chuyen-xes', App\Http\Controllers\Admin\ChuyenXeController::class)->parameters([
    'chuyen-xes' => 'chuyen_xe', 
]);

    // Quản lý tin tức
    Route::resource('news', App\Http\Controllers\Admin\NewsController::class);
});
