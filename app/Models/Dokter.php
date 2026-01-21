<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    use HasFactory;

    protected $table = 'dokter';

    // Tambahkan kolom baru ke dalam $fillable
    protected $fillable = [
        'nama',
        'user_id', 
        'spesialis',
        'no_telp',
        'email',
        'alamat',
        'nomor_sip',        // Kolom Baru
        'file_sip',         // Kolom Baru
        'status_verifikasi' // Kolom Baru
    ];

    /**
     * Relasi: Dokter terhubung ke akun User (Login)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relasi: Satu dokter bisa membuat BANYAK catatan Rekam Medis
     */
    public function rekamMedis()
    {
        return $this->hasMany(RekamMedis::class, 'dokter_id', 'id');
    }

    /**
     * Relasi ke jadwal dokter
     */
    public function jadwals()
    {
        return $this->hasMany(JadwalDokter::class, 'dokter_id', 'id');
    }
}