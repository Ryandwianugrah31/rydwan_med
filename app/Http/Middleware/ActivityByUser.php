<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Response;

class ActivityByUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Kita set waktu kedaluwarsa 1 menit dari sekarang
            $expiresAt = Carbon::now()->addMinutes(1);
            
            // PENTING: Nama kuncinya harus 'user-is-online-' + ID
            Cache::put('user-is-online-' . Auth::user()->id, true, $expiresAt);
            
            // Opsi Tambahan: Update last_seen di database (opsional, buat jaga-jaga)
            // User::where('id', Auth::user()->id)->update(['last_seen' => now()]);
        }

        return $next($request);
    }
}