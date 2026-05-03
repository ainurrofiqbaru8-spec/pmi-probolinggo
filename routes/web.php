<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // Memanggil controller yang baru kita buat
use App\Http\Controllers\AuthController; // Tambahkan baris ini

// Jalur ke Beranda
Route::get('/', [HomeController::class, 'index']);

// Jalur ke Halaman Login
Route::get('/login', [AuthController::class, 'login']);