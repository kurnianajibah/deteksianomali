<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('data_harga')) {
            Schema::create('data_harga', function (Blueprint $table) {
                $table->id();
                $table->foreignId('komoditas_id')->constrained('komoditas')->cascadeOnUpdate();
                $table->foreignId('pasar_id')->constrained('pasar')->cascadeOnUpdate();
                $table->date('tanggal');
                $table->decimal('harga', 15, 2);
                $table->string('sumber_data', 100)->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
                $table->timestamps();

                $table->unique(['komoditas_id', 'pasar_id', 'tanggal'], 'uq_harga_bahan_pasar_tanggal');
                $table->index('tanggal', 'idx_harga_tanggal');
                $table->index(['komoditas_id', 'tanggal'], 'idx_harga_bahan_tanggal');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('data_harga');
    }
};

