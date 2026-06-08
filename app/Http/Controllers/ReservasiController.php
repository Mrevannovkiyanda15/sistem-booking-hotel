<?php

namespace App\Http\Controllers;
use App\Models\Ulasan;
use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\Tamu;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
        public function landingPage()
        {
            $kamars = Kamar::where('status', 'Tersedia')->get();
            return view('welcome', compact('kamars'));
        }
public function dashboard()
{
    $jumlah_kamar_tersedia = Kamar::where('status', 'Tersedia')->count();
    $data['kamars'] = Kamar::where('status', 'Terisi')->count();
    
    // 🌟 KODE ULASAN AMAN DI SINI (TETAP ADA & TIDAK DIGANGGU)
    $data['ulasans'] = Ulasan::with('user')->latest()->get();

    if (Auth::user()->role == 'resepsionis') {
        $data['total_reservasi'] = Reservasi::count();
        $data['pendapatan'] = Pembayaran::sum('jumlah_bayar');
        $data['recent_bookings'] = Reservasi::with(['kamar', 'tamu'])->latest()->take(3)->get();
        $data['reservasis'] = Reservasi::with(['tamu', 'kamar'])->latest()->get();
    } else {
        // 🛠️ Langkah 1: Cari ID Budi di tabel tamus menggunakan email akunnya yang sedang login
        $tamu = \App\Models\Tamu::where('email', Auth::user()->email)->first();
        $tamuId = $tamu ? $tamu->id : 0; // Jika ketemu gunakan ID-nya, jika tidak set ke 0

        // 🛠️ Langkah 2: Sekarang cari data reservasi menggunakan $tamuId asli dari tabel tamus
        $data['total_reservasi'] = Reservasi::where('tamu_id', $tamuId)->count();
        
        $data['pendapatan'] = Pembayaran::whereHas('reservasi', function($q) use ($tamuId) {
            $q->where('tamu_id', $tamuId);
        })->sum('jumlah_bayar');
        
        $data['recent_bookings'] = Reservasi::with(['kamar', 'tamu'])
                                    ->where('tamu_id', $tamuId)
                                    ->latest()
                                    ->take(3)
                                    ->get();

        $data['reservasis'] = Reservasi::where('tamu_id', $tamuId)->get();
    }

    return view('dashboard', $data);
}

public function index()
{
    if (auth()->user()->role == 'pelanggan') {
        // 🛠️ Samakan juga di sini: Cari data reservasi berdasarkan ID aslinya di tabel tamus
        $tamu = \App\Models\Tamu::where('email', auth()->user()->email)->first();
        $tamuId = $tamu ? $tamu->id : 0;

        $reservasis = Reservasi::where('tamu_id', $tamuId)->get();
    } else {
        $reservasis = Reservasi::with(['tamu', 'kamar'])->latest()->get();
    }

    // 🌟 KODE ULASAN DI RUTE /reservasi JUGA TETAP AMAN DI SINI
    $ulasans = Ulasan::with('user')->latest()->get();

    return view('dashboard', compact('reservasis', 'ulasans'));
}

public function create(Request $request)
{
    // 1. Jika user datang membawa parameter kamar_id (Misal dari Landing Page), langsung tampilkan Form Booking (Gambar 3)
    if ($request->has('kamar_id')) {
        $kamarDipilih = Kamar::find($request->kamar_id);
        
        // Cadangan jika id tidak ditemukan
        if ($kamarDipilih) {
            $kamars = collect([$kamarDipilih]);
            return view('reservasi.create', compact('kamars', 'kamarDipilih'));
        }
    }

    // 2. JIKA USER KLIK DARI NAVBAR DASHBOARD (Tanpa bawa kamar_id):
    // Kita cari secara otomatis satu kamar pertama yang statusnya 'Tersedia' atau 'tersedia'
    $kamarOtomatis = Kamar::whereIn('status', ['Tersedia', 'tersedia'])->first();

    if ($kamarOtomatis) {
        // LANGSUNG DIALIKHAN (Redirect) otomatis dengan membawa ID kamar tersebut
        return redirect()->route('reservasi.create', ['kamar_id' => $kamarOtomatis->id]);
    }

    // 3. Fallback jika benar-benar seluruh kamar di hotel penuh/tidak ada yang tersedia sama sekali
    $kamars = Kamar::all();
    $kamarDipilih = null;
    return view('reservasi.create', compact('kamars', 'kamarDipilih'));
}

    public function store(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'nik' => 'required|numeric',
            'nomor_telepon' => 'required',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_check_in' => 'required|date|after_or_equal:today',
            'tanggal_check_out' => 'required|date|after:tanggal_check_in',
            'metode_pembayaran' => 'required'
        ]);

        if ($user->role == 'pelanggan') {
            $nama_lengkap = $user->name;
            $email = $user->email;
        } else {
            $request->validate(['nama_lengkap' => 'required', 'email' => 'required|email']);
            $nama_lengkap = $request->nama_lengkap;
            $email = $request->email;
        }

        $tamu = Tamu::where(
            ['nik' => $request->nik],
            // ['nama_lengkap' => $nama_lengkap, 'nomor_telepon' => $request->nomor_telepon, 'email' => $email]
        )->first(); 
        if (!$tamu) {
           return back()->withErrors(['nik' => 'NIK sudah terdaftar, silakan gunakan NIK lain atau hubungi admin.'])->withInput();
        }

        $kamar = Kamar::findOrFail($request->kamar_id);
        $durasi = date_diff(date_create($request->tanggal_check_in), date_create($request->tanggal_check_out))->days;
        $durasi = $durasi == 0 ? 1 : $durasi;
        $total_harga = $durasi * $kamar->harga_per_malam;

        $reservasi = Reservasi::create([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'tamu_id' => $tamu->id,
            'tanggal_check_in' => $request->tanggal_check_in,
            'tanggal_check_out' => $request->tanggal_check_out,
            'total_harga' => $total_harga,
            'status_reservasi' => 'Check In'
        ]);

        $kamar->update(['status' => 'Terisi']);

        Pembayaran::create([
            'reservasi_id' => $reservasi->id,
            'kode_invoice' => 'INV-' . time() . rand(10, 99),
            'tanggal_pembayaran' => now(),
            'jumlah_bayar' => $total_harga,
            'metode_pembayaran' => $request->metode_pembayaran
        ]);

        return redirect()->route('reservasi.index')->with('success', 'Reservasi Kamar Sukses Terdaftar!');
    }

    // FITUR: Melihat Detail Pesanan Akurat untuk Resepsionis & Pelanggan
    public function show($id)
    {
        $reservasi = Reservasi::with(['kamar', 'tamu', 'pembayaran'])->findOrFail($id);
        
        // Proteksi keamanan data antar pelanggan
        if (Auth::user()->role == 'pelanggan' && $reservasi->user_id != Auth::id()) {
            abort(403, 'Akses ilegal dilarang.');
        }

        return view('reservasi.show', compact('reservasi'));
    }

    // FITUR: Form Edit Reservasi (Resepsionis Only)
    public function edit($id)
    {
        // Hanya resepsionis yang bisa edit
        if (Auth::user()->role != 'resepsionis') {
            abort(403, 'Akses ilegal dilarang.');
        }

        $reservasi = Reservasi::with(['kamar', 'tamu', 'pembayaran'])->findOrFail($id);
        $kamars = Kamar::all();
        
        return view('reservasi.edit', compact('reservasi', 'kamars'));
    }

    // FITUR: Update Data Reservasi (Resepsionis Only)
    public function update(Request $request, $id)
    {
        // Hanya resepsionis yang bisa update
        if (Auth::user()->role != 'resepsionis') {
            abort(403, 'Akses ilegal dilarang.');
        }

        $reservasi = Reservasi::findOrFail($id);
        
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:20',
            'email' => 'required|email',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_check_in' => 'required|date',
            'tanggal_check_out' => 'required|date|after:tanggal_check_in',
            'metode_pembayaran' => 'required|string'
        ]);

        // Update data Tamu
        $reservasi->tamu->update([
            'nama_lengkap' => $request->nama_lengkap,
            'nomor_telepon' => $request->nomor_telepon,
            'email' => $request->email,
        ]);

        // Jika ada perubahan kamar, kembalikan kamar lama ke status tersedia
        if ($reservasi->kamar_id != $request->kamar_id) {
            $kamar_lama = Kamar::find($reservasi->kamar_id);
            if ($kamar_lama->status == 'Terisi') {
                $kamar_lama->update(['status' => 'Tersedia']);
            }

            // Set kamar baru ke terisi
            $kamar_baru = Kamar::find($request->kamar_id);
            $kamar_baru->update(['status' => 'Terisi']);
        }

        // Hitung ulang total harga berdasarkan durasi dan kamar baru
        $durasi = date_diff(
            date_create($request->tanggal_check_in), 
            date_create($request->tanggal_check_out)
        )->days;
        $durasi = $durasi == 0 ? 1 : $durasi;
        $kamar = Kamar::find($request->kamar_id);
        $total_harga = $durasi * $kamar->harga_per_malam;

        // Update data Reservasi
        $reservasi->update([
            'kamar_id' => $request->kamar_id,
            'tanggal_check_in' => $request->tanggal_check_in,
            'tanggal_check_out' => $request->tanggal_check_out,
            'total_harga' => $total_harga,
        ]);

        // Update data Pembayaran
        $reservasi->pembayaran->update([
            'jumlah_bayar' => $total_harga,
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        return redirect()->route('reservasi.index')->with('success', 'Data Reservasi Berhasil Diperbarui!');
    }

    public function checkout($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $reservasi->update(['status_reservasi' => 'Check Out']);
        $reservasi->kamar->update(['status' => 'Tersedia']);
        return redirect()->route('reservasi.index')->with('success', 'Tamu Berhasil Check Out!');
    }

    public function destroy($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        if ($reservasi->status_reservasi == 'Check In') {
            $reservasi->kamar->update(['status' => 'Tersedia']);
        }
        $reservasi->delete();
        return redirect()->route('reservasi.index')->with('success', 'Data Booking Berhasil Dihapus!');
    }
    public function reschedule(Request $request, $id)
    {
        // Validasi inputan tanggal baru dari modal pop-up pelanggan
        $request->validate([
            'tanggal_checkin' => 'required|date|after_or_equal:today',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
        ]);

        // Cari data reservasi berdasarkan ID yang dipilih
        $reservasi = Reservasi::findOrFail($id);
        
        // Update datanya ke database
        $reservasi->update([
            'tanggal_checkin' => $request->tanggal_checkin,
            'tanggal_checkout' => $request->tanggal_checkout,
        ]);

        return redirect()->back()->with('success', 'Jadwal menginap Anda berhasil diperbarui!');
    }
    // 2. FUNGSI UNTUK PROSES DELETE / PEMBATALAN (CANCEL BOOKING)
    public function cancel($id)
    {
        $reservasi = Reservasi::findOrFail($id);

        // Opsi A: Jika ingin menghapus permanen datanya dari database (True Delete)
        $reservasi->delete();

        // Opsi B: Jika ingin datanya tetap ada tapi status berubah (Disarankan untuk track record)
        // $reservasi->update(['status' => 'Cancelled']);

        return redirect()->back()->with('success', 'Reservasi kamar berhasil dibatalkan.');
    }
}