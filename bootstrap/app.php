<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request; // Pastikan ini di-import untuk logika redirect
use App\Http\Middleware\ActivityByUser; 

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // --- LOGIKA PENGALIHAN TAMU (GUEST) ---
        // Ini agar jika akses area dokter, mentalnya ke login dokter, bukan pasien
        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('portal-dokter*') || $request->is('dokter*')) {
                return route('login.dokter');
            }
            return route('login');
        });

        // --- MIDDLEWARE AKTIVITAS USER (DIJAGA TETAP ADA) ---
        $middleware->appendToGroup('web', ActivityByUser::class);

        // --- DAFTARKAN ALIAS ROLE ---
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
        
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();