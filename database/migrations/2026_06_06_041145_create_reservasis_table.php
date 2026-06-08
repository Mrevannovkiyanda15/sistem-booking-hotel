<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('reservasis', function (Blueprint $table) {
        $table->id();
        
        // SINKRONISASI UTAMA: Arahkan target constrained ke nama tabel jamak bawaan Laravel ('kamars' dan 'tamus')
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('kamar_id')->constrained('kamars')->onDelete('cascade'); // Diubah dari 'kamar' ke 'kamars'
        $table->foreignId('tamu_id')->constrained('tamus')->onDelete('cascade');   // Diubah dari 'tamu' ke 'tamus'
        
        $table->date('tanggal_check_in');
        $table->date('tanggal_check_out');
        $table->integer('total_harga');
        $table->enum('status_reservasi', ['Check In', 'Check Out'])->default('Check In');
        $table->timestamps();
    });
}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
