<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nama tabel: resep_obat (tanpa akhiran 's')
        Schema::create('resep_obat', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel users untuk Dokter dan Pasien
            $table->foreignId('id_dokter')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_pasien')->constrained('users')->onDelete('cascade');
            
            // Kolom informasi obat
            $table->string('nama_obat');
            $table->string('dosis');
            $table->text('catatan_dokter')->nullable();
            
            // Status untuk sistem Inbox
            $table->boolean('sudah_dibaca')->default(false);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resep_obat');
    }
};