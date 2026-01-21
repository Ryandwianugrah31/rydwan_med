<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    /**
     * 1. MENAMPILKAN HALAMAN DAFTAR NOTIFIKASI
     */
    public function index()
    {
        // Langsung query ke model Notifikasi
        $semuaNotifikasi = Notifikasi::where('user_id', Auth::id())
                                ->latest()
                                ->paginate(10);

        return view('pasien.notifikasi.index', compact('semuaNotifikasi'));
    }

    /**
     * 2. FUNGSI SAAT NOTIFIKASI DIKLIK (Mark as Read & Redirect)
     */
    public function buka($id)
    {
        $notif = Notifikasi::where('user_id', Auth::id())->findOrFail($id);
        
        // Tandai sebagai sudah dibaca
        $notif->update(['is_read' => 1]);

        // LOGIKA REDIRECT OP: Sesuaikan dengan route di header Anda
        if ($notif->tipe == 'chat') {
            return redirect()->route('chat.index'); // Sesuaikan dengan header: chat.index
        } elseif ($notif->tipe == 'obat') {
            return redirect()->route('resep.inbox'); // Sesuaikan dengan header: resep.inbox
        } elseif ($notif->tipe == 'info') {
            return redirect()->route('pasien.riwayat-medis'); // Jika rekam medis
        }

        return redirect()->route('notif.index');
    }

    /**
     * 3. MENANDAI SEMUA SEBAGAI DIBACA
     */
    public function bacaSemua()
    {
        Notifikasi::where('user_id', Auth::id()) 
                  ->where('is_read', 0)
                  ->update(['is_read' => 1]);

        return back()->with('success', 'Semua notifikasi berhasil ditandai telah dibaca');
    }
}