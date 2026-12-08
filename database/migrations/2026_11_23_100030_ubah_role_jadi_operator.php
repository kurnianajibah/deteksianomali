<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah nilai 'operator' dulu (nilai lama masih ada)
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','petugas','operator','kepala_seksi') NOT NULL DEFAULT 'operator'");

        // 2. Pindahkan akun lama ke operator
        DB::table('users')->whereIn('role', ['admin', 'petugas'])->update(['role' => 'operator']);

        // 3. Buang nilai lama
        DB::statement("ALTER TABLE users MODIFY role ENUM('operator','kepala_seksi') NOT NULL DEFAULT 'operator'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','petugas','operator','kepala_seksi') NOT NULL DEFAULT 'petugas'");
        DB::table('users')->where('role', 'operator')->update(['role' => 'petugas']);
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','petugas','kepala_seksi') NOT NULL DEFAULT 'petugas'");
    }
};