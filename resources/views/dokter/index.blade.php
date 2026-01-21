<x-app-dokter-layout>
    {{-- 1. ASSETS & CUSTOM CONFIG --}}
    @push('scripts')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        primary: { DEFAULT: '#0f766e', 50:'#f0fdfa', 500:'#14b8a6', 600:'#0d9488', 900: '#134e4a' }, 
                        dark: { 800: '#1e293b', 900: '#0f172a' }
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(0, 0, 0, 0.05)',
                        'glow': '0 0 40px -10px rgba(20, 184, 166, 0.3)',
                        'card': '0 10px 40px -10px rgba(0,0,0,0.05)',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'shine': 'shine 1.5s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        shine: {
                            '0%': { left: '-100%' },
                            '100%': { left: '100%' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #f8fafc; }
        .bento-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 2rem;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .bento-card:hover { transform: translateY(-4px) scale(1.005); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.08); }
        .bg-noise { background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.05'/%3E%3C/svg%3E"); }
    </style>
    @endpush

    <div class="min-h-screen relative font-sans text-slate-600 pb-20 selection:bg-teal-100 selection:text-teal-900">
        {{-- Background Blobs --}}
        <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
            <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-teal-100/40 rounded-full blur-[100px] translate-x-1/3 -translate-y-1/3"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-100/40 rounded-full blur-[100px] -translate-x-1/3 translate-y-1/3"></div>
            <div class="absolute inset-0 bg-noise opacity-30"></div>
        </div>

        {{-- HEADER SECTION --}}
        <div class="max-w-7xl mx-auto px-6 pt-24 pb-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white border border-slate-200 shadow-sm mb-4">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Portal Dokter Aktif</span>
                    </div>
                    
                    @php
                        $hour = now()->hour;
                        $sapaan = match (true) {
                            $hour >= 0 && $hour < 11 => 'Selamat Pagi',
                            $hour >= 11 && $hour < 15 => 'Selamat Siang',
                            $hour >= 15 && $hour < 18 => 'Selamat Sore',
                            default => 'Selamat Malam',
                        };
                    @endphp
                    
                    <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        {{ $sapaan }},<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-600 to-emerald-500">dr. {{ $dokter->nama }}</span>
                    </h1>
                    <p class="mt-2 text-slate-500 font-medium">Siap memberikan pelayanan terbaik hari ini?</p>
                </div>
                
                <div class="flex items-center gap-4">
                     <div class="text-right hidden md:block">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ now()->translatedFormat('l') }}</p>
                        <p class="text-xl font-bold text-slate-800">{{ now()->translatedFormat('d F Y') }}</p>
                     </div>
                     <div class="w-14 h-14 bg-white rounded-2xl shadow-soft flex items-center justify-center border border-slate-100">
                         <i class="fa-regular fa-calendar-check text-2xl text-teal-600"></i>
                     </div>
                </div>
            </div>
        </div>

        {{-- MAIN BENTO GRID --}}
        <div class="max-w-7xl mx-auto px-6">
            
            {{-- ALERT --}}
            @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-50/80 backdrop-blur-md border border-emerald-100 text-emerald-800 rounded-2xl flex items-center gap-4 shadow-sm">
                <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-check text-emerald-600"></i>
                </div>
                <div>
                    <h4 class="font-bold text-sm">Berhasil!</h4>
                    <p class="text-sm opacity-90">{{ session('success') }}</p>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                
                {{-- COL 1: PROFILE & STATS (Span 4) --}}
                <div class="md:col-span-12 lg:col-span-4 flex flex-col gap-6">
                    
                    {{-- Profile Card (NO BUTTONS as requested) --}}
                    <div class="bento-card p-8 bg-white relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-bl-[100px] -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                        
                        <div class="flex items-center gap-6 relative z-10">
                            <div class="relative">
                                <div class="w-24 h-24 rounded-[2rem] overflow-hidden shadow-lg border-2 border-white ring-1 ring-slate-100">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($dokter->nama) }}&background=0d9488&color=fff&size=150&bold=true" class="w-full h-full object-cover">
                                </div>
                                <div class="absolute -bottom-2 -right-2 bg-white p-1.5 rounded-xl shadow-sm border border-slate-100">
                                    <i class="fa-solid fa-stethoscope text-teal-600 text-sm"></i>
                                </div>
                            </div>
                            <div>
                                <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-full text-[10px] font-black uppercase tracking-wider">Spesialis</span>
                                <h3 class="mt-2 text-xl font-bold text-slate-800 leading-tight">{{ $dokter->spesialis ?? 'Umum' }}</h3>
                                <p class="text-xs text-slate-400 font-mono mt-1">{{ $dokter->nomor_sip ?? 'SIP-PENDING' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Stats Card (Small) --}}
                    <div class="bento-card p-6 bg-gradient-to-br from-teal-500 to-emerald-600 text-white shadow-glow relative overflow-hidden">
                        <i class="fa-solid fa-user-doctor absolute -right-6 -bottom-6 text-8xl opacity-10 rotate-12"></i>
                        <div class="relative z-10">
                            <p class="text-teal-100 text-xs font-bold uppercase tracking-widest mb-1">Total Pasien Anda</p>
                            <div class="flex items-baseline gap-2">
                                <h2 class="text-5xl font-black tracking-tight">{{ $pasien->total() }}</h2>
                                <span class="text-sm font-medium text-teal-100">Orang</span>
                            </div>
                            <div class="mt-4 h-1.5 w-full bg-black/10 rounded-full overflow-hidden">
                                <div class="h-full w-[70%] bg-white/30 rounded-full"></div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- COL 2: MAIN ACTIONS (Span 8) --}}
                <div class="md:col-span-12 lg:col-span-8 flex flex-col gap-6">
                    
                    {{-- ROW 1: FITUR UTAMA --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 h-full">
                        
                        {{-- Chat Card --}}
                        <a href="{{ route('chat.index') }}" class="bento-card relative group overflow-hidden min-h-[200px] flex flex-col justify-end p-6 bg-white border-0 shadow-card">
                            <div class="absolute inset-0 bg-[url('https://img.freepik.com/free-vector/doctor-concept-illustration_114360-1268.jpg')] bg-cover bg-center opacity-80 group-hover:scale-105 transition-transform duration-700"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-white via-white/80 to-transparent"></div>
                            
                            <div class="relative z-10">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm text-indigo-500 mb-4 text-xl group-hover:bg-indigo-500 group-hover:text-white transition-colors">
                                    <i class="fa-regular fa-comments"></i>
                                </div>
                                <h3 class="text-xl font-bold text-slate-800">Konsultasi Chat</h3>
                                <p class="text-sm text-slate-500 font-medium">Cek pesan masuk pasien.</p>
                            </div>
                        </a>

                        {{-- Rekam Medis Card --}}
                        <a href="{{ route('rekam-medis.index') }}" class="bento-card relative group overflow-hidden min-h-[200px] flex flex-col justify-end p-6 bg-white border-0 shadow-card">
                            <div class="absolute inset-0 bg-[url('https://img.freepik.com/free-vector/health-check-up-concept-illustration_114360-1492.jpg')] bg-cover bg-center opacity-80 group-hover:scale-105 transition-transform duration-700"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-white via-white/80 to-transparent"></div>
                            
                            <div class="relative z-10">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm text-blue-500 mb-4 text-xl group-hover:bg-blue-500 group-hover:text-white transition-colors">
                                    <i class="fa-solid fa-folder-open"></i>
                                </div>
                                <h3 class="text-xl font-bold text-slate-800">Rekam Medis</h3>
                                <p class="text-sm text-slate-500 font-medium">Arsip kesehatan pasien.</p>
                            </div>
                        </a>

                    </div>

                    {{-- ROW 2: MANAJEMEN RESEP (BUTTON RESTORED & EMPHASIZED) --}}
                    <div class="bento-card p-8 bg-[#1e293b] border-slate-700 relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8 group">
                        
                        {{-- Dekorasi Belakang --}}
                        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-rose-500/20 rounded-full blur-[80px] -mr-20 -mt-20 pointer-events-none"></div>
                        <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-indigo-500/20 rounded-full blur-[80px] -ml-20 -mb-20 pointer-events-none"></div>
                        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10 mix-blend-overlay"></div>

                        {{-- Konten Kiri --}}
                        <div class="relative z-10 flex items-center gap-6 text-center md:text-left">
                            <div class="hidden sm:flex w-20 h-20 bg-gradient-to-br from-rose-500 to-orange-500 rounded-2xl items-center justify-center text-3xl text-white shadow-lg shadow-rose-500/30 animate-float">
                                <i class="fa-solid fa-prescription-bottle-medical"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-black text-white tracking-tight mb-2">E-Prescription</h2>
                                <p class="text-slate-400 text-sm font-medium leading-relaxed max-w-sm">
                                    Kelola resep obat pasien. Terintegrasi langsung dengan instalasi farmasi.
                                </p>
                            </div>
                        </div>

                        {{-- Konten Kanan (TOMBOL KEMBALI & DIPERJELAS) --}}
                        <div class="relative z-10 flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                            
                            {{-- Button 1: Buat Baru (HIGHLIGHT) --}}
                            <a href="{{ route('resep.create') }}" class="group/btn relative px-6 py-4 bg-white text-slate-900 rounded-xl font-bold text-sm shadow-[0_0_20px_-5px_rgba(255,255,255,0.3)] hover:shadow-[0_0_30px_-5px_rgba(255,255,255,0.5)] hover:scale-105 transition-all duration-300 flex items-center justify-center gap-3 overflow-hidden">
                                {{-- Shine Effect --}}
                                <div class="absolute top-0 -left-[100%] w-full h-full bg-gradient-to-r from-transparent via-white/50 to-transparent skew-x-[25deg] group-hover/btn:animate-shine"></div>
                                
                                <div class="w-6 h-6 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center group-hover/btn:rotate-90 transition-transform">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </div>
                                <span class="relative z-10 font-extrabold tracking-wide">BUAT RESEP</span>
                            </a>

                            {{-- Button 2: Riwayat (Secondary) --}}
                            <a href="{{ route('dokter.resep.riwayat') }}" class="group/btn relative px-6 py-4 bg-slate-700/50 border border-slate-600 text-slate-300 rounded-xl font-bold text-sm hover:bg-slate-700 hover:text-white hover:border-slate-500 transition-all duration-300 flex items-center justify-center gap-3">
                                <i class="fa-solid fa-clock-rotate-left transition-colors"></i>
                                <span>Riwayat</span>
                            </a>

                        </div>
                    </div>

                </div>

            </div>
            
            {{-- ROW 3: SYSTEM STATUS (FULL WIDTH) --}}
            <div class="mt-6">
                
                {{-- Security Widget (Full Width) --}}
                <div class="bento-card p-5 bg-slate-50 border-dashed border-2 border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center text-slate-500">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <h5 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Keamanan Data Terjamin</h5>
                            <p class="text-[10px] text-slate-400 font-medium leading-relaxed mt-0.5">
                                Enkripsi SSL 256-bit aktif. Semua data medis pasien dilindungi sesuai standar privasi.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">System Online</span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-dokter-layout>