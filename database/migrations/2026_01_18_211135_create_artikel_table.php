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
    Schema::create('artikel', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->string('slug'); 
        $table->text('konten');
        $table->string('gambar')->nullable();
        $table->string('kategori');
        $table->foreignId('admin_id')->constrained('admin'); // Relasi ke tabel admin
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artikel');
    }
};
