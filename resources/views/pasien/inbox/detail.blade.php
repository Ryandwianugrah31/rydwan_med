<x-app-layout>
    @push('styles')
    <style>
        .font-impact { font-family: 'Inter', sans-serif; }
        
        .ultra-card {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            border-radius: 2.5rem;
        }

        .status-badge {
            background: #065f46;
            color: #ffffff;
            padding: 8px 18px;
            border-radius: 9999px;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }
    </style>
    @endpush

    <div class="py-12 bg-slate-100 min-h-screen font-impact">
        <div class="max-w-5xl mx-auto px-6">
            
            {{-- Navigasi --}}
            <div class="flex items-center justify-between mb-8">
                <a href="{{ route('resep.inbox') }}" class="flex items-center gap-3 text-slate-800 hover:text-blue-700 transition-all">
                    <div class="w-11 h-11 bg-slate-900 text-white rounded-2xl flex items-center justify-center shadow-lg hover:scale-105 transition-transform">
                        <i class="fa-solid fa-chevron-left"></i>
                    </div>
                    <span class="font-black text-sm uppercase tracking-widest">Kembali</span>
                </a>
                <div class="status-badge shadow-lg shadow-emerald-100">
                    <i class="fa-solid fa-check-circle mr-2"></i>Verified Document
                </div>
            </div>

            {{-- Main Container --}}
            <div class="ultra-card overflow-hidden">
                
                {{-- Header: Judul Obat --}}
                <div class="bg-slate-900 p-10 md:p-14 border-b-8 border-blue-600">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div class="space-y-2">
                            <p class="text-blue-400 font-black text-xs uppercase tracking-[0.3em]">Digital Prescription</p>
                            <h1 class="text-4xl md:text-6xl font-black text-white tracking-tight">
                                {{ $resep->nama_obat }}
                            </h1>
                        </div>
                        <div class="bg-white/10 p-5 rounded-2xl border border-white/20 backdrop-blur-md">
                            <p class="text-slate-400 text-[10px] font-black uppercase mb-1">ID Transaksi</p>
                            <p class="text-white font-mono text-2xl font-bold italic">#RX-{{ $resep->id + 1000 }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12">
                    
                    {{-- Sisi Kiri: Informasi Medis (Dosis & Catatan) --}}
                    <div class="lg:col-span-7 p-8 md:p-12 space-y-12 border-r-2 border-slate-100 bg-white">
                        
                        {{-- Aturan Pakai --}}
                        <div class="space-y-6">
                            <div class="flex items-center justify-between">
                                <h3 class="text-slate-900 font-black text-sm uppercase tracking-[0.2em] flex items-center gap-3">
                                    <span class="w-8 h-1 bg-blue-600 rounded-full"></span>
                                    Aturan Konsumsi
                                </h3>
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-[10px] font-black uppercase rounded-md">Penting</span>
                            </div>

                            <div class="relative group">
                                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-[2rem] blur opacity-10 group-hover:opacity-15 transition duration-1000"></div>
                                <div class="relative p-10 rounded-[2rem] bg-blue-50 border-2 border-blue-100 overflow-hidden">
                                    <i class="fa-solid fa-clock-rotate-left absolute -right-4 -bottom-4 text-8xl text-blue-200/40 -rotate-12"></i>
                                    
                                    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center gap-8">
                                        <div class="w-20 h-20 bg-blue-600 text-white rounded-3xl flex items-center justify-center text-4xl shadow-2xl shadow-blue-300 shrink-0">
                                            <i class="fa-solid fa-capsules"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-blue-600 uppercase tracking-widest mb-1">Dosis Harian:</p>
                                            <p class="text-5xl md:text-6xl font-black text-slate-900 tracking-tighter leading-none mb-4">
                                                {{ $resep->dosis }}
                                            </p>
                                            <div class="flex items-center gap-2 text-blue-800 bg-blue-200/50 px-3 py-1 rounded-lg w-fit">
                                                <i class="fa-solid fa-circle-info text-xs"></i>
                                                <span class="text-xs font-black uppercase tracking-wide italic">Gunakan Sesuai Jadwal</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Instruksi Dokter --}}
                        <div class="space-y-6">
                            <h3 class="text-slate-900 font-black text-sm uppercase tracking-[0.2em] flex items-center gap-3">
                                <span class="w-8 h-1 bg-slate-300 rounded-full"></span>
                                Catatan Dokter
                            </h3>
                            
                            <div class="relative p-10 rounded-[2rem] bg-slate-50 border-2 border-slate-200/60 overflow-hidden group">
                                <div class="absolute top-0 right-0 p-8">
                                    <i class="fa-solid fa-quote-right text-5xl text-slate-200"></i>
                                </div>
                                
                                <div class="relative z-10 flex gap-6">
                                    <div class="w-12 h-12 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 shrink-0 shadow-sm">
                                        <i class="fa-solid fa-comment-medical text-xl"></i>
                                    </div>
                                    <div class="space-y-4 pr-10">
                                        <p class="text-xl text-slate-700 font-bold leading-relaxed">
                                            "{{ $resep->catatan_dokter ?? 'Tidak ada pesan tambahan. Jika gejala berlanjut segera hubungi Klinik Rydwan Med Jetis.' }}"
                                        </p>
                                        <div class="h-1 w-12 bg-blue-600 rounded-full"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Sisi Kanan: Dokter & CTA --}}
                    <div class="lg:col-span-5 p-8 md:p-12 bg-slate-50/50 flex flex-col justify-between gap-12">
                        
                        {{-- Card Dokter --}}
                        <div class="space-y-8">
                            <div class="flex items-center gap-6 p-2">
                                <div class="w-24 h-24 bg-slate-900 text-white rounded-[2rem] flex items-center justify-center text-5xl font-black shadow-2xl border-4 border-white transform rotate-3 hover:rotate-0 transition-transform duration-300">
                                    {{ substr($resep->dokter->nama ?? 'D', 0, 1) }}
                                </div>
                                <div class="space-y-1">
                                    <p class="text-blue-600 font-black text-xs uppercase tracking-widest leading-none mb-1">Dokter Pengirim</p>
                                    <h4 class="text-2xl font-black text-slate-900 leading-tight">dr. {{ $resep->dokter->nama ?? 'Tidak Terdata' }}</h4>
                                    <span class="inline-block px-3 py-1 bg-white border border-slate-200 text-slate-500 text-[10px] font-black uppercase rounded-lg tracking-tighter">
                                        {{ $resep->dokter->spesialis ?? 'Spesialis Umum' }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-6 p-6 bg-white rounded-3xl border border-slate-200 shadow-sm">
                                <div>
                                    <p class="text-slate-400 font-black text-[9px] uppercase tracking-widest mb-1">Diterbitkan</p>
                                    <p class="text-sm font-black text-slate-800">{{ $resep->created_at->translatedFormat('d M Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-slate-400 font-black text-[9px] uppercase tracking-widest mb-1">Unit Klinik</p>
                                    <p class="text-sm font-black text-slate-800 tracking-tight">Rydwan Med</p>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Utama --}}
                        <div class="space-y-4">
                            <a href="{{ route('resep.cetak', $resep->id) }}" target="_blank" 
                               class="flex items-center justify-center gap-4 w-full py-7 bg-blue-600 text-white rounded-3xl font-black text-sm uppercase tracking-[0.2em] hover:bg-slate-900 shadow-2xl shadow-blue-200 transition-all duration-300 active:scale-95 group">
                                <i class="fa-solid fa-print text-2xl group-hover:rotate-12 transition-transform"></i>
                                Cetak Resep Digital
                            </a>
                            <div class="flex items-center justify-center gap-2">
                                <i class="fa-solid fa-shield-halved text-slate-300 text-xs"></i>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Dokumen Resmi Terenkripsi</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer: Informasi Keamanan (Tanpa QR Code) --}}
                <div class="bg-slate-900 p-8 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-blue-400 text-2xl">
                            <i class="fa-solid fa-fingerprint"></i>
                        </div>
                        <div>
                            <p class="text-white font-black text-xs uppercase tracking-widest">Rydwan Med Secure Document</p>
                            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-tighter">Otentikasi Digital Sah Tanpa Tanda Tangan Basah</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-blue-500 font-black text-xs uppercase tracking-[0.5em]">Certified RX System</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>