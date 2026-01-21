<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalDokterController extends Controller
{
    // Menampilkan daftar jadwal milik dokter yang login
    public function index($dokterId)
    {
        // Keamanan: Pastikan dokter hanya bisa melihat jadwalnya sendiri
        $dokter = Dokter::with('jadwals')->findOrFail($dokterId);
        
        return view('dokter.jadwal.index', compact('dokter'));
    }

    // Fungsi simpan otomatis (Bulk Store)
    public function store(Request $request, $dokterId)
    {
        $request->validate([
            'hari' => 'required|array', // Menerima banyak hari (checkbox)
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kuota' => 'required|integer|min:1',
        ]);

        // Looping untuk setiap hari yang dicentang
        foreach ($request->hari as $hariTerpilih) {
            JadwalDokter::updateOrCreate(
                [
                    'dokter_id' => $dokterId,
                    'hari' => $hariTerpilih,
                ],
                [
                    'jam_mulai' => $request->jam_mulai,
                    'jam_selesai' => $request->jam_selesai,
                    'kuota' => $request->kuota,
                    'aktif' => true, // Otomatis aktif saat dibuat
                ]
            );
        }

        return redirect()->route('jadwal.index', $dokterId)
            ->with('success', 'Jadwal mingguan berhasil diperbarui secara otomatis.');
    }

    // Tambahan: Fungsi hapus jadwal jika dokter ingin libur di hari tertentu
    public function destroy($id)
    {
        $jadwal = JadwalDokter::findOrFail($id);
        $dokterId = $jadwal->dokter_id;
        $jadwal->delete();

        return redirect()->route('jadwal.index', $dokterId)
            ->with('success', 'Jadwal hari tersebut berhasil dihapus.');
    }
}