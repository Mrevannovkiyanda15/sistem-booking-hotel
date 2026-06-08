@extends('layouts.app')
@section('title', 'Detail Invoice')
@section('content')
<div class="card card-custom col-md-7 mx-auto p-4 border shadow-lg bg-white animate__animated animate__zoomIn">
    <div class="text-center border-bottom pb-3 mb-4">
        <h4 class="fw-bold text-dark m-0">NOTA INVOICE RESERVASI</h4>
        <span class="badge bg-dark font-monospace mt-1 px-3 py-2">{{ $reservasi->pembayaran->kode_invoice ?? '-' }}</span>
    </div>

    <div class="row g-3" style="font-size: 14px;">
        <div class="col-6">
            <span class="text-muted small font-monospace d-block">NAMA PELANGGAN</span>
            <strong class="text-dark">{{ $reservasi->tamu->nama_lengkap }}</strong>
        </div>
        <div class="col-6 text-end">
            <span class="text-muted small font-monospace d-block">NOMOR IDENTITAS (NIK)</span>
            <strong class="text-dark">{{ $reservasi->tamu->nik }}</strong>
        </div>
        <div class="col-6">
            <span class="text-muted small font-monospace d-block">ALAMAT EMAIL</span>
            <span class="text-dark">{{ $reservasi->tamu->email }}</span>
        </div>
        <div class="col-6 text-end">
            <span class="text-muted small font-monospace d-block">NOMOR TELEPON</span>
            <span class="text-dark">{{ $reservasi->tamu->nomor_telepon }}</span>
        </div>
        
        <div class="col-12"><hr class="text-muted my-2"></div>
        
        <div class="col-6">
            <span class="text-muted small font-monospace d-block">UNIT SEWA AKOMODASI</span>
            <strong class="text-primary">Kamar {{ $reservasi->kamar->nomor_kamar }} ({{ $reservasi->kamar->tipe_kamar }})</strong>
        </div>
        <div class="col-6 text-end">
            <span class="text-muted small font-monospace d-block">METODE PEMBAYARAN</span>
            <span class="badge bg-success">{{ $reservasi->pembayaran->metode_pembayaran }}</span>
        </div>
        <div class="col-6">
            <span class="text-muted small font-monospace d-block">JADWAL CHECK IN</span>
            <span class="text-dark fw-semibold"><i class="fa-solid fa-sign-in text-warning me-1"></i>{{ $reservasi->tanggal_check_in }}</span>
        </div>
        <div class="col-6 text-end">
            <span class="text-muted small font-monospace d-block">JADWAL CHECK OUT</span>
            <span class="text-dark fw-semibold"><i class="fa-solid fa-sign-out text-success me-1"></i>{{ $reservasi->tanggal_check_out }}</span>
        </div>

        <div class="col-12 mt-4">
            <div class="bg-light p-3 rounded-3 d-flex justify-content-between align-items-center border">
                <span class="fw-bold text-dark m-0" style="font-size: 15px;">TOTAL TAGIHAN LUNAS</span>
                <h4 class="fw-extrabold text-success m-0 font-monospace">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end border-top pt-3">
        <button onclick="window.print()" class="btn btn-sm btn-outline-dark px-3 rounded-pill me-1">
            <i class="fa-solid fa-print"></i> Cetak Dokumen
        </button>
        <a href="{{ route('reservasi.index') }}" class="btn btn-sm btn-dark px-4 rounded-pill">Selesai</a>
    </div>
</div>
@endsection