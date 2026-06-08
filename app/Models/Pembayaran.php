<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    // SINKRONISASI: Paksa model membaca tabel jamak 'pembayarans' hasil migrasi database
    protected $table = 'pembayarans';

    protected $fillable = [
        'reservasi_id', 
        'kode_invoice', 
        'tanggal_pembayaran', 
        'jumlah_bayar', 
        'metode_pembayaran',
        'status_pembayaran'
    ];

    public function reservasi() 
    { 
        return $this->belongsTo(Reservasi::class, 'reservasi_id'); 
    }
}