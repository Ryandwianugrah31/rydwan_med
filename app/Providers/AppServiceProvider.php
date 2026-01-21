<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

// Import semua Model yang ingin dipantau
use App\Models\RekamMedis;
use App\Models\ResepObat;
use App\Models\Pesan;

// Import semua Observer yang tadi dibuat
use App\Observers\RekamMedisObserver;
use App\Observers\ResepObatObserver;
use App\Observers\PesanObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // --- 1. REGISTRASI LAYOUT COMPONENTS ---
        
        // Layout Dokter: dipanggil dengan <x-app-dokter-layout>
        Blade::component('layouts.app-dokter', 'app-dokter-layout'); 

        // Layout Admin: dipanggil dengan <x-app-admin-layout>
        Blade::component('layouts.app-admin', 'app-admin-layout'); 


        // --- 2. REGISTRASI OBSERVERS (OTOMATIS NOTIFIKASI) ---
        
        // Pantau Rekam Medis (Tipe: Info)
        RekamMedis::observe(RekamMedisObserver::class);

        // Pantau Resep Obat (Tipe: Obat)
        ResepObat::observe(ResepObatObserver::class);

        // Pantau Pesan Chat (Tipe: Chat)
        Pesan::observe(PesanObserver::class);
    }
}