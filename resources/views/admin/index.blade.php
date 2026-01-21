<x-app-admin-layout>
    <div class="space-y-8 animate-fade-in">
        {{-- Header --}}
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard Admin</h1>
            <p class="text-slate-500 mt-1">Ringkasan aktivitas platform MedisCore hari ini.</p>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Card Pasien --}}
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 group hover:border-indigo-200 transition-all">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-users text-xl"></i>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Total Pasien</p>
                        <h4 class="text-3xl font-black text-slate-900">{{ $totalPasien }}</h4>
                    </div>
                </div>
            </div>

            {{-- Card Dokter --}}
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 group hover:border-indigo-200 transition-all">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-user-md text-xl"></i>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Dokter Aktif</p>
                        <h4 class="text-3xl font-black text-slate-900">{{ $totalDokter }}</h4>
                    </div>
                </div>
            </div>

            {{-- Card Alert Verifikasi --}}
            <a href="{{ route('admin.verifikasi') }}" class="bg-slate-900 p-8 rounded-[2rem] shadow-xl shadow-slate-200 hover:bg-indigo-600 transition-all group overflow-hidden relative">
                <div class="relative z-10">
                    <p class="text-indigo-200 text-xs font-bold uppercase tracking-widest">Antrean Verifikasi</p>
                    <h4 class="text-3xl font-black text-white mt-1">{{ $dokterPendingCount }}</h4>
                    <p class="text-indigo-300 text-[10px] mt-2 italic font-medium">Klik untuk otorisasi →</p>
                </div>
                <i class="fa-solid fa-file-shield absolute right-[-10px] bottom-[-10px] text-7xl text-white/5 group-hover:rotate-12 transition-transform"></i>
            </a>
        </div>

        {{-- Aktivitas Terbaru (Placeholder) --}}
        <div class="bg-white rounded-[2.5rem] border border-slate-100 p-10">
            <h3 class="font-bold text-slate-800 flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                Status Sistem Terkini
            </h3>
            <div class="mt-6 border-l-2 border-slate-100 ml-3 space-y-8">
                <div class="relative pl-8">
                    <div class="absolute left-[-9px] top-0 w-4 h-4 rounded-full bg-white border-4 border-indigo-600"></div>
                    <p class="text-sm font-bold text-slate-800 italic">"Menunggu tindakan admin untuk verifikasi tenaga medis baru."</p>
                    <p class="text-[10px] text-slate-400 uppercase mt-1">Otomatis • Sekarang</p>
                </div>
            </div>
        </div>
    </div>
</x-app-admin-layout>