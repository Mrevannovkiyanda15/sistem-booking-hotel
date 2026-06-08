<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    // Mengarahkan model agar membaca tabel 'kamars' yang sukses dibuat di database
    protected $table = 'kamars';

    // Mendaftarkan kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'nomor_kamar', 
        'tipe_kamar', 
        'kapasitas_orang',
        'harga_per_malam', 
        'status',
        'deskripsi'
    ];

    /**
     * Relasi Eloquent ORM: One to Many
     * Satu kamar bisa memiliki banyak riwayat reservasi
     */
    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'kamar_id');
    }
}