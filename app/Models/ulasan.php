<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $fillable = ['user_id', 'komentar', 'bintang'];

    // Relasi balik: Ulasan ini milik seorang User/Tamu
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}