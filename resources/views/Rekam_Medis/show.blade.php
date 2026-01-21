<x-app-dokter-layout>
    @push('scripts')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f8fafc; 
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.03);
        }

        .resep-paper {
            background-color: #ffffff;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 25px 25px;
            font-family: 'JetBrains Mono', monospace;
            position: relative;
        }

        .resep-paper::after {
            content: "";
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 12px;
            background: linear-gradient(-45deg, #f8fafc 6px, transparent 0), 
                        linear-gradient(45deg, #f8fafc 6px, transparent 0);
            background-size: 12px 12px;
        }

        .orb {
            position: fixed; border-radius: 50%; filter: blur(120px); z-index: -1; opacity: 0.4;
        }
    </style>
    @endpush

    {{-- DECORATIVE BACKGROUND --}}
    <div class="orb w-[600px] h-[600px] bg-indigo-100/50 -top-24 -right-24"></div>
    <div class="orb w-[500px] h-[500px] bg-cyan-50 bottom-10 left-10"></div>

    {{-- CONTAINER UTAMA --}}
    {{-- pt-24 di bawah ini adalah kunci untuk menurunkan posisi seluruh konten --}}
    <div class="pt-32 pb-24 px-4 sm:px-6 lg:px-16 max-w-[1400px] mx-auto">
        
        {{-- HEADER AREA (TIDAK STICKY) --}}
        <div class="mb-12">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
                <div class="flex items-center gap-6">
                    {{-- TOMBOL KEMBALI --}}
                    <a href="{{ route('rekam-medis.index') }}" 
                       class="group flex items-center gap-3 px-6 py-4 bg-white hover:bg-slate-900 text-slate-600 hover:text-white rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-sm border border-slate-200">
                        <i class="fa-solid fa-arrow-left-long group-hover:-translate-x-1 transition-transform"></i>
                        Kembali Ke Arsip
                    </a>
                    <div class="h-12 w-px bg-slate-200 hidden md:block"></div>
                    <div>
                        <h1 class="text-3xl font-black text-slate-900 tracking-tighter leading-none mb-2">Detail Rekam Medis</h1>
                        <p class="text-indigo-500 font-bold text-xs uppercase tracking-widest">Laporan Pemeriksaan: #RM-{{ $rm->id }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 w-full lg:w-auto">
                    <a href="{{ route('rekam-medis.edit', $rm->id) }}" 
                       class="flex-1 lg:flex-none text-center px-8 py-4 bg-amber-50 text-amber-600 rounded-2xl font-black text-xs uppercase tracking-widest border border-amber-100 hover:bg-amber-100 transition-all">
                        <i class="fa-solid fa-pen-to-square mr-2"></i> Edit
                    </a>
                    <a href="{{ route('rekam-medis.print', $rm->id) }}" target="_blank" 
                       class="flex-1 lg:flex-none text-center px-8 py-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-indigo-100 hover:bg-slate-900 transition-all">
                        <i class="fa-solid fa-print mr-2"></i> Cetak Dokumen
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            {{-- SIDEBAR: INFO PASIEN --}}
            <div class="lg:col-span-4">
                <div class="space-y-6">
                    <div class="glass-card p-8 rounded-[3rem] text-center overflow-hidden relative">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-50/50 rounded-full"></div>
                        
                        <div class="relative z-10">
                            <div class="w-24 h-24 bg-gradient-to-br from-indigo-600 to-violet-500 rounded-[2rem] mx-auto mb-6 flex items-center justify-center text-white text-3xl font-black shadow-xl ring-4 ring-white">
                                {{ substr($rm->pasien->nama_pasien ?? 'P', 0, 1) }}
                            </div>
                            <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tight">{{ $rm->pasien->nama_pasien ?? 'Tanpa Nama' }}</h2>
                            <p class="text-[10px] font-black text-slate-400 mt-1 uppercase tracking-widest">Pasien Terdaftar</p>

                            <div class="mt-8 space-y-3">
                                <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl border border-slate-100 text-left">
                                    <span class="text-[9px] font-black text-slate-400 uppercase">ID Pasien</span>
                                    <span class="text-xs font-bold text-slate-700">#{{ str_pad($rm->pasien->id ?? 0, 5, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl border border-slate-100 text-left">
                                    <span class="text-[9px] font-black text-slate-400 uppercase">Tgl Periksa</span>
                                    <span class="text-xs font-bold text-slate-700">{{ \Carbon\Carbon::parse($rm->tgl_periksa)->translatedFormat('d M Y') }}</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl border border-slate-100 text-left">
                                    <span class="text-[9px] font-black text-slate-400 uppercase">Dokter</span>
                                    <span class="text-xs font-bold text-indigo-600 text-right">{{ $rm->dokter->user->name ?? 'Dr. Umum' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ALERGI BOX --}}
                    <div class="bg-rose-50 border-2 border-rose-100 p-8 rounded-[2.5rem]">
                        <div class="flex items-center gap-3 text-rose-600 mb-3">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest">Riwayat Alergi</span>
                        </div>
                        <p class="text-sm font-bold text-rose-700 leading-relaxed">
                            {{ $rm->pasien->alergi_obat ?? 'Tidak ada riwayat alergi yang ditemukan.' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- CONTENT: DATA MEDIS --}}
            <div class="lg:col-span-8 space-y-8">
                <div class="glass-card p-10 rounded-[3.5rem]">
                    
                    {{-- KELUHAN --}}
                    <section class="mb-12">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-10 h-10 bg-slate-900 text-white rounded-xl flex items-center justify-center font-black shadow-lg">S</div>
                            <h3 class="font-black text-slate-400 uppercase text-[10px] tracking-widest">Subjective (Keluhan)</h3>
                        </div>
                        <div class="p-8 bg-slate-50 rounded-[2rem] border border-slate-100 italic font-bold text-slate-700 leading-relaxed text-lg">
                            "{{ $rm->keluhan }}"
                        </div>
                    </section>

                    {{-- DIAGNOSA --}}
                    <section class="mb-12">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-10 h-10 bg-indigo-600 text-white rounded-xl flex items-center justify-center font-black shadow-lg">A</div>
                            <h3 class="font-black text-slate-400 uppercase text-[10px] tracking-widest">Assessment (Diagnosa)</h3>
                        </div>
                        <div class="text-3xl font-black text-slate-900 border-l-8 border-indigo-600 pl-6 uppercase tracking-tighter">
                            {{ $rm->diagnosa }}
                        </div>
                    </section>

                    {{-- RESEP --}}
                    <section>
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center font-black shadow-lg">P</div>
                                <h3 class="font-black text-slate-400 uppercase text-[10px] tracking-widest">Prescription (Resep)</h3>
                            </div>
                            <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[9px] font-black rounded-full border border-emerald-100">SAH SECARA DIGITAL</span>
                        </div>
                        
                        <div class="resep-paper border-2 border-slate-900 rounded-[2.5rem] p-10">
                            <span class="text-5xl font-black italic text-slate-900 mb-8 block">R/</span>
                            <div class="text-xl text-slate-800 leading-[3rem] font-bold min-h-[200px]">
                                {!! nl2br(e($rm->resep)) !!}
                            </div>
                            <div class="mt-12 text-right">
                                <p class="text-[10px] font-black text-slate-400 uppercase">Dokter Pemeriksa</p>
                                <p class="text-xl font-black text-slate-900 uppercase underline decoration-indigo-500 decoration-4 underline-offset-8">{{ Auth::user()->name }}</p>
                            </div>
                        </div>
                    </section>
                </div>

                {{-- FOOTER INFO --}}
                <div class="flex justify-between items-center px-10 py-6 bg-slate-200/50 rounded-3xl border border-slate-200">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Input: {{ $rm->created_at->format('d/m/Y H:i') }}</p>
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Update: {{ $rm->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-dokter-layout>