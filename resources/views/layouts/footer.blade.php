<footer class="bg-white border-t border-slate-100 pt-12 pb-8">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        
        {{-- BAGIAN ATAS: Identitas & Sosmed --}}
        <div class="flex flex-col md:flex-row justify-between items-center gap-8 mb-10">
            
            {{-- Brand Info --}}
            <div class="text-center md:text-left">
                <a href="#" class="inline-flex items-center gap-2.5 group mb-3">
                    <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-cyan-500 text-white shadow-lg shadow-blue-500/20 group-hover:scale-105 transition duration-300">
                        <i class="fa-solid fa-heart-pulse text-sm"></i>
                    </div>
                    <span class="font-extrabold text-xl text-slate-900 tracking-tight">
                        RydwanMed<span class="text-blue-500">+</span>
                    </span>
                </a>
                <p class="text-slate-500 text-sm leading-relaxed max-w-sm mx-auto md:mx-0">
                    Platform kesehatan digital terintegrasi. Menghubungkan pasien dengan layanan medis berkualitas, cepat, dan transparan.
                </p>
            </div>

            {{-- Social Media (Minimalis) --}}
            <div class="flex items-center gap-4">
                @foreach(['instagram', 'twitter', 'linkedin-in'] as $icon)
                <a href="#" class="w-10 h-10 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center border border-slate-100 hover:bg-blue-600 hover:text-white hover:border-blue-600 hover:-translate-y-1 transition-all duration-300">
                    <i class="fa-brands fa-{{ $icon }}"></i>
                </a>
                @endforeach
            </div>
        </div>

        {{-- SEPARATOR --}}
        <div class="border-t border-slate-100"></div>

        {{-- BAGIAN BAWAH: Copyright & Link Penting --}}
        <div class="pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            
            {{-- Copyright --}}
            <p class="text-slate-400 text-xs font-medium text-center md:text-left">
                &copy; {{ date('Y') }} RydwanMed Plus System. All rights reserved.
            </p>

            {{-- Links (Privasi & Syarat) --}}
            <div class="flex items-center gap-6">
                <a href="#" class="text-xs font-bold text-slate-500 hover:text-blue-600 transition">Kebijakan Privasi</a>
                <a href="#" class="text-xs font-bold text-slate-500 hover:text-blue-600 transition">Syarat & Ketentuan</a>
                <a href="#" class="text-xs font-bold text-slate-500 hover:text-blue-600 transition">Pusat Bantuan</a>
            </div>
        </div>

    </div>
</footer>