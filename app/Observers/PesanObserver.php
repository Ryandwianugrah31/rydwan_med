<?php

namespace App\Observers;

use App\Models\Pesan;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PesanObserver
{
    public function created(Pesan $pesan)
    {
        // 1. Cukup load dokter dan pasien (karena mereka kemungkinan sudah model User)
        $pesan->load(['percakapan.dokter', 'percakapan.pasien']);
        $percakapan = $pesan->percakapan;

        if (!$percakapan) return;

        $penerima_id = null;
        $nama_pengirim = "Seseorang";

        // 2. Logika Penentuan Pengirim & Penerima
        // Kita asumsikan $percakapan->dokter adalah instance dari model User
        $dokter_user_id = $percakapan->dokter->id ?? $percakapan->dokter_id;
        $pasien_user_id = $percakapan->pasien->id ?? $percakapan->pasien_id;

        if ($pesan->pengirim_id == $dokter_user_id) {
            // Jika pengirimnya Dokter -> Penerima Pasien
            $penerima_id = $pasien_user_id;
            $nama_pengirim = "dr. " . ($percakapan->dokter->name ?? 'Dokter');
        } else {
            // Jika pengirimnya Pasien -> Penerima Dokter
            $penerima_id = $dokter_user_id;
            $nama_pengirim = $percakapan->pasien->name ?? 'Pasien';
        }

        // 3. Buat Notifikasi
        if ($penerima_id) {
            try {
                Notifikasi::create([
                    'user_id' => $penerima_id,
                    'judul'   => 'Pesan dari ' . $nama_pengirim,
                    'pesan'   => Str::limit($pesan->isi_pesan, 50),
                    'tipe'    => 'chat',
                    'url'     => '/chat/' . $percakapan->id,
                    'is_read' => false,
                ]);
                Log::info("Notif Berhasil: Dari {$nama_pengirim} ke User ID {$penerima_id}");
            } catch (\Exception $e) {
                Log::error('Gagal simpan notif: ' . $e->getMessage());
            }
        }
    }
}