<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Admin;
use App\Models\User;
// use App\Models\Artikel; // HAPUS ATAU BIARKAN JIKA DIPERLUKAN UNTUK DASHBOARD COUNT
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Form Login Khusus Admin
    public function loginForm()
    {
        return view('auth.login-admin');
    }

    // Proses Login Admin
    public function prosesLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role === 'admin') {
                if (!$user->is_active) {
                    Auth::logout();
                    return back()->withErrors(['email' => 'Akun administrator Anda telah dinonaktifkan.']);
                }

                $request->session()->regenerate();
                
                if ($user->admin) {
                    $user->admin->update(['terakhir_aktif' => now()]);
                }
                
                return redirect()->intended('/portal-admin');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Akses ditolak. Akun ini bukan administrator.']);
        }

        return back()->withErrors(['email' => 'Email atau password tidak terdaftar.']);
    }

    // Dashboard Utama Admin
    public function index()
    {
        $profilAdmin = Auth::user()->admin;

        $totalDokter = Dokter::where('status_verifikasi', 'disetujui')->count();
        $totalPasien = User::where('role', 'pasien')->count();
        $dokterPendingCount = Dokter::where('status_verifikasi', 'pending')->count();
        
        return view('admin.index', compact(
            'totalDokter', 
            'totalPasien', 
            'profilAdmin', 
            'dokterPendingCount'
        ));
    }

    /**
     * Halaman Verifikasi SIP
     */
    public function halamanVerifikasi(Request $request)
    {
        $profilAdmin = Auth::user()->admin;
        $search = $request->input('search');

        $calonDokter = Dokter::when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('nomor_sip', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("FIELD(status_verifikasi, 'pending', 'disetujui', 'ditolak') ASC")
            ->orderBy('updated_at', 'desc')
            ->paginate(15)
            ->withQueryString();
        
        return view('admin.verifikasi', compact('calonDokter', 'profilAdmin'));
    }

    public function setujui($id)
    {
        try {
            $dokter = Dokter::findOrFail($id);
            $dokter->update(['status_verifikasi' => 'disetujui']);

            DB::table('riwayat_aktivitas')->insert([
                'admin_id' => Auth::user()->admin->id,
                'aktivitas' => "Menyetujui verifikasi dokter: {$dokter->nama}",
                'tipe' => 'verifikasi',
                'created_at' => now()
            ]);

            return back()->with('success', "Otorisasi Berhasil! SIP Dokter {$dokter->nama} kini telah aktif.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal melakukan verifikasi.']);
        }
    }

    public function tolak($id)
    {
        try {
            $dokter = Dokter::findOrFail($id);
            $dokter->update(['status_verifikasi' => 'ditolak']);

            DB::table('riwayat_aktivitas')->insert([
                'admin_id' => Auth::user()->admin->id,
                'aktivitas' => "Menolak verifikasi dokter: {$dokter->nama}",
                'tipe' => 'verifikasi',
                'created_at' => now()
            ]);

            return back()->with('info', "Pendaftaran dokter {$dokter->nama} telah ditolak.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menolak data.']);
        }
    }

    // --- FUNGSI ARTIKEL SUDAH DIHAPUS DARI SINI DAN PINDAH KE ArtikelController ---

    /**
     * FITUR: MODERASI USER
     */
    public function kelolaDokter(Request $request)
    {
        $profilAdmin = Auth::user()->admin;
        $search = $request->input('search');

        $dokters = Dokter::with('user')
            ->where('status_verifikasi', 'disetujui')
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('spesialis', 'like', "%{$search}%")
                      ->orWhere('nomor_sip', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.dokter', compact('dokters', 'profilAdmin'));
    }

    public function kelolaPasien(Request $request)
    {
        $profilAdmin = Auth::user()->admin;
        $search = $request->input('search');

        $pasiens = User::where('role', 'pasien')
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.pasien', compact('pasiens', 'profilAdmin'));
    }

    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        $statusLabel = $user->is_active ? 'Mengaktifkan' : 'Memblokir (Ban)';

        DB::table('riwayat_aktivitas')->insert([
            'admin_id' => Auth::user()->admin->id,
            'aktivitas' => "{$statusLabel} akun: {$user->email} (Role: {$user->role})",
            'tipe' => 'moderasi',
            'created_at' => now()
        ]);

        return back()->with('success', "Status akun {$user->email} berhasil diperbarui.");
    }

    /**
     * FITUR: RIWAYAT AKTIVITAS
     */
    public function halamanRiwayat()
    {
        $profilAdmin = Auth::user()->admin;
        $riwayat = DB::table('riwayat_aktivitas')
            ->join('admin', 'riwayat_aktivitas.admin_id', '=', 'admin.id')
            ->select('riwayat_aktivitas.*', 'admin.nama_lengkap as nama_admin') 
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.riwayat', compact('riwayat', 'profilAdmin'));
    }
}