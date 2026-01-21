<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\User;
use App\Models\CatatanMedis; // Pastikan Model Catatan Medis Anda di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DokterController extends Controller
{
    /**
     * Dashboard Utama Dokter
     */
    public function index(Request $request)
    {
        // Mendapatkan profil dokter yang sedang login
        $user = Auth::user();
        $dokter = $user->dokter;
        
        $search = $request->input('search');

        // LOGIKA BARU: Hanya dokter yang mengirim laporan yang bisa melihat data pasien tersebut
        // Kita asumsikan ada tabel 'catatan_medis' yang menghubungkan dokter dan pasien
        $pasien = User::where('role', 'pasien')
            ->whereHas('catatanMedis', function($query) use ($dokter) {
                $query->where('dokter_id', $dokter->id);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->paginate(10)
            ->withQueryString();

        return view('dokter.index', compact('pasien', 'dokter'));
    }

    public function create()
    {
        return view('dokter.create');
    }

    /**
     * Proses Simpan Data Dokter Baru
     */
    public function store(Request $request)
    {
        // 1. Validasi ketat
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'spesialis' => 'required',
        ]);

        try {
            DB::beginTransaction();

            // 2. Simpan ke tabel USERS
            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => 'dokter',
                'is_active' => true, // Memastikan dokter langsung aktif
            ]);

            // 3. Simpan ke tabel DOKTER
            Dokter::create([
                'user_id'   => $user->id,
                'nama'      => $request->nama,
                'email'     => $request->email,
                'spesialis' => $request->spesialis,
                'no_telp'   => $request->no_telp,
                'alamat'    => $request->alamat,
                'status_verifikasi' => 'pending', // Default saat mendaftar
            ]);

            DB::commit();
            return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $dokter = Dokter::findOrFail($id);
        return view('dokter.edit', compact('dokter'));
    }

    public function update(Request $request, $id)
    {
        $dokter = Dokter::findOrFail($id);
        
        // Update data dokter
        $dokter->update($request->all());

        // Juga update nama di tabel User jika berubah
        if ($request->has('nama')) {
            $dokter->user->update(['name' => $request->nama]);
        }

        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil diupdate');
    }

    public function destroy($id)
    {
        $dokter = Dokter::findOrFail($id);
        $user = $dokter->user;

        // Hapus keduanya (Dokter & User)
        $dokter->delete();
        if ($user) $user->delete();

        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil dihapus');
    }
}