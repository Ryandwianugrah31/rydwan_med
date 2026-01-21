<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Artikel extends Model
{
    use HasFactory;

    // Menggunakan nama tabel tunggal sesuai permintaan
    protected $table = 'artikel';

    // Kolom yang boleh diisi (Mass Assignment) - SAYA PERTAHANKAN SEMUA
    protected $fillable = [
        'judul',
        'slug',
        'konten',
        'gambar',       // Gambar Utama
        'gambar_dua',   // Gambar Tambahan 1
        'gambar_tiga',  // Gambar Tambahan 2
        'kategori',
        'admin_id',
    ];

    /**
     * Relasi: Setiap artikel ditulis oleh satu Admin
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /**
     * Fungsi Boot untuk otomatisasi data sebelum disimpan
     * LOGIKA INI TETAP ADA (TIDAK DIKURANGI)
     */
    protected static function boot()
    {
        parent::boot();

        // Otomatis membuat slug dari judul sebelum data dibuat
        static::creating(function ($artikel) {
            if (empty($artikel->slug)) {
                $artikel->slug = Str::slug($artikel->judul);
            }
        });

        // Update slug jika judul diubah
        static::updating(function ($artikel) {
            if ($artikel->isDirty('judul')) {
                $artikel->slug = Str::slug($artikel->judul);
            }
        });
    }

    // CATATAN: Fungsi 'show' yang tadi ada disini, saya pindahkan ke Controller di bawah
    // agar tidak error "Call to undefined method".
}