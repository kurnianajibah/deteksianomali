<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement(
        "ALTER TABLE hasil_deteksi MODIFY status_pemeriksaan
         ENUM('belum_diperiksa','sesuai','perlu_tindak_lanjut','sudah_dikoreksi')
         NOT NULL DEFAULT 'belum_diperiksa'"
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('hasil_deteksi')
        ->where('status_pemeriksaan', 'sudah_dikoreksi')
        ->update(['status_pemeriksaan' => 'perlu_tindak_lanjut']);

        DB::statement(
            "ALTER TABLE hasil_deteksi MODIFY status_pemeriksaan
            ENUM('belum_diperiksa','sesuai','perlu_tindak_lanjut')
            NOT NULL DEFAULT 'belum_diperiksa'"
        );
    }
};
