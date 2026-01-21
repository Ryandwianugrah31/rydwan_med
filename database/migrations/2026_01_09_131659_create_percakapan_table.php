<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('percakapan', function (Blueprint $table) {
            $table->id();
            // Relasi ke User (Pasien & Dokter)
            $table->foreignId('pasien_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('dokter_id')->constrained('users')->onDelete('cascade');
            
            // Metadata untuk Fitur Dashboard
            $table->string('status')->default('aktif'); // aktif, selesai
            $table->text('pesan_terakhir')->nullable(); // Preview pesan di daftar chat
            $table->timestamp('terakhir_aktif_at')->nullable(); // Untuk sorting chat terbaru
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('percakapan');
    }
};