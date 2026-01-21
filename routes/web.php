<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request; 
use App\Http\Middleware\RoleMiddleware;

// --- IMPORT CONTROLLER ---
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\DokterAuthController;
use App\Http\Controllers\JadwalDokterController;
use App\Http\Controllers\RekamMedisController;
use App\Http\Controllers\ResepObatController;
use App\Http\Controllers\NotifikasiController;
// [BARU] Import Controller Artikel agar tidak error saat dipanggil
use App\Http\Controllers\ArtikelController;

// --- IMPORT LIVEWIRE ---
use App\Livewire\CariDokter;
use App\Livewire\ChatMedis;
use App\Livewire\DaftarChat;

/*
|--------------------------------------------------------------------------
| 1. HALAMAN PUBLIK & GUEST
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    // Login & Register Dokter
    Route::get('/login/dokter', [DokterAuthController::class, 'loginForm'])->name('login.dokter');
    Route::post('/login/dokter', [DokterAuthController::class, 'login'])->name('login.dokter.store');
    Route::get('/register/dokter', [DokterAuthController::class, 'create'])->name('register.dokter');
    Route::post('/register/dokter', [DokterAuthController::class, 'store'])->name('register.dokter.store');

    // Login Admin
    Route::get('/login/admin', [AdminController::class, 'loginForm'])->name('login.admin');
    Route::post('/login/admin', [AdminController::class, 'prosesLogin'])->name('login.admin.store');
});

/*
|--------------------------------------------------------------------------
| 2. DASHBOARD REDIRECTOR
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function (Request $request) {
    if (!Auth::check()) {
        if ($request->is('portal-admin*') || $request->is('admin*')) {
            return redirect()->route('login.admin');
        }
        if ($request->is('portal-dokter*') || $request->is('dokter*')) {
            return redirect()->route('login.dokter');
        }
        return redirect()->route('login');
    }

    $role = strtolower(trim(Auth::user()->role));

    if ($role === 'admin') {
        return redirect()->route('admin.index');
    } elseif ($role === 'dokter') {
        return redirect()->route('dokter.index');
    } elseif ($role === 'pasien') {
        return redirect()->route('pasien.index');
    }

    Auth::logout();
    return redirect('/login')->withErrors(['email' => 'Akses ditolak: Role tidak valid.']);
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| 3. AREA TER-AUTENTIKASI (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /* --- PROFILE UMUM --- */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /* --- FITUR CHAT (SEMUA ROLE) --- */
    Route::get('/inbox', DaftarChat::class)->name('chat.index');
    Route::get('/chat/{id}', ChatMedis::class)->name('chat.detail');

    /* --- FITUR NOTIFIKASI --- */
    Route::prefix('notifikasi')->name('notif.')->group(function() {
        Route::get('/', [NotifikasiController::class, 'index'])->name('index');
        Route::get('/buka/{id}', [NotifikasiController::class, 'buka'])->name('buka');
        Route::post('/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('bacaSemua');
    });

    /* * [BARU] FITUR BACA ARTIKEL 
     * Menambahkan route ini agar tombol "Baca" di dashboard pasien berfungsi 
     */
    Route::get('/artikel/baca/{id}', [ArtikelController::class, 'show'])->name('artikel.show');
    Route::get('/jurnal-kesehatan', [ArtikelController::class, 'indexPublic'])->name('artikel.index_public');

    /*
    |==================================================
    | A. AREA KHUSUS ADMIN
    |==================================================
    */
    Route::middleware([RoleMiddleware::class . ':admin'])->group(function () {
        Route::get('/portal-admin', [AdminController::class, 'index'])->name('admin.index');
        
        // Verifikasi SIP Dokter
        Route::get('/admin/verifikasi-sip', [AdminController::class, 'halamanVerifikasi'])->name('admin.verifikasi');
        Route::patch('/admin/verifikasi-setujui/{id}', [AdminController::class, 'setujui'])->name('admin.setujui');
        Route::patch('/admin/verifikasi-tolak/{id}', [AdminController::class, 'tolak'])->name('admin.tolak');

        // Manajemen Artikel
        // Manajemen Artikel (UPDATE KE ARTIKEL CONTROLLER)
        Route::get('/admin/artikel', [ArtikelController::class, 'index'])->name('admin.artikel');
        Route::get('/admin/artikel/tambah', [ArtikelController::class, 'create'])->name('admin.artikel.tambah');
        Route::post('/admin/artikel/simpan', [ArtikelController::class, 'store'])->name('admin.artikel.simpan');

        // Manajemen User
        Route::get('/admin/kelola-dokter', [AdminController::class, 'kelolaDokter'])->name('admin.kelola.dokter');
        Route::get('/admin/kelola-pasien', [AdminController::class, 'kelolaPasien'])->name('admin.kelola.pasien');
        Route::patch('/admin/user/toggle/{id}', [AdminController::class, 'toggleUserStatus'])->name('admin.user.toggle');

        // Riwayat
        Route::get('/admin/riwayat', [AdminController::class, 'halamanRiwayat'])->name('admin.riwayat');
    });

    /*
    |==================================================
    | B. AREA KHUSUS DOKTER
    |==================================================
    */
    Route::middleware([RoleMiddleware::class . ':dokter'])->group(function () {
        Route::get('/portal-dokter', [DokterController::class, 'index'])->name('dokter.index');
        
        Route::resource('pasien-manage', PasienController::class)->names('pasien-manage');
        Route::resource('dokter-manage', DokterController::class)->names('dokter-manage');

        Route::prefix('dokter-jadwal/{dokterId}')->group(function () {
            Route::get('/', [JadwalDokterController::class, 'index'])->name('jadwal.index');
            Route::post('/', [JadwalDokterController::class, 'store'])->name('jadwal.store');
        });

        Route::get('/rekam-medis/print/{id}', [RekamMedisController::class, 'print'])->name('rekam-medis.print');
        Route::resource('rekam-medis', RekamMedisController::class);

        Route::get('/dokter/riwayat-resep', [ResepObatController::class, 'riwayat'])->name('dokter.resep.riwayat');
        Route::get('/dokter/resep/buat', [ResepObatController::class, 'create'])->name('resep.create'); 
        Route::post('/dokter/resep/simpan', [ResepObatController::class, 'simpan'])->name('resep.simpan');
        Route::delete('/dokter/resep/{id}', [ResepObatController::class, 'destroy'])->name('dokter.resep.destroy');
    });

    /*
    |==================================================
    | C. AREA KHUSUS PASIEN
    |==================================================
    */
    Route::middleware([RoleMiddleware::class . ':pasien'])->group(function () {
        
        // DASHBOARD PASIEN
        Route::get('/portal-pasien', function () {
            // 1. Cek Data Pasien
            $pasien = \App\Models\Pasien::where('user_id', Auth::id())->first();
            
            if (!$pasien) {
                return redirect()->route('profile.edit')->with('info', 'Silakan lengkapi profil kesehatan Anda.');
            }

            // 2. Ambil Artikel (Batasi 6 biar rapi di grid)
            $artikel = \App\Models\Artikel::latest()->take(3)->get(); 

            // 3. Logika Sapaan Berdasarkan Waktu
            $hour = now()->hour;
            $sapaan = match (true) {
                $hour >= 0 && $hour < 11 => 'Selamat Pagi',
                $hour >= 11 && $hour < 15 => 'Selamat Siang',
                $hour >= 15 && $hour < 18 => 'Selamat Sore',
                default => 'Selamat Malam',
            };

            return view('pasien.index', compact('pasien', 'artikel', 'sapaan'));
        })->name('pasien.index'); 

        // Fitur Pasien Lainnya
        Route::get('/konsultasi/cari-dokter', CariDokter::class)->name('pasien.cari-dokter');
        Route::get('/riwayat-kesehatan-saya', [RekamMedisController::class, 'riwayatPasien'])->name('pasien.riwayat-medis');
        
        Route::get('/inbox-obat', [ResepObatController::class, 'index'])->name('resep.inbox');
        Route::get('/resep-obat/{id}/detail', [ResepObatController::class, 'show'])->name('resep.show');
        Route::get('/resep-obat/{id}/cetak', [ResepObatController::class, 'cetak'])->name('resep.cetak');
        Route::patch('/resep-obat/{id}/dibaca', [ResepObatController::class, 'tandaiDibaca'])->name('resep.dibaca');
    });

});

require __DIR__ . '/auth.php';