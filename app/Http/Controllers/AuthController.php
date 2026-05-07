<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ==========================================
    // BAGIAN LOGIN
    // ==========================================
    public function login()
    {
        return view('login');
    }

    public function authenticate(Request $request)
    {
        // 1. Validasi: Sekarang pakai NIK bukan Email
        $credentials = $request->validate([
            'nik' => ['required', 'size:16'], // Pastikan tepat 16 digit
            'password' => ['required'],
        ]);

        // 2. Cek kecocokan di database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;
            
            if ($role == 'admin') return redirect('/admin');
            if ($role == 'pelayanan') return redirect('/pelayanan');
            if ($role == 'screening') return redirect('/screening');
            if ($role == 'stok_darah') return redirect('/stok-darah');
            
            return redirect('/pendonor'); // Jika pendonor
        }

        return back()->withErrors([
            'nik' => 'Maaf, NIK atau password Anda salah.',
        ]);
    }

    // ==========================================
    // BAGIAN REGISTRASI PENDONOR
    // ==========================================
    public function register()
    {
        return view('register');
    }

    public function processRegister(Request $request)
    {
        // 1. Validasi data yang diisi pendonor
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:users', // Harus unik, tidak boleh dobel
            'no_hp' => 'required|string|max:15',
            'golongan_darah' => 'required|in:A,B,AB,O',
            'alamat' => 'required|string',
            'password' => 'required|min:6',
        ]);

        // 2. Enkripsi (Rahasiakan) Password
        $validated['password'] = Hash::make($validated['password']);
        
        // 3. Otomatis atur role sebagai pendonor
        $validated['role'] = 'pendonor';

        // 4. Simpan ke database
        User::create($validated);

        // 5. Kembalikan ke halaman login dengan pesan sukses
        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login menggunakan NIK Anda.');
    }

    // ==========================================
    // BAGIAN PORTAL INTERNAL (PETUGAS & ADMIN)
    // ==========================================
    public function portal()
    {
        return view('login-petugas');
    }

    public function authenticatePortal(Request $request)
    {
        // 1. Validasi untuk petugas menggunakan Email
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Cek kecocokan di database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;
            
            // 3. KEAMANAN: Tolak jika yang login adalah Pendonor!
            if ($role == 'pendonor') {
                Auth::logout(); // Langsung tendang/logout
                return back()->withErrors(['email' => 'Akses Ditolak! Dilarang masuk lewat portal internal.']);
            }

            // 4. Arahkan petugas sesuai jabatannya
            if ($role == 'admin') return redirect('/admin');
            if ($role == 'pelayanan') return redirect('/pelayanan');
            if ($role == 'screening') return redirect('/screening');
            if ($role == 'stok_darah') return redirect('/stok-darah');
        }

        return back()->withErrors([
            'email' => 'Maaf, email atau password petugas salah.',
        ]);
    }
}