@extends('layouts.app')
@section('title', 'Edit Pembayaran')
@section('content')

<div class="card card-custom col-md-8 mx-auto p-4 mb-5 border shadow-lg bg-white animate__animated animate__fadeInUp">
    <div class="d-flex align-items-center mb-4 text-dark border-bottom pb-2">
        <i class="fa-solid fa-pen-to-square fa-xl text-warning me-2"></i>
        <h5 class="fw-bold m-0">Edit Status & Metode Pembayaran</h5>
    </div>
    
    <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Info Pembayaran (Read-only) -->
        <div class="alert alert-info py-3 mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-info font-monospace fw-bold d-block">INVOICE</small>
                    <span class="fw-bold">{{ $pembayaran->kode_invoice }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-info font-monospace fw-bold d-block">TAMU</small>
                    <span class="fw-bold">{{ $pembayaran->reservasi->tamu->nama_lengkap }}</span>
                </div>
                <div class="col-md-4">
                    <small class="text-info font-monospace fw-bold d-block">JUMLAH BAYAR</small>
                    <span class="fw-bold">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label fw-bold text-dark">Metode Pembayaran</label>
                <input type="text" name="metode_pembayaran" class="form-control bg-light @error('metode_pembayaran') is-invalid @enderror" 
                       value="{{ $pembayaran->metode_pembayaran }}" required>
                @error('metode_pembayaran') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label fw-bold text-dark">Status Pembayaran</label>
                <select name="status_pembayaran" class="form-select bg-light @error('status_pembayaran') is-invalid @enderror" required>
                    <option value="Pending" {{ $pembayaran->status_pembayaran == 'Pending' ? 'selected' : '' }}>
                        <i class="fa-solid fa-hourglass"></i> Pending (Menunggu Pembayaran)
                    </option>
                    <option value="Lunas" {{ $pembayaran->status_pembayaran == 'Lunas' ? 'selected' : '' }}>
                        <i class="fa-solid fa-check-circle"></i> Lunas (Terbayar Penuh)
                    </option>
                    <option value="Gagal" {{ $pembayaran->status_pembayaran == 'Gagal' ? 'selected' : '' }}>
                        <i class="fa-solid fa-x-circle"></i> Gagal (Pembayaran Gagal)
                    </option>
                </select>
                @error('status_pembayaran') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-12">
                <div class="alert alert-warning py-2 d-flex align-items-center mb-0" style="font-size: 13px;">
                    <i class="fa-solid fa-info-circle me-2"></i> 
                    Status saat ini: <strong class="ms-1">{{ $pembayaran->status_pembayaran }}</strong>
                </div>
            </div>
        </div>

        <div class="mt-4 text-end border-top pt-3">
            <a href="{{ route('pembayaran.show', $pembayaran->id) }}" class="btn btn-sm btn-light px-4 rounded-pill me-2">Batal</a>
            <button type="submit" class="btn btn-sm btn-warning fw-bold px-4 rounded-pill shadow-sm">Simpan Perubahan ✓</button>
        </div>
    </form>
</div>

@endsection
