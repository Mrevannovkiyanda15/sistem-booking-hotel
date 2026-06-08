<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Mengambil semua data kamar untuk katalog depan
        $kamars = Kamar::all();
        
        // Mengambil ulasan/review untuk testimoni di halaman depan
        $ulasans = Ulasan::with('user')->latest()->take(6)->get();

        // Mengembalikan tampilan ke file landing.blade.php
        return view('landing', compact('kamars', 'ulasans'));
    }
}