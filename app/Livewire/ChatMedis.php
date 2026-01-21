<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use App\Models\Percakapan;
use App\Models\Pesan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.chat')] 
class ChatMedis extends Component
{
    use WithFileUploads;

    public $percakapanId;
    public $percakapan;
    
    // Inputan
    public $isi = ''; 
    public $attachment;

    // Fitur Menu
    public $searchKeyword = '';
    public $showSearch = false;
    
    // === [BARU] Variable untuk Filter Tanggal ===
    public $filterDate = null; 
    // ============================================

    public function mount($id)
    {
        $this->percakapan = Percakapan::with(['dokter', 'pasien'])->findOrFail($id);
        
        // Security Check
        if (Auth::id() != $this->percakapan->dokter_id && Auth::id() != $this->percakapan->pasien_id) {
            abort(403, 'Akses Ditolak.');
        }

        $this->percakapanId = $id;
    }

    // --- FITUR 1: KIRIM PESAN ---
    public function kirimPesan()
    {
        $this->validate([
            'isi' => 'nullable|string|max:5000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:10240',
        ]);

        if (empty($this->isi) && empty($this->attachment)) {
            return;
        }

        $filePath = null;
        $tipe = 'text';

        if ($this->attachment) {
            $mime = $this->attachment->getMimeType();
            $tipe = str_contains($mime, 'video') ? 'video' : 'image';
            $filePath = $this->attachment->store('chat-files', 'public'); 
        }

        Pesan::create([
            'percakapan_id' => $this->percakapanId,
            'pengirim_id'   => Auth::id(),
            'isi_pesan'     => $this->isi,
            'tipe_pesan'    => $tipe,
            'file_path'     => $filePath,
            'dibaca_at'     => null,
        ]);

        $this->percakapan->touch();
        
        $this->isi = '';
        $this->attachment = null;
        
        $this->dispatch('pesanTerkirim');
    }

    // --- FITUR 2: MEMBERSIHKAN CHAT ---
    public function bersihkanChat()
    {
        Pesan::where('percakapan_id', $this->percakapanId)->delete();
    }

    // --- RENDER (LOGIKA UTAMA) ---
    public function render()
    {
        // 1. Auto Read Message
        Pesan::where('percakapan_id', $this->percakapanId)
            ->where('pengirim_id', '!=', Auth::id())
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        // 2. Query Dasar
        $query = Pesan::where('percakapan_id', $this->percakapanId);

        // 3. Filter Pencarian (Keyword)
        if (!empty($this->searchKeyword)) {
            $query->where('isi_pesan', 'like', '%' . $this->searchKeyword . '%');
        }

        // 4. === [PERBAIKAN] Filter Tanggal ===
        if ($this->filterDate) {
            // Kita cari range waktu "Mulai hari ini 00:00 WIB" sampai "Akhir hari ini 23:59 WIB"
            // Lalu dikonversi ke UTC agar cocok dengan Database
            try {
                $date = \Carbon\Carbon::parse($this->filterDate, 'Asia/Jakarta');
                $start = $date->copy()->startOfDay()->setTimezone('UTC');
                $end   = $date->copy()->endOfDay()->setTimezone('UTC');
                
                $query->whereBetween('created_at', [$start, $end]);
            } catch (\Exception $e) {
                // Fallback jika error parsing
                $query->whereDate('created_at', $this->filterDate);
            }
        }

        // 5. Ambil Data
        $pesans = $query->orderBy('created_at', 'asc')->get();

        // 6. === [SOLUSI INTI] PAKSA KONVERSI KE WIB DI SINI ===
        // Sebelum dikirim ke View, kita ubah dulu semua jam pesan ke Asia/Jakarta
        $pesans->transform(function ($pesan) {
            $pesan->created_at = $pesan->created_at->setTimezone('Asia/Jakarta');
            if ($pesan->dibaca_at) {
                $pesan->dibaca_at = \Carbon\Carbon::parse($pesan->dibaca_at)->setTimezone('Asia/Jakarta');
            }
            return $pesan;
        });

        return view('livewire.chat-medis', [
            'pesans' => $pesans
        ]);
    }
}