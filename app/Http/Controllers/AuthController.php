<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Untuk mengelola session login
use Illuminate\Support\Facades\Hash; // WAJIB ADA: Untuk mengubah password menjadi teks enkripsi aman
use App\Models\User;                 // WAJIB ADA: Mengarahkan cetakan data akun ke folder Models
use App\Models\Tamu;
use App\Models\Ulasan;

class AuthController extends Controller
{
    public function index() {
    // Mengambil 3 ulasan terbaru untuk ditampilkan di depan
    $ulasans = Ulasan::with('user')->latest()->take(3)->get();
    return view('welcome', compact('ulasans'));
}

// Menampilkan halaman form login
    public function showLogin()
    {
        // Jika sudah terlanjur login, langsung lempar ke dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // Memproses pencocokan data akun ke database
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Verifikasi enkripsi keamanan brypt bawaan laravel
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success', 'Selamat Datang di Sistem Grand Atrium!');
        }

        // Jika salah, kembalikan ke login dengan pesan error
        return back()->withErrors([
            'email' => 'Alamat email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Menghapus sesi login (Logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('home');
    }
    // 1. Menampilkan halaman form registrasi
public function showRegisterForm()
{
    return view('auth.register');
}

// 2. Memproses data kiriman pendaftaran langsung ke database
public function storeRegister(Request $request)
{
    // Validasi inputan agar tidak ada email atau NIK ganda yang bikin error database
    $request->validate([
        'nik' => 'required|unique:tamus,nik|max:16|numeric',
        'name' => 'required|string|max:255',
        'nomor_telepon' => 'required|string|max:20|numeric',
        'email' => 'required|email|unique:users,email|unique:tamus,email',
        'password' => 'required|min:8',
    ], [
        'nik.unique' => 'NIK ini sudah terdaftar di sistem kami.',
        'email.unique' => 'Alamat email ini sudah digunakan.',
        'password.min' => 'Kata sandi minimal harus berisi 8 karakter.'
    ]);

    // A. MASUKKAN DATA KE TABEL USERS (Untuk Hak Akses Login)
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'pelanggan', // Otomatis diset menjadi role pelanggan tetap
    ]);

    // B. SINKRONKAN LANGSUNG KE TABEL TAMUS (Agar Riwayat Booking Terbaca Sempurna)
    Tamu::create([
        'nik' => $request->nik,
        'nama_lengkap' => $request->name,
        'nomor_telepon' => $request->nomor_telepon,
        'email' => $request->email,
    ]);

    // Kembalikan ke halaman login dengan pop-up notifikasi manis SweetAlert2 yang baru dibuat
    return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan masuk menggunakan email Anda.');
}
}