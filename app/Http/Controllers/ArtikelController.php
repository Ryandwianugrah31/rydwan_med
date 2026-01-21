<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArtikelController extends Controller
{
    /**
     * ==========================================================
     * BAGIAN PUBLIK / PASIEN (Bisa diakses siapa saja/login user)
     * ==========================================================
     */

    // Menampilkan halaman baca artikel
    public function show($id)
    {
        // 1. Ambil artikel yang sedang dibaca
        $artikel = Artikel::with('admin')->findOrFail($id);

        // 2. Ambil artikel lain untuk rekomendasi (INI YANG KURANG TADI)
        // Logic: Ambil 3 artikel terbaru, KECUALI artikel yang sedang dibuka sekarang
        $artikels = Artikel::with('admin')
                    ->where('id', '!=', $id) // Jangan tampilkan artikel yang sama
                    ->latest()
                    ->take(3)
                    ->get();

        // Kirim $artikel (single) DAN $artikels (list) ke view
        return view('artikel.show', compact('artikel', 'artikels'));
    }

    /**
     * ==========================================================
     * BAGIAN ADMIN (Hanya bisa diakses oleh Role Admin)
     * ==========================================================
     */

    // Menampilkan daftar artikel (Sebelumnya: halamanArtikel)
    public function index()
    {
        $profilAdmin = Auth::user()->admin;
        $artikels = Artikel::with('admin')->latest()->paginate(10);
        return view('admin.artikel.index', compact('artikels', 'profilAdmin'));
    }

    // Menampilkan semua artikel untuk pasien (dengan Pagination)
    public function indexPublic()
    {
        // Ambil 9 artikel per halaman
        $artikels = Artikel::with('admin')->latest()->paginate(9); 
        return view('artikel.index_public', compact('artikels'));
    }

    // Menampilkan form tambah artikel (Sebelumnya: formArtikel)
    public function create()
    {
        $profilAdmin = Auth::user()->admin;
        return view('admin.artikel.tambah', compact('profilAdmin'));
    }

    // Menyimpan artikel baru (Sebelumnya: simpanArtikel)
    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|max:255',
            'konten'      => 'required',
            'kategori'    => 'required',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gambar_dua'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gambar_tiga' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload Gambar
        $path1 = $request->file('gambar') ? $request->file('gambar')->store('artikel', 'public') : null;
        $path2 = $request->file('gambar_dua') ? $request->file('gambar_dua')->store('artikel', 'public') : null;
        $path3 = $request->file('gambar_tiga') ? $request->file('gambar_tiga')->store('artikel', 'public') : null;

        // Simpan ke Database
        $artikel = Artikel::create([
            'judul'       => $request->judul,
            'slug'        => Str::slug($request->judul), // Redundan dengan Model tapi aman dibiarkan
            'konten'      => $request->konten,
            'gambar'      => $path1,
            'gambar_dua'  => $path2,
            'gambar_tiga' => $path3,
            'kategori'    => $request->kategori,
            'admin_id'    => Auth::user()->admin->id
        ]);

        // Catat Riwayat Aktivitas
        DB::table('riwayat_aktivitas')->insert([
            'admin_id'   => Auth::user()->admin->id,
            'aktivitas'  => "Menerbitkan artikel: {$artikel->judul}",
            'tipe'       => 'artikel',
            'created_at' => now()
        ]);

        return redirect()->route('admin.artikel')->with('success', 'Artikel berhasil diterbitkan!');
    }
}