<x-app-admin-layout>
    <div class="space-y-8 animate-fade-in pb-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <li>Admin</li>
                        <li><i class="fa-solid fa-chevron-right text-[8px] mx-1"></i></li>
                        <li class="text-indigo-600">Verifikasi Medis</li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Verifikasi Identitas</h1>
                <p class="text-slate-500 text-sm mt-1">Otorisasi dokumen SIP untuk menjamin keamanan layanan medis.</p>
            </div>

            <div class="flex items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-slate-100">
                <div class="bg-indigo-600 p-3 rounded-xl shadow-lg shadow-indigo-100">
                    <i class="fa-solid fa-user-doctor text-white"></i>
                </div>
                <div class="pr-4">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Total Database</p>
                    {{-- Menggunakan total() untuk pagination jika tersedia, jika tidak count() --}}
                    <p class="text-xl font-black text-slate-900">{{ method_exists($calonDokter, 'total') ? $calonDokter->total() : $calonDokter->count() }} <span class="text-sm font-medium text-slate-400">Dokter</span></p>
                </div>
            </div>
        </div>

        {{-- FITUR BARU: SEARCH BAR --}}
        <div class="flex flex-col md:flex-row gap-4 items-center justify-between bg-white/50 p-4 rounded-[2rem] border border-slate-100">
            <form action="{{ route('admin.verifikasi') }}" method="GET" class="relative w-full md:w-96">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari nama atau nomor SIP..." 
                       class="w-full pl-12 pr-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all text-sm shadow-sm">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
            </form>
            @if(request('search'))
                <a href="{{ route('admin.verifikasi') }}" class="text-[10px] font-black text-rose-500 uppercase tracking-widest hover:underline">
                    <i class="fa-solid fa-circle-xmark mr-1"></i> Bersihkan Pencarian
                </a>
            @endif
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-200/60 shadow-xl shadow-slate-200/20 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100">
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Tenaga Medis</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Spesialisasi</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Kredensial SIP</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest text-right">Status / Keputusan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($calonDokter as $dokter)
                        <tr class="hover:bg-indigo-50/30 transition-all group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-slate-600 font-black text-lg shadow-sm">
                                            {{ substr($dokter->nama, 0, 1) }}
                                        </div>
                                        @if($dokter->status_verifikasi === 'pending')
                                            <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-amber-400 border-2 border-white rounded-full shadow-sm"></div>
                                        @elseif($dokter->status_verifikasi === 'disetujui')
                                            <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full shadow-sm"></div>
                                        @else
                                            <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-rose-500 border-2 border-white rounded-full shadow-sm"></div>
                                        @endif
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-black text-slate-800 text-sm italic">{{ $dokter->nama }}</span>
                                        <span class="text-xs text-slate-400 font-medium lowercase">{{ $dokter->email }}</span>
                                    </div>
                                </div>
                            </td>

                            <td class="px-8 py-6">
                                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 border border-slate-200">
                                    <i class="fa-solid fa-stethoscope text-[10px] text-indigo-500"></i>
                                    <span class="text-[11px] font-black uppercase tracking-tight">{{ $dokter->spesialis ?? 'Umum' }}</span>
                                </div>
                            </td>

                            <td class="px-8 py-6">
                                <div class="space-y-1">
                                    <span class="font-mono text-[11px] font-bold text-slate-700">
                                        {{ $dokter->nomor_sip }}
                                    </span>
                                    @if($dokter->file_sip)
                                        <a href="{{ asset('storage/' . $dokter->file_sip) }}" target="_blank" class="block text-indigo-600 text-[9px] font-black hover:underline uppercase tracking-widest">
                                            Buka Berkas PDF
                                        </a>
                                    @endif
                                </div>
                            </td>

                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    @if($dokter->status_verifikasi === 'pending')
                                        <div class="flex items-center gap-3 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-4 group-hover:translate-x-0">
                                            <form action="{{ route('admin.tolak', $dokter->id) }}" method="POST" onsubmit="return confirm('Tolak pendaftaran dokter ini?')">
                                                @csrf @method('PATCH')
                                                <button class="w-10 h-10 flex items-center justify-center rounded-xl border-2 border-rose-100 text-rose-500 hover:bg-rose-500 hover:text-white transition-all">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.setujui', $dokter->id) }}" method="POST" onsubmit="return confirm('Otorisasi SIP ini?')">
                                                @csrf @method('PATCH')
                                                <button class="bg-slate-900 text-white px-6 py-2.5 rounded-xl text-[11px] font-black hover:bg-emerald-600 transition-all shadow-lg shadow-slate-200">
                                                    OTORISASI
                                                </button>
                                            </form>
                                        </div>
                                    @elseif($dokter->status_verifikasi === 'disetujui')
                                        <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 px-4 py-2 rounded-xl border border-emerald-100 shadow-sm animate-fade-in">
                                            <i class="fa-solid fa-check-circle text-[10px]"></i>
                                            <span class="text-[10px] font-black uppercase tracking-widest">Sudah Aktif</span>
                                        </div>
                                    @else
                                        <div class="inline-flex items-center gap-2 bg-rose-50 text-rose-700 px-4 py-2 rounded-xl border border-rose-100 shadow-sm animate-fade-in">
                                            <i class="fa-solid fa-circle-xmark text-[10px]"></i>
                                            <span class="text-[10px] font-black uppercase tracking-widest">Ditolak</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fa-solid fa-folder-open text-slate-200 text-5xl mb-4"></i>
                                    <p class="text-slate-400 font-bold uppercase text-xs tracking-widest">Data tidak ditemukan</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- FITUR BARU: NAVIGASI HALAMAN (PAGINATION) --}}
            @if($calonDokter->hasPages())
                <div class="px-8 py-6 border-t border-slate-100 bg-slate-50/30">
                    {{ $calonDokter->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-admin-layout>