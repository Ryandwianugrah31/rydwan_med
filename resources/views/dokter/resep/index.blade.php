<x-app-dokter-layout>
    {{-- BACKGROUND DECORATION --}}
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-[600px] h-[600px] bg-emerald-50/40 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-[400px] h-[400px] bg-teal-50/40 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 brightness-100 contrast-150 mix-blend-overlay"></div>
    </div>

    {{-- CONTENT CONTAINER --}}
    <div class="min-h-screen pt-24 pb-10 px-4 sm:px-6 lg:px-8 font-sans text-slate-600">
        <div class="max-w-7xl mx-auto space-y-6">

            {{-- ALERT SUCCESS (Flash Message) --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition 
                     class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 rounded-xl text-emerald-700 shadow-sm relative mb-6">
                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <span class="font-bold">Berhasil!</span> {{ session('success') }}
                    </div>
                    <button @click="show = false" class="absolute right-4 top-1/2 -translate-y-1/2 text-emerald-400 hover:text-emerald-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            {{-- STRATEGIC HEADER SECTION (Back Button Integrated) --}}
            {{-- Tombol Kembali kini berada di sebelah kiri Judul, menghemat ruang vertikal dan mengikuti alur baca --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                
                <div class="flex items-start gap-4 sm:gap-6">
                    {{-- TOMBOL KEMBALI (Compact & Strategic) --}}
                    <a href="{{ route('dashboard') }}" 
                       class="group mt-1 flex-shrink-0 flex items-center justify-center w-12 h-12 bg-white border border-slate-200 rounded-2xl shadow-sm text-slate-400 hover:text-emerald-600 hover:border-emerald-200 hover:shadow-md hover:bg-emerald-50 transition-all duration-300"
                       title="Kembali ke Dashboard">
                        <svg class="w-6 h-6 transition-transform duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>

                    {{-- Title Group --}}
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">
                                Riwayat Resep
                            </h2>
                            <span class="hidden sm:inline-flex px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold border border-emerald-200">
                                {{ $resep->total() }} Data
                            </span>
                        </div>
                        <p class="text-slate-500 text-sm sm:text-base font-medium leading-relaxed">
                            Pantau seluruh resep digital yang telah diterbitkan.
                        </p>
                    </div>
                </div>

                {{-- ACTION BUTTON (Buat Resep) --}}
                <div class="flex items-center gap-3 pl-[4rem] lg:pl-0">
                    <a href="{{ route('resep.create') }}" 
                    class="w-full lg:w-auto group relative inline-flex items-center justify-center px-6 py-3 bg-slate-900 text-white text-sm font-bold rounded-xl shadow-lg shadow-slate-900/20 hover:shadow-slate-900/30 transition-all duration-300 transform hover:-translate-y-0.5 overflow-hidden">
                        <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-emerald-500 to-teal-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <span class="relative flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            Buat Resep Baru
                        </span>
                    </a>
                </div>
            </div>

            {{-- SEARCH & FILTER BAR --}}
            <div class="flex flex-col md:flex-row gap-4 p-1.5 bg-white/60 backdrop-blur-md border border-white/40 rounded-2xl shadow-sm z-10 relative mt-2">
                
                {{-- FORM FILTER WRAPPER --}}
                <form action="{{ route('dokter.resep.riwayat') }}" method="GET" class="flex-1 flex flex-col sm:flex-row gap-2">
                    
                    {{-- 1. INPUT SEARCH --}}
                    <div class="relative flex-1">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari nama pasien, obat, atau dosis..." 
                               class="w-full pl-10 pr-4 py-2.5 bg-white/50 hover:bg-white focus:bg-white border border-transparent focus:border-emerald-200 rounded-xl focus:ring-4 focus:ring-emerald-100 transition-all text-sm font-medium text-slate-700 placeholder-slate-400 focus:outline-none">
                    </div>

                    {{-- 2. INPUT TANGGAL (MAX DATE HARI INI) --}}
                    <div class="relative w-full sm:w-auto">
                        <input type="date" 
                               name="tanggal" 
                               value="{{ request('tanggal') }}"
                               max="{{ date('Y-m-d') }}"
                               onchange="this.form.submit()"
                               class="w-full sm:w-44 px-4 py-2.5 bg-white/50 hover:bg-white focus:bg-white border border-transparent focus:border-emerald-200 rounded-xl focus:ring-4 focus:ring-emerald-100 transition-all text-sm font-medium text-slate-600 focus:outline-none cursor-pointer">
                    </div>

                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                    
                    <button type="submit" class="hidden sm:none"></button>
                </form>

                {{-- TOMBOL SORTING & RESET --}}
                <div class="flex gap-2">
                    <a href="{{ route('dokter.resep.riwayat', array_merge(request()->query(), ['sort' => request('sort', 'desc') == 'desc' ? 'asc' : 'desc'])) }}"
                       class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-slate-600 bg-white rounded-xl border border-slate-200 hover:bg-slate-50 transition-colors shadow-sm cursor-pointer whitespace-nowrap">
                        <span>@if(request('sort') == 'asc') Terlama @else Terbaru @endif</span>
                        @if(request('sort') == 'asc')
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/></svg>
                        @else
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h5m4 0l4 4m0 0l4-4m-4 4V12"/></svg>
                        @endif
                    </a>

                    @if(request('search') || request('sort') || request('tanggal'))
                        <a href="{{ route('dokter.resep.riwayat') }}" class="px-3 py-2.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl border border-transparent transition-colors" title="Reset Filter">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            {{-- CONTENT TABLE --}}
            <div class="bg-white/70 backdrop-blur-xl rounded-[2rem] shadow-xl ring-1 ring-slate-900/5 overflow-hidden relative">
                
                {{-- Loading Bar Effect --}}
                <div class="h-1 w-full bg-gradient-to-r from-emerald-400/0 via-emerald-400/50 to-emerald-400/0 opacity-50"></div>

                @if($resep->isEmpty())
                    {{-- EMPTY STATE --}}
                    <div class="flex flex-col items-center justify-center py-20 px-4 text-center">
                        <div class="relative mb-6 group">
                            <div class="absolute inset-0 bg-emerald-100 rounded-full blur-2xl opacity-40 group-hover:opacity-60 transition-opacity"></div>
                            <div class="relative w-24 h-24 bg-gradient-to-br from-white to-slate-50 rounded-full flex items-center justify-center border-4 border-white shadow-xl ring-1 ring-slate-100">
                                <svg class="w-10 h-10 text-emerald-500/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-2">Data Tidak Ditemukan</h3>
                        <p class="text-slate-500 max-w-xs mx-auto text-sm leading-relaxed">
                            Tidak ada resep yang cocok dengan pencarian Anda.
                        </p>
                        @if(request('search') || request('tanggal'))
                            <a href="{{ route('dokter.resep.riwayat') }}" class="mt-4 text-emerald-600 font-semibold hover:underline">Reset Filter</a>
                        @endif
                    </div>
                @else
                    
                    {{-- DESKTOP TABLE --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200/60 bg-slate-50/50">
                                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pasien</th>
                                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Detail Obat</th>
                                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($resep as $item)
                                <tr class="group hover:bg-emerald-50/40 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap align-top">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold text-slate-700">{{ $item->created_at->format('d M Y') }}</span>
                                            <span class="text-xs text-slate-400 font-mono mt-0.5">{{ $item->created_at->format('H:i') }} WIB</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap align-top">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-50 to-purple-50 border border-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-600 shadow-sm">
                                                {{ substr($item->pasien->nama_pasien ?? '?', 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-slate-800">{{ $item->pasien->nama_pasien ?? 'Terhapus' }}</div>
                                                <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wide">
                                                    RM #{{ $item->pasien->id ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <div class="max-w-xs space-y-1.5">
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm font-semibold text-slate-700">{{ $item->nama_obat }}</span>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">{{ $item->dosis }}</span>
                                            </div>
                                            @if($item->catatan_dokter)
                                            <div class="flex items-start gap-1.5">
                                                <svg class="w-3 h-3 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                                                <p class="text-xs text-slate-500 italic line-clamp-1">"{{ $item->catatan_dokter }}"</p>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap align-top">
                                        @if($item->sudah_dibaca)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                                Sudah Dibaca
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-amber-50 text-amber-600 border border-amber-100">
                                                <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span></span>
                                                Terkirim
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right align-top">
                                        <div class="flex justify-end items-center gap-2">
                                            <button class="text-slate-400 hover:text-emerald-600 transition-colors p-2 hover:bg-emerald-50 rounded-lg" title="Lihat Detail">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            </button>
                                            <form action="{{ route('dokter.resep.destroy', $item->id) }}" method="POST" class="inline-block">
                                                @csrf @method('DELETE')
                                                <button type="submit" onclick="return confirm('Yakin ingin menghapus resep ini?')" class="text-slate-400 hover:text-red-600 transition-colors p-2 hover:bg-red-50 rounded-lg" title="Hapus">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- MOBILE CARD VIEW --}}
                    <div class="md:hidden grid grid-cols-1 gap-4 p-4">
                        @foreach($resep as $item)
                        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex flex-col gap-4">
                            <div class="flex justify-between items-start">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-600">
                                        {{ substr($item->pasien->nama_pasien ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-sm">{{ $item->pasien->nama_pasien ?? 'Hapus' }}</h4>
                                        <p class="text-xs text-slate-500">{{ $item->created_at->format('d M Y, H:i') }}</p>
                                    </div>
                                </div>
                                @if($item->sudah_dibaca) <div class="w-2 h-2 rounded-full bg-emerald-500"></div> @else <div class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></div> @endif
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                                <div class="flex justify-between items-start mb-1">
                                    <span class="text-sm font-bold text-slate-700">{{ $item->nama_obat }}</span>
                                    <span class="text-xs font-mono bg-white px-2 py-0.5 rounded border border-slate-200">{{ $item->dosis }}</span>
                                </div>
                                @if($item->catatan_dokter) <p class="text-xs text-slate-500 italic">"{{ $item->catatan_dokter }}"</p> @endif
                            </div>
                            <div class="flex justify-between items-center pt-2 border-t border-slate-50">
                                <span class="text-xs font-bold {{ $item->sudah_dibaca ? 'text-emerald-600' : 'text-amber-600' }}">
                                    {{ $item->sudah_dibaca ? 'Sudah Dibaca' : 'Terkirim' }}
                                </span>
                                <div class="flex items-center gap-3">
                                    <form action="{{ route('dokter.resep.destroy', $item->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Hapus resep ini?')" class="text-xs font-bold text-red-400 hover:text-red-600">Hapus</button>
                                    </form>
                                    <button class="text-xs font-bold text-slate-600 flex items-center gap-1 hover:text-emerald-600">
                                        Detail <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- PAGINATION --}}
                    @if($resep->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                        {{ $resep->links() }}
                    </div>
                    @endif
                @endif
            </div>
            
        </div>
    </div>
</x-app-dokter-layout>