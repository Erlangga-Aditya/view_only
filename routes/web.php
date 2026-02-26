<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WilayahController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/register', [AuthController::class, 'register']);


Route::get('/fetch-kecamatan', [WilayahController::class, 'getKecamatan']);
Route::get('/fetch-desa/{id}', [WilayahController::class, 'getDesa']);
Route::get('/get-bidang', [WilayahController::class, 'getBidang']);




Route::middleware(['auth_api'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/umkm', [AdminController::class, 'showUmkm'])->name('admin.umkm');
    Route::get('/admin/katalog', [AdminController::class, 'showKatalog'])->name('admin.katalog');
    Route::get('/admin/verifikasi-usaha', [AdminController::class, 'showVerifikasiUsaha'])->name('admin.verifikasi-usaha');
    Route::post('/admin/verifikasi-usaha/{id}', [AdminController::class, 'processVerify'])->name('admin.verifikasi.process');

    Route::get('/admin/verifikasi-akun', [AdminController::class, 'showVerifikasiAkun'])->name('admin.verifikasi-akun');
    Route::post('/admin/verify-user/{id}', [AdminController::class, 'processVerification'])->name('admin.verify.user');

    Route::post('/admin/katalog/verify/{id}', [AdminController::class, 'verifyProduk'])->name('admin.katalog.verify');
    Route::delete('/admin/katalog/delete/{id}', [AdminController::class, 'deleteProduk'])->name('admin.katalog.delete');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    
    Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/user/profile', [UserController::class, 'showProfile'])->name('user.profile');
    Route::put('/profile/update', [UserController::class, 'updateProfile'])->name('user.profile.update');

    Route::get('/user/tambah', [UserController::class, 'create'])->name('user.usaha');
    Route::post('/tambah-usaha', [UserController::class, 'storeUmkm'])->name('user.submit_usaha');
    Route::get('/user/my-umkm-list', [UserController::class, 'getMyUmkmList']);

    Route::get('/katalog/{id?}', [UserController::class, 'showKatalog'])->name('user.katalog');
    Route::get('/katalog-produk/data/{umkmId}', [UserController::class, 'katalog']);
    Route::post('/katalog-produk/update/{id}', [UserController::class, 'updateProduk']);
    Route::post('/katalog-produk/store', [UserController::class, 'storeProduk'])->name('user.store_produk');
});
