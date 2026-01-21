<x-app-admin-layout>
    <div class="space-y-6 animate-fade-in pb-10">
        {{-- Header & Search Section --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Panel Dokter</h1>
                <p class="text-slate-500 text-sm mt-1">Otoritas penuh untuk mengelola kredensial dan akses dokter.</p>
            </div>
            
            <form action="{{ route('admin.kelola.dokter') }}" method="GET" class="relative group">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Nama, SIP, atau Spesialis..." 
                    class="w-full md:w-72 pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none shadow-sm">
                <i class="fa-solid fa-user-md absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors"></i>
            </form>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-[2.5rem] border border-slate-200/60 shadow-xl shadow-slate-200/20 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100">
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Informasi Dokter</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Keahlian & Lisensi</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Status</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest text-right">Aksi Strategis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($dokters as $dokter)
                        <tr class="hover:bg-slate-50/50 transition-all group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-indigo-100 flex items-center justify-center text-indigo-600 font-black shadow-inner">
                                        {{ substr($dokter->nama, 0, 1) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-slate-800 text-sm italic">dr. {{ $dokter->nama }}</span>
                                        <span class="text-xs text-slate-400">{{ $dokter->user->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col">
                                    <span class="text-xs font-black text-indigo-600 uppercase tracking-tighter">{{ $dokter->spesialisasi }}</span>
                                    <span class="text-[10px] font-mono text-slate-400 mt-1">REG: {{ $dokter->nomor_sip }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                @if($dokter->user->is_active)
                                    <span class="px-3 py-1.5 rounded-xl bg-emerald-500 text-white text-[9px] font-black uppercase tracking-widest shadow-lg shadow-emerald-200">Aktif</span>
                                @else
                                    <span class="px-3 py-1.5 rounded-xl bg-slate-800 text-white text-[9px] font-black uppercase tracking-widest shadow-lg shadow-slate-200">Suspended</span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-right">
                                <form action="{{ route('admin.user.toggle', $dokter->user->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" 
                                        class="px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-[0.1em] transition-all border-2
                                        {{ $dokter->user->is_active ? 'border-rose-100 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white hover:shadow-lg hover:shadow-rose-200' : 'border-emerald-100 text-emerald-600 hover:bg-emerald-600 hover:border-emerald-600 hover:text-white hover:shadow-lg hover:shadow-emerald-200' }}">
                                        {{ $dokter->user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-8 py-20 text-center text-slate-400">Pencarian tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
                {{ $dokters->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</x-app-admin-layout>