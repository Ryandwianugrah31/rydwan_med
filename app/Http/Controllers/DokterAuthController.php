<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class DokterAuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login-dokter');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $role = strtolower(trim($user->role));

            // 1. JIKA BUKAN DOKTER
            if ($role !== 'dokter') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login.dokter')
                    ->withErrors([
                        'email' => 'Akses ditolak! Akun Anda terdeteksi sebagai ' . ucfirst($role) . '. Silakan login melalui portal yang sesuai.'
                    ]);
            }

            // 2. CEK STATUS VERIFIKASI (Logika Tabel 'dokter' tanpa s)
            $dataDokter = Dokter::where('user_id', $user->id)->first();
            
            if ($dataDokter && $dataDokter->status_verifikasi !== 'disetujui') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $pesan = $dataDokter->status_verifikasi === 'pending' 
                    ? 'Akun Anda sedang dalam proses verifikasi SIP oleh Admin. Mohon tunggu informasi selanjutnya.' 
                    : 'Maaf, pendaftaran Anda ditolak atau dinonaktifkan. Silakan hubungi Admin MedisCore.';

                return redirect()->route('login.dokter')->withErrors(['email' => $pesan]);
            }

            $request->session()->regenerate();
            return redirect()->route('dokter.index');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function create()
    {
        return view('auth.register-dokter');
    }

    public function store(Request $request)
    {
        // Validasi yang diperbaiki namanya tanpa menghapus aturan aslinya
        $request->validate([
            'nama'      => 'required|string|max:255',
            'no_telp'   => 'required|string|max:15',
            'spesialis' => 'required|string',
            'nomor_sip' => 'required|string|unique:dokter,nomor_sip', // Sesuai tabel 'dokter' kamu
            'file_sip'  => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048', 
            'email'     => 'required|email|unique:users,email', // DIPERBAIKI ke 'users' bawaan Laravel
            'password'  => ['required', 'confirmed', Password::defaults()],
        ]);

        $path = null; // Inisialisasi awal untuk try-catch

        try {
            return DB::transaction(function () use ($request, &$path) {
                // 1. Handle Upload File SIP (Logika tetap sama)
                if ($request->hasFile('file_sip')) {
                    $path = $request->file('file_sip')->store('dokumen_sip', 'public');
                }

                // 2. Buat User di tabel 'users'
                $user = User::create([
                    'name'     => $request->nama, 
                    'email'    => $request->email,
                    'password' => Hash::make($request->password),
                    'role'     => 'dokter',
                ]);

                // 3. Buat Data Detail di tabel 'dokter'
                Dokter::create([
                    'user_id'           => $user->id,
                    'nama'              => $request->nama,
                    'email'             => $request->email,
                    'no_telp'           => $request->no_telp,
                    'spesialis'         => $request->spesialis,
                    'nomor_sip'         => $request->nomor_sip,
                    'file_sip'          => $path, 
                    'status_verifikasi' => 'pending', 
                    'alamat'            => '-', 
                ]);

                return redirect()->route('login.dokter')
                    ->with('success', 'Pendaftaran Berhasil! Dokumen SIP Anda telah diterima dan akan diperiksa oleh Admin.');
            });
        } catch (\Exception $e) {
            // Logika penghapusan file jika transaksi DB gagal (Logika tetap aman)
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            return back()->withInput()->withErrors(['email' => 'Gagal mendaftar: ' . $e->getMessage()]);
        }
    }
}