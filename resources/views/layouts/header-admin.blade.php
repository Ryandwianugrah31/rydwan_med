<header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-10 relative z-10">
    <div class="flex items-center gap-6">
        {{-- TOMBOL TOGGLE SIDEBAR --}}
        <button @click="sidebarOpen = !sidebarOpen" 
                class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-200 text-slate-600 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition-all active:scale-95 shadow-sm">
            <i class="fa-solid fa-bars-staggered" :class="sidebarOpen ? '' : 'rotate-180'"></i>
        </button>

        <div class="flex items-center gap-3">
            <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></div>
            <h2 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] hidden md:block">
                Sistem Online: Admin Panel
            </h2>
        </div>
    </div>
    
    <div class="flex items-center gap-4">
        <div class="flex flex-col text-right">
            <span class="text-sm font-black text-slate-800 leading-none">{{ Auth::user()->name }}</span>
            <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-tighter">Master Administrator</span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-slate-900 flex items-center justify-center shadow-lg border-2 border-white">
            <i class="fa-solid fa-user-tie text-white text-lg"></i>
        </div>
    </div>
</header>