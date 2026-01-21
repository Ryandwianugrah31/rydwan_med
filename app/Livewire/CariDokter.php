<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\User;
use App\Models\Percakapan;
use Illuminate\Support\Facades\Auth;

// Menggunakan layout 'app' (dashboard default)
#[Layout('layouts.app')] 
class CariDokter extends Component
{
    // Variabel Input
    public $search = '';
    public $spesialisasi = '';

    // Reset pagination saat mengetik (opsional, jika nanti pakai pagination)
    public function updatedSearch()
    {
        // $this->resetPage(); 
    }

    /**
     * Fungsi utama memulai chat
     * Hanya bisa dijalankan oleh PASIEN
     */
    public function mulaiChat($dokterId)
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Security Check: Pastikan yang klik adalah Pasien
        if (Auth::user()->role !== 'pasien') {
            // Dokter tidak boleh menekan tombol ini
            return; 
        }
        
        $pasienId = Auth::id();

        // 3. Cari percakapan lama, atau buat baru jika belum ada
        // (Ini mencegah duplikasi chat dengan dokter yang sama)
        $chatRoom = Percakapan::firstOrCreate(
            [
                'dokter_id' => $dokterId, 
                'pasien_id' => $pasienId
            ]
        );

        // 4. Update 'updated_at' agar chat ini naik ke paling atas di Inbox
        // (Berguna jika chat lama dibuka kembali)
        if (!$chatRoom->wasRecentlyCreated) {
            $chatRoom->touch(); 
        }

        // 5. Redirect ke halaman Chat Detail
        // PENTING: Nama route harus 'chat.detail' sesuai web.php
        return redirect()->route('chat.detail', $chatRoom->id);
    }

    public function render()
    {
        $dokters = User::where('role', 'dokter')
            // 1. Eager load relasi dokter (data spesialis, STR, dll)
            ->with('dokter') 
            
            // 2. LOGIKA SEARCH (Nama Dokter ATAU Spesialis)
            ->when($this->search, function ($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhereHas('dokter', function($subQuery) {
                          $subQuery->where('spesialis', 'like', '%' . $this->search . '%');
                      });
                });
            })
            
            // 3. LOGIKA FILTER DROPDOWN SPESIALIS
            ->when($this->spesialisasi, function ($query) {
                $query->whereHas('dokter', function($subQuery) {
                    $subQuery->where('spesialis', $this->spesialisasi);
                });
            })
            ->get();

        return view('livewire.cari-dokter', [
            'dokters' => $dokters
        ]);
    }
}