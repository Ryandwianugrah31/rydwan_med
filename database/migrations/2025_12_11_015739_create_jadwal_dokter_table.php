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
    Schema::create('jadwal_dokter', function (Blueprint $table) {
        $table->id();
        
        // Menggunakan foreignId jauh lebih ringkas. 
        // Pastikan nama tabel referensinya benar 'dokter' (bukan 'dokters')
        $table->foreignId('dokter_id')
              ->constrained('dokter') 
              ->onDelete('cascade');
              
        $table->string('hari'); // Senin, Selasa, dst
        $table->time('jam_mulai');
        $table->time('jam_selesai');
        
        // Bagus untuk ditambahkan agar bisa membatasi jumlah pasien
        $table->integer('kuota')->default(10); 
        
        // Status untuk mengaktifkan/menonaktifkan jadwal tanpa menghapusnya
        $table->boolean('aktif')->default(true); 
        
        $table->timestamps();
    });

}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_dokter');
    }
};
