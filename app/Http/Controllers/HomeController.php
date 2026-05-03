<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Fungsi ini akan dijalankan saat orang membuka halaman utama web
    public function index()
    {
        // Menyuruh sistem menampilkan file desain bernama 'home'
        return view('home'); 
    }
}