<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMI Kota Probolinggo - Sistem Donor Darah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 80px; 
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg bg-danger navbar-dark shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">PMI Kota Probolinggo</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#edukasi">Edukasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#stok">Info Stok Darah</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-light text-danger fw-bold rounded-pill px-4" href="/login">Ayo Donor!</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('image/Screenshot 2026-04-27 121314.png') }}" class="d-block w-100" alt="Slide 1" style="object-fit: cover; height: 100vh; filter: brightness(0.5);">
                <div class="carousel-caption d-flex flex-column justify-content-center h-100 text-start" style="top: 0;">
                    <div class="container">
                        <h1 class="display-3 fw-bold text-white">Tahun Berganti,<br>Dedikasi Tak Berhenti</h1>
                        <p class="lead text-light mt-3 mb-4 w-75">Misi kemanusiaan untuk warga Probolinggo.</p>
                        <a href="/login" class="btn btn-danger btn-lg fw-bold px-4 shadow">AYO DONOR SEKARANG</a>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('image/Dondar-Sleman.jpg') }}" class="d-block w-100" alt="Slide 2" style="object-fit: cover; height: 100vh; filter: brightness(0.5);">
                <div class="carousel-caption d-flex flex-column justify-content-center h-100 text-center" style="top: 0;">
                    <div class="container">
                        <h1 class="display-3 fw-bold text-white">Setetes Darah Anda,<br>Sangat Berarti</h1>
                        <p class="lead text-light mt-3 mb-4">Membantu sesama adalah tugas mulia kita bersama.</p>
                        <a href="/login" class="btn btn-danger btn-lg fw-bold px-4 shadow">CEK STOK DARAH</a>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('image/Screenshot 2026-04-27 115130.png') }}" class="d-block w-100" alt="Slide 3" style="object-fit: cover; height: 100vh; filter: brightness(0.5);">
                <div class="carousel-caption d-flex flex-column justify-content-center h-100 text-end" style="top: 0;">
                    <div class="container">
                        <h1 class="display-3 fw-bold text-white">Pahlawan<br>Kemanusiaan</h1>
                        <p class="lead text-light mt-3 mb-4 ms-auto w-75">Jadilah bagian dari relawan donor darah PMI Probolinggo.</p>
                        <a href="#edukasi" class="btn btn-outline-light btn-lg fw-bold px-4 shadow">PELAJARI SYARATNYA</a>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('image/Screenshot 2026-04-27 115249.png') }}" class="d-block w-100" alt="Slide 4" style="object-fit: cover; height: 100vh; filter: brightness(0.5);">
                <div class="carousel-caption d-flex flex-column justify-content-center h-100 text-center" style="top: 0;">
                    <div class="container">
                        <h1 class="display-3 fw-bold text-white">Layanan Profesional<br>dan Nyaman</h1>
                        <p class="lead text-light mt-3 mb-4">Kami memastikan proses donor darah Anda aman dan sesuai prosedur.</p>
                        <a href="/login" class="btn btn-danger btn-lg fw-bold px-4 shadow">BOOKING JADWAL</a>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true" style="width: 3.5rem; height: 3.5rem;"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true" style="width: 3.5rem; height: 3.5rem;"></span>
        </button>
    </header>

<!-- ============================================== -->
    <!-- EDUKASI & FAKTA DONOR DARAH (DESAIN BARU) -->
    <!-- ============================================== -->
    <section id="edukasi" class="container mt-5 pt-5">
        <div class="text-center mb-5 pb-3">
            <h2 class="fw-bold text-danger">Edukasi & Fakta Donor Darah</h2>
            <p class="text-muted">Informasi valid bersumber dari standar kesehatan Palang Merah Indonesia.</p>
        </div>

        <!-- 1. Bagian Manfaat (Gambar Kiri, Teks Kanan) -->
        <div class="row align-items-center mb-5 pb-4">
            <div class="col-md-6 mb-4 mb-md-0">
                <!-- Gambar sementara pakai Unsplash, nanti bisa diganti gambar aslimu -->
                <img src="https://images.unsplash.com/photo-1579154204601-01588f351e67?q=80&w=800&fit=crop" class="img-fluid rounded-4 shadow-lg" alt="Manfaat Donor" style="object-fit: cover; height: 350px; width: 100%;">
            </div>
            <div class="col-md-6 px-md-5">
                <h3 class="fw-bold text-dark mb-3">Selamatkan Nyawa, Sehatkan Raga</h3>
                <p class="text-secondary mb-4">Donor darah bukan hanya tentang memberikan nyawa bagi pasien, tapi juga membawa dampak klinis yang sangat baik bagi tubuh Anda.</p>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-heartbeat text-danger me-3 fs-5"></i> Menjaga kesehatan jantung dan kelancaran sirkulasi darah.</li>
                    <li class="mb-3"><i class="fas fa-sync-alt text-danger me-3 fs-5"></i> Merangsang sumsum tulang memproduksi sel darah merah baru.</li>
                    <li class="mb-3"><i class="fas fa-stethoscope text-danger me-3 fs-5"></i> Mendeteksi penyakit serius lebih dini lewat <i>screening</i> awal.</li>
                </ul>
            </div>
        </div>

        <!-- 2. Bagian Syarat (Teks Kiri, Gambar Kanan) -->
        <div class="row align-items-center mb-5 pb-4">
            <div class="col-md-6 order-md-2 mb-4 mb-md-0">
                <img src="https://images.unsplash.com/photo-1631815589968-fdb09a223b1e?q=80&w=800&fit=crop" class="img-fluid rounded-4 shadow-lg" alt="Syarat Donor" style="object-fit: cover; height: 350px; width: 100%;">
            </div>
            <div class="col-md-6 order-md-1 px-md-5">
                <h3 class="fw-bold text-dark mb-3">Standar Kelayakan Pendonor</h3>
                <p class="text-secondary mb-4">Untuk memastikan keamanan transfusi bagi pasien dan kesehatan Anda, PMI menetapkan parameter klinis yang ketat.</p>
                
                <!-- Kotak-kotak kecil untuk syarat -->
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 border rounded-3 border-danger border-opacity-25 bg-light h-100 shadow-sm">
                            <i class="fas fa-calendar-alt text-danger mb-2 fs-4"></i>
                            <h6 class="fw-bold mb-1">Usia Ideal</h6>
                            <small class="text-muted">17 hingga 60 tahun</small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 border rounded-3 border-danger border-opacity-25 bg-light h-100 shadow-sm">
                            <i class="fas fa-weight text-danger mb-2 fs-4"></i>
                            <h6 class="fw-bold mb-1">Berat Badan</h6>
                            <small class="text-muted">Minimal 45 kg</small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 border rounded-3 border-danger border-opacity-25 bg-light h-100 shadow-sm">
                            <i class="fas fa-tint text-danger mb-2 fs-4"></i>
                            <h6 class="fw-bold mb-1">Kadar Hemoglobin</h6>
                            <small class="text-muted">12.5 - 17.0 g/dL</small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 border rounded-3 border-danger border-opacity-25 bg-light h-100 shadow-sm">
                            <i class="fas fa-clinic-medical text-danger mb-2 fs-4"></i>
                            <h6 class="fw-bold mb-1">Kondisi Medis</h6>
                            <small class="text-muted">Sehat jasmani & tekanan darah normal</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Panel Statistik & Demografi (Menonjolkan Validitas Data) -->
        <div class="card bg-danger text-white rounded-4 shadow-lg border-0 overflow-hidden mt-2">
            <div class="row g-0 align-items-center">
                <div class="col-md-8 p-4 p-md-5">
                    <h3 class="fw-bold mb-3"><i class="fas fa-chart-pie me-2"></i> Analisis Kebutuhan & Demografi</h3>
                    <p class="mb-0" style="font-size: 1.05rem; line-height: 1.7; color: #ffe6e6;">
                        Berdasarkan analisis demografi, permintaan darah terus berfluktuasi melintasi berbagai sektor penanganan medis darurat. Secara statistik, <strong>1 kantong darah</strong> (350-450 ml) yang Anda donorkan akan dipisahkan menjadi komponen berbeda (sel darah merah, plasma, trombosit) dan terbukti secara klinis mampu <strong>menyelamatkan hingga 3 nyawa pasien</strong>.
                    </p>
                </div>
                <div class="col-md-4 d-none d-md-flex flex-column justify-content-center align-items-center p-4 border-start border-light border-opacity-25" style="background-color: rgba(0,0,0,0.1);">
                    <i class="fas fa-users fs-1 text-white opacity-75 mb-2"></i>
                    <h2 class="display-5 fw-bold mb-0">1 : 3</h2>
                    <p class="fw-light mb-0">Rasio Pendonor : Pasien</p>
                </div>
            </div>
        </div>
    </section>
    <!-- BATAS AKHIR EDUKASI -->

    <section id="faq" class="container mt-5 pt-5 mb-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-danger">Tanya Jawab (FAQ)</h2>
            <p class="text-muted">Pertanyaan yang sering diajukan seputar donor darah.</p>
        </div>

        <div class="accordion shadow-sm" id="accordionFAQ">
            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        Apakah donor darah itu sakit?
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-secondary">
                        Rasa sakitnya hanya sebentar seperti gigitan semut saat jarum pertama kali dimasukkan. Setelah itu, prosesnya akan berjalan nyaman dan diawasi oleh petugas medis kami yang profesional.
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                        Berapa lama waktu yang dibutuhkan untuk donor darah?
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-secondary">
                        Proses pengambilan darahnya sendiri hanya sekitar 10-15 menit. Namun secara keseluruhan, mulai dari registrasi, pemeriksaan (screening), hingga istirahat pasca-donor biasanya memakan waktu 30-45 menit.
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                        Berapa jarak waktu jika ingin donor darah lagi?
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-secondary">
                        Anda dapat mendonorkan darah kembali setelah minimal 60 hari (2 bulan) dari tanggal donor terakhir Anda, untuk memberikan waktu tubuh memproduksi sel darah merah yang baru.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-white text-center pt-5 pb-3 mt-5" style="background-color: #5e0303;">
        <div class="container">
            <h5 class="fw-bold mb-3" style="letter-spacing: 1px;">PMI KOTA PROBOLINGGO</h5>
            <p class="mb-1" style="font-size: 0.95rem;">Jalan Soekarno Hatta 271 Kota Probolinggo. Kota probolinggo, Provinsi: jawa timur</p>
            <p class="mb-4" style="font-size: 0.95rem;">No. Telp: 0335 – 422518 | Email : pmikota_probolinggo@yahoo.co.id</p>
            
            <div class="mb-4">
                <a href="#" class="btn btn-outline-light btn-floating m-1 rounded-circle d-inline-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="btn btn-outline-light btn-floating m-1 rounded-circle d-inline-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="btn btn-outline-light btn-floating m-1 rounded-circle d-inline-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="btn btn-outline-light btn-floating m-1 rounded-circle d-inline-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>

            <hr style="border-color: rgb(240, 233, 233); margin-bottom: 1rem;">

            <div style="color: #cccccc; font-size: 0.85rem;">
                Syarat & Kondisi | Peta Situs | &copy; 2026 - PMI KOTA PROBOLINGGO
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>