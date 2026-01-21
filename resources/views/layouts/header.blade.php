    <header x-data="{ 
            mobileMenuOpen: false, 
            scrolled: false, 
            userOpen: false 
        }" 
        @scroll.window="scrolled = (window.pageYOffset > 10) ? true : false"
        class="fixed top-0 w-full z-50 transition-all duration-300 ease-in-out border-b"
        :class="scrolled ? 'bg-white/90 backdrop-blur-xl shadow-md border-slate-200/60 py-2' : 'bg-white/50 backdrop-blur-sm border-transparent py-3'">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                
                {{-- 1. LOGO BRAND --}}
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <div class="relative flex items-center justify-center w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 text-white shadow-lg shadow-blue-500/30 group-hover:scale-105 transition duration-300">
                            <i class="fa-solid fa-heart-pulse text-xl relative z-10"></i>
                            <div class="absolute inset-0 bg-white opacity-20 rounded-2xl blur-md group-hover:opacity-30 transition"></div>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xl font-black text-white tracking-tighter uppercase italic">
                        Rydwan<span class="text-indigo-400">Med</span>
                    </span>
                            <span class="text-[10px] text-slate-500 font-bold tracking-[0.2em] uppercase mt-1">Patient Portal</span>
                        </div>
                    </a>
                </div>

                {{-- 2. DESKTOP NAVIGATION --}}
                <nav class="hidden lg:flex items-center space-x-1 bg-slate-100/80 p-1.5 rounded-2xl border border-slate-200/50">
                    @php
                        $navLinks = [
                            ['name' => 'Beranda', 'route' => 'pasien.index', 'icon' => 'fa-house'],
                            ['name' => 'Cari Dokter', 'route' => 'pasien.cari-dokter', 'icon' => 'fa-user-doctor'],
                            ['name' => 'Chat', 'route' => 'chat.index', 'icon' => 'fa-comments'],
                            ['name' => 'Resep Obat', 'route' => 'resep.inbox', 'icon' => 'fa-pills'],
                            ['name' => 'Riwayat', 'route' => 'pasien.riwayat-medis', 'icon' => 'fa-file-medical'],
                        ];
                    @endphp

                    @foreach($navLinks as $link)
                        <a href="{{ route($link['route']) }}" 
                        class="flex items-center gap-2 text-sm font-bold px-5 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs($link['route'].'*') ? 'bg-white text-blue-600 shadow-sm ring-1 ring-slate-200' : 'text-slate-500 hover:text-blue-600 hover:bg-white/60' }}">
                            <i class="fa-solid {{ $link['icon'] }} {{ request()->routeIs($link['route'].'*') ? 'text-blue-600' : 'text-slate-400' }}"></i>
                            {{ $link['name'] }}
                        </a>
                    @endforeach
                </nav>

                {{-- 3. RIGHT SECTION --}}
                <div class="hidden lg:flex items-center gap-5">
                    @auth
                        @php
                            // Gunakan static call untuk keamanan di Blade
                            $unreadCount = \App\Models\Notifikasi::where('user_id', Auth::id())
                                                ->where('is_read', 0)
                                                ->count();
                        @endphp

                        {{-- TOMBOL LONCENG PREMIUM --}}
                        <a href="{{ route('notif.index') }}" 
                        class="relative p-3 text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-2xl transition-all duration-300 group ring-1 ring-transparent hover:ring-blue-100"
                        title="Lihat Notifikasi">
                            <i class="fa-regular fa-bell text-xl group-hover:rotate-12 transition"></i>
                            @if($unreadCount > 0)
                                <span class="absolute top-2.5 right-2.5 flex h-4 w-4">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 border-2 border-white items-center justify-center text-[8px] font-bold text-white">
                                        {{ $unreadCount > 9 ? '!' : $unreadCount }}
                                    </span>
                                </span>
                            @endif
                        </a>

                        {{-- TOMBOL USER PROFILE --}}
                        <div class="relative">
                            <button @click="userOpen = !userOpen" 
                                    @click.outside="userOpen = false" 
                                    class="flex items-center gap-3 focus:outline-none bg-white hover:bg-slate-50 p-1.5 pr-4 rounded-2xl border border-slate-200 shadow-sm transition-all hover:shadow-md active:scale-95">
                                <div class="relative">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3B82F6&color=fff&bold=true" class="h-9 w-9 rounded-xl object-cover border border-slate-100 shadow-sm">
                                    <div class="absolute -bottom-0.5 -right-0.5 h-3 w-3 bg-green-500 rounded-full border-2 border-white"></div>
                                </div>
                                <div class="text-left hidden xl:block">
                                    <p class="text-[13px] font-bold text-slate-800 leading-none">{{ Str::limit(Auth::user()->name, 15) }}</p>
                                    <p class="text-[10px] text-blue-600 font-bold uppercase tracking-wider mt-1">Verified Patient</p>
                                </div>
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 ml-1 transition-transform duration-300" :class="userOpen ? 'rotate-180' : ''"></i>
                            </button>

                            {{-- Dropdown Menu --}}
                            <div x-show="userOpen" x-cloak 
                                class="absolute right-0 mt-3 w-64 bg-white rounded-[1.5rem] shadow-2xl shadow-slate-200 border border-slate-100 z-50 overflow-hidden"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                                x-transition:enter-end="opacity-100 scale-100 translate-y-0">
                                
                                <div class="px-6 py-5 bg-gradient-to-br from-slate-50 to-white border-b border-slate-100">
                                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest">Akun Terdaftar</p>
                                    <p class="text-sm font-bold text-slate-800 truncate mt-1">{{ Auth::user()->email }}</p>
                                </div>

                                <div class="p-2.5">
                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-slate-600 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition group">
                                        <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center group-hover:bg-blue-100 transition">
                                            <i class="fa-regular fa-user"></i>
                                        </div>
                                        <span class="font-bold">Pengaturan Profil</span>
                                    </a>
                                </div>
                                
                                <div class="p-2.5 border-t border-slate-100 bg-slate-50/50">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm text-red-500 hover:bg-red-50 rounded-xl transition group">
                                            <div class="w-8 h-8 rounded-lg bg-red-100/50 flex items-center justify-center group-hover:bg-red-100 transition">
                                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                            </div>
                                            <span class="font-black tracking-wide">Keluar Sesi</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}" class="text-sm font-bold text-slate-600 hover:text-blue-600 px-4 py-2 transition">Masuk</a>
                            <a href="{{ route('register') }}" class="bg-slate-900 hover:bg-blue-600 text-white text-sm font-bold px-6 py-3 rounded-xl shadow-lg transition-all active:scale-95">Daftar</a>
                        </div>
                    @endauth
                </div>

                {{-- 4. MOBILE HAMBURGER --}}
                <div class="flex items-center lg:hidden gap-3">
                    @auth
                        <a href="{{ route('notif.index') }}" class="relative p-2.5 text-slate-600 bg-slate-100 rounded-xl">
                            <i class="fa-regular fa-bell text-xl"></i>
                            @if($unreadCount > 0)
                                <span class="absolute top-2 right-2 h-2.5 w-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                            @endif
                        </a>
                    @endauth

                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-900 p-2.5 rounded-xl bg-slate-100 focus:outline-none transition">
                        <i class="fa-solid text-xl" :class="mobileMenuOpen ? 'fa-xmark' : 'fa-bars-staggered'"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- 5. MOBILE MENU --}}
        <div x-show="mobileMenuOpen" x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-10"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="lg:hidden absolute top-full left-0 w-full bg-white/95 backdrop-blur-2xl border-b border-slate-200 shadow-2xl z-40 rounded-b-[2.5rem] overflow-hidden">
            
            <div class="px-6 py-8 space-y-6">
                @auth
                    <div class="flex items-center gap-4 p-5 bg-gradient-to-r from-blue-600 to-blue-500 rounded-[2rem] shadow-xl shadow-blue-200">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=fff&color=3B82F6" class="h-14 w-14 rounded-2xl shadow-md">
                        <div>
                            <p class="font-bold text-white text-lg leading-none">{{ Auth::user()->name }}</p>
                            <p class="text-blue-100 text-[11px] font-bold uppercase tracking-widest mt-2 bg-blue-400/30 px-2 py-1 rounded-lg w-fit">ID: Pasien-{{ Auth::id() }}</p>
                        </div>
                    </div>
                @endauth

                <div class="grid grid-cols-2 gap-4">
                    @foreach($navLinks as $link)
                    <a href="{{ route($link['route']) }}" 
                    class="flex flex-col items-center justify-center p-5 rounded-[1.5rem] transition border-2 {{ request()->routeIs($link['route'].'*') ? 'bg-blue-50 border-blue-200 text-blue-600' : 'bg-slate-50 border-transparent text-slate-600' }}">
                        <i class="fa-solid {{ $link['icon'] }} text-2xl mb-2"></i>
                        <span class="text-[11px] font-black uppercase tracking-tight">{{ $link['name'] }}</span>
                    </a>
                    @endforeach
                </div>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-3 px-4 py-4 rounded-2xl text-sm font-black text-white bg-slate-900 shadow-xl transition">
                            <i class="fa-solid fa-power-off"></i> KELUAR APLIKASI
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>