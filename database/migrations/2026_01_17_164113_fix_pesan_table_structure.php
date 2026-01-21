<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesan', function (Blueprint $table) {
            // 1. PERBAIKI TIPE PESAN
            // Mengubah default dari 'teks' (Indonesia) ke 'text' (Inggris) 
            // agar sesuai dengan logic if($type == 'text') di kodingan.
            $table->string('tipe_pesan')->default('text')->change();

            // 2. PASTIKAN BOLEH NULL
            // Pastikan isi_pesan boleh kosong (karena kalau kirim foto doang, isinya kosong)
            $table->text('isi_pesan')->nullable()->change();
            
            // Pastikan file_path boleh kosong (karena kalau chat teks, ini kosong)
            $table->string('file_path')->nullable()->change();
            
            // 3. TAMBAHKAN FOREIGN KEY (JIKA BELUM ADA)
            // Ini untuk keamanan data, agar tidak error orphan data.
            // Kita bungkus try-catch logic sederhana dengan mengecek constraint (opsional)
            // Tapi cara paling aman di Laravel Schema adalah mendefinisikan ulang index jika perlu.
            // Untuk saat ini kita fokus perbaiki kolom saja agar fitur jalan.
        });
    }

    public function down(): void
    {
        Schema::table('pesan', function (Blueprint $table) {
            // Kembalikan ke settingan awal jika di-rollback (Opsional)
            $table->string('tipe_pesan')->default('teks')->change();
        });
    }
};