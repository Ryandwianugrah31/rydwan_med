<?php

namespace App\Http\Controllers;

use App\Models\ResepObat;
use App\Models\Pasien;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResepObatController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | AREA DOKTER
    |--------------------------------------------------------------------------
    */

    /**
     * 1. MENAMPILKAN FORM TULIS RESEP
     */
    public function create()
    {
        $pasien = Pasien::select('id', 'nama_pasien')
                        ->orderBy('nama_pasien', 'asc')
                        ->get();

        return view('dokter.resep.create', compact('pasien'));
    }

    /**
     * 2. MENYIMPAN RESEP BARU
     */
    public function simpan(Request $request)
    {
        $request->validate([
            'pasien_id'      => 'required|exists:pasien,id', 
            'nama_obat'      => 'required|string|max:255',
            'dosis'          => 'required|string|max:255',
            'catatan_dokter' => 'nullable|string',
        ], [
            'pasien_id.required' => 'Wajib memilih pasien.',
            'pasien_id.exists'   => 'Data pasien tidak ditemukan.',
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'dosis.required'     => 'Dosis/Aturan pakai wajib diisi.',
        ]);

        $dokter = Dokter::where('user_id', Auth::id())->first();

        if (!$dokter) {
            return back()->withErrors(['msg' => 'Profil dokter tidak ditemukan.']);
        }

        ResepObat::create([
            'id_dokter'      => $dokter->id,        
            'id_pasien'      => $request->pasien_id,
            'nama_obat'      => $request->nama_obat,
            'dosis'          => $request->dosis,
            'catatan_dokter' => $request->catatan_dokter,
            'sudah_dibaca'   => false,
        ]);

        return redirect()->route('dokter.resep.riwayat')->with('success', 'Resep obat berhasil dikirim.');
    }

    /**
     * 3. RIWAYAT RESEP (KHUSUS DOKTER)
     */
    public function riwayat(Request $request)
    {
        $dokter = Dokter::where('user_id', Auth::id())->first();

        if (!$dokter) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $query = ResepObat::with('pasien')
                    ->where('id_dokter', $dokter->id); 

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_obat', 'like', '%' . $search . '%')
                  ->orWhere('catatan_dokter', 'like', '%' . $search . '%')
                  ->orWhereHas('pasien', function($subQuery) use ($search) {
                      $subQuery->where('nama_pasien', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        } 

        $sortDirection = $request->get('sort', 'desc');
        $query->orderBy('created_at', in_array($sortDirection, ['asc', 'desc']) ? $sortDirection : 'desc');

        $resep = $query->paginate(10)->withQueryString();

        return view('dokter.resep.index', compact('resep'));
    }

    /**
     * 4. MENGHAPUS RESEP
     */
    public function destroy($id)
    {
        $dokter = Dokter::where('user_id', Auth::id())->first();
        if (!$dokter) return back()->with('error', 'Dokter tidak ditemukan.');

        $resep = ResepObat::where('id', $id)->where('id_dokter', $dokter->id)->first();

        if (!$resep) {
            return back()->with('error', 'Resep tidak ditemukan.');
        }

        $resep->delete();
        return back()->with('success', 'Resep berhasil dihapus.');
    }


    /*
    |--------------------------------------------------------------------------
    | AREA PASIEN (INBOX RESEP)
    |--------------------------------------------------------------------------
    */

    /**
     * Tampilan List Resep Pasien
     */
    public function index()
    {
        $pasien = Pasien::where('user_id', Auth::id())->first();

        if (!$pasien) {
            return redirect()->route('dashboard')->with('error', 'Profil pasien tidak ditemukan.');
        }

        // Pagination tetap 5 agar fitur halaman aktif
        $daftarObat = ResepObat::with('dokter')
            ->where('id_pasien', $pasien->id) 
            ->latest()
            ->paginate(5); 

        return view('pasien.inbox.index', compact('daftarObat'));
    }

    /**
     * Tampilan Detail: Menandai "Telah Dibaca"
     */
    public function show($id)
    {
        $pasien = Pasien::where('user_id', Auth::id())->first();
        if (!$pasien) return redirect()->route('dashboard');

        // Pastikan pasien hanya bisa melihat resep miliknya sendiri
        $resep = ResepObat::with('dokter')
            ->where('id_pasien', $pasien->id)
            ->findOrFail($id);

        // LOGIKA: Jika dibuka, otomatis status jadi dibaca
        if (!$resep->sudah_dibaca) {
            $resep->update(['sudah_dibaca' => true]);
        }

        return view('pasien.inbox.detail', compact('resep'));
    }

    /**
     * Cetak Resep
     */
    public function cetak($id)
    {
        $pasien = Pasien::where('user_id', Auth::id())->first();
        if (!$pasien) return redirect()->route('dashboard');

        $resep = ResepObat::with('dokter')
            ->where('id_pasien', $pasien->id)
            ->findOrFail($id);

        return view('pasien.inbox.cetak', compact('resep'));
    }
}