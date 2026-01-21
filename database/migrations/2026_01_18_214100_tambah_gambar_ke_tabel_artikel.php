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
    Schema::table('artikel', function (Blueprint $table) {
        // Menambahkan dua kolom gambar baru
        $table->string('gambar_dua')->after('gambar')->nullable();
        $table->string('gambar_tiga')->after('gambar_dua')->nullable();
    });
}

public function down()
{
    Schema::table('artikel', function (Blueprint $table) {
        $table->dropColumn(['gambar_dua', 'gambar_tiga']);
    });
}
};
