<x-app-layout>
    @push('styles')
    <style>
        .premium-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
        }
        .premium-card:hover {
            border-color: #3b82f6;
            box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.08);
        }
        .dot-animation {
            animation: pulse-blue 2s infinite;
        }
        @keyframes pulse-blue {
            0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }
    </style>
    @endpush

    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-[10px] font-black text-slate-400 hover:text-blue-600 transition-all tracking-[0.2em] mb-2 uppercase">
                    <i class="fa-solid fa-chevron-left"></i> Dashboard
                </a>
                <h2 class="font-black text-4xl text-slate-900 tracking-tight">
                    Inbox <span class="text-blue-600">Resep</span>
                </h2>
            </div>
            
            {{-- Widget Notifikasi - DIPERTAHANKAN SESUAI PERMINTAAN --}}
            <div class="flex items-center gap-4 bg-blue-600 p-1.5 pr-6 rounded-2xl shadow-lg shadow-blue-200 text-white">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-md">
                    <i class="fa-solid fa-user-injured text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-blue-100 uppercase tracking-widest leading-none">Status Resep</p>
                    <p class="text-lg font-black leading-none mt-1">
                        {{ $daftarObat->where('sudah_dibaca', false)->count() }} Baru
                    </p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-4">
                @forelse($daftarObat as $obat)
                    <div class="premium-card rounded-[2rem] overflow-hidden flex flex-col md:flex-row bg-white">
                        
                        {{-- Info Status --}}
                        <div class="md:w-1/4 p-8 flex flex-col items-center justify-center bg-slate-50/50 border-r border-slate-100">
                            <div class="relative mb-4">
                                <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center text-blue-600 border border-slate-100">
                                    <i class="fa-solid fa-file-prescription text-3xl"></i>
                                </div>
                                @if(!$obat->sudah_dibaca)
                                    <div class="absolute -top-1 -right-1 w-4 h-4 bg-blue-500 rounded-full border-2 border-white dot-animation"></div>
                                @endif
                            </div>
                            
                            @if($obat->sudah_dibaca)
                                <span class="text-[10px] font-black text-green-600 uppercase tracking-widest bg-green-50 px-3 py-1 rounded-full">Telah Dibaca</span>
                            @else
                                <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full">Belum Dibaca</span>
                            @endif
                        </div>

                        {{-- Info Utama --}}
                        <div class="flex-1 p-8">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">{{ $obat->created_at->translatedFormat('d M Y') }}</p>
                            <h3 class="text-2xl font-black text-slate-800 mb-4 tracking-tight group-hover:text-blue-600 transition-colors">
                                {{ $obat->nama_obat }}
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {{-- Nama Dokter - PERBAIKAN LOGIKA DISINI --}}
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500">
                                        <i class="fa-solid fa-user-doctor text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-bold text-slate-400 uppercase leading-none mb-1">Dokter Pengirim</p>
                                        {{-- Cari bagian nama dokter dan ganti menjadi: --}}
<p class="text-sm font-black text-slate-700">
    dr. {{ $obat->dokter->nama ?? 'Nama Tidak Terdata' }}
</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
                                        <i class="fa-solid fa-clock text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-bold text-slate-400 uppercase leading-none mb-1">Dosis / Aturan</p>
                                        <p class="text-sm font-black text-slate-700">{{ $obat->dosis }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="md:w-1/4 p-8 flex flex-col justify-center gap-2">
                            <a href="{{ route('resep.show', $obat->id) }}" class="w-full py-3 bg-slate-900 text-white text-center rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-blue-600 transition-all shadow-lg shadow-slate-200">
                                Detail Resep
                            </a>
                            <a href="{{ route('resep.cetak', $obat->id) }}" target="_blank" class="w-full py-3 bg-white border border-slate-200 text-slate-600 text-center rounded-xl font-bold text-xs uppercase tracking-widest hover:border-blue-600 hover:text-blue-600 transition-all">
                                Cetak PDF
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-20 bg-white rounded-[2rem] border-2 border-dashed border-slate-200">
                        <p class="text-slate-400 font-medium italic">Tidak ada resep untuk saat ini.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $daftarObat->links() }}
            </div>
        </div>
    </div>
</x-app-layout>