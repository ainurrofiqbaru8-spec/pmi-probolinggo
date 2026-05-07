<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pendonor - PMI Probolinggo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-danger">Registrasi Pendonor</h3>
                            <p class="text-muted">Lengkapi data diri Anda di bawah ini</p>
                        </div>
                        
                        <form action="/register" method="POST">
                            @csrf
                            
                            <!-- Munculkan error jika ada isian yang salah -->
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" placeholder="Sesuai KTP" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nomor Induk Kependudukan (NIK)</label>
                                <input type="text" name="nik" class="form-control" placeholder="16 Digit NIK" maxlength="16" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nomor HP/WhatsApp</label>
                                    <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 0812..." required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Golongan Darah</label>
                                    <select name="golongan_darah" class="form-select" required>
                                        <option value="" selected disabled>-- Pilih --</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="AB">AB</option>
                                        <option value="O">O</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Nama Jalan, RT/RW, Kelurahan..." required></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Buat Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                            </div>

                            <button type="submit" class="btn btn-danger w-100 fw-bold py-2 mb-3">Daftar Sekarang</button>
                        </form>

                        <div class="text-center">
                            <p class="mb-0">Sudah punya akun? <a href="/login" class="text-danger fw-bold text-decoration-none">Masuk di sini</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>