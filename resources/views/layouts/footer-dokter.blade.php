<footer class="mt-auto bg-white/90 backdrop-blur-xl border-t border-indigo-50 py-6 relative z-30 transition-all duration-300 hover:bg-white">
    
    {{-- Dekorasi Glow Halus di Background --}}
    <div class="absolute top-0 left-1/4 w-96 h-full bg-blue-50/50 blur-3xl -z-10 pointer-events-none opacity-50"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 md:gap-0">
            
            {{-- BAGIAN KIRI: BRANDING --}}
            <div class="flex items-center gap-3 group cursor-default">
                {{-- Logo Icon dengan Animasi --}}
                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white text-xs shadow-lg shadow-blue-500/20 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                
                <div class="flex flex-col">
                    <p class="text-xs text-slate-900 font-extrabold tracking-tight">
                        RydwanMed<span class="text-blue-600">+</span>
                        <span class="font-medium text-slate-400">Pro System</span>
                    </p>
                    <p class="text-[10px] text-slate-400 font-medium">
                        &copy; {{ date('Y') }} All rights reserved.
                    </p>
                </div>
            </div>

            {{-- BAGIAN TENGAH: PESAN / QUOTE (Hanya di layar sedang ke atas) --}}
            <div class="hidden md:block absolute left-1/2 -translate-x-1/2">
                <div class="flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-50 border border-slate-100 shadow-sm">
                    <span class="text-xs font-bold text-slate-600">✨ Quote of the day:</span>
                    <span class="text-xs text-slate-500 italic">"Serving with heart, caring with passion."</span>
                </div>
            </div>

            {{-- BAGIAN KANAN: STATUS & VERSI --}}
            <div class="flex items-center gap-6">
                
                {{-- Server Status --}}
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-emerald-50/50 border border-emerald-100/50">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <div class="flex flex-col leading-none">
                        <span class="text-[9px] font-bold text-emerald-700 uppercase tracking-wider">System Normal</span>
                        <span class="text-[8px] text-emerald-600 font-mono">Ping: 14ms</span>
                    </div>
                </div>

                {{-- Version & Help --}}
                <div class="flex items-center gap-3 border-l border-slate-200 pl-4">
                    <span class="text-[10px] font-mono font-bold text-slate-300">v2.5.0</span>
                    
                    <a href="#" class="w-7 h-7 flex items-center justify-center rounded-full text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300" title="Pusat Bantuan">
                        <i class="fa-solid fa-circle-question text-sm"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</footer>