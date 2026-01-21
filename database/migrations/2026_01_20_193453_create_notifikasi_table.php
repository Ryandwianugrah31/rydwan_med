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
    Schema::create('notifikasi', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->string('judul');      // Judul: "Obat Terkirim", "Pesan Baru"
        $table->text('pesan');        // Isi: "Resep Anda sudah siap..."
        $table->string('tipe');       // chat, obat, rekam_medis, atau artikel
        $table->string('url');        // Link supaya kalau diklik langsung pindah halaman
        $table->boolean('is_read')->default(0); // 0 = Belum dibaca, 1 = Sudah dibaca
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
