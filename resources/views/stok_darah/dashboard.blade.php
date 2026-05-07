@extends('layouts.master')

@section('title', 'Dashboard Manajemen Stok Darah')

@section('menus')
    <li class="nav-item">
        <a href="/stok-darah" class="nav-link active"><i class="fas fa-tint me-2"></i> Ringkasan Stok</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-vials me-2"></i> Uji Laboratorium</a>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link"><i class="fas fa-truck-medical me-2"></i> Distribusi ke RS</a>
    </li>
@endsection

@section('content')
    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
        <i class="fas fa-exclamation-triangle fs-3 me-3"></i>
        <div>
            <h6 class="fw-bold mb-0">Peringatan Sistem!</h6>
            <small>Stok darah golongan <b>AB</b> saat ini berada di bawah batas minimum (Sisa 5 Kantong). Segera jadwalkan event donor darurat.</small>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white border-bottom border-danger border-4">
                <div class="card-body p-4 text-center">
                    <h5 class="text-muted fw-bold mb-3">Golongan A</h5>
                    <h1 class="fw-bold text-danger display-4 mb-0">42</h1>
                    <small class="text-muted">Kantong Tersedia</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white border-bottom border-danger border-4">
                <div class="card-body p-4 text-center">
                    <h5 class="text-muted fw-bold mb-3">Golongan B</h5>
                    <h1 class="fw-bold text-danger display-4 mb-0">38</h1>
                    <small class="text-muted">Kantong Tersedia</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-danger text-white border-bottom border-dark border-4">
                <div class="card-body p-4 text-center">
                    <h5 class="fw-bold mb-3 text-white-50">Golongan AB</h5>
                    <h1 class="fw-bold display-4 mb-0">5</h1>
                    <small class="text-white-50">Kritis!</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white border-bottom border-danger border-4">
                <div class="card-body p-4 text-center">
                    <h5 class="text-muted fw-bold mb-3">Golongan O</h5>
                    <h1 class="fw-bold text-danger display-4 mb-0">85</h1>
                    <small class="text-muted">Kantong Tersedia</small>
                </div>
            </div>
        </div>
    </div>
@endsection