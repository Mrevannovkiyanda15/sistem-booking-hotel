@extends('layouts.app')
@section('title', 'Booking Kamar Baru')
@section('content')
<div class="container mb-5 py-4 animate__animated animate__fadeInUp">
    
    @if(isset($kamarDipilih) && $kamarDipilih)
        <div class="card card-custom col-md-8 mx-auto p-4 border shadow-lg bg-white">
            <div class="d-flex align-items-center mb-4 text-dark border-bottom pb-2">
                <i class="fa-solid fa-hotel fa-xl text-warning me-2"></i>
                <h5 class="fw-bold m-0">Formulir Pendaftaran & Booking Penginapan</h5>
            </div>
            
            <form action="{{ route('reservasi.store') }}" method="POST">
                @csrf
                <input type="hidden" name="kamar_id" value="{{ $kamarDipilih->id }}">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label font-monospace small text-muted">NOMOR NIK TAMU (KTP)</label>
                        <input type="text" name="nik" class="form-control bg-light" required placeholder="Contoh: 3514xxxxxxxxxxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label font-monospace small text-muted">NOMOR TELEPON AKTIF</label>
                        <input type="text" name="nomor_telepon" class="form-control bg-light" required placeholder="08xxxxxxxx">
                    </div>

                    <div class="col-md-12">
                        <div class="alert alert-info py-2 d-flex align-items-center mb-0" style="font-size: 13px;">
                            <i class="fa-solid fa-circle-info me-2"></i> Sistem mencatat reservasi atas nama akun Anda secara otomatis: <strong>{{ auth()->user()->name }}</strong>
                        </div>
                    </div>

                    <div class="col-md-12"><hr class="text-muted my-1"></div>
                    
                    <div class="col-md-12">
                        <label class="form-label fw-bold text-dark mb-2">Kamar yang Anda Pesan</label>
                        <div class="p-3 border border-warning rounded-3 bg-light d-flex align-items-center justify-content-between shadow-sm">
                            <div>
                                <h6 class="fw-bold mb-1 text-primary"><i class="fa-solid fa-door-open me-1"></i> Room {{ $kamarDipilih->nomor_kamar }} — {{ $kamarDipilih->tipe_kamar }}</h6>
                                <small class="text-muted">Tarif Kamar: <strong class="text-success">Rp {{ number_format($kamarDipilih->harga_per_malam, 0, ',', '.') }}</strong> / malam</small>
                            </div>
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold"><i class="fa-solid fa-lock me-1"></i> Terkunci</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label font-monospace small text-muted">TANGGAL CHECK IN</label>
                        <input type="date" name="tanggal_check_in" class="form-control bg-light" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label font-monospace small text-muted">TANGGAL CHECK OUT</label>
                        <input type="date" name="tanggal_check_out" class="form-control bg-light" required>
                    </div>
                    
                    <div class="col-md-12">
                        <label class="form-label fw-bold text-dark">Metode Penyelesaian Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select bg-light" required>
                            <option value="Transfer Mandiri Virtual Account">Transfer Mandiri Virtual Account</option>
                            <option value="Instan QRIS LinkAja/Gopay">Instan QRIS LinkAja/Gopay</option>
                            <option value="Tunai Langsung di Resepsionis">Tunai Langsung di Resepsionis</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 text-end border-top pt-3">
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light px-4 rounded-pill me-2">Kembali</a>
                    <button type="submit" class="btn btn-sm btn-warning fw-bold px-4 rounded-pill shadow-sm text-dark">Konfirmasi Transaksi</button>
                </div>
            </form>
        </div>

    @else
        <div class="text-center mb-5 mt-2">
            <h3 class="fw-bold text-dark">Pilihan Kamar Untuk Menemani Istirahat Anda</h3>
            <p class="text-muted small">Silakan pilih salah satu kamar yang tersedia di bawah ini untuk melanjutkan proses booking</p>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse($kamars as $kmr)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white h-100 d-flex flex-column">
                        <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=600" class="card-img-top" alt="Kamar" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column flex-grow-1 p-4">
                            <span class="badge bg-success bg-opacity-10 text-success align-self-start mb-2 px-3 py-1 rounded-pill" style="font-size: 12px;">{{ $kmr->status }}</span>
                            <h4 class="fw-bold text-dark mb-2">Room {{ $kmr->nomor_kamar }}</h4>
                            <p class="text-muted mb-4 small flex-grow-1">Tipe Kamar: <strong>{{ $kmr->tipe_kamar }}</strong>. Dilengkapi dengan AC Central, Smart TV layar lebar, koneksi Wi-Fi berkecepatan tinggi, serta kenyamanan pelayanan kasur premium berskala bintang lima.</p>
                            
                            <div class="pt-3 border-top d-flex align-items-center justify-content-between mt-auto">
                                <div>
                                    <small class="text-muted d-block" style="font-size: 11px;">Harga per malam</small>
                                    <span class="fw-bold text-success" style="font-size: 16px;">Rp {{ number_format($kmr->harga_per_malam, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('reservasi.create', ['kamar_id' => $kmr->id]) }}" class="btn btn-warning btn-sm px-4 rounded-pill fw-bold text-dark shadow-sm">
                                    Pilih Kamar <i class="fa-solid fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="text-muted py-4">
                        <i class="fa-solid fa-ban fa-3x mb-3 text-secondary text-opacity-50"></i>
                        <p class="mb-0">Maaf, saat ini tidak ada kamar kosong yang terdata di sistem.</p>
                    </div>
                </div>
            @endforelse
        </div>
    @endif

</div>
@endsection