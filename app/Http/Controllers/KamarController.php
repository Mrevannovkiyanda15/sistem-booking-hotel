<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KamarController extends Controller
{
    // READ: Menampilkan semua data kamar
    public function index()
    {
        $kamars = Kamar::orderBy('nomor_kamar')->get();
        return view('kamar.index', compact('kamars'));
    }

    // CREATE: Menampilkan form tambah kamar
    public function create()
    {
    // Cukup kembalikan view form tambah kamar tanpa variabel $kamars
    return view('kamar.create');
    }

    // STORE: Menyimpan data kamar baru
    public function store(Request $request)
    {
        $request->validate([
            'nomor_kamar' => 'required|unique:kamars,nomor_kamar|string|max:10',
            'tipe_kamar' => 'required|string|in:Standar,Deluxe,Premium',
            'kapasitas_orang' => 'required|integer|min:1|max:10',
            'harga_per_malam' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string|max:500',
            'status' => 'required|in:Tersedia,Terisi,Maintenance'
        ]);

        Kamar::create($request->all());

        return redirect()->route('kamar.index')->with('success', 'Kamar Baru Berhasil Ditambahkan!');
    }

    // READ: Menampilkan detail satu kamar
    public function show($id)
    {
        $kamar = Kamar::findOrFail($id);
        return view('kamar.show', compact('kamar'));
    }

    // EDIT: Menampilkan form edit kamar
    public function edit($id)
    {
        $kamar = Kamar::findOrFail($id);
        return view('kamar.edit', compact('kamar'));
    }

    // UPDATE: Memperbarui data kamar
    public function update(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);

        $request->validate([
            'nomor_kamar' => 'required|string|max:10|unique:kamars,nomor_kamar,' . $kamar->id,
            'tipe_kamar' => 'required|string|in:Standar,Deluxe,Premium',
            'kapasitas_orang' => 'required|integer|min:1|max:10',
            'harga_per_malam' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string|max:500',
            'status' => 'required|in:Tersedia,Terisi,Maintenance'
        ]);

        $kamar->update($request->all());

        return redirect()->route('kamar.index')->with('success', 'Data Kamar Berhasil Diperbarui!');
    }

    // DELETE: Menghapus kamar
    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', 'Data Kamar Berhasil Dihapus!');
    }
}
