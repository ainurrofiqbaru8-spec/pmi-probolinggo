<!-- Memanggil bingkai master layout yang kita buat tadi -->
@extends('layouts.master')

<!-- Menentukan Judul Halaman -->
@section('title', 'Dashboard Pendonor')

<!-- Menentukan Menu Sidebar khusus Pendonor -->
@section('menus')
    <li class="nav-item">
        <a href="/pendonor" class="nav-link active"><i class="fas fa-home me-2"></i> Beranda</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-calendar-check me-2"></i> Jadwal DonorKu</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-history me-2"></i> Riwayat Donor</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-user-edit me-2"></i> Profil Saya</a>
    </li>
@endsection

<!-- Menentukan Isi Konten Utama -->
@section('content')
@if(session('success'))
     <div class="alert alert-success fw-bold shadow-sm border-0 rounded-3 mb-4">
         <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
     </div>
 @endif
    <div class="row g-4 mb-4">
        <!-- Kotak Info 1 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-danger text-white">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Status Kelayakan</h6>
                    <h3 class="fw-bold"><i class="fas fa-check-circle me-2"></i> Layak Donor</h3>
                    <p class="mb-0 mt-3 small opacity-75">Anda dapat mendonorkan darah hari ini.</p>
                </div>
            </div>
        </div>
        <!-- Kotak Info 2 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <h6 class="text-muted fw-bold mb-3">Golongan Darah</h6>
                    <h2 class="fw-bold text-danger">{{ Auth::user()->golongan_darah ?? '-' }}</h2>
                    <p class="mb-0 mt-3 small text-muted">Berdasarkan data medis terakhir.</p>
                </div>
            </div>
        </div>
        <!-- Kotak Info 3 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <h6 class="text-muted fw-bold mb-3">Donor Terakhir</h6>
                    <h4 class="fw-bold text-dark">-</h4>
                    <p class="mb-0 mt-3 small text-muted">Belum ada riwayat donor tercatat.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Event Donor (Contoh Data) -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Event Donor Darah Terdekat</h5>
            <div class="alert alert-light border border-danger border-opacity-25 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold text-danger mb-1">Bakti Sosial Kecamatan Kedopok</h6>
                    <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i> Aula Kantor Kecamatan | <i class="fas fa-clock me-1 ms-2"></i> Besok, 08:00 WIB</small>
                </div>
                <button class="btn btn-sm btn-danger fw-bold px-3">Daftar Event</button><form action="/antrean/daftar" method="POST">
    @csrf
        <button type="submit" class="btn btn-sm btn-danger fw-bold px-3">
        <i class="fas fa-sign-in-alt me-1"></i> Ambil Antrean Sekarang
        </button>
    </form>v>
        </div>
    </div>
@endsection