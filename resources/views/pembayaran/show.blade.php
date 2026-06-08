@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('content')

<div class="row animate__animated animate__fadeInUp">
    <div class="col-md-8 mx-auto">
        <div class="card card-custom border shadow-lg bg-white p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-4 border-bottom pb-3">
                <div>
                    <h4 class="fw-bold text-dark m-0">Detail Pembayaran</h4>
                    <small class="text-muted">Invoice: {{ $pembayaran->kode_invoice }}</small>
                </div>
                <a href="{{ route('pembayaran.edit', $pembayaran->id) }}" class="btn btn-sm btn-warning px-3 rounded-pill">
                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit Status
                </a>
            </div>

            @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <h5 class="fw-bold text-dark mb-3">Data Tamu & Reservasi</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">NAMA TAMU</small>
                        <p class="fw-bold text-dark mb-0">{{ $pembayaran->reservasi->tamu->nama_lengkap }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">NOMOR IDENTITAS</small>
                        <p class="fw-bold text-dark mb-0">{{ $pembayaran->reservasi->tamu->nik }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">EMAIL TAMU</small>
                        <p class="text-dark mb-0">{{ $pembayaran->reservasi->tamu->email }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">NOMOR TELEPON</small>
                        <p class="text-dark mb-0">{{ $pembayaran->reservasi->tamu->nomor_telepon }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">KAMAR</small>
                        <p class="fw-bold text-dark mb-0">Room {{ $pembayaran->reservasi->kamar->nomor_kamar }} ({{ $pembayaran->reservasi->kamar->tipe_kamar }})</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">PERIODE MENGINAP</small>
                        <p class="text-dark mb-0"><small>{{ $pembayaran->reservasi->tanggal_check_in }} s/d {{ $pembayaran->reservasi->tanggal_check_out }}</small></p>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <h5 class="fw-bold text-dark mb-3">Detail Pembayaran</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">KODE INVOICE</small>
                        <p class="fw-bold text-dark mb-0 font-monospace">{{ $pembayaran->kode_invoice }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">TANGGAL PEMBAYARAN</small>
                        <p class="text-dark mb-0">{{ $pembayaran->tanggal_pembayaran }}</p>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">METODE PEMBAYARAN</small>
                        <p class="text-dark mb-0">{{ $pembayaran->metode_pembayaran }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-success-subtle p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">JUMLAH BAYAR</small>
                        <p class="fw-bold text-success mb-0" style="font-size: 18px;">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">STATUS PEMBAYARAN</small>
                        <div class="mt-2">
                            @if($pembayaran->status_pembayaran == 'Lunas')
                                <span class="badge bg-success py-2 px-3"><i class="fa-solid fa-check-circle me-1"></i>Lunas</span>
                            @elseif($pembayaran->status_pembayaran == 'Pending')
                                <span class="badge bg-warning text-dark py-2 px-3"><i class="fa-solid fa-hourglass me-1"></i>Pending</span>
                            @else
                                <span class="badge bg-danger py-2 px-3"><i class="fa-solid fa-x-circle me-1"></i>Gagal</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-end border-top pt-3">
                <a href="{{ route('pembayaran.index') }}" class="btn btn-sm btn-light px-4 rounded-pill">Kembali</a>
            </div>
        </div>
    </div>
</div>

@endsection
