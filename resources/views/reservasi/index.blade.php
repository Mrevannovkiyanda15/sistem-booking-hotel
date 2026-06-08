@extends('layouts.app')
@section('title', 'Data Reservasi Aplikasi')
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
    .reservation-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e8eef5;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }
    .reservation-card:hover {
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
        transform: translateY(-4px);
        border-color: #d4af37;
    }
    .reservation-header {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr;
        gap: 20px;
        padding: 20px;
        border-bottom: 1px solid #e8eef5;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }
    .reservation-header-item {
        display: flex;
        flex-direction: column;
    }
    .reservation-header-label {
        font-size: 0.8rem;
        text-transform: uppercase;
        font-weight: 700;
        color: #64748b;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }
    .reservation-header-value {
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
    }
    .reservation-header-value .invoice {
        font-family: 'Monaco', monospace;
        background: #0f172a;
        color: #d4af37;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.85rem;
    }
    .reservation-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        padding: 20px;
    }
    .reservation-info-group {
        display: flex;
        flex-direction: column;
    }
    .reservation-info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: 700;
        color: #94a3b8;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }
    .reservation-info-value {
        font-size: 0.95rem;
        color: #1e293b;
        font-weight: 600;
    }
    .reservation-footer {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 20px;
        padding: 20px;
        background: #f8fafc;
        border-top: 1px solid #e8eef5;
        align-items: center;
    }
    .reservation-amount {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }
    .reservation-amount-label {
        font-size: 0.75rem;
        color: #94a3b8;
        text-transform: uppercase;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .reservation-amount-value {
        font-size: 1.5rem;
        font-weight: 900;
        color: #10b981;
    }
    .reservation-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }
    .btn-action {
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    .btn-detail {
        background: #e0f2fe;
        color: #0284c7;
    }
    .btn-detail:hover {
        background: #0284c7;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);
    }
    .btn-edit {
        background: #fef3c7;
        color: #d97706;
    }
    .btn-edit:hover {
        background: #d97706;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(217, 119, 6, 0.3);
    }
    .btn-checkout {
        background: #dcfce7;
        color: #16a34a;
    }
    .btn-checkout:hover {
        background: #16a34a;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
    }
    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }
    .btn-delete:hover {
        background: #dc2626;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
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
    .status-checkin {
        background: #fef3c7;
        color: #d97706;
    }
    .status-checkout {
        background: #dcfce7;
        color: #16a34a;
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
        .reservation-header {
            grid-template-columns: 1fr 1fr;
        }
        .reservation-content {
            grid-template-columns: 1fr;
        }
        .reservation-footer {
            grid-template-columns: 1fr;
        }
        .reservation-actions {
            justify-content: flex-start;
        }
    }
</style>

<div class="header-section">
    <div class="header-content">
        <h3>Data Booking & Transaksi</h3>
        <p>Kelola riwayat akomodasi, ketersediaan penginapan, dan verifikasi manifest kamar hotel</p>
    </div>
    @if(auth()->user()->role == 'resepsionis')
    <a href="{{ route('reservasi.create') }}" class="btn btn-primary fw-bold px-4 py-2 rounded-pill">
        <i class="fa-solid fa-plus me-2"></i> Buat Transaksi Baru
    </a>
    @endif
</div>

@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show animate__animated animate__slideInDown" role="alert" style="border-radius: 12px; border: none; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);">
    <i class="fa-solid fa-circle-check me-2" style="color: #10b981;"></i> {{ $message }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($reservasis->count() > 0)
<div class="animate__animated animate__fadeInUp">
    @foreach($reservasis as $res)
    <div class="reservation-card">
        <div class="reservation-header">
            <div class="reservation-header-item">
                <span class="reservation-header-label">Invoice</span>
                <span class="reservation-header-value">
                    <span class="invoice">{{ $res->pembayaran->kode_invoice ?? 'N/A' }}</span>
                </span>
            </div>
            <div class="reservation-header-item">
                <span class="reservation-header-label">Nama Tamu</span>
                <span class="reservation-header-value">{{ $res->tamu->nama_lengkap }}</span>
                <small style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">NIK: {{ $res->tamu->nik }}</small>
            </div>
            <div class="reservation-header-item">
                <span class="reservation-header-label">No. Kamar</span>
                <span class="reservation-header-value" style="color: #0194f3; background: #e0f2fe; padding: 6px 12px; border-radius: 8px; display: inline-block; width: fit-content;">
                    Room {{ $res->kamar->nomor_kamar }}
                </span>
            </div>
            <div class="reservation-header-item">
                <span class="reservation-header-label">Status</span>
                <span class="status-badge {{ $res->status_reservasi == 'Check In' ? 'status-checkin' : 'status-checkout' }}">
                    <i class="fa-solid {{ $res->status_reservasi == 'Check In' ? 'fa-door-open' : 'fa-door-closed' }}"></i>
                    {{ $res->status_reservasi }}
                </span>
            </div>
        </div>

        <div class="reservation-content">
            <div class="reservation-info-group">
                <span class="reservation-info-label">Tanggal Check-In</span>
                <span class="reservation-info-value">{{ \Carbon\Carbon::parse($res->tanggal_check_in)->format('d M Y • H:i') }}</span>
            </div>
            <div class="reservation-info-group">
                <span class="reservation-info-label">Tanggal Check-Out</span>
                <span class="reservation-info-value">{{ \Carbon\Carbon::parse($res->tanggal_check_out)->format('d M Y • H:i') }}</span>
            </div>
            <div class="reservation-info-group">
                <span class="reservation-info-label">Durasi Menginap</span>
                <span class="reservation-info-value">
                    {{ \Carbon\Carbon::parse($res->tanggal_check_in)->diffInDays(\Carbon\Carbon::parse($res->tanggal_check_out)) }} Malam
                </span>
            </div>
            <div class="reservation-info-group">
                <span class="reservation-info-label">Nomor Telepon</span>
                <span class="reservation-info-value">{{ $res->tamu->no_telepon ?? 'N/A' }}</span>
            </div>
        </div>

        <div class="reservation-footer">
            <div class="reservation-amount">
                <span class="reservation-amount-label">Total Tagihan</span>
                <span class="reservation-amount-value">Rp {{ number_format($res->total_harga, 0, ',', '.') }}</span>
            </div>
            <div class="reservation-actions">
                <a href="{{ route('reservasi.show', $res->id) }}" class="btn-action btn-detail">
                    <i class="fa-solid fa-file-invoice"></i> Detail
                </a>

                @if(auth()->user()->role == 'resepsionis')
                    <a href="{{ route('reservasi.edit', $res->id) }}" class="btn-action btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>
                    @if($res->status_reservasi == 'Check In')
                    <form action="{{ route('reservasi.checkout', $res->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-action btn-checkout" style="border: none; cursor: pointer;">
                            <i class="fa-solid fa-check"></i> Check Out
                        </button>
                    </form>
                    @endif
                    <form action="{{ route('reservasi.destroy', $res->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-action btn-delete" style="border: none; cursor: pointer;" onclick="return confirm('Hapus permanen data transaksi ini?')">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="card card-custom p-5">
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fa-solid fa-calendar-x"></i></div>
        <h4>Belum Ada Data Reservasi</h4>
        <p class="text-muted mb-4">Belum ada rekaman transaksi booking terdaftar di database sistem Anda</p>
        @if(auth()->user()->role == 'resepsionis')
        <a href="{{ route('reservasi.create') }}" class="btn btn-primary px-4 py-2 rounded-pill">
            <i class="fa-solid fa-plus me-2"></i> Buat Reservasi Pertama
        </a>
        @endif
    </div>
</div>
@endif

@endsection