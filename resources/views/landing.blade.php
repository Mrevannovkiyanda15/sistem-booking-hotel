<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Atrium Hotel & Resort</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Membuat Hero Section meluas memenuhi layar & berposisi relatif */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.55)), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1920') no-repeat center center/cover;
            min-height: 85vh;
            position: relative;
            display: flex;
            align-items: center;
            padding-bottom: 100px; /* Jarak ruang di bawah untuk panel fitur */
        }

        /* Desain Search Bar Transparan yang masuk di dalam foto (Glassmorphism) */
        .search-bar-inside {
            position: absolute;
            bottom: 40px; /* Posisi melekat di bagian bawah dalam foto */
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1140px;
            background: rgba(255, 255, 255, 0.18); 
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 16px;
            padding: 20px;
            z-index: 10;
        }

        .search-bar-inside label {
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
        }

        .search-bar-inside .form-control,
        .search-bar-inside .form-select {
            background-color: rgba(255, 255, 255, 0.95);
            border: none;
            height: 48px;
            font-size: 0.95rem;
            border-radius: 8px;
        }

        .search-bar-inside .btn-cari {
            height: 48px;
            font-weight: bold;
            font-size: 1rem;
            border-radius: 8px;
            background-color: #ffb703;
            color: #000;
            border: none;
            transition: all 0.2s ease;
        }

        .search-bar-inside .btn-cari:hover {
            background-color: #fb8500;
            color: #fff;
        }

        .feature-icon {
            font-size: 2.3rem;
            color: #0d6efd;
        }

        .room-card img {
            height: 220px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="#"><i class="fa-solid fa-hotel me-2"></i>GRAND ATRIUM</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#rooms">Kamar</a></li>
                    <li class="nav-item"><a class="nav-link" href="#facilities">Fasilitas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#reviews">Ulasan</a></li>
                    @auth
                        <li class="nav-item ms-3">
                            <a class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark" href="{{ route('dashboard') }}">
                                <i class="fa-solid fa-gauge me-1"></i> Dashboard
                            </a>
                        </li>
                    @else
                        <li class="nav-item ms-3">
                            <button class="btn btn-outline-light btn-sm rounded-pill px-3 me-2" data-bs-toggle="modal" data-bs-target="#authModal">Masuk</button>
                            <button class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#authModal">Daftar</button>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section text-center text-white">
        <div class="container mb-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">Pilihan Utama Untuk Jelajahi Dunia</h1>
                    <p class="lead fs-5 text-light text-opacity-90" style="text-shadow: 1px 1px 3px rgba(0,0,0,0.5);">Nikmati kemewahan dan kenyamanan istirahat berkelas bintang lima bersama kami.</p>
                </div>
            </div>
        </div>

        <div class="search-bar-inside shadow-lg">
            @auth
                <form action="#rooms" method="GET">
            @else
                <form onsubmit="event.preventDefault(); new bootstrap.Modal(document.getElementById('authModal')).show();">
            @endauth
                <div class="row g-3 align-items-end text-start">
                    <div class="col-md-4">
                        <label><i class="fa-solid fa-bed me-1 text-warning"></i> Kategori/Tipe Kamar</label>
                        <select class="form-select shadow-sm">
                            <option selected>Semua Tipe Kamar Pilihan</option>
                            <option value="Standard">Kamar Standard</option>
                            <option value="Deluxe">Kamar Deluxe</option>
                            <option value="Suite">Suite Room</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label><i class="fa-solid fa-calendar-days me-1 text-warning"></i> Perkiraan Tanggal Menginap</label>
                        <input type="text" class="form-control shadow-sm" placeholder="Pilih durasi tanggal bertamu" value="Hari Ini - Besok" readonly>
                    </div>
                    <div class="col-md-2">
                        <label><i class="fa-solid fa-users me-1 text-warning"></i> Kapasitas Tamu</label>
                        <input type="text" class="form-control shadow-sm" placeholder="Jumlah Tamu" value="1 Kamar, 2 Dewasa" readonly>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-cari w-100 shadow-sm d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-magnifying-glass"></i> Cari Kamar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="container my-5 py-5" id="facilities">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Fasilitas Eksklusif Kami</h2>
            <p class="text-muted">Memberikan pelayanan terbaik demi kenyamanan maksimal menginap Anda</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <div class="card border-0 p-4 rounded-4 shadow-sm h-100 bg-white">
                    <i class="fa-solid fa-swimming-pool feature-icon mb-3"></i>
                    <h5 class="fw-bold mb-0">Kolam Renang</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 p-4 rounded-4 shadow-sm h-100 bg-white">
                    <i class="fa-solid fa-wifi feature-icon mb-3"></i>
                    <h5 class="fw-bold mb-0">High Speed WiFi</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 p-4 rounded-4 shadow-sm h-100 bg-white">
                    <i class="fa-solid fa-utensils feature-icon mb-3"></i>
                    <h5 class="fw-bold mb-0">Restoran 5 Star</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 p-4 rounded-4 shadow-sm h-100 bg-white">
                    <i class="fa-solid fa-spa feature-icon mb-3"></i>
                    <h5 class="fw-bold mb-0">Spa & Kebugaran</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5" id="rooms">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Pilihan Kamar Terbaik</h2>
            <p class="text-muted">Pilih ruang istirahat yang paling sesuai dengan ekspektasi kemewahan Anda</p>
        </div>
        
        <div class="row g-4">
            @forelse($kamars as $kamar)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden room-card bg-white h-100 d-flex flex-column">
                        <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=600" alt="Kamar">
                        <div class="card-body d-flex flex-column flex-grow-1">
                            <h5 class="fw-bold mb-2">Room {{ $kamar->nomor_kamar }}</h5>
                            <p class="text-muted small flex-grow-1">Dilengkapi fasilitas utama premium: AC Central, Smart TV, Kamar mandi dalam dengan bathtub, dan Balkon menghadap view menawan.</p>
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 fs-6 rounded-pill">Tersedia</span>
                                
                                @auth
                                    <a href="{{ route('reservasi.create', ['kamar_id' => $kamar->id]) }}" class="btn btn-primary btn-sm px-4 rounded-pill">Pesan Sekarang</a>
                                @else
                                    <button type="button" class="btn btn-primary btn-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#authModal">Pesan Sekarang</button>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4 text-muted">Belum ada katalog pilihan kamar saat ini.</div>
            @endforelse
        </div>
    </div>

    <div class="bg-dark text-white py-5" id="reviews">
        <div class="container my-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-warning">Apa Kata Tamu Kami?</h2>
                <p class="text-light text-opacity-75">Ulasan kepuasan jujur langsung dari pelanggan yang telah selesai menginap</p>
            </div>
            <div class="row g-4">
                @forelse($ulasans as $ul)
                    <div class="col-md-4">
                        <div class="card bg-secondary bg-opacity-25 border-0 p-4 rounded-4 h-100 text-white">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-warning text-dark fw-bold rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                    {{ strtoupper(substr($ul->user->name ?? 'G', 0, 2)) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $ul->user->name ?? 'Guest User' }}</h6>
                                    <div class="text-warning small mt-1">
                                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="card-text text-light text-opacity-90 italic">"{{ $ul->ulasan }}"</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-light text-opacity-50 py-3">Belum ada ulasan/review dari tamu saat ini.</div>
                @endforelse
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-opacity-75 py-4 border-top border-secondary">
        <div class="container text-center">
            <p class="mb-1 fw-bold text-white">&copy; 2026 Grand Atrium Hotel & Resort. All Rights Reserved.</p>
            <p class="small text-muted">Sistem Layanan Booking Kamar Hotel Cepat, Instan, Aman, dan Tepercaya.</p>
        </div>
    </footer>

    <div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4 bg-white">
                <div class="modal-header border-0 bg-light p-4">
                    <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-shield-halved text-danger me-2"></i> Akses Login Diperlukan</h5>
                    <button type="button" class="btn-close" data-bs-toggle="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <p class="text-secondary mb-4">Maaf, Anda tidak dapat melakukan reservasi/booking penginapan sekarang. Silakan masuk ke akun Anda atau daftar baru terlebih dahulu.</p>
                    <div class="d-grid gap-3">
                        <a href="{{ route('login') }}" class="btn btn-primary p-3 fw-bold rounded-3 shadow-sm">
                            <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> MASUK (LOGIN ACCOUNT)
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-secondary p-3 fw-bold rounded-3">
                            <i class="fa-solid fa-user-plus me-2"></i> DAFTAR AKUN BARU
                        </a>
                    </div>
                </div>
                <div class="modal-footer border-0 justify-content-center bg-light p-3 rounded-bottom-4">
                    <small class="text-muted"><i class="fa-solid fa-lock me-1"></i> Koneksi data terenkripsi aman.</small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>