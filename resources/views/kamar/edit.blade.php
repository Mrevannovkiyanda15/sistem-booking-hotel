@extends('layouts.app')
@section('title', 'Edit Kamar')
@section('content')

<div class="card card-custom col-md-8 mx-auto p-4 mb-5 border shadow-lg bg-white animate__animated animate__fadeInUp">
    <div class="d-flex align-items-center mb-4 text-dark border-bottom pb-2">
        <i class="fa-solid fa-pen-to-square fa-xl text-warning me-2"></i>
        <h5 class="fw-bold m-0">Edit & Perbarui Data Kamar</h5>
    </div>
    
    <form action="{{ route('kamar.update', $kamar->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label font-monospace small text-muted fw-bold">NOMOR KAMAR</label>
                <input type="text" name="nomor_kamar" class="form-control bg-light @error('nomor_kamar') is-invalid @enderror" 
                       value="{{ $kamar->nomor_kamar }}" required>
                @error('nomor_kamar') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label font-monospace small text-muted fw-bold">TIPE KAMAR</label>
                <select name="tipe_kamar" class="form-select bg-light @error('tipe_kamar') is-invalid @enderror" required>
                    <option value="Standar" {{ $kamar->tipe_kamar == 'Standar' ? 'selected' : '' }}>Standar</option>
                    <option value="Deluxe" {{ $kamar->tipe_kamar == 'Deluxe' ? 'selected' : '' }}>Deluxe</option>
                    <option value="Premium" {{ $kamar->tipe_kamar == 'Premium' ? 'selected' : '' }}>Premium</option>
                </select>
                @error('tipe_kamar') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label font-monospace small text-muted fw-bold">KAPASITAS ORANG</label>
                <input type="number" name="kapasitas_orang" class="form-control bg-light @error('kapasitas_orang') is-invalid @enderror" 
                       min="1" max="10" value="{{ $kamar->kapasitas_orang }}" required>
                @error('kapasitas_orang') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label font-monospace small text-muted fw-bold">HARGA PER MALAM (Rp)</label>
                <input type="number" name="harga_per_malam" class="form-control bg-light @error('harga_per_malam') is-invalid @enderror" 
                       min="0" step="1000" value="{{ $kamar->harga_per_malam }}" required>
                @error('harga_per_malam') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label font-monospace small text-muted fw-bold">STATUS KAMAR</label>
                <select name="status" class="form-select bg-light @error('status') is-invalid @enderror" required>
                    <option value="Tersedia" {{ $kamar->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Terisi" {{ $kamar->status == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                    <option value="Maintenance" {{ $kamar->status == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
                @error('status') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label font-monospace small text-muted fw-bold">DESKRIPSI KAMAR (Opsional)</label>
                <textarea name="deskripsi" class="form-control bg-light @error('deskripsi') is-invalid @enderror" 
                          rows="3" maxlength="500">{{ $kamar->deskripsi }}</textarea>
                @error('deskripsi') <small class="text-danger">{{ $message }}</small> @enderror
                <small class="text-muted d-block mt-1">Maksimal 500 karakter</small>
            </div>
        </div>

        <div class="mt-4 text-end border-top pt-3">
            <a href="{{ route('kamar.index') }}" class="btn btn-sm btn-light px-4 rounded-pill me-2">Batal</a>
            <button type="submit" class="btn btn-sm btn-warning fw-bold px-4 rounded-pill shadow-sm">Simpan Perubahan ✓</button>
        </div>
    </form>
</div>

@endsection
