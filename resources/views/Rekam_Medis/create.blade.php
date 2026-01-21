<x-app-dokter-layout>
    {{-- 1. ADVANCED ASSETS & STYLES --}}
    @push('scripts')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; scroll-behavior: smooth; }
        
        /* Glassmorphism Refined */
        .glass-panel {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-panel:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -15px rgba(0,0,0,0.05);
        }

        /* Modern Input Focus Animation */
        .input-modern {
            @apply w-full border-slate-200 rounded-2xl bg-white/50 transition-all duration-300;
            @apply focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white focus:scale-[1.01];
        }

        .label-modern {
            @apply block text-slate-500 text-[11px] font-bold uppercase tracking-widest mb-2 ml-1;
        }

        /* Animations */
        @keyframes reveal {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-reveal { animation: reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        
        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }

        /* Floating Animation for Icons */
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .floating-icon { animation: floating 3s ease-in-out infinite; }
    </style>
    @endpush

    <div class="min-h-screen pb-20 relative overflow-hidden" 
     x-data="medicalRecordForm" 
     id="medical-form-container"
     data-pasiens='@json($pasiens)'>
        
        {{-- DECORATIVE BACKGROUND --}}
        <div class="absolute top-0 right-0 -z-10 w-[600px] h-[600px] bg-indigo-50/50 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 left-0 -z-10 w-[500px] h-[500px] bg-blue-50/50 rounded-full blur-[100px]"></div>

        {{-- HEADER SECTION --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 animate-reveal">
                <div>
                    <nav class="flex mb-3">
                        <ol class="flex items-center space-x-2 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                            <li>Portal</li>
                            <li><i class="fa-solid fa-chevron-right text-[8px] mx-1"></i></li>
                            <li class="text-indigo-600">Entry Klinis</li>
                        </ol>
                    </nav>
                    <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">
                        Entry <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-blue-500">Klinis Pasien</span>
                    </h1>
                </div>
                
                <div class="glass-panel px-6 py-4 rounded-3xl flex items-center gap-4 border-l-4 border-indigo-500">
                    <div class="w-12 h-12 bg-gradient-to-tr from-indigo-600 to-blue-500 text-white rounded-2xl flex items-center justify-center shadow-lg floating-icon">
                        <i class="fa-solid fa-user-doctor text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Dokter Pemeriksa</p>
                        <p class="font-extrabold text-slate-800 text-lg">dr. {{ Auth::user()->name }}</p>
                    </div>
                </div>
            </div>

            {{-- MAIN CONTENT GRID --}}
            <div class="mt-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                {{-- LEFT COLUMN: THE FORM --}}
                <div class="lg:col-span-8 space-y-8">
                    <form action="{{ route('rekam-medis.store') }}" method="POST" class="space-y-8">
                        @csrf

                        {{-- CARD 1: IDENTITAS --}}
                        <div class="glass-panel rounded-[2.5rem] p-8 md:p-10 animate-reveal stagger-1">
                            <div class="flex items-center gap-4 mb-8">
                                <span class="w-12 h-12 bg-indigo-600 text-white rounded-2xl flex items-center justify-center shadow-xl shadow-indigo-100 font-black text-lg">01</span>
                                <div>
                                    <h3 class="text-xl font-black text-slate-800 tracking-tight">Identifikasi Pasien</h3>
                                    <p class="text-xs text-slate-400 font-medium italic">Pilih pasien dari database rumah sakit</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                {{-- Pencarian Pasien --}}
                                <div class="space-y-2" x-data="{ tampilkanHasil: false }" @click.away="tampilkanHasil = false">
                                    <label class="label-modern text-indigo-700">Cari Pasien (Nama/NIK)</label>
                                    <div class="relative group">
                                        <input type="text" class="input-modern pl-12 h-14" placeholder="Ketik Nama pasien..." x-model="kataKunci" @focus="tampilkanHasil = true" @input="tampilkanHasil = true">
                                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                                            <i class="fa-solid fa-search"></i>
                                        </div>
                                        <input type="hidden" name="pasien_id" x-model="idTerpilih" required>

                                        {{-- Dropdown --}}
                                        <div x-show="tampilkanHasil && (kataKunci.length > 0)" x-transition class="absolute z-50 w-full mt-3 bg-white border border-slate-100 rounded-2xl shadow-2xl max-h-64 overflow-y-auto p-2 backdrop-blur-xl">
                                            <template x-for="p in pasienTerfilter" :key="p.id">
                                                <div @click="pilihPasien(p)" class="flex items-center gap-4 p-4 hover:bg-indigo-50 rounded-xl cursor-pointer transition-all">
                                                    <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center">
                                                        <i class="fa-solid fa-user-check"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-bold text-slate-800 uppercase" x-text="p.nama_pasien"></p>
                                                        <p class="text-[10px] text-slate-400 font-mono" x-text="p.id_pasien || 'ID: '+p.id"></p>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                {{-- Tanggal --}}
                                <div class="space-y-2">
                                    <label class="label-modern">Waktu Pemeriksaan</label>
                                    <div class="relative group">
                                        <input type="date" name="tgl_periksa" value="{{ date('Y-m-d') }}" class="input-modern pl-12 h-14" required>
                                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                                            <i class="fa-solid fa-calendar-day"></i>
                                        </div>
                                    </div>
                                </div>

                                {{-- Update Alergi --}}
                                <div class="md:col-span-2 space-y-2">
                                    <label class="label-modern text-rose-500">Peringatan Alergi</label>
                                    <div class="relative group">
                                        <input type="text" name="alergi" x-model="inputAlergi" class="w-full border-rose-100 bg-rose-50/30 rounded-2xl pl-12 py-4 focus:ring-4 focus:ring-rose-500/10 focus:border-rose-400 transition-all font-bold text-rose-700" placeholder="Contoh: Amoxicillin, Seafood...">
                                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-rose-400">
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- CARD 2: ANALISA KLINIS --}}
                        <div class="glass-panel rounded-[2.5rem] p-8 md:p-10 animate-reveal stagger-2">
                            <div class="flex items-center gap-4 mb-8">
                                <span class="w-12 h-12 bg-blue-500 text-white rounded-2xl flex items-center justify-center shadow-xl shadow-blue-100 font-black text-lg">02</span>
                                <div>
                                    <h3 class="text-xl font-black text-slate-800 tracking-tight">Temuan Klinis</h3>
                                    <p class="text-xs text-slate-400 font-medium italic">Subjective & Assessment</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="label-modern">Keluhan Utama</label>
                                    <textarea name="keluhan" rows="5" class="input-modern p-5 resize-none" placeholder="Apa yang dirasakan pasien?" required></textarea>
                                </div>
                                <div class="space-y-2">
                                    <label class="label-modern">Diagnosa Medis</label>
                                    <textarea name="diagnosa" rows="5" class="input-modern p-5 border-indigo-100 bg-indigo-50/20 resize-none font-semibold text-indigo-900" placeholder="Hasil analisa dokter..." required></textarea>
                                </div>
                            </div>
                        </div>

                        {{-- CARD 3: THERAPY --}}
                        <div class="glass-panel rounded-[2.5rem] p-8 md:p-10 animate-reveal stagger-3">
                            <div class="flex items-center gap-4 mb-8">
                                <span class="w-12 h-12 bg-emerald-500 text-white rounded-2xl flex items-center justify-center shadow-xl shadow-emerald-100 font-black text-lg">03</span>
                                <div>
                                    <h3 class="text-xl font-black text-slate-800 tracking-tight">Rencana Terapi</h3>
                                    <p class="text-xs text-slate-400 font-medium italic">Digital Prescription</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <label class="label-modern">Resep & Instruksi</label>
                                <div class="p-8 bg-slate-900 rounded-[2rem] border border-slate-800 shadow-2xl group transition-all hover:ring-4 hover:ring-emerald-500/10">
                                    <div class="flex items-center justify-between mb-6">
                                        <div class="flex items-center gap-3 text-emerald-400">
                                            <i class="fa-solid fa-pills animate-bounce"></i>
                                            <span class="text-[10px] font-black uppercase tracking-[0.3em]">Editor Resep Digital</span>
                                        </div>
                                        <span class="px-3 py-1 bg-emerald-500/10 text-emerald-500 rounded-full text-[10px] font-bold">MODE AKTIF</span>
                                    </div>
                                    <textarea name="resep" rows="6" class="w-full bg-transparent border-none focus:ring-0 text-emerald-50 font-mono text-sm leading-relaxed" placeholder="R/ Nama Obat - S. 3 dd 1..." required></textarea>
                                </div>
                            </div>
                        </div>

                        {{-- FOOTER ACTIONS --}}
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-6 pt-4">
                            <a href="{{ route('rekam-medis.index') }}" class="group flex items-center gap-3 text-slate-400 font-bold hover:text-slate-600 transition-all">
                                <span class="w-12 h-12 rounded-2xl flex items-center justify-center border border-slate-200 group-hover:bg-white group-hover:shadow-lg transition-all">
                                    <i class="fa-solid fa-arrow-left"></i>
                                </span>
                                Kembali
                            </a>
                            
                            <div class="flex items-center gap-4 w-full sm:w-auto">
                                <button type="submit" class="w-full sm:w-auto bg-indigo-600 px-12 py-5 rounded-2xl text-white font-black shadow-2xl shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-2 active:scale-95 transition-all flex items-center justify-center gap-4">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    SIMPAN REKAM MEDIS
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- RIGHT COLUMN: SIDEBAR (Sejajar & Sticky) --}}
                <div class="lg:col-span-4 space-y-6 sticky top-8">
                    
                    {{-- PANDUAN --}}
                    <div class="glass-panel rounded-[2.5rem] p-8 border-l-[12px] border-indigo-600 animate-reveal" style="animation-delay: 0.4s">
                        <h4 class="font-black text-slate-800 text-lg mb-8 flex items-center gap-3">
                            <i class="fa-solid fa-lightbulb text-amber-400"></i>
                            Panduan Cepat
                        </h4>

                        <div class="space-y-8 relative">
                            <div class="absolute left-5 top-2 bottom-2 w-0.5 bg-slate-100"></div>
                            
                            <div class="relative pl-14 group">
                                <div class="absolute left-0 top-0 w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-black group-hover:bg-indigo-600 group-hover:text-white transition-all">1</div>
                                <p class="text-sm font-extrabold text-slate-800">Validasi Pasien</p>
                                <p class="text-xs text-slate-400 mt-1">Pastikan NIK/Nama sesuai dengan berkas fisik pasien.</p>
                            </div>

                            <div class="relative pl-14 group">
                                <div class="absolute left-0 top-0 w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-black group-hover:bg-indigo-600 group-hover:text-white transition-all">2</div>
                                <p class="text-sm font-extrabold text-slate-800">Cek Alergi</p>
                                <p class="text-xs text-slate-400 mt-1">Wajib tanyakan alergi obat sebelum meresepkan terapi.</p>
                            </div>

                            <div class="relative pl-14 group">
                                <div class="absolute left-0 top-0 w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-black group-hover:bg-indigo-600 group-hover:text-white transition-all">3</div>
                                <p class="text-sm font-extrabold text-slate-800">Finalisasi</p>
                                <p class="text-xs text-slate-400 mt-1">Data yang disimpan akan langsung terkirim ke sistem farmasi.</p>
                            </div>
                        </div>
                    </div>

                    {{-- SYSTEM INFO --}}
                    <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden animate-reveal shadow-2xl" style="animation-delay: 0.5s">
                        <div class="absolute -right-4 -bottom-4 w-32 h-32 bg-indigo-500/20 rounded-full blur-3xl"></div>
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-10 h-10 bg-indigo-500 rounded-xl flex items-center justify-center">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <h5 class="font-bold">Keamanan Data</h5>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed font-medium">
                            Enkripsi end-to-end aktif. Sesi Anda akan berakhir secara otomatis dalam 30 menit untuk menjaga privasi medis.
                        </p>
                        <div class="mt-6 flex items-center gap-2">
                            <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                            <span class="text-[10px] font-black tracking-widest text-emerald-500">SERVER CLOUD: ONLINE</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('medicalRecordForm', () => ({
                kataKunci: '',
                idTerpilih: '',
                tampilkanHasil: false,
                daftarPasien: [],
                inputAlergi: '',

                init() {
                    const el = document.getElementById('medical-form-container');
                    if (el) {
                        this.daftarPasien = JSON.parse(el.getAttribute('data-pasiens')) || [];
                    }
                },

                get pasienTerfilter() {
                    if (!this.kataKunci) return [];
                    const q = this.kataKunci.toLowerCase();
                    return this.daftarPasien.filter(p => {
                        return (p.nama_pasien || '').toLowerCase().includes(q) || 
                               (p.nik || '').toLowerCase().includes(q);
                    });
                },

                pilihPasien(p) {
                    this.idTerpilih = p.id;
                    this.kataKunci = p.nama_pasien;
                    this.inputAlergi = p.alergi || ''; 
                    this.tampilkanHasil = false;
                }
            }));
        });
    </script>
    @endpush
</x-app-dokter-layout>