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
    Schema::create('ulasans', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ulasan dengan user yang login
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->text('komentar');
        $table->integer('bintang'); // Nilai 1 sampai 5
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ulasans');
    }
};
