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
    Schema::table('dokter', function (Blueprint $table) {
        // Menambah kolom SIP dan Status
        $table->string('nomor_sip')->nullable()->after('nama'); 
        $table->string('file_sip')->nullable()->after('nomor_sip'); // Untuk simpan nama file/foto
        $table->enum('status_verifikasi', ['pending', 'disetujui', 'ditolak'])
              ->default('pending')
              ->after('file_sip');
    });
}

public function down(): void
{
    Schema::table('dokter', function (Blueprint $table) {
        // Untuk menghapus kembali jika migrasi di-rollback
        $table->dropColumn(['nomor_sip', 'file_sip', 'status_verifikasi']);
    });
}
};
