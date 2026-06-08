@extends('layouts.app')
@section('title', 'Dashboard - Grand Atrium Hotel')
@section('content')

<style>
    /* --- ANIMASI & TRANSISI KUSTOM --- */
    @keyframes floating {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
        100% { transform: translateY(0px); }
    }
    @keyframes floatingBg {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-30px); }
        100% { transform: translateY(0px); }
    }
    @keyframes pulse-glow {
        0% { box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.6); }
        70% { box-shadow: 0 0 0 15px rgba(212, 175, 55, 0); }
        100% { box-shadow: 0 0 0 0 rgba(212, 175, 55, 0); }
    }
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(30px); }
        to { opacity: 1; transform: translateX(0); }
    }

    /* --- GAYA KHUSUS DASHBOARD PELANGGAN --- */
    .cust-hero {
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.5) 0%, rgba(26, 46, 58, 0.6) 100%), url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?q=80&w=1480&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        border-radius: 24px;
        padding: 100px 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        color: white;
    }
    .cust-hero::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -5%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(212, 175, 55, 0.15) 0%, transparent 70%);
        border-radius: 50%;
        animation: floatingBg 8s ease-in-out infinite;
    }
    .cust-hero h2 {
        position: relative;
        z-index: 1;
        font-size: 2.5rem;
        font-weight: 900;
        line-height: 1.2;
        margin-bottom: 15px;
    }
    .cust-hero p {
        position: relative;
        z-index: 1;
        font-size: 1.1rem;
        opacity: 0.95;
        margin: 0;
    }
    
    .cust-search-card {
        background: white;
        backdrop-filter: blur(20px);
        border-radius: 24px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        padding: 35px;
        margin-top: -50px;
        position: relative;
        z-index: 10;
        border: 1px solid #e8eef5;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        animation: slideInUp 0.6s ease-out;
    }
    .cust-search-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
    }
    .cust-input-box {
        border: 2px solid #e8eef5;
        border-radius: 12px;
        padding: 14px 18px;
        background: #f8fafc;
        transition: all 0.3s ease;
        font-weight: 500;
    }
    .cust-input-box:focus {
        border-color: #d4af37;
        background: white;
        outline: none;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    }
    .cust-input-box:hover:not(:focus) {
        border-color: #d4af37;
        background: white;
    }
    .cust-btn-search {
        background: linear-gradient(135deg, #d4af37 0%, #ffd700 100%) !important;
        color: #0f172a !important;
        border: none;
        border-radius: 12px;
        font-weight: 800;
        letter-spacing: 0.5px;
        padding: 14px 28px !important;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(212, 175, 55, 0.3);
    }
    .cust-btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(212, 175, 55, 0.5);
        background: linear-gradient(135deg, #ffd700 0%, #e6b800 100%) !important;
    }
    
    .cust-privilege-card {
        border: none;
        border-radius: 18px;
        background: white;
        box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border-left: 4px solid #d4af37;
        overflow: hidden;
    }
    .cust-privilege-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.12);
    }
    .cust-privilege-card h5 {
        color: #0f172a;
        font-weight: 800;
    }
    .cust-floating-badge {
        animation: floating 3s ease-in-out infinite;
    }

    /* --- MODERN SLIDER COMPONENT --- */
    .travel-slider-container {
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 45px rgba(0,0,0,0.15);
        position: relative;
    }
    .travel-slider-item {
        height: 480px;
        background-size: cover;
        background-position: center;
        position: relative;
    }
    .travel-slider-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to bottom, rgba(15, 23, 42, 0.2) 0%, rgba(15, 23, 42, 0.7) 100%);
    }
    .travel-slider-caption {
        position: absolute;
        bottom: 80px;
        left: 40px;
        right: 40px;
        z-index: 5;
        color: white;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }

    /* --- GAYA KHUSUS DASHBOARD RESEPSIONIS --- */
    .rec-header {
        background: linear-gradient(135deg, #0f172a 0%, #1a2e3a 50%, #10b981 100%);
        color: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.2);
        position: relative;
        overflow: hidden;
    }
    .rec-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(212, 175, 55, 0.1);
        border-radius: 50%;
        animation: floatingBg 6s ease-in-out infinite;
    }
    .rec-header h3, .rec-header p {
        position: relative;
        z-index: 1;
    }
    .rec-header #live-clock {
        font-family: 'Monaco', monospace;
        background: rgba(255, 255, 255, 0.15);
        padding: 8px 16px;
        border-radius: 8px;
        border: 1px solid rgba(212, 175, 55, 0.3);
    }
    .rec-stat-card {
        border: none;
        border-radius: 16px;
        background: white;
        border-left: 5px solid #d4af37;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .rec-stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(212, 175, 55, 0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    .rec-stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.12);
    }
    .rec-stat-card h4 {
        position: relative;
        z-index: 1;
    }
    .rec-stat-card .icon {
        position: relative;
        z-index: 1;
    }
</style>

{{-- ================================================================= --}}
{{-- BLOK 1: DASHBOARD UTAMA KHUSUS PELANGGAN (FITUR SLIDER & SEARCH BAR TRAVELOKA) --}}
{{-- ================================================================= --}}
@if(auth()->user()->role == 'pelanggan')
    
    <div class="container-fluid px-0 mb-4 animate__animated animate__fadeIn">
        <div id="travelokaHeroSlider" class="carousel slide carousel-fade travel-slider-container" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-indicators" style="z-index: 6; bottom: 80px;">
                <button type="button" data-bs-target="#travelokaHeroSlider" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#travelokaHeroSlider" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#travelokaHeroSlider" data-bs-slide-to="2"></button>
            </div>
            
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="travel-slider-item" style="background-image: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?q=80&w=1600&auto=format&fit=crop');">
                        <div class="travel-slider-overlay"></div>
                        <div class="travel-slider-caption">
                            <span class="badge bg-warning text-dark mb-2 fw-bold px-3 py-2 text-uppercase"><i class="fa-solid fa-hotel me-1"></i> Grand Atrium Luxury</span>
                            <h2 class="display-5 fw-black text-white m-0">Pilihan Utama Untuk Jelajahi Kenyamanan Dunia</h2>
                            <p class="lead text-white-50 mt-1">Selamat datang kembali, {{ auth()->user()->name }}! Temukan penawaran kamar premium terbaik hari ini.</p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="travel-slider-item" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1600&auto=format&fit=crop');">
                        <div class="travel-slider-overlay"></div>
                        <div class="travel-slider-caption">
                            <span class="badge bg-success text-white mb-2 fw-bold px-3 py-2 text-uppercase"><i class="fa-solid fa-award me-1"></i> Bintang 5 Terpopuler</span>
                            <h2 class="display-5 fw-black text-white m-0">Kamar Suite Premium & Pelayanan Eksklusif 24 Jam</h2>
                            <p class="lead text-white-50 mt-1">Rasakan istirahat berkelas dengan pemandangan lanskap kota yang indah langsung dari jendela kamar Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="travel-slider-item" style="background-image: url('https://images.unsplash.com/photo-1582719508461-905c673771fd?q=80&w=1600&auto=format&fit=crop');">
                        <div class="travel-slider-overlay"></div>
                        <div class="travel-slider-caption">
                            <span class="badge bg-primary text-white mb-2 fw-bold px-3 py-2 text-uppercase"><i class="fa-solid fa-percent me-1"></i> Diskon Spesial</span>
                            <h2 class="display-5 fw-black text-white m-0">Dapatkan Potongan Harga & Keuntungan Loyalty Member</h2>
                            <p class="lead text-white-50 mt-1">Gunakan poin reservasi Anda untuk mendapatkan diskon hingga 30% pada kunjungan berikutnya.</p>
                        </div>
                    </div>
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#travelokaHeroSlider" data-bs-slide="prev" style="z-index: 7; width: 5%;">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#travelokaHeroSlider" data-bs-slide="next" style="z-index: 7; width: 5%;">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </div>

    <div class="container-fluid px-2 mb-5">
        <div class="cust-search-card mx-3">
            <form action="#" method="GET">
                <div class="row g-3">
                    <div class="col-lg-4 col-md-6">
                        <div class="form-group">
                            <label class="form-label text-secondary fw-bold small"><i class="fa-solid fa-bed text-primary me-2"></i>TIPE KAMAR / AKOMODASI</label>
                            <select class="form-select cust-input-box shadow-none">
                                <option value="">Semua Kamar (Deluxe & Suite)</option>
                                <option value="deluxe">Kamar Deluxe (King Bed)</option>
                                <option value="suite">Suite Room (Twin Bed)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <label class="form-label text-secondary fw-bold small"><i class="fa-solid fa-calendar-check text-primary me-2"></i>TANGGAL CHECK-IN & OUT</label>
                            <input type="text" class="form-control cust-input-box" placeholder="09 Jun 2026 - 10 Jun 2026" readonly>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <label class="form-label text-secondary fw-bold small"><i class="fa-solid fa-users text-primary me-2"></i>TAMU & KAMAR</label>
                            <input type="text" class="form-control cust-input-box" value="1 Kamar, 2 Tamu Dewasa" readonly>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 d-flex align-items-end">
                        <button type="button" class="btn cust-btn-search w-100 h-100 py-3 text-uppercase" onclick="document.getElementById('pilihan-kamar-section').scrollIntoView({behavior: 'smooth'});">
                            <i class="fa-solid fa-magnifying-glass me-2"></i>Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div id="pilihan-kamar-section" class="row px-1 mb-5 animate__animated animate__fadeInUp">
        <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
            <div>
                <span class="text-primary fw-bold text-uppercase tracking-wider small d-block mb-1" style="font-size: 11px; letter-spacing: 1px;">Akomodasi Terbaik</span>
                <h3 class="fw-extrabold text-dark m-0">Pilihan Kamar Untuk Menemani Istirahat Anda</h3>
            </div>
            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold" style="font-size: 12px;">
                <i class="fa-solid fa-star text-warning me-1"></i> Terbanyak Dipesan
            </span>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='translateY(0)';" >
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?q=80&w=1000&auto=format&fit=crop" class="w-100" style="height: 260px; object-fit: cover;" alt="Twin Room">
                    <span class="position-absolute top-0 end-0 bg-dark text-white opacity-90 m-3 px-3 py-1 rounded-pill small fw-bold">
                        <i class="fa-solid fa-camera me-1"></i> 2 Foto
                    </span>
                </div>
                <div class="card-body p-4 bg-white">
                    <small class="text-muted text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.5px;">KAMAR STANDAR</small>
                    <h5 class="fw-bold text-dark mt-1 mb-3">Suite Room Tempat Tidur Single, Sisi Kota</h5>
                    
                    <div class="d-flex flex-wrap gap-3 text-secondary small mb-4 pb-3 border-bottom">
                        <div><i class="fa-solid fa-users me-1 text-primary"></i> Maksimum 4 orang</div>
                        <div><i class="fa-solid fa-expand me-1 text-primary"></i> 33 m² / 355 sq ft</div>
                        <div><i class="fa-solid fa-bed me-1 text-primary"></i> 2 x Tempat tidur single</div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block" style="font-size: 11px;">Mulai dari</small>
                            <span class="fs-5 fw-extrabold text-success">Rp 500.000</span><small class="text-muted">/malam</small>
                        </div>
                        <a href="{{ route('reservasi.create') }}" class="btn btn-dark px-4 fw-bold rounded-pill shadow-sm" style="background-color: #0f172a; border: none; font-size: 13px;">
                            Lihat Ketersediaan <i class="fa-solid fa-chevron-right ms-1" style="font-size: 10px;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='translateY(0)';" >
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=1000&auto=format&fit=crop" class="w-100" style="height: 260px; object-fit: cover;" alt="Deluxe Room">
                    <span class="position-absolute top-0 end-0 bg-dark text-white opacity-90 m-3 px-3 py-1 rounded-pill small fw-bold">
                        <i class="fa-solid fa-camera me-1"></i> 2 Foto
                    </span>
                </div>
                <div class="card-body p-4 bg-white">
                    <small class="text-muted text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.5px;">KAMAR SUPERIOR</small>
                    <h5 class="fw-bold text-dark mt-1 mb-3">Kamar Deluxe dengan 1 Tempat Tidur King, Sisi Kota</h5>
                    
                    <div class="d-flex flex-wrap gap-3 text-secondary small mb-4 pb-3 border-bottom">
                        <div><i class="fa-solid fa-users me-1 text-primary"></i> Maksimum 4 orang</div>
                        <div><i class="fa-solid fa-expand me-1 text-primary"></i> 33 m² / 355 sq ft</div>
                        <div><i class="fa-solid fa-bed me-1 text-primary"></i> 1 x Tempat tidur king</div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block" style="font-size: 11px;">Mulai dari</small>
                            <span class="fs-5 fw-extrabold text-success">Rp 900.000</span><small class="text-muted">/malam</small>
                        </div>
                        <a href="{{ route('reservasi.create') }}" class="btn btn-dark px-4 fw-bold rounded-pill shadow-sm" style="background-color: #0f172a; border: none; font-size: 13px;">
                            Lihat Ketersediaan <i class="fa-solid fa-chevron-right ms-1" style="font-size: 10px;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <div class="row px-1 mb-5 animate__animated animate__fadeInUp">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
                <h4 class="fw-extrabold text-dark mb-2">Layanan & Fasilitas Hotel</h4>
                <p class="text-muted small mb-4"><i class="fa-regular fa-clock me-1"></i> Check-in dari 15:00 - Check-out sampai 12:00</p>
                
                <div class="row g-3 text-dark fw-medium" style="font-size: 14px;">
                    <div class="col-6 col-md-3"><i class="fa-solid fa-person-swimming text-primary me-2"></i> Kolam Renang Outdoor</div>
                    <div class="col-6 col-md-3"><i class="fa-solid fa-square-parking text-primary me-2"></i> Area Parkir Luas</div>
                    <div class="col-6 col-md-3"><i class="fa-solid fa-ban text-danger me-2"></i> Hewan Peliharaan Dilarang</div>
                    <div class="col-6 col-md-3"><i class="fa-solid fa-van-shuttle text-primary me-2"></i> Antar-jemput Bandara</div>
                    <div class="col-6 col-md-3"><i class="fa-solid fa-utensils text-primary me-2"></i> Restoran & Cafe</div>
                    <div class="col-6 col-md-3"><i class="fa-solid fa-wheelchair text-primary me-2"></i> Akses Ramah Kursi Roda</div>
                    <div class="col-6 col-md-3"><i class="fa-solid fa-dumbbell text-primary me-2"></i> Pusat Kebugaran / Gym</div>
                    <div class="col-6 col-md-3"><i class="fa-solid fa-wifi text-success me-2"></i> Wi-Fi Kecepatan Tinggi</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row px-1 mb-5 animate__animated animate__fadeInUp">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
                <div class="d-flex justify-content-between align-items-md-center align-items-start flex-md-row flex-column gap-3 mb-4">
                    <div>
                        <h4 class="fw-extrabold text-dark m-0">Ulasan Tamu Kami</h4>
                        <p class="text-muted small m-0">Ulasan tersertifikasi 100% oleh tamu yang menginap bersama kami</p>
                    </div>
                    <div class="d-flex align-items-center gap-2 bg-light px-3 py-2 rounded-3">
                        <span class="fw-extrabold text-dark fs-5">4.8</span>
                        <div class="text-warning small">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
                        </div>
                        <small class="text-secondary border-start ps-2">19 juta Ulasan</small>
                    </div>
                </div>
                <div class="row">
                    @foreach($ulasans as $ul)
                    <div class="card mb-3" style="border-radius: 16px;">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: bold;">
                                    {{ strtoupper(substr($ul->user->name, 0, 2)) }}
                                </div>
                                <div class="ms-3">
                                    <h5 class="mb-0 fw-bold text-dark">{{ $ul->user->name }}</h5>
                                    <small class="text-warning">
                                        {{ str_repeat('⭐', $ul->bintang) }}
                                    </small>
                                </div>
                            </div>
                            <p class="text-muted italic">"{{ $ul->komentar }}"</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif

{{-- ================================================================= --}}
{{-- BLOK 1B: DASHBOARD KHUSUS RESEPSIONIS (STATISTIK & AKSES FITUR) --}}
{{-- ================================================================= --}}
@if(auth()->user()->role == 'resepsionis')
    <div class="row px-1 mb-5 animate__animated animate__fadeInDown">
        <div class="col-12">
            <div class="rec-header">
                <div class="row g-3 align-items-center">
                    <div class="col-md-6">
                        <h3 class="fw-extrabold m-0 mb-1">Selamat Datang, {{ auth()->user()->name }}</h3>
                        <p class="m-0 text-white-50">Panel Manajemen Operasional Grand Atrium Hotel</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <small class="text-white-50 d-block mb-2">Waktu Sekarang</small>
                        <h5 class="m-0 text-white fw-bold" id="live-clock">--:--:-- WIB</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row px-1 mb-5 g-3 animate__animated animate__fadeInUp">
        <div class="col-md-3">
            <div class="rec-stat-card p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted font-monospace fw-bold d-block mb-2">TOTAL RESERVASI</small>
                        <h4 class="fw-extrabold text-primary m-0">{{ $total_reservasi ?? 0 }}</h4>
                        <small class="text-muted">Pemesanan aktif</small>
                    </div>
                    <i class="fa-solid fa-calendar-check fa-2x text-primary opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="rec-stat-card p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted font-monospace fw-bold d-block mb-2">KAMAR TERISI</small>
                        <h4 class="fw-extrabold text-warning m-0">{{ $kamars ?? 0 }}</h4>
                        <small class="text-muted">Sedang ditempati</small>
                    </div>
                    <i class="fa-solid fa-door-open fa-2x text-warning opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="rec-stat-card p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted font-monospace fw-bold d-block mb-2">PENDAPATAN</small>
                        <h4 class="fw-extrabold text-success m-0">Rp {{ number_format($pendapatan ?? 0, 0, ',', '.') }}</h4>
                        <small class="text-muted">Total terverifikasi</small>
                    </div>
                    <i class="fa-solid fa-money-bill-wave fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="rec-stat-card p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted font-monospace fw-bold d-block mb-2">PENDING</small>
                        <h4 class="fw-extrabold text-info m-0">{{ $reservasis->where('status_reservasi', 'Pending')->count() ?? 0 }}</h4>
                        <small class="text-muted">Belum check-in</small>
                    </div>
                    <i class="fa-solid fa-hourglass-end fa-2x text-info opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row px-1 mb-5 g-3 animate__animated animate__fadeInUp">
        <div class="col-12">
            <h5 class="fw-bold text-dark mb-3">
                <i class="fa-solid fa-sliders fa-lg me-2 text-primary"></i>Menu Utama Manajemen Operasional
            </h5>
        </div>

        <div class="col-md-4">
            <a href="{{ route('reservasi.index') }}" class="card border-0 shadow-sm p-4 text-decoration-none text-dark" style="border-left: 5px solid #0194f3; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 16px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.03)';">
                <i class="fa-solid fa-calendar-days fa-2x text-primary mb-2"></i>
                <h6 class="fw-bold mb-1">Manajemen Reservasi</h6>
                <small class="text-muted">View, edit, dan hapus semua pemesanan kamar</small>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('pembayaran.index') }}" class="card border-0 shadow-sm p-4 text-decoration-none text-dark" style="border-left: 5px solid #00b74a; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 16px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.03)';">
                <i class="fa-solid fa-money-bill-wave fa-2x text-success mb-2"></i>
                <h6 class="fw-bold mb-1">Manajemen Pembayaran</h6>
                <small class="text-muted">Verifikasi, edit status, dan kelola pembayaran</small>
            </a>
        </div>
    </div>
@endif

<div class="row px-1 animate__animated animate__fadeInUp mb-5">
    <div class="col-12">
        <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 16px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark m-0">
                    @if(auth()->user()->role == 'resepsionis')
                        <i class="fa-solid fa-list text-primary me-2"></i>Data Reservasi Keseluruhan
                    @else
                        <i class="fa-solid fa-paper-plane text-primary me-2"></i>Log Aktivitas Reservasi Terbaru
                    @endif
                </h5>
                @if(auth()->user()->role == 'resepsionis')
                    <a href="{{ route('reservasi.create') }}" class="btn btn-sm btn-primary fw-bold px-3 rounded-pill" style="font-size:12px;">
                        <i class="fa-solid fa-plus me-1"></i> Tambah Reservasi Baru
                    </a>
                @else
                    <a href="{{ route('reservasi.index') }}" class="btn btn-sm btn-light border px-3 text-secondary rounded-pill" style="font-size:12px;">
                        <i class="fa-solid fa-arrow-right ms-1"></i> Lihat Semua
                    </a>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Lengkap</th>
                            <th>No. Kamar</th>
                            <th>Tanggal Masuk</th>
                            <th>Tanggal Keluar</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservasis as $res)
                            <tr class="align-middle">
                                <td class="fw-bold text-dark">
                                    {{ $res->tamu->nama_lengkap ?? 'Tidak Ada Data' }}
                                </td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                        Room {{ $res->kamar->nomor_kamar ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <i class="fa-regular fa-calendar me-1 text-muted"></i>
                                    {{ \Carbon\Carbon::parse($res->tanggal_check_in)->format('d M Y') }}
                                </td>
                                <td>
                                    <i class="fa-regular fa-calendar me-1 text-muted"></i>
                                    {{ \Carbon\Carbon::parse($res->tanggal_check_out)->format('d M Y') }}
                                </td>
                                <td>
                                    @if(($res->status ?? $res->status_reservasi) == 'Check In')
                                        <span class="badge bg-warning text-dark px-3 py-2 fw-bold">Check In</span>
                                    @elseif(($res->status ?? $res->status_reservasi) == 'Pending')
                                        <span class="badge bg-secondary text-white px-3 py-2">Pending</span>
                                    @else
                                        <span class="badge bg-success text-white px-3 py-2">
                                            {{ $res->status ?? $res->status_reservasi }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if(auth()->user()->role == 'resepsionis')
                                        <a href="{{ route('reservasi.show', $res->id) }}" class="btn btn-sm btn-outline-info px-2 rounded-2 me-1" title="Detail">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('reservasi.edit', $res->id) }}" class="btn btn-sm btn-outline-warning px-2 rounded-2 me-1" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        @if(($res->status ?? $res->status_reservasi) == 'Check In')
                                            <form action="{{ route('reservasi.checkout', $res->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success px-2 rounded-2 me-1" title="Check Out">
                                                    <i class="fa-solid fa-sign-out-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('reservasi.destroy', $res->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2 rounded-2" title="Hapus" onclick="return confirm('Hapus permanen riwayat data transaksi?')">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @else
                                        @if(($res->status ?? $res->status_reservasi) == 'Pending')
                                            <button class="btn btn-sm btn-outline-primary rounded-3 me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $res->id }}">
                                                <i class="fa-solid fa-calendar-days me-1"></i> Reschedule
                                            </button>
                                            <form action="{{ route('reservasi.cancel', $res->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan kamar ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                                    <i class="fa-solid fa-trash-can"></i> Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted small"><i class="fa-solid fa-lock me-1"></i> Terkunci</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Tidak ada histori reservasi aktif saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL RESCHEDULE UNTUK PELANGGAN --}}
@if(auth()->user()->role == 'pelanggan')
    @foreach($reservasis as $res)
        @if(($res->status ?? $res->status_reservasi) == 'Pending')
            <div class="modal fade" id="editModal{{ $res->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 16px;">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"><i class="fa-solid fa-calendar-days text-primary me-2"></i>Reschedule Kamar</h5>
                            <button type="button" class="btn-close" data-bs-submit="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('reservasi.update', $res->id) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Tanggal Check-In Baru</label>
                                    <input type="date" name="tanggal_check_in" class="form-control" value="{{ $res->tanggal_check_in }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Tanggal Check-Out Baru</label>
                                    <input type="date" name="tanggal_check_out" class="form-control" value="{{ $res->tanggal_check_out }}" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endif

{{-- ================================================================= --}}
{{-- BLOK 3: FORM INPUT DATA ULASAN PELANGGAN (KODE ASLI) --}}
{{-- ================================================================= --}}
@if(Auth::user()->role == 'pelanggan')
<div class="row px-1 mb-5 animate__animated animate__fadeInUp">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-1">
                    <i class="fa-solid fa-star text-warning me-2"></i>Bagikan Pengalaman Menginap Anda
                </h5>
                <p class="text-muted small mb-3">Ulasan Anda membantu Grand Atrium terus memberikan pelayanan bintang lima terbaik.</p>
                
                <form action="{{ route('ulasan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Berikan Bintang</label>
                        <select name="bintang" class="form-select bg-light border-0 py-2 rounded-3" style="max-width: 200px;" required>
                            <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                            <option value="4">⭐⭐⭐⭐ (Puas)</option>
                            <option value="3">⭐⭐⭐ (Cukup)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Tulis Komentar</label>
                        <textarea name="komentar" class="form-control bg-light border-0 p-3 rounded-3" rows="3" placeholder="Ceritakan pengalaman menyenangkan Anda..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark fw-bold px-4 rounded-pill" style="background-color:#0f172a;">Kirim Review</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@if(auth()->user()->role == 'resepsionis')
<script>
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('live-clock').innerText = `${hours}:${minutes}:${seconds} WIB`;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
@endif

@endsection