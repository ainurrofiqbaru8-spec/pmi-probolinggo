<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PMI Kota Probolinggo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-sm" style="width: 100%; max-width: 400px;">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-danger">Login Pendonor</h3>
                    <p class="text-muted">Silakan masuk untuk melanjutkan</p>
                </div>


                    <form action="/login" method="POST">
                        @csrf
                        
                        <!-- Menampilkan pesan error jika login gagal -->
                        @if($errors->any())
                            <div class="alert alert-danger pb-0">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Jika registrasi sukses, tampilkan pesan -->
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">NIK (Nomor Induk Kependudukan)</label>
                            <!-- Name-nya diganti jadi nik, type diganti text -->
                            <input type="text" name="nik" class="form-control" placeholder="Masukkan 16 digit NIK" maxlength="16" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <!-- Tambahkan name="password" -->
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <!-- Ubah type="button" menjadi type="submit" -->
                        <button type="submit" class="btn btn-danger w-100 fw-bold mb-3">Masuk</button>
                    </form>

                <div class="text-center">
                    <p class="mb-0">Belum punya akun? <a href="#" class="text-danger fw-bold text-decoration-none">Daftar di sini</a></p>
                    <a href="/" class="text-secondary text-decoration-none mt-2 d-block">&larr; Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>