<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // 1. Bersihkan isi tabel resep (Wajib, biar gak error konflik data)
        DB::table('resep_obat')->delete();

        // 2. HAPUS KOLOM LAMA
        // Kita hapus satu kolom 'id_pasien'.
        // Secara otomatis, semua foreign key yang nyangkut di situ akan ikut terbuang.
        Schema::table('resep_obat', function (Blueprint $table) {
            $table->dropColumn('id_pasien');
        });

        // 3. BUAT ULANG KOLOM BARU (YANG BENAR)
        Schema::table('resep_obat', function (Blueprint $table) {
            $table->foreignId('id_pasien')
                  ->after('id_dokter') // Taruh posisinya setelah id_dokter (biar rapi)
                  ->constrained('pasien') // Sambungkan ke tabel 'pasien' (tanpa s)
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        // Kembalikan ke kondisi awal (ke users) jika di-rollback
        Schema::table('resep_obat', function (Blueprint $table) {
            $table->dropForeign(['id_pasien']);
            $table->dropColumn('id_pasien');
        });

        Schema::table('resep_obat', function (Blueprint $table) {
            $table->foreignId('id_pasien')->constrained('users')->onDelete('cascade');
        });
    }
};