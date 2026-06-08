<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    // SINKRONISASI: Paksa model membaca tabel jamak 'reservasis' hasil migrasi database
    protected $table = 'reservasis';

    protected $fillable = [
        'user_id', 
        'kamar_id', 
        'tamu_id', 
        'tanggal_check_in', 
        'tanggal_check_out', 
        'total_harga', 
        'status_reservasi'
    ];

    // Relasi ke tabel users
    public function user() 
    { 
        return $this->belongsTo(User::class, 'user_id'); 
    }

    // Relasi ke tabel kamars
    public function kamar() 
    { 
        return $this->belongsTo(Kamar::class, 'kamar_id'); 
    }

    // Relasi ke tabel tamus
    public function tamu() 
    { 
        return $this->belongsTo(Tamu::class, 'tamu_id'); 
    }
    
    // Relasi ke tabel pembayarans (One to One)
    public function pembayaran() 
    { 
        return $this->hasOne(Pembayaran::class, 'reservasi_id'); 
    }
}