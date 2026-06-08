<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Grand Atrium Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* === ROOT VARIABLES === */
        :root { 
            --primary-color: #0f172a;
            --accent-color: #10b981;
            --warn-color: #f59e0b;
            --hotel-gold: #d4af37;
            --hotel-dark: #1a2332;
            --hotel-light: #f5f7fa;
        }

        /* === BODY & GENERAL === */
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif; 
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* === ANIMATIONS === */
        @keyframes slideInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInScale { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        @keyframes shimmer { 0% { background-position: -1000px 0; } 100% { background-position: 1000px 0; } }
        @keyframes floatingBg { 0% { transform: translateY(0px); } 50% { transform: translateY(-20px); } 100% { transform: translateY(0px); } }
        
        .animate-in { animation: slideInUp 0.6s ease-out; }

        /* === NAVBAR === */
        .navbar-custom { 
            background: linear-gradient(135deg, #0f172a 0%, #1a2e3a 100%);
            box-shadow: 0 8px 32px rgba(15, 23, 42, 0.15);
            backdrop-filter: blur(10px);
        }
        .navbar-custom .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        .navbar-custom .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #d4af37, #ffd700);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        .navbar-custom .nav-link:hover::after,
        .navbar-custom .nav-link.active::after {
            width: 30px;
        }

        /* === CARDS === */
        .card-custom { 
            border: none; 
            border-radius: 18px; 
            box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            overflow: hidden;
            position: relative;
        }
        .card-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #d4af37, #10b981, #0194f3);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .card-custom:hover { 
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.15);
        }
        .card-custom:hover::before {
            opacity: 1;
        }

        /* === GLASS EFFECT === */
        .glass-effect { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 18px;
        }

        /* === PAGE TRANSITION === */
        .page-transition { 
            animation: slideInUp 0.5s ease-in-out;
            animation-delay: 0.1s;
        }

        /* === HERO SECTION === */
        .hero-section {
            background: linear-gradient(135deg, #0f172a 0%, #1a2e3a 50%, #10b981 100%);
            border-radius: 24px;
            padding: 60px 40px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.2);
            margin-bottom: 40px;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(212, 175, 55, 0.1);
            border-radius: 50%;
            animation: floatingBg 6s ease-in-out infinite;
        }
        .hero-section h1 {
            font-size: 2.5rem;
            font-weight: 900;
            letter-spacing: -1px;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        .hero-section p {
            font-size: 1.1rem;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }

        /* === STAT CARDS === */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            border-left: 5px solid #d4af37;
            transition: all 0.3s ease;
            position: relative;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .stat-card .icon {
            font-size: 2.5rem;
            opacity: 0.15;
            position: absolute;
            right: 20px;
            top: 20px;
        }
        .stat-card h3 {
            font-size: 2rem;
            font-weight: 900;
            color: #0f172a;
            margin: 10px 0;
        }
        .stat-card p {
            font-size: 0.9rem;
            color: #64748b;
            margin: 0;
        }

        /* === TOAST === */
        .animated-toast-popup {
            font-family: 'Inter', sans-serif !important;
            border-radius: 16px !important;
            padding: 20px !important;
        }

        /* === LOADING === */
        #page-loading-overlay {
            position: fixed;
            inset: 0;
            z-index: 1080;
            display: grid;
            place-items: center;
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(8px);
        }

        #page-loading-overlay .spinner-border {
            color: #d4af37 !important;
            border-width: 4px;
        }

        /* === BUTTONS === */
        .btn-primary {
            background: linear-gradient(135deg, #0f172a 0%, #1a2e3a 100%);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.2);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(15, 23, 42, 0.3);
            background: linear-gradient(135deg, #1a2e3a 0%, #244556 100%);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            border-radius: 12px;
        }
        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
        }

        /* === BADGE === */
        .badge {
            border-radius: 8px;
            padding: 6px 12px !important;
            font-weight: 600;
            font-size: 0.85rem !important;
        }

        /* === TABLE === */
        .table {
            color: #1a2332;
        }
        .table th {
            background-color: #0f172a;
            color: white;
            font-weight: 700;
            border: none;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        .table tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .table tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.01);
        }

        /* === SCROLLBAR === */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #0f172a, #10b981);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #0f172a;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3 @auth sticky-top @endauth">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-white tracking-wide" href="#">
                <svg class="me-2 text-warning animate__animated animate__pulse animate__infinite" width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 21V5C19 3.89543 18.1046 3 17 3H7C5.89543 3 5 3.89543 5 5V21M3 21H21M10 7H14M10 11H14M10 15H14M9 21V18H15V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                GRAND <span class="text-warning ms-1">ATRIUM</span>
            </a>
            @auth
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ Request::is('dashboard') ? 'active text-warning' : 'text-white-50' }}" href="{{ route('dashboard') }}">
                            <i class="fa-solid fa-chart-pie me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ Request::is('reservasi*') ? 'active text-warning' : 'text-white-50' }}" href="{{ route('reservasi.index') }}">
                            <i class="fa-solid fa-calendar-check me-1"></i> Transaksi Kamar
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-white-50 me-3" style="font-size: 14px;">
                        <i class="fa-solid fa-circle-user text-success me-1"></i> {{ auth()->user()->name }} 
                        <span class="badge bg-warning text-dark text-uppercase ms-1" style="font-size:10px;">{{ auth()->user()->role }}</span>
                    </span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger px-3 rounded-pill">Keluar</button>
                    </form>
                </div>
            </div>
            @endauth
        </div>
    </nav>

    <div id="page-loading-overlay" class="d-none">
        <div class="spinner-border text-white" role="status" style="width: 4rem; height: 4rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
        </div>
    </div>

    <div class="container py-4 page-transition">
        @yield('content')
    </div>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 3000,
            showClass: { popup: 'animate__animated animate__zoomIn' },
            hideClass: { popup: 'animate__animated animate__fadeOut' }
        });
    </script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showPageLoading() {
            const overlay = document.getElementById('page-loading-overlay');
            if (!overlay) return;
            overlay.classList.remove('d-none');
            document.documentElement.style.pointerEvents = 'none';
            document.documentElement.style.cursor = 'wait';
        }

        function shouldShowLoadingForLink(anchor) {
            if (!anchor.href || anchor.target === '_blank') return false;
            const url = anchor.getAttribute('href');
            if (!url || url.startsWith('#') || url.startsWith('javascript:') || url.startsWith('mailto:') || url.startsWith('tel:')) {
                return false;
            }
            return true;
        }

        document.addEventListener('click', function(event) {
            const clicked = event.target.closest('a, button, input[type="submit"]');
            if (!clicked) return;
            if (clicked.tagName === 'A' && shouldShowLoadingForLink(clicked)) {
                showPageLoading();
            }
            if ((clicked.tagName === 'BUTTON' || clicked.tagName === 'INPUT') && clicked.type === 'submit') {
                const form = clicked.closest('form');
                if (form) {
                    showPageLoading();
                }
            }
        });

        document.addEventListener('submit', function(event) {
            if (event.target && event.target.tagName === 'FORM') {
                showPageLoading();
            }
        });

        window.addEventListener('beforeunload', function() {
            showPageLoading();
        });
    </script>
    @if(session('success'))
<script>
    Swal.fire({
        title: 'Berhasil!',
        text: "{{ session('success') }}",
        icon: 'success',
        iconColor: '#4ade80', /* Warna hijau cerah modern */
        showConfirmButton: false,
        timer: 3500, /* Otomatis menutup dalam 3.5 detik */
        timerProgressBar: true, /* Indikator garis waktu berjalan di bawah */
        customClass: {
            popup: 'animated-toast-popup shadow-lg'
        },
        // Animasi masuk menggunakan efek zoom premium dan keluar menggunakan fade-out
        showClass: {
            popup: 'animate__animated animate__zoomIn animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOut animate__faster'
        }
    });
</script>
@endif

@if($errors->any())
<script>
    Swal.fire({
        title: 'Akses Gagal',
        text: "{{ $errors->first() }}",
        icon: 'error',
        iconColor: '#f87171',
        confirmButtonText: 'Coba Lagi',
        confirmButtonColor: '#0f172a',
        customClass: {
            popup: 'animated-toast-popup shadow-lg'
        },
        showClass: {
            popup: 'animate__animated animate__shakeX animate__faster'
        }
    });
</script>
@endif
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
    
    .premium-popup {
        font-family: 'Inter', sans-serif !important;
        border-radius: 24px !important;
        padding: 35px 20px !important;
        background: #ffffff !important;
    }
    .premium-title {
        font-family: 'Inter', sans-serif !important;
        font-weight: 700 !important;
        color: #0f172a !important; /* Warna gelap mewah */
        font-size: 26px !important;
        letter-spacing: -0.5px;
        margin-top: 15px !important;
    }
    .premium-html-text {
        font-family: 'Inter', sans-serif !important;
        font-weight: 400 !important;
        color: #64748b !important; /* Abu-abu lembut profesional */
        font-size: 15px !important;
        line-height: 1.6 !important;
    }
    /* Mengubah warna progress bar pemuat waktu di bagian bawah */
    .swal2-progress-bar {
        background: linear-gradient(90deg, #3b82f6, #60a5fa) !important;
    }
</style>

@if(session('success'))
<script>
    Swal.fire({
        // Menggunakan HTML kustom agar struktur teks rapi dan elegan
        html: `
            <div class="text-center px-2">
                <h2 class="premium-title mb-2">Berhasil!</h2>
                <p class="premium-html-text m-0">${"{{ session('success') }}"}</p>
            </div>
        `,
        icon: 'success',
        iconColor: '#10b981', /* Warna hijau emerald premium */
        showConfirmButton: false,
        timer: 3000, /* Menutup otomatis dalam 3 detik */
        timerProgressBar: true,
        background: '#ffffff',
        customClass: {
            popup: 'premium-popup shadow-lg'
        },
        // Animasi masuk menggunakan efek Zoom-In halus & keluar menggunakan Fade-Out cepat
        showClass: {
            popup: 'animate__animated animate__zoomIn animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOut animate__faster'
        }
    });
</script>
@endif
<footer class="mt-5" style="background-color: #1f2d4e; color: #efefef; font-family: 'Inter', sans-serif; border-top: 1px solid #2d65c0;">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <i class="fa-solid fa-hotel text-warning me-2 fs-4"></i>
                    <span class="fw-bold text-white fs-5" style="letter-spacing: 0.5px;">GRAND <span class="text-warning">ATRIUM</span></span>
                </div>
                <p class="small lh-lg" style="color: #ffffff;">
                    Grand Atrium Luxury Hotel menyediakan pengalaman menginap berkelas dunia dengan memadukan kemewahan modern, pelayanan ramah bintang lima, dan kenyamanan tanpa batas untuk perjalanan Anda.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#" class="text-decoration-none d-flex align-items-center justify-content-center rounded-circle bg-secondary bg-opacity-10 text-white" style="width: 38px; height: 38px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#0194f3'" onmouseout="this.style.backgroundColor='rgba(108,117,125,0.1)'"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="text-decoration-none d-flex align-items-center justify-content-center rounded-circle bg-secondary bg-opacity-10 text-white" style="width: 38px; height: 38px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#0194f3'" onmouseout="this.style.backgroundColor='rgba(108,117,125,0.1)'"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="text-decoration-none d-flex align-items-center justify-content-center rounded-circle bg-secondary bg-opacity-10 text-white" style="width: 38px; height: 38px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#0194f3'" onmouseout="this.style.backgroundColor='rgba(108,117,125,0.1)'"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="text-decoration-none d-flex align-items-center justify-content-center rounded-circle bg-secondary bg-opacity-10 text-white" style="width: 38px; height: 38px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#0194f3'" onmouseout="this.style.backgroundColor='rgba(108,117,125,0.1)'"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-6 col-md-3 ps-lg-5">
                <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing: 1px;">Produk</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="#" class="text-white mb-3 small text-uppercase" style="letter-spacing: 1px;">Kamar & Suite</a></li>
                    <li><a href="#" class="text-white mb-3 small text-uppercase" style="letter-spacing: 1px;">Restoran & Kuliner</a></li>
                    <li><a href="#" class="text-white mb-3 small text-uppercase" style="letter-spacing: 1px;">Ruang Pertemuan</a></li>
                    <li><a href="#" class="text-white mb-3 small text-uppercase" style="letter-spacing: 1px;">Promo Eksklusif</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-6 col-md-3">
                <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing: 1px;">Dukungan</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="#" class="text-white mb-3 small text-uppercase" style="letter-spacing: 1px;">Pusat Bantuan</a></li>
                    <li><a href="#" class="text-white mb-3 small text-uppercase" style="letter-spacing: 1px;">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="text-white mb-3 small text-uppercase" style="letter-spacing: 1px;">Kebijakan Privasi</a></li>
                    <li><a href="#" class="text-white mb-3 small text-uppercase" style="letter-spacing: 1px;">Hubungi Kami</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing: 1px;">Kantor Pusat</h6>
                <ul  class="text-white mb-3 small text-uppercase" style="letter-spacing: 1px;">
                    <li class="d-flex align-items-start">
                        <i class="fa-solid fa-map-location-dot text-warning me-3 mt-1 fs-6"></i>
                        <span>Jl. Premium Atrium Boulevard No. 104, Kota Malang, Jawa Timur, Indonesia</span>
                    </li>
                    <br>
                    <li class="d-flex align-items-center">
                        <i class="fa-solid fa-phone text-warning me-3 fs-6"></i>
                        <span>+62 (341) 555-8899</span>
                    </li>
                    <br>
                    <li class="d-flex align-items-center">
                        <i class="fa-solid fa-envelope text-warning me-3 fs-6"></i>
                        <span>support@grandatriumhotel.com</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="py-3" style="background-color: #eff0f1; border-top: 1px solid #1e293b;">
        <div class="container d-flex flex-md-row flex-column justify-content-between align-items-center gap-2 small">
            <span class="text-muted">&copy; 2026 Grand Atrium Hotel. Hak Cipta Dilindungi Undang-Undang.</span>
            <span class="text-muted" style="font-size: 11px;">
                Dibuat dengan <i class="fa-solid fa-heart text-danger mx-1"></i>
            </span>
        </div>
    </div>
</footer>
</body>
</html>  