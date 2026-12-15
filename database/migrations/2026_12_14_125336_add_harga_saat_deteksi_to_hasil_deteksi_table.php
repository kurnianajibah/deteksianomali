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
        Schema::table('hasil_deteksi', function (Blueprint $table) {
            $table->decimal('harga_saat_deteksi', 12, 2)->nullable()->after('skor_anomali');
        });
        DB::statement(
        'UPDATE hasil_deteksi h JOIN data_harga d ON d.id = h.data_harga_id
         SET h.harga_saat_deteksi = d.harga'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hasil_deteksi', function (Blueprint $table) {
            $table->dropColumn('harga_saat_deteksi');
        });
    }
};
