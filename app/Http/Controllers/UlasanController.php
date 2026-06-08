<?php

namespace App\Http\Controllers;

use App\Models\Ulasan; // Import model Ulasan agar bisa menyimpan data
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi data yang dikirim dari form dashboard
        $request->validate([
            'bintang' => 'required|integer|between:1,5',
            'komentar' => 'required|string|max:500',
        ]);

        // 2. Simpan data ulasan ke dalam database
        Ulasan::create([
            'user_id' => Auth::id(), // Otomatis mengambil ID pelanggan yang sedang login
            'bintang' => $request->bintang,
            'komentar' => $request->komentar,
        ]);

        // 3. Kembalikan ke halaman dashboard dengan notifikasi sukses
        return redirect()->back()->with('success', 'Terima kasih! Ulasan Anda berhasil diterbitkan di halaman utama.');
    }
}