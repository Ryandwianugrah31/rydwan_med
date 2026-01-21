<x-app-admin-layout>
    <div class="space-y-8 animate-fade-in pb-10">
        {{-- Header --}}
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <li>Sistem</li>
                    <li><i class="fa-solid fa-chevron-right text-[8px] mx-1"></i></li>
                    <li class="text-indigo-600">Riwayat Aktivitas</li>
                </ol>
            </nav>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Audit Log Aktivitas</h1>
            <p class="text-slate-500 text-sm mt-1">Memantau seluruh tindakan yang dilakukan oleh administrator sistem.</p>
        </div>

        {{-- Tabel Riwayat --}}
        <div class="bg-white rounded-[2.5rem] border border-slate-200/60 shadow-xl shadow-slate-200/20 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100">
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Waktu</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Administrator</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Aksi / Aktivitas</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest text-center">Modul</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($riwayat as $log)
                        <tr class="hover:bg-slate-50/50 transition-all group">
                            <td class="px-8 py-6">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-slate-700">{{ \Carbon\Carbon::parse($log->created_at)->translatedFormat('d M Y') }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium tracking-tighter uppercase">{{ \Carbon\Carbon::parse($log->created_at)->format('H:i:s') }} WIB</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-[10px] font-black italic">
                                        {{ substr($log->nama_admin, 0, 2) }}
                                    </div>
                                    <span class="font-bold text-slate-800 text-sm">{{ $log->nama_admin }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <p class="text-sm text-slate-600 leading-relaxed font-medium">
                                    <span class="text-indigo-500 mr-1"><i class="fa-solid fa-circle-dot text-[8px]"></i></span>
                                    {{ $log->aktivitas }}
                                </p>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <span class="px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-wider
                                    {{ $log->tipe == 'artikel' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-blue-50 text-blue-600 border border-blue-100' }}">
                                    {{ $log->tipe }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center justify-center opacity-30">
                                    <i class="fa-solid fa-clock-rotate-left text-5xl mb-4"></i>
                                    <p class="text-sm font-bold uppercase tracking-widest">Belum ada rekaman aktivitas</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($riwayat->hasPages())
            <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
                {{ $riwayat->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-admin-layout>