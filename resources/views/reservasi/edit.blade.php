@extends('layouts.app')
@section('title', 'Edit Reservasi')
@section('content')
<div class="card card-custom col-md-8 mx-auto p-4 mb-5 border shadow-lg bg-white animate__animated animate__fadeInUp">
    <div class="d-flex align-items-center mb-4 text-dark border-bottom pb-2">
        <i class="fa-solid fa-pen-to-square fa-xl text-warning me-2"></i>
        <h5 class="fw-bold m-0">Edit & Perbarui Data Reservasi</h5>
    </div>
    
    <form action="{{ route('reservasi.update', $reservasi->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label font-monospace small text-muted">NAMA LENGKAP TAMU</label>
                <input type="text" name="nama_lengkap" class="form-control bg-light" value="{{ $reservasi->tamu->nama_lengkap }}" required>
                @error('nama_lengkap') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label font-monospace small text-muted">NOMOR TELEPON</label>
                <input type="text" name="nomor_telepon" class="form-control bg-light" value="{{ $reservasi->tamu->nomor_telepon }}" required>
                @error('nomor_telepon') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label font-monospace small text-muted">ALAMAT EMAIL TAMU</label>
                <input type="email" name="email" class="form-control bg-light" value="{{ $reservasi->tamu->email }}" required>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            
            <div class="col-md-6">
                <label class="form-label font-monospace small text-muted">STATUS IDENTITAS (NIK)</label>
                <input type="text" class="form-control bg-light" value="{{ $reservasi->tamu->nik }}" disabled>
                <small class="text-muted d-block mt-1">* NIK tidak dapat diubah</small>
            </div>

            <div class="col-md-12"><hr class="text-muted my-1"></div>
            
            <div class="col-md-12">
                <label class="form-label fw-bold text-dark">Pilih Ruang Kamar</label>
                <select name="kamar_id" class="form-select bg-light" required>
                    <option value="">-- Tentukan Nomor Kamar --</option>
                    @foreach($kamars as $kmr)
                        <option value="{{ $kmr->id }}" {{ $kmr->id == $reservasi->kamar_id ? 'selected' : '' }}>
                            Room {{ $kmr->nomor_kamar }} - {{ $kmr->tipe_kamar }} (Rp {{ number_format($kmr->harga_per_malam, 0, ',', '.') }} / malam)
                        </option>
                    @endforeach
                </select>
                @error('kamar_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label font-monospace small text-muted">TANGGAL CHECK IN</label>
                <input type="date" name="tanggal_check_in" class="form-control bg-light" value="{{ $reservasi->tanggal_check_in }}" required>
                @error('tanggal_check_in') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label font-monospace small text-muted">TANGGAL CHECK OUT</label>
                <input type="date" name="tanggal_check_out" class="form-control bg-light" value="{{ $reservasi->tanggal_check_out }}" required>
                @error('tanggal_check_out') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label fw-bold text-dark">Metode Penyelesaian Pembayaran</label>
                <select name="metode_pembayaran" class="form-select bg-light" required>
                    <option value="Transfer Mandiri Virtual Account" {{ $reservasi->pembayaran->metode_pembayaran == 'Transfer Mandiri Virtual Account' ? 'selected' : '' }}>Transfer Mandiri Virtual Account</option>
                    <option value="Instan QRIS LinkAja/Gopay" {{ $reservasi->pembayaran->metode_pembayaran == 'Instan QRIS LinkAja/Gopay' ? 'selected' : '' }}>Instan QRIS LinkAja/Gopay</option>
                    <option value="Tunai Langsung di Resepsionis" {{ $reservasi->pembayaran->metode_pembayaran == 'Tunai Langsung di Resepsionis' ? 'selected' : '' }}>Tunai Langsung di Resepsionis</option>
                </select>
                @error('metode_pembayaran') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-12">
                <div class="alert alert-info py-2 d-flex align-items-center mb-0" style="font-size: 13px;">
                    <i class="fa-solid fa-circle-info me-2"></i> 
                    <strong>Invoice:</strong> <span class="ms-1">{{ $reservasi->pembayaran->kode_invoice }}</span>
                </div>
            </div>
        </div>

        <div class="mt-4 text-end border-top pt-3">
            <a href="{{ route('reservasi.index') }}" class="btn btn-sm btn-light px-4 rounded-pill me-2">Batal</a>
            <button type="submit" class="btn btn-sm btn-warning fw-bold px-4 rounded-pill shadow-sm">Simpan Perubahan ✓</button>
        </div>
    </form>
</div>
@endsection
