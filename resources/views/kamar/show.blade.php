@extends('layouts.app')
@section('title', 'Detail Kamar')
@section('content')

<div class="row animate__animated animate__fadeInUp">
    <div class="col-md-8 mx-auto">
        <div class="card card-custom border shadow-lg bg-white p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-4 border-bottom pb-3">
                <div>
                    <h4 class="fw-bold text-dark m-0">Kamar {{ $kamar->nomor_kamar }}</h4>
                    <small class="text-muted">Detail Informasi & Data Kamar</small>
                </div>
                <a href="{{ route('kamar.edit', $kamar->id) }}" class="btn btn-sm btn-warning px-3 rounded-pill">
                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                </a>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">NOMOR KAMAR</small>
                        <p class="fw-bold text-dark mb-0" style="font-size: 18px;">{{ $kamar->nomor_kamar }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">TIPE KAMAR</small>
                        <p class="fw-bold text-dark mb-0">
                            <span class="badge bg-info text-dark">{{ $kamar->tipe_kamar }}</span>
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">KAPASITAS ORANG</small>
                        <p class="fw-bold text-dark mb-0"><i class="fa-solid fa-users text-primary me-1"></i>{{ $kamar->kapasitas_orang }} Orang</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">HARGA PER MALAM</small>
                        <p class="fw-bold text-success mb-0" style="font-size: 16px;">Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">STATUS</small>
                        <div class="mt-2">
                            @if($kamar->status == 'Tersedia')
                                <span class="badge bg-success py-2 px-3"><i class="fa-solid fa-check-circle me-1"></i>Tersedia</span>
                            @elseif($kamar->status == 'Terisi')
                                <span class="badge bg-warning text-dark py-2 px-3"><i class="fa-solid fa-ban me-1"></i>Terisi</span>
                            @else
                                <span class="badge bg-danger py-2 px-3"><i class="fa-solid fa-tools me-1"></i>Maintenance</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">DESKRIPSI</small>
                        <p class="text-dark mb-0 mt-2">{{ $kamar->deskripsi ?? '(Tidak ada deskripsi)' }}</p>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="bg-light p-3 rounded-3">
                        <small class="text-muted font-monospace fw-bold">TANGGAL DIBUAT</small>
                        <p class="text-dark mb-0">{{ $kamar->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-end border-top pt-3">
                <a href="{{ route('kamar.index') }}" class="btn btn-sm btn-light px-4 rounded-pill">Kembali</a>
            </div>
        </div>
    </div>
</div>

@endsection
