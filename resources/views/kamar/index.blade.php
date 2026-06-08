@extends('layouts.app')
@section('title', 'Manajemen Data Kamar')
@section('content')

<style>
    .room-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(15, 23, 42, 0.08);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: 1px solid #f0f4f8;
        height: 100%;
    }
    .room-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.15);
        border-color: #d4af37;
    }
    .room-card .img-wrapper {
        position: relative;
        height: 200px;
        overflow: hidden;
        background: linear-gradient(135deg, #0f172a, #1a2e3a);
    }
    .room-card .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .room-card:hover .img-wrapper img {
        transform: scale(1.1);
    }
    .room-card .room-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(15, 23, 42, 0.95);
        color: #d4af37;
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.8rem;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(212, 175, 55, 0.3);
    }
    .room-card .room-status {
        position: absolute;
        top: 15px;
        left: 15px;
        border-radius: 8px;
        padding: 6px 12px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .room-card .room-body {
        padding: 20px;
    }
    .room-card .room-type {
        font-size: 0.8rem;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1px;
        color: #0194f3;
        margin-bottom: 8px;
    }
    .room-card h5 {
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 15px;
        font-size: 1.1rem;
        line-height: 1.4;
    }
    .room-features {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e8eef5;
    }
    .room-feature {
        font-size: 0.8rem;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .room-feature i {
        color: #0194f3;
        font-weight: bold;
    }
    .room-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .room-price {
        display: flex;
        flex-direction: column;
    }
    .room-price .label {
        font-size: 0.75rem;
        color: #94a3b8;
        text-transform: uppercase;
        font-weight: 700;
        margin-bottom: 3px;
    }
    .room-price .amount {
        font-size: 1.3rem;
        font-weight: 900;
        color: #10b981;
    }
    .room-actions {
        display: flex;
        gap: 8px;
    }
    .btn-action {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        border: none;
        transition: all 0.3s ease;
        padding: 0;
    }
    .btn-action-view {
        background: #e0f2fe;
        color: #0284c7;
    }
    .btn-action-view:hover {
        background: #0284c7;
        color: white;
        transform: translateY(-2px);
    }
    .btn-action-edit {
        background: #fef3c7;
        color: #d97706;
    }
    .btn-action-edit:hover {
        background: #d97706;
        color: white;
        transform: translateY(-2px);
    }
    .btn-action-delete {
        background: #fee2e2;
        color: #dc2626;
    }
    .btn-action-delete:hover {
        background: #dc2626;
        color: white;
        transform: translateY(-2px);
    }
    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 35px;
        animation: slideInDown 0.6s ease-out;
    }
    .header-content h3 {
        font-size: 2rem;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .header-content p {
        color: #64748b;
        margin: 0;
    }
    .empty-state {
        text-align: center;
        padding: 80px 20px;
    }
    .empty-state-icon {
        font-size: 4rem;
        color: #cbd5e1;
        margin-bottom: 20px;
    }
    .empty-state h4 {
        color: #475569;
        margin-bottom: 10px;
        font-weight: 700;
    }
    @media (max-width: 768px) {
        .header-section {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
        }
        .header-content h3 {
            font-size: 1.5rem;
        }
    }
</style>

<div class="header-section">
    <div class="header-content">
        <h3>Manajemen Kamar Hotel</h3>
        <p>Kelola inventaris kamar, harga, tipe, dan status ketersediaan akomodasi Anda</p>
    </div>
    <a href="{{ route('kamar.create') }}" class="btn btn-primary fw-bold px-4 py-2 rounded-pill">
        <i class="fa-solid fa-plus me-2"></i> Tambah Kamar Baru
    </a>
</div>

@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show animate__animated animate__slideInDown" role="alert" style="border-radius: 12px; border: none; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);">
    <i class="fa-solid fa-circle-check me-2" style="color: #10b981;"></i> {{ $message }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($kamars->count() > 0)
<div class="row g-4 animate__animated animate__fadeInUp">
    @foreach($kamars as $kamar)
    <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="room-card">
            <div class="img-wrapper">
                <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?q=80&w=800&auto=format&fit=crop" alt="{{ $kamar->tipe_kamar }}">
                <span class="room-status {{ $kamar->status == 'Tersedia' ? 'bg-success' : ($kamar->status == 'Terisi' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                    <i class="fa-solid {{ $kamar->status == 'Tersedia' ? 'fa-check-circle' : ($kamar->status == 'Terisi' ? 'fa-hourglass-end' : 'fa-tools') }} me-1"></i>{{ $kamar->status }}
                </span>
                <span class="room-badge">Room {{ $kamar->nomor_kamar }}</span>
            </div>
            <div class="room-body">
                <div class="room-type">{{ $kamar->tipe_kamar }}</div>
                <h5>{{ Str::limit($kamar->deskripsi, 45, '...') }}</h5>
                <div class="room-features">
                    <div class="room-feature">
                        <i class="fa-solid fa-users"></i> {{ $kamar->kapasitas_orang }} Orang
                    </div>
                    <div class="room-feature">
                        <i class="fa-solid fa-bed"></i> {{ $kamar->tipe_kamar == 'Single' ? '1' : '2' }} Bed
                    </div>
                </div>
                <div class="room-footer">
                    <div class="room-price">
                        <span class="label">Per Malam</span>
                        <span class="amount">Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</span>
                    </div>
                    <div class="room-actions">
                        <a href="{{ route('kamar.show', $kamar->id) }}" class="btn-action btn-action-view" title="Lihat Detail">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="{{ route('kamar.edit', $kamar->id) }}" class="btn-action btn-action-edit" title="Edit Kamar">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="{{ route('kamar.destroy', $kamar->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-action btn-action-delete" title="Hapus Kamar" onclick="return confirm('Hapus kamar ini secara permanen?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="card card-custom p-5">
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fa-solid fa-inbox"></i></div>
        <h4>Belum Ada Data Kamar</h4>
        <p class="text-muted mb-4">Mulai tambahkan kamar hotel Anda untuk memulai manajemen akomodasi</p>
        <a href="{{ route('kamar.create') }}" class="btn btn-primary px-4 py-2 rounded-pill">
            <i class="fa-solid fa-plus me-2"></i> Tambah Kamar Pertama
        </a>
    </div>
</div>
@endif

@endsection
