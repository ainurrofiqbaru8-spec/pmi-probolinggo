@extends('layouts.master')

@section('title', 'Dashboard Petugas Screening')

@section('menus')
    <li class="nav-item">
        <a href="/screening" class="nav-link active"><i class="fas fa-stethoscope me-2"></i> Ruang Pemeriksaan</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-list-ol me-2"></i> Daftar Antrean</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-notes-medical me-2"></i> Riwayat Pemeriksaan</a>
    </li>
@endsection

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-warning bg-opacity-10">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-warning text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-user-clock fs-3"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted fw-bold mb-1">Menunggu Diperiksa</h6>
                        <h2 class="fw-bold text-dark mb-0">12 <span class="fs-6 fw-normal text-muted">Orang</span></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-success bg-opacity-10">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-check-circle fs-3"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted fw-bold mb-1">Status: Layak Donor</h6>
                        <h2 class="fw-bold text-dark mb-0">38 <span class="fs-6 fw-normal text-muted">Orang</span></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-danger bg-opacity-10">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-danger text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-times-circle fs-3"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted fw-bold mb-1">Status: Tunda/Tolak</h6>
                        <h2 class="fw-bold text-dark mb-0">7 <span class="fs-6 fw-normal text-muted">Orang</span></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4 text-danger"><i class="fas fa-procedures me-2"></i> Panggilan Pemeriksaan Selanjutnya</h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. Antrean</th>
                            <th>Nama Pendonor</th>
                            <th>Gol. Darah</th>
                            <th>Aksi Pemeriksaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-dark fs-6">A-001</span></td>
                            <td class="fw-bold">Budi Pendonor</td>
                            <td><span class="text-danger fw-bold">A</span></td>
                            <td>
                                <button class="btn btn-sm btn-danger fw-bold"><i class="fas fa-stethoscope me-1"></i> Mulai Periksa</button>
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-dark fs-6">A-002</span></td>
                            <td class="fw-bold">Siti Aminah</td>
                            <td><span class="text-danger fw-bold">O</span></td>
                            <td>
                                <button class="btn btn-sm btn-danger fw-bold"><i class="fas fa-stethoscope me-1"></i> Mulai Periksa</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection