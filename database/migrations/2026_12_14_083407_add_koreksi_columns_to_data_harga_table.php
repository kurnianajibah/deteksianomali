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
        Schema::table('data_harga', function (Blueprint $table) {
            // Harga asli hasil unggah. Terisi saat koreksi pertama; null = belum pernah dikoreksi.
            $table->decimal('harga_awal', 12, 2)->nullable()->after('harga');
            $table->boolean('sudah_dikoreksi')->default(false)->after('harga_awal');

            // Soft delete + alasan penghapusan
            $table->text('alasan_hapus')->nullable();
            $table->foreignId('dihapus_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_harga', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dihapus_oleh');
            $table->dropSoftDeletes();
            $table->dropColumn(['harga_awal', 'sudah_dikoreksi', 'alasan_hapus']);
        });
    }
};
