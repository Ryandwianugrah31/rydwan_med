<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;

class PasienController extends Controller
{
    /**
     * Tampilkan semua data pasien
     */
    public function index()
    {
        $pasien = Pasien::orderBy('nama_pasien', 'asc')->get(); // lebih rapi urut nama
        return view('pasien.index', compact('pasien'));
    }

    /**
     * Form tambah pasien
     */
    public function create()
    {
        return view('pasien.create');
    }

    /**
     * Simpan data pasien
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien'              => 'required|string|max:100',
            'tanggal_lahir'     => 'required|date',
            'tinggi_badan'      => 'required|numeric|min:1',
            'berat_badan'       => 'required|numeric|min:1',
            'alergi_obat'       => 'nullable|string',
            'riwayat_penyakit'  => 'nullable|string',
        ]);

        Pasien::create($validated);

        return redirect()->route('pasien.index')->with('success','Data pasien berhasil ditambahkan!');
    }

    /**
     * Detail pasien
     */
    public function show($id)
    {
        $pasien = Pasien::findOrFail($id);
        return view('pasien.show', compact('pasien'));
    }

    /**
     * Form edit
     */
    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);
        return view('pasien.edit', compact('pasien'));
    }

    /**
     * Update data pasien
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_pasien'              => 'required|string|max:100',
            'tanggal_lahir'     => 'required|date',
            'tinggi_badan'      => 'required|numeric|min:1',
            'berat_badan'       => 'required|numeric|min:1',
            'alergi_obat'       => 'nullable|string',
            'riwayat_penyakit'  => 'nullable|string',
        ]);

        $pasien = Pasien::findOrFail($id);
        $pasien->update($validated);

        return redirect()->route('pasien.index')->with('success','Data pasien berhasil diperbarui!');
    }

    /**
     * Hapus data pasien
     */
    public function destroy($id)
    {
        Pasien::findOrFail($id)->delete();
        return redirect()->route('pasien.index')->with('success','Data pasien berhasil dihapus!');
    }
}
