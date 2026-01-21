<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_dokter', function (Blueprint $table) {
            // Menambah kolom kuota (tipe integer, default 10)
            $table->integer('kuota')->default(10)->after('jam_selesai');
            
            // Menambah kolom aktif (tipe boolean, default true/1)
            $table->boolean('aktif')->default(true)->after('kuota');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_dokter', function (Blueprint $table) {
            // Menghapus kolom jika di-rollback
            $table->dropColumn(['kuota', 'aktif']);
        });
    }
};