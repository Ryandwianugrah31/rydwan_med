<aside 
    :class="sidebarOpen ? 'w-72' : 'w-20'" 
    class="bg-slate-900 flex-shrink-0 flex flex-col shadow-2xl relative z-20 transition-all duration-300 ease-in-out">
    
    {{-- LOGO AREA --}}
    <div class="h-24 flex items-center transition-all duration-300"
         :class="sidebarOpen ? 'px-8' : 'px-0 justify-center'">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex-shrink-0 flex items-center justify-center shadow-lg shadow-indigo-500/30 transition-all duration-300"
                 :class="sidebarOpen ? '' : 'scale-90'">
                <i class="fa-solid fa-heart-pulse text-xl relative z-10"></i>
            </div>
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-x-2"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="whitespace-nowrap">
                <span class="text-xl font-black text-white tracking-tighter uppercase italic">
                    Rydwan<span class="text-indigo-400">Med</span>
                </span>
            </div>
        </div>
    </div>

    {{-- NAVIGATION --}}
    <nav class="flex-1 px-4 space-y-2 overflow-y-auto overflow-x-hidden">
        <p x-show="sidebarOpen" x-transition.opacity 
           class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-widest mb-4 whitespace-nowrap">Menu Utama</p>
        
        {{-- Dashboard --}}
        <a href="{{ route('admin.index') }}" wire:navigate 
           class="flex items-center px-4 py-3.5 text-sm font-bold rounded-2xl transition-all {{ request()->routeIs('admin.index') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
            <i class="fa-solid fa-chart-pie text-lg" :class="sidebarOpen ? 'mr-3' : 'mx-auto'"></i> 
            <span x-show="sidebarOpen" x-transition.opacity class="whitespace-nowrap">Dashboard</span>
        </a>

        {{-- Verifikasi SIP --}}
        <a href="{{ route('admin.verifikasi') }}" wire:navigate 
           class="flex items-center px-4 py-3.5 text-sm font-bold rounded-2xl transition-all {{ request()->routeIs('admin.verifikasi') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
            <i class="fa-solid fa-user-check text-lg" :class="sidebarOpen ? 'mr-3' : 'mx-auto'"></i> 
            <span x-show="sidebarOpen" x-transition.opacity class="whitespace-nowrap">Verifikasi SIP</span>
        </a>

        {{-- FITUR BARU: MODERASI USER --}}
        <p x-show="sidebarOpen" x-transition.opacity 
           class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-widest mt-6 mb-4 whitespace-nowrap font-sans">Moderasi User</p>

        {{-- Data Dokter --}}
        <a href="{{ route('admin.kelola.dokter') }}" wire:navigate 
           class="flex items-center px-4 py-3.5 text-sm font-bold rounded-2xl transition-all {{ request()->routeIs('admin.kelola.dokter') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
            <i class="fa-solid fa-user-doctor text-lg" :class="sidebarOpen ? 'mr-3' : 'mx-auto'"></i> 
            <span x-show="sidebarOpen" x-transition.opacity class="whitespace-nowrap">Data Dokter</span>
        </a>

        {{-- Data Pasien --}}
        <a href="{{ route('admin.kelola.pasien') }}" wire:navigate 
           class="flex items-center px-4 py-3.5 text-sm font-bold rounded-2xl transition-all {{ request()->routeIs('admin.kelola.pasien') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
            <i class="fa-solid fa-hospital-user text-lg" :class="sidebarOpen ? 'mr-3' : 'mx-auto'"></i> 
            <span x-show="sidebarOpen" x-transition.opacity class="whitespace-nowrap">Data Pasien</span>
        </a>

        {{-- KONTEN & EDUKASI --}}
        <p x-show="sidebarOpen" x-transition.opacity 
           class="px-4 text-[10px] font-black text-slate-500 uppercase tracking-widest mt-6 mb-4 whitespace-nowrap font-sans">Konten & Edukasi</p>
        
        <a href="{{ route('admin.artikel') }}" wire:navigate 
           class="flex items-center px-4 py-3.5 text-sm font-bold rounded-2xl transition-all {{ request()->routeIs('admin.artikel*') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
            <i class="fa-solid fa-newspaper text-lg" :class="sidebarOpen ? 'mr-3' : 'mx-auto'"></i> 
            <span x-show="sidebarOpen" x-transition.opacity class="whitespace-nowrap">Kelola Artikel</span>
        </a>

        {{-- RIWAYAT AKTIVITAS --}}
        <a href="{{ route('admin.riwayat') }}" wire:navigate 
           class="flex items-center px-4 py-3.5 text-sm font-bold rounded-2xl transition-all {{ request()->routeIs('admin.riwayat') ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
            <i class="fa-solid fa-clock-rotate-left text-lg" :class="sidebarOpen ? 'mr-3' : 'mx-auto'"></i> 
            <span x-show="sidebarOpen" x-transition.opacity class="whitespace-nowrap">Riwayat Sesi</span>
        </a>
    </nav>

    {{-- FOOTER / LOGOUT --}}
    <div class="p-6 border-t border-slate-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
                    :class="sidebarOpen ? 'justify-start px-4' : 'justify-center'"
                    class="w-full flex items-center gap-3 py-3 text-xs font-black text-rose-400 bg-rose-500/5 hover:bg-rose-500 hover:text-white border border-rose-500/10 rounded-2xl transition-all uppercase tracking-widest">
                <i class="fa-solid fa-power-off text-base"></i> 
                <span x-show="sidebarOpen" x-transition.opacity class="whitespace-nowrap">Keluar</span>
            </button>
        </form>
    </div>
</aside>