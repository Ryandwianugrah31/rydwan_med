<x-app-layout>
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
                        midnight: '#0F172A', // Navy gelap
                        accent: '#2563EB',   // Biru Royal
                        lightBlue: '#EFF6FF',
                        primary: { DEFAULT: '#0f766e', 50:'#f0fdfa', 500:'#14b8a6', 600:'#0d9488', 900: '#134e4a' },
                    },
                    boxShadow: {
                        'soft': '0 10px 40px -10px rgba(0,0,0,0.08)',
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #F8FAFC; }
        
        /* Glass Panel Effect */
        .glass-panel {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        /* Hover Lift Animation */
        .hover-lift { 
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.4s ease; 
        }
        .hover-lift:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 20px 40px -5px rgba(37, 99, 235, 0.15); 
        }
        
        /* Modern Article Card Style */
        .article-card-modern {
            border-radius: 2rem;
            overflow: hidden;
            background: white;
            border: 1px solid #F1F5F9;
            display: flex;
            flex-direction: column;
            height: 100%; /* Memastikan tinggi sama rata */
            position: relative;
        }
        
        .article-image-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 1.5rem;
            margin: 0.75rem;
            height: 200px; /* Tinggi gambar konsisten */
            background-color: #F1F5F9;
        }
        
        .article-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s ease;
        }
        
        .article-card-modern:hover .article-image { 
            transform: scale(1.08); 
        }

        /* Background Noise Texture */
        .bg-noise { background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.05'/%3E%3C/svg%3E"); }
    </style>
    @endpush

    {{-- Background Decoration --}}
    <div class="fixed inset-0 -z-10 bg-[#F0F7FF] overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-[50%] h-[50%] bg-blue-100 rounded-full blur-[120px] opacity-60 mix-blend-multiply"></div>
        <div class="absolute bottom-0 left-0 w-[40%] h-[40%] bg-cyan-50 rounded-full blur-[100px] opacity-50 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-noise opacity-30"></div>
    </div>

    {{-- Main Content with Alpine Data for Health Score --}}
    <div x-data="{
        berat: {{ $pasien->berat_badan ?? 0 }},
        tinggi: {{ $pasien->tinggi_badan ?? 0 }},
        currentScore: 0,
        init() {
            let bmi = (this.berat > 0 && this.tinggi > 0) ? (this.berat / ((this.tinggi / 100) * (this.tinggi / 100))) : 0;
            // Logika sederhana simulasi skor kesehatan 0-100 berdasarkan BMI ideal
            let target = bmi > 0 ? Math.round(100 - (Math.abs(21.7 - bmi) * 5)) : 0; 
            target = Math.max(0, Math.min(100, target));
            
            let start = 0;
            let interval = setInterval(() => {
                if (start >= target) clearInterval(interval);
                this.currentScore = start;
                start++;
            }, 15);
        }
    }" x-init="init()" class="pt-32 pb-24 min-h-screen"> 
        
        <div class="max-w-7xl mx-auto px-6 lg:px-12 space-y-20">
            
            {{-- 1. HEADER SECTION --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-10 border-b border-blue-100/50 pb-12">
                <div class="space-y-4">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-blue-900 rounded-full shadow-lg shadow-blue-900/20">
                        <span class="w-2 h-2 bg-cyan-400 rounded-full animate-pulse"></span>
                        <span class="text-[10px] font-black text-white uppercase tracking-[0.2em]">Patient Portal</span>
                    </div>
                    
                    {{-- Logika Sapaan Otomatis --}}
                    @php
                        $h = now()->hour;
                        $sapaan = match(true) {
                            $h >= 3 && $h < 11 => 'Selamat Pagi',
                            $h >= 11 && $h < 15 => 'Selamat Siang',
                            $h >= 15 && $h < 18 => 'Selamat Sore',
                            default => 'Selamat Malam',
                        };
                    @endphp

                    <h1 class="text-5xl md:text-6xl font-black text-slate-900 tracking-tighter leading-tight">
                        {{ $sapaan }},<br> 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-cyan-500">
                            {{ explode(' ', Auth::user()->name)[0] }}.
                        </span>
                    </h1>
                    <p class="text-slate-500 text-lg font-medium max-w-lg">Monitoring kesehatan pribadi Anda kini lebih mudah dan terintegrasi langsung dengan dokter.</p>
                </div>
                
                {{-- Medical ID Card --}}
                <div class="glass-panel p-6 rounded-[2.5rem] shadow-xl shadow-blue-100/50 flex items-center gap-6 group hover:-translate-y-2 transition-all duration-500">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-fingerprint text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Medical ID</p>
                        <p class="text-2xl font-bold text-slate-800 tracking-tight font-mono">RM-{{ str_pad($pasien->id ?? 0, 5, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>
            </div>

            {{-- 2. DASHBOARD WIDGETS (Grid Layout) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                
                {{-- KIRI: Score Card & Stats --}}
                <div class="lg:col-span-5">
                    <div class="bg-gradient-to-br from-[#0F172A] to-[#1E293B] rounded-[3.5rem] p-10 relative overflow-hidden text-white shadow-2xl h-full flex flex-col justify-between border border-slate-700">
                        {{-- Decor --}}
                        <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500/20 rounded-full blur-[80px] -mr-16 -mt-16"></div>
                        
                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <h3 class="text-blue-200 font-bold text-sm uppercase tracking-widest">Vitalitas Tubuh</h3>
                                <p class="text-[10px] text-slate-400 mt-1">Berdasarkan data terakhir</p>
                            </div>
                            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center backdrop-blur-md">
                                <i class="fa-solid fa-heart-pulse text-rose-400"></i>
                            </div>
                        </div>

                        {{-- Circular Gauge Animation --}}
                        <div class="relative flex items-center justify-center py-8">
                            <svg class="w-60 h-60 transform -rotate-90 drop-shadow-[0_0_15px_rgba(59,130,246,0.4)]">
                                <circle cx="120" cy="120" r="100" stroke="#334155" stroke-width="8" fill="transparent" opacity="0.3" />
                                <circle cx="120" cy="120" r="100" stroke="#3B82F6" stroke-width="12" fill="transparent" 
                                    stroke-dasharray="628" 
                                    :stroke-dashoffset="628 - (currentScore / 100 * 628)"
                                    stroke-linecap="round" 
                                    class="transition-all duration-[2000ms] ease-out" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-7xl font-black tracking-tighter" x-text="currentScore">0</span>
                                <span class="text-blue-300 text-[10px] font-bold uppercase tracking-widest mt-1">Skor BMI</span>
                            </div>
                        </div>

                        {{-- Mini Stats --}}
                        <div class="grid grid-cols-2 gap-4 mt-auto">
                            <div class="bg-white/5 backdrop-blur-sm p-4 rounded-3xl border border-white/5">
                                <p class="text-[10px] font-bold uppercase text-slate-400 mb-1">Berat</p>
                                <p class="text-2xl font-bold">{{ $pasien->berat_badan ?? '-' }} <span class="text-xs font-normal text-slate-400">kg</span></p>
                            </div>
                            <div class="bg-white/5 backdrop-blur-sm p-4 rounded-3xl border border-white/5">
                                <p class="text-[10px] font-bold uppercase text-slate-400 mb-1">Tinggi</p>
                                <p class="text-2xl font-bold">{{ $pasien->tinggi_badan ?? '-' }} <span class="text-xs font-normal text-slate-400">cm</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KANAN: Menu Navigasi Cepat --}}
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @php
                        $menus = [
                            ['route' => 'pasien.cari-dokter', 'icon' => 'fa-user-doctor', 'label' => 'Cari Dokter', 'desc' => 'Temukan spesialis & buat janji temu', 'color' => 'text-blue-600', 'bg' => 'bg-blue-50'],
                            ['route' => 'pasien.riwayat-medis', 'icon' => 'fa-file-medical', 'label' => 'Rekam Medis', 'desc' => 'Akses riwayat diagnosa Anda', 'color' => 'text-teal-600', 'bg' => 'bg-teal-50'], 
                            ['route' => 'resep.inbox', 'icon' => 'fa-pills', 'label' => 'Resep Obat', 'desc' => 'Cek resep digital aktif', 'color' => 'text-rose-600', 'bg' => 'bg-rose-50'],
                            ['route' => 'profile.edit', 'icon' => 'fa-address-card', 'label' => 'Profil Saya', 'desc' => 'Update data diri & kontak', 'color' => 'text-indigo-600', 'bg' => 'bg-indigo-50'],
                        ];
                    @endphp
                    @foreach($menus as $menu)
                    <a href="{{ route($menu['route']) }}" class="group bg-white p-8 rounded-[2.5rem] border border-slate-100 hover:border-blue-200 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 flex flex-col justify-between relative overflow-hidden">
                        {{-- Hover Effect --}}
                        <div class="absolute top-0 right-0 w-32 h-32 {{ $menu['bg'] }} rounded-bl-full -mr-8 -mt-8 opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                        
                        <div class="relative z-10 w-14 h-14 {{ $menu['bg'] }} rounded-2xl flex items-center justify-center {{ $menu['color'] }} text-2xl shadow-sm group-hover:scale-110 transition-transform">
                            <i class="fa-solid {{ $menu['icon'] }}"></i>
                        </div>
                        
                        <div class="relative z-10 mt-10">
                            <h4 class="text-xl font-bold text-slate-800 group-hover:text-blue-700 transition-colors">{{ $menu['label'] }}</h4>
                            <p class="text-slate-400 text-xs font-medium mt-2 leading-relaxed">{{ $menu['desc'] }}</p>
                        </div>
                        
                        <div class="absolute bottom-8 right-8 w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                            <i class="fa-solid fa-arrow-right text-xs transform group-hover:translate-x-0.5"></i>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- 3. ARTIKEL SECTION (LAYOUT DIPERBAIKI & RAPI) --}}
            <div class="space-y-10 pt-8">
                
                {{-- Header Artikel --}}
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 px-2">
                    <div class="space-y-3">
                        <div class="inline-flex items-center gap-3">
                            <div class="w-8 h-[3px] bg-blue-600 rounded-full"></div>
                            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-600">Medical Journal</span>
                        </div>
                        <h3 class="text-4xl font-black text-slate-900 tracking-tighter">Edukasi Kesehatan</h3>
                    </div>
                    
                    {{-- Tombol Lihat Semua (Jika route belum ada, pakai #) --}}
                    <a href="{{ Route::has('artikel.index_public') ? route('artikel.index_public') : '#' }}" class="group flex items-center gap-3 text-blue-600 font-bold hover:text-blue-800 transition-all text-sm tracking-wide">
                        LIHAT SEMUA JURNAL 
                        <span class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </a>
                </div>
                
                {{-- Grid Artikel Modern (Masonry Style Rapi) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($artikel as $art)
                        {{-- Kartu Artikel --}}
                        <a href="{{ route('artikel.show', $art->id) }}" class="article-card-modern hover-lift group">
                            
                            {{-- Gambar (Top) --}}
                            <div class="article-image-wrapper">
                                @if($art->gambar)
                                    <img src="{{ asset('storage/' . $art->gambar) }}" class="article-image">
                                @else
                                    <div class="w-full h-full bg-slate-50 flex items-center justify-center text-slate-300">
                                        <i class="fa-regular fa-image text-4xl"></i>
                                    </div>
                                @endif
                                {{-- Kategori Badge --}}
                                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest text-blue-600 shadow-sm">
                                    {{ $art->kategori }}
                                </div>
                            </div>

                            {{-- Konten Text (Bottom) --}}
                            <div class="p-6 pt-2 flex flex-col flex-1">
                                <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-3">
                                    <span>{{ $art->created_at->format('d M Y') }}</span>
                                    <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                                    <span>5 Min Read</span>
                                </div>

                                <h4 class="text-xl font-bold text-slate-800 leading-snug mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    {{ $art->judul }}
                                </h4>

                                <p class="text-slate-500 text-sm line-clamp-3 leading-relaxed mb-6 flex-1">
                                    {{ Str::limit(strip_tags($art->konten), 120) }}
                                </p>

                                <div class="flex items-center justify-between border-t border-slate-100 pt-4 mt-auto">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-[10px]">
                                            <i class="fa-solid fa-user-doctor"></i>
                                        </div>
                                        <span class="text-xs font-bold text-slate-600">{{ Str::limit($art->admin->name ?? 'Tim Medis', 15) }}</span>
                                    </div>
                                    <span class="text-blue-600 text-xs font-bold group-hover:translate-x-1 transition-transform">
                                        Baca <i class="fa-solid fa-arrow-right ml-1"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        {{-- State Kosong --}}
                        <div class="col-span-full py-20 text-center bg-white border-2 border-dashed border-slate-200 rounded-[3rem]">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                                <i class="fa-regular fa-newspaper text-2xl"></i>
                            </div>
                            <p class="text-slate-900 font-bold text-lg">Belum ada artikel terbaru.</p>
                            <p class="text-slate-400 text-sm mt-1">Nantikan informasi kesehatan update dari kami.</p>
                        </div>
                    @endforelse
                </div>

            </div>

        </div>
    </div>
</x-app-layout>