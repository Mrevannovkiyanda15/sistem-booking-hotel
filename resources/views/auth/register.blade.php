<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pelanggan - Grand Atrium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .bg-navbar {
            background-color: #0f172a;
        }
        .card-register {
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .form-control {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px 12px;
            border-radius: 10px;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #3b82f6;
            box-shadow: none;
        }
        .btn-dark-custom {
            background-color: #1e293b;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-dark-custom:hover {
            background-color: #0f172a;
        }
    </style>
</head>
<body>

    <div class="bg-navbar py-3 mb-5 shadow-sm">
        <div class="container">
            <span class="fw-bold text-white fs-5" style="letter-spacing: 0.5px;">
                <i class="fa-solid fa-hotel text-warning me-2"></i>GRAND <span class="text-warning">ATRIUM</span>
            </span>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark m-0">Daftar Akun Baru</h3>
                    <p class="text-muted small">Lengkapi data diri Anda untuk mulai menikmati layanan hotel</p>
                </div>

                <div class="card card-register border-0 p-4 bg-white">
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small rounded-3 mb-3">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary text-uppercase tracking-wider">NIK / No. KTP</label>
                            <input type="text" name="nik" class="form-control" placeholder="Masukkan 16 digit NIK" required value="{{ old('nik') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary text-uppercase tracking-wider">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" placeholder="Nama sesuai KTP" required value="{{ old('name') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary text-uppercase tracking-wider">Nomor Telepon</label>
                            <input type="text" name="nomor_telepon" class="form-control" placeholder="Contoh: 08123456789" required value="{{ old('nomor_telepon') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary text-uppercase tracking-wider">Alamat Email</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required value="{{ old('email') }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary text-uppercase tracking-wider">Kata Sandi</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                        </div>

                        <button type="submit" class="btn btn-dark-custom w-100 mb-3">
                            Daftar Akun Sekarang <i class="fa-solid fa-user-plus ms-1"></i>
                        </button>

                        <div class="text-center">
                            <small class="text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Masuk disini</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>