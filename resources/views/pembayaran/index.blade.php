@extends('layouts.app')
@section('title', 'Manajemen Pembayaran')
@section('content')

<style>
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
    .payment-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e8eef5;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }
    .payment-card:hover {
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
        transform: translateY(-4px);
        border-color: #d4af37;
    }
    .payment-header {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr;
        gap: 20px;
        padding: 20px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e8eef5;
    }
    .payment-body {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 20px;
        padding: 20px;
    }
    .payment-footer {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 20px;
        padding: 20px;
        background: #f8fafc;
        border-top: 1px solid #e8eef5;
        align-items: center;
    }
    .payment-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: 700;
        color: #94a3b8;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }
    .payment-value {
        font-size: 0.95rem;
        color: #1e293b;
        font-weight: 600;
    }
    .payment-invoice {
        font-family: 'Monaco', monospace;
        background: #0f172a;
        color: #d4af37;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
        display: inline-block;
    }
    .filter-buttons {
        display: flex;
        gap: 10px;
        margin-bottom: 30px;
        flex-wrap: wrap;
        animation: slideInUp 0.6s ease-out;
    }
    .filter-btn {
        padding: 10px 20px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.9rem;
        border: 2px solid #e8eef5;
        background: white;
        color: #475569;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .filter-btn.active {
        background: #0f172a;
        color: #d4af37;
        border-color: #0f172a;
    }
    .status-badge {
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .status-lunas {
        background: #dcfce7;
        color: #16a34a;
    }
    .status-pending {
        background: #fef3c7;
        color: #d97706;
    }
    .status-gagal {
        background: #fee2e2;
        color: #dc2626;
    }
    .btn-action {
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .btn-view {
        background: #e0f2fe;
        color: #0284c7;
    }
    .btn-view:hover {
        background: #0284c7;
        color: white;
        transform: translateY(-2px);
    }
    .btn-edit {
        background: #fef3c7;
        color: #d97706;
    }
    .btn-edit:hover {
        background: #d97706;
        color: white;
        transform: translateY(-2px);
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
    @media (max-width: 768px) {
        .header-section {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
        }
        .header-content h3 {
            font-size: 1.5rem;
        }
        .payment-header {
            grid-template-columns: 1fr 1fr;
        }
        .payment-body {
            grid-template-columns: 1fr;
        }
        .payment-footer {
            grid-template-columns: 1fr;
        }
        .filter-buttons {
            flex-direction: column;
        }
        .filter-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="header-section">
    <div class="header-content">
        <h3>Manajemen Pembayaran</h3>
        <p>Verifikasi, perbarui status, dan kelola riwayat pembayaran tamu hotel</p>
    </div>
</div>

@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show animate__animated animate__slideInDown" role="alert" style="border-radius: 12px; border: none; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);">
    <i class="fa-solid fa-circle-check me-2" style="color: #10b981;"></i> {{ $message }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Filter Status Pembayaran -->
<div class="filter-buttons">
    <a href="{{ route('pembayaran.index') }}" class="filter-btn {{ !isset($status) ? 'active' : '' }}">
        <i class="fa-solid fa-list"></i> Semua Pembayaran
    </a>
    <a href="{{ route('pembayaran.filter', 'Pending') }}" class="filter-btn {{ isset($status) && $status == 'Pending' ? 'active' : '' }}">
        <i class="fa-solid fa-hourglass-end"></i> Pending
    </a>
    <a href="{{ route('pembayaran.filter', 'Lunas') }}" class="filter-btn {{ isset($status) && $status == 'Lunas' ? 'active' : '' }}">
        <i class="fa-solid fa-check-circle"></i> Lunas
    </a>
    <a href="{{ route('pembayaran.filter', 'Gagal') }}" class="filter-btn {{ isset($status) && $status == 'Gagal' ? 'active' : '' }}">
        <i class="fa-solid fa-circle-xmark"></i> Gagal
    </a>
</div>

@if($pembayarans->count() > 0)
<div class="animate__animated animate__fadeInUp">
    @foreach($pembayarans as $bayar)
    <div class="payment-card">
        <div class="payment-header">
            <div>
                <span class="payment-label">Invoice</span>
                <span class="payment-invoice">{{ $bayar->kode_invoice }}</span>
            </div>
            <div>
                <span class="payment-label">Nama Tamu</span>
                <span class="payment-value">{{ $bayar->reservasi->tamu->nama_lengkap }}</span>
                <small style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">NIK: {{ $bayar->reservasi->tamu->nik }}</small>
            </div>
            <div>
                <span class="payment-label">No. Kamar</span>
                <span class="payment-value" style="background: #e0f2fe; color: #0284c7; padding: 6px 12px; border-radius: 8px; display: inline-block; width: fit-content;">
                    Room {{ $bayar->reservasi->kamar->nomor_kamar }}
                </span>
            </div>
            <div>
                <span class="payment-label">Status</span>
                <span class="status-badge {{ $bayar->status_pembayaran == 'Lunas' ? 'status-lunas' : ($bayar->status_pembayaran == 'Pending' ? 'status-pending' : 'status-gagal') }}">
                    <i class="fa-solid {{ $bayar->status_pembayaran == 'Lunas' ? 'fa-check-circle' : ($bayar->status_pembayaran == 'Pending' ? 'fa-hourglass-end' : 'fa-circle-xmark') }}"></i>
                    {{ $bayar->status_pembayaran }}
                </span>
            </div>
        </div>

        <div class="payment-body">
            <div>
                <span class="payment-label">Tanggal Pembayaran</span>
                <span class="payment-value">{{ \Carbon\Carbon::parse($bayar->tanggal_pembayaran)->format('d M Y') }}</span>
            </div>
            <div>
                <span class="payment-label">Metode Pembayaran</span>
                <span class="payment-value">{{ $bayar->metode_pembayaran }}</span>
            </div>
            <div>
                <span class="payment-label">Jumlah Pembayaran</span>
                <span class="payment-value" style="color: #10b981; font-size: 1.1rem;">Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="payment-footer">
            <div></div>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('pembayaran.show', $bayar->id) }}" class="btn-action btn-view">
                    <i class="fa-solid fa-eye"></i> Detail
                </a>
                <a href="{{ route('pembayaran.edit', $bayar->id) }}" class="btn-action btn-edit">
                    <i class="fa-solid fa-pen"></i> Edit
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="card card-custom p-5">
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fa-solid fa-receipt"></i></div>
        <h4>Belum Ada Data Pembayaran</h4>
        <p class="text-muted mb-4">Belum ada data pembayaran terdaftar di sistem database Anda</p>
    </div>
</div>
@endif

@endsection
