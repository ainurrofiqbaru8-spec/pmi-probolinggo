<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // Memanggil controller yang baru kita buat
use App\Http\Controllers\AuthController; // Tambahkan baris ini
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AntreanController;
use App\Models\Antrean;

// Jalur ke Beranda
Route::get('/', [HomeController::class, 'index']);

// Jalur ke Halaman Login
Route::get('/login', [AuthController::class, 'login']);


// Rute untuk halaman pilihan Registrasi / Login
Route::get('/ayo-donor', function () {
    return view('ayo-donor');
});

// Rute untuk menampilkan form registrasi
Route::get('/register', [AuthController::class, 'register']);

// Rute untuk memproses data dari form registrasi (menyimpan ke database)
Route::post('/register', [AuthController::class, 'processRegister']);

// Rute rahasia untuk Portal Petugas & Admin
// Rute untuk Portal Internal Petugas
Route::get('/portal', [AuthController::class, 'portal']);
Route::post('/portal', [AuthController::class, 'authenticatePortal']);

// Jalur untuk menerima data dari form login
Route::post('/login', [AuthController::class, 'authenticate']);

// --- JALUR TAMPILAN UNTUK PETUGAS ---
// Rute untuk menampilkan Dashboard Admin
Route::get('/admin', function () {
    return view('admin.dashboard');
});
// Rute untuk menampilkan Dashboard Petugas Pelayanan
Route::get('/pelayanan', function () {
    // 1. Ambil semua antrean yang statusnya masih 'menunggu' beserta data user-nya
    $antreans = Antrean::with('user')->where('status', 'menunggu')->get();
    // 2. Kirim data antrean tersebut ke halaman dashboard
    return view('pelayanan.dashboard', compact('antreans'));
});
// Rute untuk menampilkan Dashboard Dokter Screening
Route::get('/screening', function () {
    return view('screening.dashboard');
});
// Rute untuk menampilkan Dashboard Petugas Stok Darah
Route::get('/stok-darah', function () {
    return view('stok_darah.dashboard');
});
// Rute untuk menampilkan Dashboard Pendonor yang asli
Route::get('/pendonor', function () {
    return view('pendonor.dashboard');
});

// Fitur Logout
Route::get('/logout', function () {
    Auth::logout();
    return redirect('/login');
});

// Rute ketika pendonor menekan tombol daftar antrean
Route::post('/antrean/daftar', [AntreanController::class, 'daftar']);