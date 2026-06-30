<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SanBongController;
use App\Http\Controllers\DatSanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminSanBongController;
use App\Http\Controllers\AdminLoaiSanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Models\Admin;

Route::get('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/login', [AdminController::class, 'checkLogin']);

Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);

Route::get('/admin/qlloaisan', [AdminController::class, 'loaisan']);
Route::get('/admin/datsan', [AdminController::class, 'datsan']);
Route::get('/admin/logout', [AdminController::class, 'logout']);

// quan ly san bong
Route::get('/admin/qlsanbong', [AdminController::class, 'sanbong']);
Route::get('/admin/qlsanbong/create', [AdminController::class, 'createSan']);
Route::post('/admin/qlsanbong/store', [AdminController::class, 'storeSan']);

Route::get('/admin/qlsanbong/edit/{id}', [AdminController::class, 'editSan']);
Route::post('/admin/qlsanbong/update/{id}', [AdminController::class, 'updateSan']);

Route::get('/admin/qlsanbong/delete/{id}', [AdminController::class, 'deleteSan']);

// quan ly nguoi dung
Route::get('/admin/users', [AdminController::class, 'users']);
Route::get('/admin/users/create', [AdminController::class, 'createUser']);
Route::post('/admin/users/store', [AdminController::class, 'storeUser']);

Route::get('/admin/users/edit/{id}', [AdminController::class, 'editUser']);
Route::post('/admin/users/update/{id}', [AdminController::class, 'updateUser']);

Route::get('/admin/users/delete/{id}', [AdminController::class, 'deleteUser']);

// quan ly dat san

    Route::get('/admin/datsan', [AdminController::class, 'adminDatSan']);

    Route::post('/admin/datsan/update/{id}', [AdminController::class, 'updateTrangThai']);

    Route::get('/admin/datsan/delete/{id}', [AdminController::class, 'deleteDatSan']);

    Route::get('/admin/datsan/{id}', [AdminController::class, 'showDatSan']);



///////////////-- Trang chủ//////////////////////////////////


Route::get('/', [HomeController::class, 'index']);
Route::get('/san/{id}', [HomeController::class, 'detail']);
Route::get('/search', [HomeController::class, 'search']);
Route::get('/lich-dat', [HomeController::class, 'lichDat']);
Route::get('/huy-dat/{id}', [HomeController::class, 'huyDat']);
Route::get('/san/{id}', [HomeController::class, 'chiTietSan']);
Route::post('/luu-dat-san', [HomeController::class, 'luuDatSan']);
Route::get('/profile', [HomeController::class, 'profile']);
Route::post('/profile/update', [HomeController::class, 'updateProfile']);


//nguoidung
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout']);

//thanh toán
Route::get('/vnpay-payment', [HomeController::class, 'vnpay_payment']);
Route::get('/vnpay-return', [HomeController::class, 'vnpayReturn']);
