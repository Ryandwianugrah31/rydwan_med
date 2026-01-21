<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. JIKA USER BELUM LOGIN
        if (!Auth::check()) {
            // Jika mencoba akses area dokter, arahkan ke login khusus dokter
            if ($request->is('portal-dokter*') || $request->is('dokter*') || $request->is('pasien-manage*')) {
                return redirect()->route('login.dokter');
            }
            
            // Area lainnya diarahkan ke login umum (pasien/admin)
            return redirect()->route('login');
        }

        // 2. IDENTIFIKASI ROLE
        $userRole = strtolower(trim(Auth::user()->role));
        $requiredRole = strtolower(trim($role));

        // 3. JIKA ROLE TIDAK SESUAI
        if ($userRole !== $requiredRole) {
            return $this->forceLogout($request, $requiredRole, 'Akses ditolak! Role Anda tidak memiliki izin untuk halaman ini.');
        }

        // 4. PROTEKSI KHUSUS DOKTER (Cek Status Verifikasi SIP)
        if ($userRole === 'dokter') {
            $dataDokter = \App\Models\Dokter::where('user_id', Auth::id())->first();

            // Jika status bukan 'disetujui', tendang keluar
            if (!$dataDokter || $dataDokter->status_verifikasi !== 'disetujui') {
                $pesan = ($dataDokter && $dataDokter->status_verifikasi === 'pending')
                    ? 'Akun Anda masih dalam antrean verifikasi Admin. Silakan hubungi admin jika butuh bantuan.'
                    : 'Maaf, akun dokter Anda tidak aktif atau ditolak. Silakan hubungi bagian IT/Admin.';
                
                return $this->forceLogout($request, 'dokter', $pesan);
            }
        }

        // Jika semua lolos, lanjutkan ke request berikutnya
        return $next($request);
    }

    /**
     * Fungsi Helper untuk membersihkan session dan logout secara paksa.
     */
    private function forceLogout($request, $targetRole, $message)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Arahkan ke halaman login yang relevan berdasarkan target route
        if ($targetRole === 'dokter') {
            return redirect()->route('login.dokter')->withErrors(['email' => $message]);
        }
        
        return redirect()->route('login')->withErrors(['email' => $message]);
    }
}