<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    // Mengarahkan model agar membaca tabel 'tamus' yang sukses dibuat di database
    protected $table = 'tamus';

    // Mendaftarkan kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'nik', 
        'nama_lengkap', 
        'nomor_telepon', 
        'email'
    ];

    /**
     * Relasi Eloquent ORM: One to Many
     * Satu tamu bisa melakukan banyak kali reservasi/booking
     */
    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'tamu_id');
    }
}