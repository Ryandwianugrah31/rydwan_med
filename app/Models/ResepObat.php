<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResepObat extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'resep_obat';

    /**
     * Kolom yang boleh diisi (Mass Assignment).
     */
    protected $fillable = [
        'id_dokter',      
        'id_pasien',      
        'nama_obat',      
        'dosis',          
        'catatan_dokter', 
        'sudah_dibaca',   
    ];

    /**
     * Konversi tipe data otomatis.
     */
    protected $casts = [
        'sudah_dibaca' => 'boolean',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI (RELATIONSHIPS)
    |--------------------------------------------------------------------------
    */

    /**
     * Relasi: Resep dibuat oleh Dokter
     */
    public function dokter()
    {
        // Tetap menggunakan id_dokter sebagai foreign key
        return $this->belongsTo(Dokter::class, 'id_dokter');
    }

    /**
     * Relasi: Resep ditujukan untuk Pasien
     */
    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'id_pasien');
    }
}