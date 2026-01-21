<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Percakapan;
use Illuminate\Support\Facades\Auth;

class RiwayatChat extends Component
{
    public function render()
    {
        $userId = Auth::id();

        // Ambil percakapan di mana user bertindak sebagai Pasien ATAU Dokter
        // Dan ambil pesan terakhirnya untuk preview
        $riwayat = Percakapan::where('pasien_id', $userId)
            ->orWhere('dokter_id', $userId) // Asumsi kolomnya dokter_id (User ID si dokter)
            ->with(['dokter', 'pasien']) // Load data lawan bicara
            ->orderBy('updated_at', 'desc') // Yang baru chat, naik ke atas
            ->get();

        return view('livewire.riwayat-chat', [
            'riwayat' => $riwayat
        ]);
    }
}