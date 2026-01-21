<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pasien extends Model
{
    use HasFactory;

    // Memberitahu Laravel nama tabel adalah 'pasien', bukan 'pasiens'
    protected $table = 'pasien'; 

    protected $fillable = [
        'user_id', 
        'nama_pasien',
        'nik',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'no_telp',
        'email',
        'berat_badan',
        'tinggi_badan',
        'riwayat_penyakit',
        'alergi_obat', // Pastikan nama ini sama dengan di database & controller
    ];

    /**
     * Relasi: Pasien milik satu User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relasi: Satu Pasien bisa memiliki BANYAK catatan Rekam Medis
     */
    public function rekamMedis()
    {
        return $this->hasMany(RekamMedis::class, 'pasien_id');
    }

    /**
     * Accessor: Otomatis hitung umur
     * Penggunaan di Blade: {{ $pasien->umur }}
     */
    public function getUmurAttribute()
    {
        if (!$this->tanggal_lahir) return '-';
        return Carbon::parse($this->tanggal_lahir)->age;
    }
}