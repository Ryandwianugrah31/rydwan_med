<?php

namespace App\Observers;

use App\Models\RekamMedis;
use App\Models\Notifikasi;

class RekamMedisObserver
{
    /**
     * Handle the RekamMedis "created" event.
     */
    public function created(RekamMedis $rekamMedis)
{
    $pasien = $rekamMedis->pasien;

    if ($pasien && $pasien->user_id) {
        \App\Models\Notifikasi::create([
            'user_id' => $pasien->user_id,
            'judul'   => 'Rekam Medis Diperbarui',
            'pesan'   => 'Catatan medis baru telah ditambahkan oleh Dokter.',
            'tipe'    => 'obat', 
            'url'     => route('pasien.riwayat-medis'), // SUDAH DISESUAIKAN
            'is_read' => false,
        ]);
    }
}

    /**
     * Handle the RekamMedis "updated" event.
     */
    public function updated(RekamMedis $rekamMedis): void
    {
        //
    }

    /**
     * Handle the RekamMedis "deleted" event.
     */
    public function deleted(RekamMedis $rekamMedis): void
    {
        //
    }

    /**
     * Handle the RekamMedis "restored" event.
     */
    public function restored(RekamMedis $rekamMedis): void
    {
        //
    }

    /**
     * Handle the RekamMedis "force deleted" event.
     */
    public function forceDeleted(RekamMedis $rekamMedis): void
    {
        //
    }
}
