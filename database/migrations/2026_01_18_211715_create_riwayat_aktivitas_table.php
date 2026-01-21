<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('riwayat_aktivitas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('admin_id')->constrained('admin');
        $table->string('aktivitas'); // Contoh: "Menyetujui Dokter Budi", "Membuat Artikel Tips Sehat"
        $table->string('tipe'); // Contoh: "verifikasi", "artikel", "login"
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_aktivitas');
    }
};
