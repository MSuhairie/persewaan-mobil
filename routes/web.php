<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\RiwayatMobilController;
use App\Http\Controllers\HomeUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// user
Route::get('/', [HomeUserController::class, 'index'])->name('home-user');
Route::get('/register-user', [HomeUserController::class, 'register'])->name('register-user');
Route::post('/register-insert', [HomeUserController::class, 'registerInsert'])->name('register-insert');

Route::get('/login-user', [LoginController::class, 'loginUser'])->middleware('guest')->name('login-user');
Route::post('/login-user', [LoginController::class, 'loginUser1'])->name('post-login-user');
Route::post('/logout-user', [LoginController::class, 'logoutUser'])->middleware('auth')->name('logout-user');

Route::get('/mobil-user', [HomeUserController::class, 'mobil'])->name('mobil-user');
Route::post('/riwayat-insert', [HomeUserController::class, 'insertRiwayatMobil'])->name('riwayat-insert');

// admin
Route::get('/login', [LoginController::class, 'index'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('post-login');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');

//user
Route::get('/user', [UserController::class, 'index'])->name('user');
Route::get('/user-detail/{id}', [UserController::class, 'detail'])->name('user-detail');
Route::get('/user-tambah', [UserController::class, 'tambah'])->name('user-tambah');
Route::post('/user-insert', [UserController::class, 'insert'])->name('user-insert');
Route::get('/user-edit/{id}', [UserController::class, 'edit'])->name('user-edit');
Route::post('/user-update/{id}', [UserController::class, 'update'])->name('user-update');
Route::get('/user-delete/{id}', [UserController::class, 'delete'])->name('user-delete');

//mobil
Route::get('/mobil', [MobilController::class, 'index'])->name('mobil');
Route::get('/mobil-detail/{id}', [MobilController::class, 'detail'])->name('mobil-detail');
Route::get('/mobil-tambah', [MobilController::class, 'tambah'])->name('mobil-tambah');
Route::post('/mobil-insert', [MobilController::class, 'insert'])->name('mobil-insert');
Route::get('/mobil-edit/{id}', [MobilController::class, 'edit'])->name('mobil-edit');
Route::post('/mobil-update/{id}', [MobilController::class, 'update'])->name('mobil-update');
Route::get('/mobil-delete/{id}', [MobilController::class, 'delete'])->name('mobil-delete');

//mobil
Route::get('/riwayat-mobil', [RiwayatMobilController::class, 'index'])->name('riwayat-mobil');
Route::get('/riwayat-mobil-detail/{id}', [RiwayatMobilController::class, 'detail'])->name('riwayat-mobil-detail');
Route::get('/riwayat-mobil-tambah', [RiwayatMobilController::class, 'tambah'])->name('riwayat-mobil-tambah');
Route::post('/riwayat-mobil-insert', [RiwayatMobilController::class, 'insert'])->name('riwayat-mobil-insert');
Route::get('/riwayat-mobil-edit/{id}', [RiwayatMobilController::class, 'edit'])->name('riwayat-mobil-edit');
Route::post('/riwayat-mobil-update/{id}', [RiwayatMobilController::class, 'update'])->name('riwayat-mobil-update');
Route::post('/riwayat-mobil-update1/{id}', [RiwayatMobilController::class, 'update1'])->name('riwayat-mobil-update1');
Route::get('/riwayat-mobil-delete/{id}', [RiwayatMobilController::class, 'delete'])->name('riwayat-mobil-delete');
