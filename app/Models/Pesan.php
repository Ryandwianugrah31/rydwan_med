<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    use HasFactory;

    // Sesuaikan dengan nama tabel di DB (jika bukan 'pesans')
    protected $table = 'pesan'; 

    // Sesuaikan fillable dengan kolom DB kamu
    protected $fillable = [
        'percakapan_id',
        'pengirim_id',  // Ganti user_id jadi ini
        'isi_pesan',    // Ganti isi jadi ini
        'tipe_pesan',
        'file_path',
        'dibaca_at',
    ];

    // Relasi ke User (Pengirim)
    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }

    // Relasi ke Percakapan
    public function percakapan()
    {
        return $this->belongsTo(Percakapan::class, 'percakapan_id');
    }
}