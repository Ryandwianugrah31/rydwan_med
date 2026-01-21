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
    Schema::create('dokter', function (Blueprint $table) {
        $table->id();
        $table->string('nama', 100);
        $table->string('spesialis', 100);  // contoh: spesialis jantung, anak, umum
        $table->string('no_telp', 20)->nullable();
        $table->string('email')->unique()->nullable();
        $table->text('alamat')->nullable();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('dokter');
}

};
