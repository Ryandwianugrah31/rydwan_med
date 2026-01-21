<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Cache; // <--- TETAP ADA: Fitur Online Status

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',           // admin / dokter / pasien
        'phone_number',
        'sip_number',     // Khusus dokter
        'specialization', // Khusus dokter
        'tanggal_lahir',  
        'is_active',      // Agar fitur Ban/Blokir dari Admin bekerja
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- RELASI REKAM MEDIS & CATATAN MEDIS ---

    /**
     * Tambahan Baru: Agar DokterController bisa memanggil catatanMedis()
     */
    public function catatanMedis()
    {
        return $this->hasMany(RekamMedis::class, 'pasien_id', 'id');
    }

    /**
     * Menghubungkan Pasien dengan Rekam Medis (Nama relasi lama tetap ada)
     */
    public function rekamMedis()
    {
        // Relasi ke model RekamMedis menggunakan foreign key user_id
        return $this->hasMany(RekamMedis::class, 'user_id', 'id');
    }

    // --- CUSTOM NOTIFIKASI (MENGGUNAKAN TABEL 'notifikasi') ---

    /**
     * Override default Laravel notifications agar membaca tabel 'notifikasi'
     */
    public function notifications()
    {
        return $this->morphMany(DatabaseNotification::class, 'notifiable')
                    ->from('notifikasi') // Paksa baca dari tabel 'notifikasi'
                    ->orderBy('created_at', 'desc');
    }
    

    // --- RELASI FITUR CHAT (PERCAKAPAN) ---

    public function percakapanSebagaiPasien()
    {
        return $this->hasMany(Percakapan::class, 'pasien_id');
    }

    public function percakapanSebagaiDokter()
    {
        return $this->hasMany(Percakapan::class, 'dokter_id');
    }

    public function pesanDikirim()
    {
        return $this->hasMany(Pesan::class, 'pengirim_id');
    }


    // --- RELASI UNTUK FITUR INBOX OBAT ---

    public function inboxObat()
    {
        return $this->hasMany(ResepObat::class, 'id_pasien', 'id');
    }

    public function resepDibuat()
    {
        return $this->hasMany(ResepObat::class, 'id_dokter', 'id');
    }

    // --- RELASI PROFIL (ADMIN/DOKTER/PASIEN) ---

    public function admin()
    {
        return $this->hasOne(Admin::class, 'user_id', 'id');
    }

    public function pasien()
    {
        return $this->hasOne(Pasien::class, 'user_id', 'id');
    }

    public function dokter()
    {
        return $this->hasOne(Dokter::class, 'user_id', 'id');
    }

    // --- FUNGSI PEMBANTU (HELPERS) ---

    /**
     * Cek apakah user sedang online (aktif dalam 2 menit terakhir)
     * Membutuhkan Middleware ActivityByUser untuk bekerja
     */
    public function isOnline()
    {
        return Cache::has('user-is-online-' . $this->id);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isDokter()
    {
        return $this->role === 'dokter';
    }

    public function isPasien()
    {
        return $this->role === 'pasien';
    }
}