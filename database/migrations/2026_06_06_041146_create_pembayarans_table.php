<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::create('pembayarans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('reservasi_id')->constrained('reservasis')->onDelete('cascade');
    $table->string('kode_invoice')->unique();
    $table->date('tanggal_pembayaran');
    $table->integer('jumlah_bayar');
    $table->string('metode_pembayaran');
    $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
