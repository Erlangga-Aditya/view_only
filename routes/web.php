<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', function () { return view('katalog', ['isDetail' => false]); })->name('katalog');
Route::get('/katalog/detail', function () { return view('katalog', ['isDetail' => true]); })->name('katalog.detail');
Route::view('/berita', 'berita')->name('berita');
Route::view('/berita/detail', 'berita-detail')->name('berita.detail');
Route::get('/pelatihan', function () { return view('pelatihan', ['isDetail' => false]); })->name('pelatihan');
Route::get('/pelatihan/detail', function () { return view('pelatihan', ['isDetail' => true]); })->name('pelatihan.detail');
Route::view('/data-umkm', 'data-umkm')->name('data.umkm');
