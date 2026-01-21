<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    // 1. Beritahu Laravel nama tabelnya tunggal
    protected $table = 'admin';

    // 2. Daftar kolom yang boleh diisi
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nip',
        'jabatan',
        'no_telp',
        'foto_profil',
        'terakhir_aktif',
    ];

    /**
     * Relasi ke akun login (User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}