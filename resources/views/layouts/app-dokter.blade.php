<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MediCare') }} - Portal Dokter</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 
                            500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 
                            800: '#1e40af', 900: '#1e3a8a',
                        },
                        medical: {
                            light: '#e0f2fe',    // Light Sky
                            accent: '#0ea5e9',   // Cyan Bright
                            success: '#10b981',  // Green
                            warning: '#f59e0b',  // Orange
                            danger: '#ef4444',   // Red
                        }
                    },
                    animation: {
                        'blob': 'blob 7s infinite',
                        'fade-in': 'fadeIn 0.5s ease-out',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
    </style>
    @livewireScripts
</head>

<body class="bg-slate-50 font-sans text-slate-800 antialiased selection:bg-medical-accent selection:text-white flex flex-col min-h-screen relative overflow-x-hidden">

    {{-- Background Blobs --}}
    <div class="fixed inset-0 -z-10 pointer-events-none overflow-hidden">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary-200 rounded-full mix-blend-multiply filter blur-[100px] opacity-30 animate-blob"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-medical-accent rounded-full mix-blend-multiply filter blur-[100px] opacity-30 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-1/3 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-[100px] opacity-30 animate-blob animation-delay-4000"></div>
    </div>

    {{-- INCLUDE HEADER DOKTER --}}
    <div class="relative z-50">
        @include('layouts.header-dokter')
    </div>

    @if (isset($header))
        <header class="bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-100 relative z-40 mt-20 lg:mt-24">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endif

    <main class="flex-grow pt-6 pb-12 relative z-10 animate-fade-in px-4 max-w-7xl mx-auto w-full">
        
        @if(session('status'))
            <div x-data="{ show: true }" x-show="show" x-transition.duration.500ms
                 class="mb-8">
                <div class="glass border-l-4 border-medical-success text-slate-700 px-6 py-4 rounded-r-xl shadow-lg flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="bg-medical-success/20 p-2 rounded-full text-medical-success">
                            <i class="fa-solid fa-check text-lg"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-medical-success uppercase tracking-wider">Berhasil</p>
                            <p class="text-sm">{{ session('status') }}</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-slate-400 hover:text-slate-600 transition">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        @endif

        {{ $slot }}
        
    </main>

    {{-- INCLUDE FOOTER DOKTER --}}
    <div class="relative z-50">
        @include('layouts.footer-dokter')
    </div>

    @stack('scripts')
    @livewireScripts
</body>
</html>