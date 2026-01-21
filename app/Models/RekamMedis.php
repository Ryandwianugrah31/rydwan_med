<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    use HasFactory;

    // Pastikan nama tabel benar
    protected $table = 'rekam_medis';

    protected $fillable = [
        'pasien_id', 
        'dokter_id', 
        'tgl_periksa', 
        'keluhan', 
        'diagnosa', 
        'resep'
    ];

    // SATU catatan rekam medis MILIK SATU pasien (Gunakan belongsTo)
    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    // SATU catatan rekam medis DIBUAT OLEH SATU dokter (Sudah Benar)
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }
}