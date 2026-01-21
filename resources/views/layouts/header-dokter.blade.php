<style>
    [x-cloak] { display: none !important; }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-3px); }
        100% { transform: translateY(0px); }
    }
    .animate-float { animation: float 3s ease-in-out infinite; }
    
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    
    .glass-effect {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
    }
</style>

<header class="fixed top-0 w-full z-[60] p-4 md:px-6 md:py-5 pointer-events-none" 
        x-data="{ scrolled: false, openNotif: false }" 
        @scroll.window="scrolled = (window.pageYOffset > 20)">

    <div class="max-w-7xl mx-auto pointer-events-auto transition-all duration-700 ease-[cubic-bezier(0.23,1,0.32,1)]"
         :class="scrolled ? 'translate-y-0 scale-[0.98]' : 'translate-y-2 scale-100'">
        
        <div class="relative glass-effect border border-white/40 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.08)] rounded-[3rem] transition-all duration-500">
            
            {{-- Decorative Gradient Beam --}}
            <div class="absolute top-0 left-1/4 right-1/4 h-[1px] bg-gradient-to-r from-transparent via-teal-400/50 to-transparent"></div>

            <div class="relative px-6 py-3.5 flex items-center justify-between gap-4">

                {{-- KIRI: User Profile --}}
                <div class="flex items-center gap-6">
                    <a href="{{ route('dokter.index') }}" class="flex items-center gap-3.5 group">
                        <div class="relative flex-shrink-0">
                            <div class="absolute -inset-1 bg-gradient-to-tr from-teal-500 to-cyan-400 rounded-2xl blur-md opacity-20 group-hover:opacity-40 transition duration-500"></div>
                            <div class="relative w-12 h-12 rounded-2xl border-2 border-white overflow-hidden shadow-inner transform group-hover:rotate-3 transition-transform duration-500">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0f766e&color=fff&bold=true" class="w-full h-full object-cover">
                            </div>
                        </div>

                        <div class="hidden sm:block">
                            <h2 class="font-black text-slate-800 text-base tracking-tight leading-none group-hover:text-teal-600 transition-colors">
                                dr. {{ explode(' ', Auth::user()->name)[0] }}
                            </h2>
                            <span class="text-[9px] font-bold text-teal-600/70 uppercase tracking-[0.15em] mt-1 block">Staff Medis</span>
                        </div>
                    </a>

                    {{-- NAVIGASI UTAMA (DASHBOARD CONNECTED) --}}
                    <nav class="hidden lg:flex items-center bg-slate-200/30 p-1.5 rounded-[2rem] border border-white/50 shadow-inner">
                        <a href="{{ route('dokter.index') }}" 
                           class="flex items-center gap-2 px-5 py-2 rounded-[1.5rem] text-[11px] font-black transition-all duration-300 {{ request()->routeIs('dokter.index') ? 'bg-white text-teal-600 shadow-md ring-1 ring-black/5' : 'text-slate-500 hover:text-teal-500' }}">
                            <i class="fa-solid fa-house-chimney-medical text-[13px]"></i>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('rekam-medis.index') }}" 
                           class="flex items-center gap-2 px-5 py-2 rounded-[1.5rem] text-[11px] font-black transition-all duration-300 {{ request()->routeIs('rekam-medis.*') ? 'bg-white text-teal-600 shadow-md ring-1 ring-black/5' : 'text-slate-500 hover:text-teal-500' }}">
                            <i class="fa-solid fa-notes-medical"></i>
                            <span>Rekam Medis</span>
                        </a>

                        <a href="{{ route('dokter.resep.riwayat') }}" 
                           class="flex items-center gap-2 px-5 py-2 rounded-[1.5rem] text-[11px] font-black transition-all duration-300 {{ request()->routeIs('dokter.resep.*') ? 'bg-white text-teal-600 shadow-md ring-1 ring-black/5' : 'text-slate-500 hover:text-teal-500' }}">
                            <i class="fa-solid fa-prescription-bottle-pill"></i>
                            <span>Resep</span>
                        </a>
                    </nav>
                </div>

                {{-- KANAN: Tools & Action --}}
                <div class="flex items-center gap-3">
                    
                    {{-- Clock Section --}}
                    <div class="hidden xl:flex items-center gap-3 px-4 py-2 bg-white/40 rounded-2xl border border-white/60">
                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                        <span class="text-xs font-bold text-slate-600 font-mono tracking-tight" x-data x-init="setInterval(() => $el.innerText = new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'}), 1000)">
                            {{ date('H:i') }}
                        </span>
                    </div>

                    {{-- Notifikasi --}}
                    <div class="relative pointer-events-auto">
                        <button @click="openNotif = !openNotif" 
                                class="relative w-11 h-11 rounded-2xl bg-white border border-slate-200/50 text-slate-400 hover:text-teal-500 hover:border-teal-200 transition-all duration-300 flex items-center justify-center">
                            <i class="fa-regular fa-bell text-lg" :class="openNotif ? 'fa-solid text-teal-500' : ''"></i>
                            
                            @php $unreadCount = \App\Models\Notifikasi::where('user_id', Auth::id())->where('is_read', false)->count(); @endphp
                            @if($unreadCount > 0)
                                <span class="absolute -top-1 -right-1 flex h-4 w-4">
                                    <span class="animate-ping absolute inset-0 rounded-full bg-rose-400 opacity-75"></span>
                                    <span class="relative rounded-full h-4 w-4 bg-rose-500 text-[8px] font-black text-white flex items-center justify-center border-2 border-white">{{ $unreadCount }}</span>
                                </span>
                            @endif
                        </button>

                        {{-- Dropdown Notif --}}
                        <div x-show="openNotif" 
                             @click.away="openNotif = false" 
                             x-cloak
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-10 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             class="absolute right-0 mt-5 w-80 sm:w-96 bg-white border border-slate-100 shadow-[0_40px_80px_-15px_rgba(0,0,0,0.15)] rounded-[2.5rem] z-[100] overflow-hidden">
                            
                            <div class="p-6 bg-slate-50/80 border-b flex justify-between items-center">
                                <h3 class="font-black text-slate-800 text-sm tracking-tight uppercase">Pemberitahuan</h3>
                                <span class="text-[10px] bg-teal-500 text-white px-2 py-0.5 rounded-lg font-bold">{{ $unreadCount }} Baru</span>
                            </div>

                            <div class="max-h-[350px] overflow-y-auto custom-scrollbar bg-white">
                                @forelse(\App\Models\Notifikasi::where('user_id', Auth::id())->latest()->take(6)->get() as $notif)
                                    <a href="{{ $notif->url ?? '#' }}" class="group flex items-start gap-4 p-5 hover:bg-teal-50/50 transition-all border-b border-slate-50 {{ !$notif->is_read ? 'bg-teal-50/20' : '' }}">
                                        <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 shadow-sm flex-shrink-0 flex items-center justify-center text-teal-500 group-hover:scale-110 transition-transform">
                                            <i class="fa-solid {{ $notif->tipe == 'chat' ? 'fa-comment-dots' : 'fa-circle-info' }} text-sm"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-black text-slate-800 line-clamp-1 group-hover:text-teal-700">{{ $notif->judul }}</p>
                                            <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2 leading-relaxed font-medium">{{ $notif->pesan }}</p>
                                            <span class="text-[9px] font-bold text-slate-400 uppercase mt-2 block tracking-tight">{{ $notif->created_at->diffForHumans() }}</span>
                                        </div>
                                    </a>
                                @empty
                                    <div class="p-16 text-center">
                                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <i class="fa-solid fa-bell-slash text-slate-200 text-xl"></i>
                                        </div>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tidak ada aktivitas</p>
                                    </div>
                                @endforelse
                            </div>
                            
                            <a href="#" class="block p-4 text-center bg-slate-50 text-[10px] font-black text-teal-600 hover:bg-teal-600 hover:text-white transition-all uppercase tracking-widest">Lihat Semua</a>
                        </div>
                    </div>

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="pointer-events-auto">
                        @csrf
                        <button type="submit" class="group flex items-center gap-3 px-1.5 py-1.5 rounded-2xl bg-slate-900 hover:bg-rose-600 transition-all duration-500 shadow-lg">
                            <div class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-white">
                                <i class="fa-solid fa-power-off text-[11px] transition-transform group-hover:scale-110"></i>
                            </div>
                            <span class="text-[10px] font-black text-white uppercase tracking-widest pr-4 hidden sm:block">Log Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>