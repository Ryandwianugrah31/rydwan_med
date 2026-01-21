<x-app-layout>
    <div class="py-12 bg-[#F8FAFC] min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Header & Tombol Kembali --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
                <div>
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Riwayat <span class="text-indigo-600">Medis</span></h2>
                    <p class="text-slate-500 mt-1 font-medium">Lacak perjalanan kesehatan dan diagnosa Anda.</p>
                </div>
                
                <a href="{{ route('pasien.index') }}" 
                   class="inline-flex items-center justify-center px-6 py-3 bg-white text-slate-700 font-bold rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:bg-slate-50 transition-all duration-300 group">
                    <i class="fa-solid fa-arrow-left-long mr-3 group-hover:-translate-x-2 transition-transform"></i>
                    Kembali ke Dashboard
                </a>
            </div>

            {{-- Timeline Container --}}
            <div class="relative">
                {{-- Garis Tengah Vertical --}}
                <div class="absolute left-4 md:left-8 top-0 bottom-0 w-1 bg-gradient-to-b from-indigo-500 via-purple-400 to-transparent rounded-full opacity-20"></div>

                @forelse($rekamMedis as $rm)
                <div class="relative pl-12 md:pl-20 mb-12 animate-in fade-in slide-in-from-bottom-10 duration-700">
                    
                    {{-- Dot Indikator --}}
                    <div class="absolute left-[11px] md:left-[27px] top-2">
                        <div class="h-[18px] w-[18px] rounded-full bg-white border-4 border-indigo-600 shadow-[0_0_15px_rgba(79,70,229,0.4)] z-10"></div>
                    </div>

                    {{-- Card Riwayat --}}
                    <div class="bg-white rounded-[2.5rem] p-8 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.05)] border border-white hover:border-indigo-100 transition-all duration-500 group">
                        
                        {{-- Top Section: Tanggal & Dokter --}}
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 border-b border-slate-50 pb-6 gap-4">
                            <div class="flex items-center">
                                <div class="h-14 w-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-xl shadow-inner">
                                    <i class="fa-solid fa-calendar-check"></i>
                                </div>
                                <div class="ml-4">
                                    <span class="text-xs font-black text-indigo-500 uppercase tracking-[0.2em]">Sesi Konsultasi</span>
                                    <h4 class="text-lg font-bold text-slate-800 uppercase italic leading-none">
                                        {{ \Carbon\Carbon::parse($rm->tgl_periksa)->translatedFormat('d F Y') }}
                                    </h4>
                                </div>
                            </div>
                            
                            <div class="bg-slate-50 px-5 py-3 rounded-2xl border border-slate-100 flex items-center">
                                <div class="text-right mr-3">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase leading-none mb-1">Dokter Pemeriksa</p>
                                    <p class="text-sm font-black text-slate-700 leading-none">{{ $rm->dokter->nama_dokter ?? 'Dr. Spesialis' }}</p>
                                </div>
                                <i class="fa-solid fa-user-doctor text-slate-300 text-xl"></i>
                            </div>
                        </div>

                        {{-- Diagnosa Utama --}}
                        <div class="mb-8">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Hasil Diagnosa</p>
                            <h3 class="text-2xl font-black text-slate-900 group-hover:text-indigo-600 transition-colors duration-300 italic">
                                {{ $rm->diagnosa }}
                            </h3>
                        </div>

                        {{-- Detail Grid --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Keluhan --}}
                            <div class="relative p-5 rounded-3xl bg-slate-50/50 border border-slate-100 overflow-hidden">
                                <div class="relative z-10">
                                    <div class="flex items-center mb-3">
                                        <i class="fa-solid fa-comment-medical text-slate-400 mr-2"></i>
                                        <p class="text-xs font-bold text-slate-500 uppercase">Keluhan Pasien</p>
                                    </div>
                                    <p class="text-slate-600 italic leading-relaxed text-sm">"{{ $rm->keluhan }}"</p>
                                </div>
                            </div>

                            {{-- Resep/Instruksi --}}
                            <div class="relative p-5 rounded-3xl bg-emerald-50/40 border border-emerald-100 overflow-hidden group/resep">
                                <div class="relative z-10">
                                    <div class="flex items-center mb-3 text-emerald-600">
                                        <i class="fa-solid fa-pills mr-2"></i>
                                        <p class="text-xs font-bold uppercase tracking-wider">Rencana Pengobatan</p>
                                    </div>
                                    <div class="bg-white/60 rounded-xl p-3 text-emerald-900 font-mono text-xs leading-relaxed border border-emerald-100">
                                        {{ $rm->resep }}
                                    </div>
                                </div>
                                <i class="fa-solid fa-prescription absolute -right-4 -bottom-4 text-6xl text-emerald-200/30 -rotate-12"></i>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                {{-- State Kosong --}}
                <div class="text-center py-24 bg-white rounded-[3rem] border-2 border-dashed border-slate-200">
                    <div class="h-24 w-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-folder-open text-slate-300 text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">Belum Ada Catatan Medis</h3>
                    <p class="text-slate-400 max-w-xs mx-auto mt-2">Riwayat pemeriksaan Anda akan muncul di sini setelah Anda melakukan konsultasi dengan dokter.</p>
                </div>
                @endforelse

            </div>
        </div>
    </div>

    <style>
        @keyframes slide-up {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-in {
            animation: slide-up 0.8s ease-out forwards;
        }
    </style>
</x-app-layout>