<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;      // <--- Harus ada ini
use App\Models\Admin;     // <--- Dan ini supaya tidak merah
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Logika pembuatan user ...
            $user = User::updateOrCreate(
                ['email' => 'admin@medis.com'],
                [
                    'name' => 'Master Admin',
                    'password' => Hash::make('password123'),
                    'role' => 'admin',
                ]
            );
    
            // Sekarang Admin tidak akan merah lagi
            Admin::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_lengkap' => 'Master Admin MedisApp',
                    'nip' => '19900101202601',
                    'jabatan' => 'Super Admin',
                    'no_telp' => '081234567890',
                    'foto_profil' => null,
                    'terakhir_aktif' => now(),
                ]
            );
        });
    }
}