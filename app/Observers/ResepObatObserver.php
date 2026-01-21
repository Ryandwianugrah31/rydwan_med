<?php

namespace App\Observers;

use App\Models\ResepObat;
use App\Models\Notifikasi;

class ResepObatObserver
{
    /**
     * Handle the ResepObat "created" event.
     */
    public function created(ResepObat $resepObat)
{
    $pasien = $resepObat->pasien;

    if ($pasien && $pasien->user_id) {
        \App\Models\Notifikasi::create([
            'user_id' => $pasien->user_id, 
            'judul'   => 'Resep Obat Baru',
            'pesan'   => 'Dokter memberikan resep: ' . $resepObat->nama_obat,
            'tipe'    => 'obat',
            'url'     => route('resep.inbox'), // SUDAH DISESUAIKAN
            'is_read' => false,
        ]);
    }
}

    /**
     * Handle the ResepObat "updated" event.
     */
    public function updated(ResepObat $resepObat): void
    {
        //
    }

    /**
     * Handle the ResepObat "deleted" event.
     */
    public function deleted(ResepObat $resepObat): void
    {
        //
    }

    /**
     * Handle the ResepObat "restored" event.
     */
    public function restored(ResepObat $resepObat): void
    {
        //
    }

    /**
     * Handle the ResepObat "force deleted" event.
     */
    public function forceDeleted(ResepObat $resepObat): void
    {
        //
    }
}
