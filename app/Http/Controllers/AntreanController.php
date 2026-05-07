<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrean; // Memanggil cetak biru tabel Antrean
use Illuminate\Support\Facades\Auth; // Untuk tahu siapa yang sedang login

class AntreanController extends Controller
{
    // Fungsi untuk memproses pendaftaran antrean
    public function daftar()
    {
        // Menyimpan data ke tabel antreans
        Antrean::create([
            'user_id' => Auth::id(), // Mengambil ID pendonor yang sedang login
            'tanggal_donor' => now()->toDateString(), // Mencatat tanggal hari ini otomatis
            'lokasi' => 'Gedung PMI Kota Probolinggo', // Lokasi default
            'status' => 'menunggu' // Status awal
        ]);

        // Setelah berhasil, kembalikan ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Yeay! Anda berhasil mendaftar antrean donor hari ini. Silakan menuju ke lokasi.');
    }
}