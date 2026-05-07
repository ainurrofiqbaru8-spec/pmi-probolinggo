@extends('layouts.master')

@section('title', 'Dashboard Administrator')

@section('menus')
    <li class="nav-item">
        <a href="/admin" class="nav-link active"><i class="fas fa-home me-2"></i> Ringkasan Sistem</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-users-cog me-2"></i> Kelola Petugas</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-calendar-alt me-2"></i> Jadwal & Event</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-file-contract me-2"></i> Laporan PMI</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-cogs me-2"></i> Pengaturan Web</a>
    </li>
@endsection

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-primary bg-opacity-10">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-users fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted fw-bold mb-0">Total Pendonor</h6>
                        <h3 class="fw-bold text-dark mb-0">1,245</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-danger bg-opacity-10">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-danger text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-tint fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted fw-bold mb-0">Stok Kantong</h6>
                        <h3 class="fw-bold text-dark mb-0">170</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-success bg-opacity-10">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-calendar-check fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted fw-bold mb-0">Event Bulan Ini</h6>
                        <h3 class="fw-bold text-dark mb-0">8</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-warning bg-opacity-10">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-warning text-dark rounded-circle d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-user-md fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted fw-bold mb-0">Petugas Aktif</h6>
                        <h3 class="fw-bold text-dark mb-0">24</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Aktivitas Sistem Terkini</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Petugas</th>
                            <th>Aktivitas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Hari ini, 10:45</td>
                            <td><span class="badge bg-info text-dark">Pelayanan</span> (Siti)</td>
                            <td>Menambahkan 15 antrean baru di Event Kedopok</td>
                            <td><span class="text-success fw-bold"><i class="fas fa-check-circle"></i> Sukses</span></td>
                        </tr>
                        <tr>
                            <td>Hari ini, 09:30</td>
                            <td><span class="badge bg-danger">Stok Darah</span> (Agus)</td>
                            <td>Distribusi 10 kantong gol. A ke RSUD dr. Mohamad Saleh</td>
                            <td><span class="text-success fw-bold"><i class="fas fa-check-circle"></i> Sukses</span></td>
                        </tr>
                        <tr>
                            <td>Hari ini, 08:15</td>
                            <td><span class="badge bg-secondary">Sistem</span></td>
                            <td>Peringatan: Stok golongan AB menipis</td>
                            <td><span class="text-warning fw-bold"><i class="fas fa-exclamation-triangle"></i> Peringatan</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection