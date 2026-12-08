<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('riwayat_analisis')) {
            Schema::create('riwayat_analisis', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
                $table->string('nama_model', 100)->default('Isolation Forest');
                $table->dateTime('tanggal_mulai')->useCurrent();
                $table->dateTime('tanggal_selesai')->nullable();
                $table->date('periode_awal')->nullable();
                $table->date('periode_akhir')->nullable();
                $table->unsignedInteger('total_data')->default(0);
                $table->unsignedInteger('total_anomali')->default(0);
                $table->enum('status', ['berjalan', 'berhasil', 'gagal'])->default('berjalan');
                $table->text('keterangan')->nullable();
                $table->timestamps();

                $table->index('tanggal_mulai', 'idx_analisis_tanggal');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_analisis');
    }
};

