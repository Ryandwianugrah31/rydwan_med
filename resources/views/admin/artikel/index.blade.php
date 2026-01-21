<x-app-admin-layout>
    <div class="space-y-8 animate-fade-in pb-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <li>Admin</li>
                        <li><i class="fa-solid fa-chevron-right text-[8px] mx-1"></i></li>
                        <li class="text-indigo-600">Konten Edukasi</li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Manajemen Artikel</h1>
                <p class="text-slate-500 text-sm mt-1">Kelola informasi dan edukasi yang tampil di aplikasi pasien.</p>
            </div>

            <a href="{{ route('admin.artikel.tambah') }}" class="inline-flex items-center gap-3 bg-slate-900 text-white px-6 py-4 rounded-2xl text-sm font-black hover:bg-indigo-600 transition-all shadow-xl shadow-slate-200">
                <i class="fa-solid fa-plus"></i>
                TULIS ARTIKEL
            </a>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-200/60 shadow-xl shadow-slate-200/20 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100">
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Artikel</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Kategori</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Penulis</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest">Tanggal</th>
                            <th class="px-8 py-5 text-[11px] uppercase font-black text-slate-500 tracking-widest text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($artikels as $artikel)
                        <tr class="hover:bg-slate-50/50 transition-all group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-12 rounded-lg bg-slate-100 overflow-hidden flex-shrink-0">
                                        @if($artikel->gambar)
                                            <img src="{{ asset('storage/' . $artikel->gambar) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                <i class="fa-solid fa-image"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <span class="font-bold text-slate-800 text-sm line-clamp-1">{{ $artikel->judul }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-tight">
                                    {{ $artikel->kategori }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-xs font-bold text-slate-600">{{ $artikel->admin->nama ?? 'Admin' }}</span>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-xs text-slate-400">{{ $artikel->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button class="p-2 text-slate-400 hover:text-indigo-600 transition-colors"><i class="fa-solid fa-pen-to-square"></i></button>
                                    <button class="p-2 text-slate-400 hover:text-rose-600 transition-colors"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <p class="text-slate-400 text-sm font-medium">Belum ada artikel yang diterbitkan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($artikels->hasPages())
                <div class="px-8 py-4 border-t border-slate-100">
                    {{ $artikels->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-admin-layout>