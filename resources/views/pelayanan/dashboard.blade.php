@extends('layouts.master')

@section('title', 'Dashboard Pelayanan')

@section('menus')
    <li class="nav-item">
        <a href="/pelayanan" class="nav-link active"><i class="fas fa-desktop me-2"></i> Beranda Utama</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-users me-2"></i> Data Pendonor</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-clipboard-list me-2"></i> Kelola Antrean</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-calendar-alt me-2"></i> Event Donor</a>
    </li>
@endsection

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-warning bg-opacity-10">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-warning text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-users fs-3"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted fw-bold mb-1">Menunggu Screening</h6>
                        <h2 class="fw-bold text-dark mb-0">12 <span class="fs-6 fw-normal text-muted">Orang</span></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-success bg-opacity-10">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-check-double fs-3"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted fw-bold mb-1">Selesai Donor Hari Ini</h6>
                        <h2 class="fw-bold text-dark mb-0">45 <span class="fs-6 fw-normal text-muted">Orang</span></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-danger bg-opacity-10">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-danger text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-calendar-check fs-3"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted fw-bold mb-1">Event Aktif</h6>
                        <h2 class="fw-bold text-dark mb-0">2 <span class="fs-6 fw-normal text-muted">Lokasi</span></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Daftar Antrean Terkini</h5>
                <button class="btn btn-sm btn-danger fw-bold"><i class="fas fa-plus me-1"></i> Tambah Antrean Baru</button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. Antrean</th>
                            <th>Nama Pendonor</th>
                            <th>NIK</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($antreans as $index => $antrean)
                        <tr>
                            <td><span class="badge bg-dark fs-6">A-00{{ $index + 1 }}</span></td>
                            <td class="fw-bold">{{ $antrean->user->name }}</td>
                            <td>{{ $antrean->user->nik }}</td>
                            <td><span class="badge bg-warning text-dark">{{ ucfirst($antrean->status) }}</span></td>
                            <td>
                                <button class="btn btn-sm btn-success fw-bold"><i class="fas fa-arrow-right"></i> Kirim ke Dokter</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fs-3 mb-2"></i><br>
                                Belum ada antrean masuk hari ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection