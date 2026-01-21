<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Percakapan extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan di database.
     * Secara default Laravel akan mencari 'percakapans', 
     * jadi kita paksa menggunakan 'percakapan'.
     */
    protected $table = 'percakapan';

    /**
     * Mengizinkan semua kolom diisi (Solusi Mass Assignment)
     */
    protected $guarded = [];

    /**
     * Relasi ke Pesan (Satu percakapan punya banyak pesan)
     */
    public function pesan()
    {
        // Pastikan model Pesan sudah dibuat
        return $this->hasMany(Pesan::class, 'percakapan_id');
    }

    /**
     * Relasi ke Dokter (User dengan role dokter)
     * Menghubungkan kolom dokter_id ke id di tabel users
     */
    public function dokter()
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    /**
     * Relasi ke Pasien (User dengan role pasien)
     * Menghubungkan kolom pasien_id ke id di tabel users
     */
    public function pasien()
    {
        return $this->belongsTo(User::class, 'pasien_id');
    }

    /**
     * Helper: Mendapatkan pesan terakhir dalam percakapan ini
     */
    public function pesanTerakhir()
    {
        return $this->hasOne(Pesan::class, 'percakapan_id')->latestOfMany();
    }
}