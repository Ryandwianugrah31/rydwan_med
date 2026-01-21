<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\ResepObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RekamMedisController extends Controller
{
    /**
     * Helper untuk validasi profil dokter agar tidak berulang-ulang
     */
    private function getDokterProfile()
    {
        $dokter = Auth::user()->dokter;
        if (!$dokter) {
            abort(403, 'Profil Dokter tidak ditemukan. Anda harus terdaftar di tabel dokter untuk mengakses fitur ini.');
        }
        return $dokter;
    }

    /**
     * FITUR PASIEN: Menampilkan riwayat medis khusus untuk PASIEN
     * Ini TIDAK mengganggu logika dokter sama sekali.
     */
    public function riwayatPasien()
    {
        // 1. Ambil data profil pasien berdasarkan user yang login
        $pasien = Pasien::where('user_id', Auth::id())->first();

        if (!$pasien) {
            return redirect()->route('pasien.index')->with('error', 'Profil kesehatan Anda belum lengkap.');
        }

        // 2. Ambil semua rekam medis milik pasien ini (Berdasarkan pasien_id)
        $rekamMedis = RekamMedis::where('pasien_id', $pasien->id)
                    ->with('dokter') 
                    ->latest()
                    ->get();

        // 3. Arahkan ke folder resources/views/pasien/riwayat.blade.php
        return view('pasien.riwayat', compact('rekamMedis', 'pasien'));
    }

    /**
     * LOGIKA DOKTER MULAI DARI SINI (TIDAK BERUBAH)
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $sort = $request->sort;
        
        $dokter = $this->getDokterProfile();
        $dokterId = $dokter->id;

        $query = RekamMedis::with('pasien')->where('dokter_id', $dokterId);

        if ($search) {
            $query->whereHas('pasien', function($q) use ($search) {
                $q->where('nama_pasien', 'like', "%$search%");
            });
        }

        if ($sort == 'terlama') {
            $query->oldest();
        } elseif ($sort == 'a-z') {
            $query->join('pasien', 'rekam_medis.pasien_id', '=', 'pasien.id')
                  ->orderBy('pasien.nama_pasien', 'asc')
                  ->select('rekam_medis.*'); 
        } else {
            $query->latest();
        }

        $rekamMedis = $query->paginate(12)->withQueryString();

        return view('Rekam_Medis.index', compact('rekamMedis'));
    }

    public function create()
    {
        $this->getDokterProfile();
        $pasiens = Pasien::all();
        return view('rekam_medis.create', compact('pasiens'));
    }

    public function store(Request $request)
{
    $request->validate([
        'pasien_id'   => 'required|exists:pasien,id', 
        'tgl_periksa' => 'required|date',
        'keluhan'     => 'required|string',
        'diagnosa'    => 'required|string',
        'resep'       => 'required|string', 
        'alergi'      => 'nullable|string',
    ]);

    $dokter = $this->getDokterProfile(); // Mengambil data dari tabel 'dokter'

    DB::transaction(function () use ($request, $dokter) {
        $pasien = Pasien::findOrFail($request->pasien_id);

        // 1. Simpan Rekam Medis (Memicu RekamMedisObserver)
        $rekamMedis = new RekamMedis();
        $rekamMedis->pasien_id   = $request->pasien_id;
        $rekamMedis->dokter_id   = $dokter->id; // ID Tabel Dokter
        $rekamMedis->tgl_periksa = $request->tgl_periksa;
        $rekamMedis->keluhan     = $request->keluhan;
        $rekamMedis->diagnosa    = $request->diagnosa;
        $rekamMedis->resep       = $request->resep;
        $rekamMedis->save();

        if ($request->filled('alergi')) {
            $pasien->update(['alergi_obat' => $request->alergi]);
        }

        // 2. Simpan Resep Obat (Memicu ResepObatObserver)
        // Pastikan menggunakan id_dokter dari tabel dokter, bukan Auth::id()
        ResepObat::create([
            'id_pasien'      => $pasien->id, 
            'id_dokter'      => $dokter->id, // PERBAIKAN: Gunakan ID Dokter agar terdata
            'nama_obat'      => 'Resep Pemeriksaan: ' . $request->tgl_periksa,
            'dosis'          => $request->resep,
            'catatan_dokter' => 'Diagnosa: ' . $request->diagnosa,
            'sudah_dibaca'   => false,
        ]);
    });

    return redirect()->route('rekam-medis.index')
        ->with('success', 'Rekam medis berhasil disimpan dan resep otomatis dikirim ke Pasien.');
}

    public function show($id)
    {
        $dokter = $this->getDokterProfile();
        $rm = RekamMedis::with(['pasien', 'dokter'])
            ->where('dokter_id', $dokter->id)
            ->findOrFail($id);
        return view('rekam_medis.show', compact('rm'));
    }

    public function edit($id)
    {
        $dokter = $this->getDokterProfile();
        $rm = RekamMedis::where('dokter_id', $dokter->id)->findOrFail($id);
        $pasiens = Pasien::all(); 
        return view('rekam_medis.edit', compact('rm', 'pasiens'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tgl_periksa' => 'required|date',
            'keluhan'     => 'required|string',
            'diagnosa'    => 'required|string',
            'resep'       => 'required|string',
        ]);

        $dokter = $this->getDokterProfile();
        $rm = RekamMedis::where('dokter_id', $dokter->id)->findOrFail($id);
        $rm->update($request->all());

        return redirect()->route('rekam-medis.index')
            ->with('success', 'Data rekam medis berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dokter = $this->getDokterProfile();
        $rm = RekamMedis::where('dokter_id', $dokter->id)->findOrFail($id);
        $rm->delete();
        return redirect()->route('rekam-medis.index')
            ->with('success', 'Data rekam medis berhasil dihapus.');
    }

    public function print($id)
    {
        $dokter = $this->getDokterProfile();
        $rm = RekamMedis::with(['pasien', 'dokter'])
            ->where('dokter_id', $dokter->id)
            ->findOrFail($id);
        return view('rekam_medis.print', compact('rm'));
    }
}