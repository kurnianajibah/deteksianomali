<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('hasil_deteksi')) {
            Schema::create('hasil_deteksi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('riwayat_analisis_id')->constrained('riwayat_analisis')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreignId('data_harga_id')->constrained('data_harga')->cascadeOnUpdate();
                $table->enum('status_anomali', ['normal', 'anomali']);
                $table->double('skor_anomali')->nullable();
                $table->enum('status_pemeriksaan', ['belum_diperiksa', 'sesuai', 'perlu_tindak_lanjut'])->default('belum_diperiksa');
                $table->text('catatan_pemeriksaan')->nullable();
                $table->foreignId('diperiksa_oleh')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
                $table->dateTime('tanggal_pemeriksaan')->nullable();
                $table->timestamps();

                $table->unique(['riwayat_analisis_id', 'data_harga_id'], 'uq_hasil_analisis_data');
                $table->index('status_anomali', 'idx_hasil_status');
                $table->index('status_pemeriksaan', 'idx_hasil_pemeriksaan');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_deteksi');
    }
};

