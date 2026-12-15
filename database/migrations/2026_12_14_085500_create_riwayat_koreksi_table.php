<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\RiwayatAnalisis;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('riwayat_koreksi', function (Blueprint $table) {
            $table->id();
            // restrictOnDelete: riwayat koreksi tidak ikut hilang bila data induknya dihapus
            $table->foreignId('data_harga_id')->constrained('data_harga')->restrictOnDelete();
            $table->foreignId('hasil_deteksi_id')->constrained('hasil_deteksi')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();

            $table->decimal('harga_lama', 12, 2);
            $table->decimal('harga_baru', 12, 2);

            $table->string('alasan_kategori', 30);
            $table->text('alasan_catatan')->nullable();

            // Kondisi model sebelum koreksi (dari baris hasil_deteksi yang diperiksa)
            $table->decimal('skor_sebelum', 8, 4)->nullable();
            $table->string('status_anomali_sebelum', 20)->nullable();

            // Proses deteksi ulang yang dipicu koreksi ini (null bila deteksi ulang gagal)
            $table->foreignId('riwayat_analisis_ulang_id')->nullable()
                ->constrained((new RiwayatAnalisis)->getTable())->nullOnDelete();
            $table->timestamps();
            $table->index(['data_harga_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_koreksi');
    }
};