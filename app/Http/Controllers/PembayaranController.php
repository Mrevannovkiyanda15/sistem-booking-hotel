<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    // Middleware untuk restrict akses hanya resepsionis
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role != 'resepsionis') {
                abort(403, 'Akses ilegal dilarang. Hanya resepsionis yang dapat mengelola pembayaran.');
            }
            return $next($request);
        });
    }

    // READ: Menampilkan semua data pembayaran
    public function index()
    {
        $pembayarans = Pembayaran::with(['reservasi.tamu', 'reservasi.kamar'])->latest()->get();
        return view('pembayaran.index', compact('pembayarans'));
    }

    // READ: Menampilkan detail satu pembayaran
    public function show($id)
    {
        $pembayaran = Pembayaran::with(['reservasi.tamu', 'reservasi.kamar'])->findOrFail($id);
        return view('pembayaran.show', compact('pembayaran'));
    }

    // EDIT: Menampilkan form edit pembayaran
    public function edit($id)
    {
        $pembayaran = Pembayaran::with(['reservasi.tamu', 'reservasi.kamar'])->findOrFail($id);
        return view('pembayaran.edit', compact('pembayaran'));
    }

    // UPDATE: Memperbarui data pembayaran
// UPDATE: Memperbarui data pembayaran
    public function update(Request $request, $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        $request->validate([
            'metode_pembayaran' => 'required|string',
            'status_pembayaran' => 'required|in:Pending,Lunas,Gagal'
        ]);

        // 1. Update data pembayaran terlebih dahulu
        $pembayaran->update([
            'metode_pembayaran' => $request->metode_pembayaran,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        // 2. LOGIKA OTOMATISASI STATUS RESERVASI
        // Ambil data reservasi yang terhubung dengan pembayaran ini
        $reservasi = Reservasi::find($pembayaran->id_reservasi); // Sesuaikan 'id_reservasi' dengan nama kolom di tabel pembayaranmu

        if ($reservasi) {
            if ($request->status_pembayaran == 'Lunas') {
                // Jika pembayaran lunas, otomatis status reservasi menjadi Check In
                $reservasi->update(['status_reservasi' => 'Check In']); // Sesuaikan 'status_reservasi' dengan nama kolom di tabel reservasimu
            } else {
                // Jika pembayaran diubah kembali ke Pending / Gagal, status reservasi kembali ke Pending
                $reservasi->update(['status_reservasi' => 'Pending']);
            }
        }

        return redirect()->route('pembayaran.show', $pembayaran->id)->with('success', 'Data Pembayaran dan Status Reservasi Berhasil Diperbarui!');
    }

    // DELETE: Menghapus pembayaran
    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Data Pembayaran Berhasil Dihapus!');
    }

    // FILTER: Tampilkan pembayaran berdasarkan status
    public function filter($status)
    {
        $valid_status = ['Pending', 'Lunas', 'Gagal'];
        
        if (!in_array($status, $valid_status)) {
            abort(404, 'Status pembayaran tidak ditemukan.');
        }

        $pembayarans = Pembayaran::where('status_pembayaran', $status)
                                ->with(['reservasi.tamu', 'reservasi.kamar'])
                                ->latest()
                                ->get();
        
        return view('pembayaran.index', compact('pembayarans', 'status'));
    }
}
