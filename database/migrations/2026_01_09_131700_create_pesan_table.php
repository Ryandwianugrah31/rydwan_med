<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('percakapan_id')->constrained('percakapan')->onDelete('cascade');
            $table->foreignId('pengirim_id')->constrained('users')->onDelete('cascade');
            
            // Konten Pesan Medis
            $table->text('isi_pesan')->nullable(); 
            $table->string('tipe_pesan')->default('teks'); // teks, gambar, dokumen
            $table->string('file_path')->nullable(); // Simpan path jika kirim foto rontgen/lab
            
            // Status Baca (UX Centang Biru)
            $table->timestamp('dibaca_at')->nullable(); 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan');
    }
};