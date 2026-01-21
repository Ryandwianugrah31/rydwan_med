<x-app-admin-layout>
    <div class="space-y-6 animate-fade-in pb-10">
        {{-- Header & Search Section --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Database Pasien</h1>
                <p class="text-slate-500 text-sm mt-1">Mengelola akses dan memantau seluruh pengguna pasien.</p>
            </div>
            
            {{-- Search Bar --}}
            <form action="{{ route('admin.kelola.pasien') }}" method="GET" class="relative group">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama atau email..." 
                    class="w-full md:w-72 pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none shadow-sm">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors"></i>
            </form>
        </div>

        {{-- Table Container --}}
        <div class="bg-white rounded-[2.5rem] border border-slate-200/60 shadow-xl shadow-slate-200/20 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100">
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Data Pasien</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Tanggal Bergabung</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest text-center">Status Akses</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($pasiens as $pasien)
                        <tr class="hover:bg-slate-50/50 transition-all group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-lg shadow-indigo-200">
                                        {{ substr($pasien->name, 0, 1) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-slate-800 text-sm">{{ $pasien->name }}</span>
                                        <span class="text-xs text-slate-400">{{ $pasien->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-sm font-medium text-slate-600">{{ $pasien->created_at->translatedFormat('d F Y') }}</span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                @if($pasien->is_active)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-wider border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2 animate-pulse"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-rose-50 text-rose-600 text-[10px] font-black uppercase tracking-wider border border-rose-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-2"></span> Terblokir
                                    </span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-right">
                                <form action="{{ route('admin.user.toggle', $pasien->id) }}" method="POST" onsubmit="return confirm('Ubah status akses akun ini?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" 
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-[11px] font-black uppercase tracking-widest transition-all
                                        {{ $pasien->is_active ? 'text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white' : 'text-emerald-600 bg-emerald-50 hover:bg-emerald-600 hover:text-white' }}">
                                        <i class="fa-solid {{ $pasien->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                        {{ $pasien->is_active ? 'Ban Pasien' : 'Pulihkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center opacity-30">
                                    <i class="fa-solid fa-users-slash text-5xl mb-4"></i>
                                    <p class="font-bold uppercase tracking-widest">Tidak ada pasien ditemukan</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
                {{ $pasiens->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</x-app-admin-layout>