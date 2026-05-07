<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PMI Kota Probolinggo</title>
    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { height: 100vh; background-color: #1b4938; transition: 0.3s; }
        .nav-link { color: rgba(255,255,255,.8); padding: 12px 20px; border-radius: 8px; margin-bottom: 5px; }
        .nav-link:hover, .nav-link.active { background-color: rgba(255,255,255,.1); color: #fff; font-weight: bold; }
        .content { flex-grow: 1; overflow-y: auto; height: 100vh; }
    </style>
</head>
<body class="d-flex">

    <!-- SIDEBAR (Menu Samping) -->
    <div class="sidebar p-3 d-flex flex-column shadow-lg" style="width: 260px;">
        <div class="text-center mb-4 mt-2">
            <h5 class="text-white fw-bold mb-0">PMI Probolinggo</h5>
            <small class="text-white-50">{{ Auth::user()->role }}</small>
        </div>
        <hr class="text-white-50 mt-0">

        <ul class="nav flex-column mb-auto">
            <!-- Tempat menu akan disisipkan tergantung siapa yang login -->
            @yield('menus')
        </ul>

        <hr class="text-white-50">
        <!-- Tombol Logout -->
        <a href="/logout" class="nav-link text-danger bg-white bg-opacity-10 text-center fw-bold">
            <i class="fas fa-sign-out-alt me-2"></i> Keluar Sistem
        </a>
    </div>

    <!-- MAIN CONTENT (Isi Halaman) -->
    <div class="content p-4">
        <!-- Header Kecil -->
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-3 shadow-sm">
            <h4 class="mb-0 fw-bold text-secondary">@yield('title', 'Dashboard')</h4>
            <div class="d-flex align-items-center">
                <i class="fas fa-user-circle fs-3 text-secondary me-2"></i>
                <span class="fw-bold">{{ Auth::user()->name }}</span>
            </div>
        </div>

        <!-- Tempat konten utama akan muncul -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>