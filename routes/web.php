<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

// Jalur Halaman Utama
Route::get('/', [MenuController::class, 'index']);

// Jalur untuk MENAMPILKAN halaman formulir
Route::get('/tambah', [MenuController::class, 'create']);

// Jalur untuk MENGIRIM/MENYIMPAN data dari formulir ke database
Route::post('/tambah', [MenuController::class, 'store']);