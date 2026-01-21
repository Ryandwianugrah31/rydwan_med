<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();

    $role = strtolower(trim(Auth::user()->role));

    // JIKA BUKAN PASIEN (MISAL DOKTER NYASAR KE SINI)
    if ($role !== 'pasien') {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Akses ditolak! Akun Anda terdeteksi sebagai ' . ucfirst($role) . '. Silakan login dengan portal dokter.'
            ]);
    }

    $request->session()->regenerate();
    return redirect()->intended(route('dashboard', absolute: false));
}

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}