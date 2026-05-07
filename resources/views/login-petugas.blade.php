<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Petugas - PMI Probolinggo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #700404; } 
        .card-login { border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-login border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-user-shield text-danger fs-1 mb-3"></i>
                            <h4 class="fw-bold text-dark">Portal Internal PMI</h4>
                            <p class="text-muted small">Khusus Petugas & Administrator</p>
                        </div>

                        <form action="/portal" method="POST">
                            @csrf
                            
                            @if($errors->any())
                                <div class="alert alert-danger py-2">
                                    <ul class="mb-0 small">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small">Email Petugas</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="Masukkan email internal" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary small">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100 fw-bold py-2">Masuk ke Sistem</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <a href="/" class="text-secondary small text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Kembali ke Halaman Publik</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>