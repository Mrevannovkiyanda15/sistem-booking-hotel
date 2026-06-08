<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kamars', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('kamars', 'kapasitas_orang')) {
                $table->integer('kapasitas_orang')->default(1)->after('tipe_kamar');
            }
            if (!Schema::hasColumn('kamars', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('status');
            }
        });

        if (Schema::hasColumn('kamars', 'status')) {
            DB::statement("ALTER TABLE kamars MODIFY status ENUM('Tersedia', 'Terisi', 'Maintenance') NOT NULL DEFAULT 'Tersedia'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kamars', function (Blueprint $table) {
            if (Schema::hasColumn('kamars', 'kapasitas_orang')) {
                $table->dropColumn('kapasitas_orang');
            }
            if (Schema::hasColumn('kamars', 'deskripsi')) {
                $table->dropColumn('deskripsi');
            }
        });
    }
};
