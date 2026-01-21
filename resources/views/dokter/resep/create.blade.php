<x-app-dokter-layout>
    @push('scripts')
    {{-- Alpine.js untuk logika pencarian interaktif --}}
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.05);
        }
        /* Custom Scrollbar untuk dropdown list */
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
    @endpush

    {{-- Layout Utama --}}
    <div class="min-h-screen bg-slate-50 relative pb-20 pt-28 px-6">
        
        {{-- Background Blobs (Dekorasi) --}}
        <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-100/40 rounded-full blur-[80px] opacity-60"></div>
            <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-teal-100/40 rounded-full blur-[80px] opacity-60"></div>
        </div>

        <div class="max-w-6xl mx-auto">
            
            {{-- HEADER --}}
            <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <a href="{{ route('dokter.index') }}" class="text-xs font-bold text-slate-400 hover:text-teal-600 mb-2 inline-flex items-center gap-2 transition-colors">
                        <i class="fa-solid fa-arrow-left"></i> KEMBALI KE DASHBOARD
                    </a>
                    <h1 class="text-3xl font-black text-slate-800 tracking-tight">Tulis Resep Baru</h1>
                    <p class="text-slate-500 font-medium">Cari pasien dan input obat yang diperlukan.</p>
                </div>
                <div class="hidden md:flex items-center gap-3 px-4 py-2 bg-white rounded-xl shadow-sm border border-slate-100 text-slate-500">
                    <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                    <span class="text-sm font-bold">Sistem Resep Digital</span>
                </div>
            </div>

            {{-- FORM WRAPPER --}}
            <form action="{{ route('resep.simpan') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    
                    {{-- BAGIAN KIRI: PENCARIAN PASIEN (Span 4) --}}
                    <div class="lg:col-span-4 space-y-6">
                        
                        {{-- COMPONENT ALPINE.JS UNTUK PENCARIAN --}}
                        {{-- Pastikan controller mengirim variabel $pasien --}}
                        <div x-data="patientSearch(@js($pasien))" class="relative z-50">
                            
                            <div class="glass-card rounded-[2rem] p-6 relative">
                                {{-- Judul Bagian --}}
                                <div class="flex items-center gap-2 mb-4 text-emerald-700">
                                    <i class="fa-solid fa-user-check"></i>
                                    <span class="text-xs font-bold uppercase tracking-widest">Data Pasien</span>
                                </div>

                                {{-- Kondisi 1: Belum Memilih Pasien (Input Search) --}}
                                <div x-show="!selectedPatient">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Cari Nama Pasien <span class="text-rose-500">*</span></label>
                                    
                                    <div class="relative group">
                                        {{-- Ikon Search --}}
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fa-solid fa-magnifying-glass text-slate-400 group-focus-within:text-emerald-500 transition-colors"></i>
                                        </div>
                                        
                                        {{-- Input Ketikan --}}
                                        <input 
                                            type="text" 
                                            x-model="search"
                                            @input="open = true"
                                            @click.away="open = false"
                                            @focus="open = true"
                                            class="w-full pl-11 pr-4 py-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 placeholder:text-slate-400 font-semibold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all shadow-inner"
                                            placeholder="Ketik nama..."
                                            autocomplete="off"
                                        >
                                    </div>

                                    {{-- Dropdown Hasil Pencarian --}}
                                    <div 
                                        x-show="open && filteredPatients.length > 0" 
                                        x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0 translate-y-2"
                                        class="absolute left-0 right-0 top-full mt-2 mx-6 bg-white rounded-xl shadow-xl border border-slate-100 max-h-60 overflow-y-auto custom-scroll z-50 p-2"
                                        style="display: none;"
                                    >
                                        <template x-for="p in filteredPatients" :key="p.id">
                                            <div 
                                                @click="selectPatient(p)"
                                                class="flex items-center gap-3 p-3 rounded-lg hover:bg-emerald-50 cursor-pointer group transition-colors"
                                            >
                                                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                                    <i class="fa-solid fa-user text-xs"></i>
                                                </div>
                                                <div>
                                                    <p class="font-bold text-slate-800 text-sm" x-text="p.nama_pasien"></p>
                                                    <p class="text-[10px] text-slate-500 font-mono">ID: <span x-text="p.id"></span></p>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    {{-- Pesan Jika Tidak Ditemukan --}}
                                    <div x-show="open && search.length > 0 && filteredPatients.length === 0" class="mt-2 text-center p-4 bg-white rounded-xl border border-dashed border-slate-300">
                                        <p class="text-xs text-slate-500 font-medium">Pasien tidak ditemukan.</p>
                                    </div>
                                </div>

                                {{-- Kondisi 2: Sudah Memilih Pasien (Kartu Profil) --}}
                                <div x-show="selectedPatient" x-transition style="display: none;">
                                    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl p-6 text-white text-center relative overflow-hidden shadow-lg">
                                        {{-- Dekorasi BG --}}
                                        <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -mr-8 -mt-8 blur-xl"></div>
                                        
                                        <div class="relative z-10">
                                            <div class="w-16 h-16 mx-auto bg-white/20 backdrop-blur-sm rounded-full p-1 border border-white/30 mb-3">
                                                <img :src="'https://ui-avatars.com/api/?name=' + (selectedPatient?.nama_pasien || 'User') + '&background=random&bold=true'" class="w-full h-full rounded-full object-cover">
                                            </div>
                                            <h3 class="text-lg font-bold leading-tight" x-text="selectedPatient?.nama_pasien"></h3>
                                            <p class="text-xs text-emerald-100 mt-1 font-mono opacity-80">ID Pasien: <span x-text="selectedPatient?.id"></span></p>
                                            
                                            <button @click="resetSelection()" type="button" class="mt-4 px-4 py-2 bg-white/10 hover:bg-white/20 border border-white/20 rounded-lg text-xs font-bold transition-all w-full flex items-center justify-center gap-2">
                                                <i class="fa-solid fa-rotate-left"></i> Ganti Pasien
                                            </button>
                                        </div>
                                    </div>
                                    
                                    {{-- INPUT HIDDEN (PENTING AGAR DATA TERKIRIM KE DATABASE) --}}
                                    <input type="hidden" name="pasien_id" :value="selectedPatient?.id">
                                </div>

                            </div>

                            {{-- Info Widget --}}
                            <div class="mt-4 p-4 rounded-2xl bg-blue-50 border border-blue-100 flex gap-3 items-start">
                                <div class="text-blue-500 mt-0.5"><i class="fa-solid fa-circle-info"></i></div>
                                <p class="text-xs text-blue-700 leading-relaxed font-medium">
                                    Pastikan memilih pasien yang benar. Data resep akan tersimpan otomatis ke riwayat medis pasien tersebut.
                                </p>
                            </div>
                        </div>

                    </div>

                    {{-- BAGIAN KANAN: FORM RESEP (Span 8) --}}
                    <div class="lg:col-span-8">
                        <div class="glass-card rounded-[2rem] p-8 h-full flex flex-col justify-between">
                            
                            <div class="space-y-8">
                                <div class="flex items-center gap-3 pb-6 border-b border-slate-100">
                                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 shadow-sm">
                                        <i class="fa-solid fa-prescription-bottle-medical"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-slate-800">Detail Obat</h2>
                                        <p class="text-xs text-slate-400">Isi keterangan obat dengan teliti.</p>
                                    </div>
                                </div>

                                {{-- Grid Input Obat & Dosis --}}
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    
                                    {{-- Nama Obat --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">
                                            Nama Obat <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="text" name="nama_obat" required placeholder="Contoh: Amoxicillin"
                                                class="w-full bg-slate-50 border border-slate-200 text-slate-700 font-semibold rounded-xl py-4 pl-12 pr-4 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all placeholder:text-slate-300 shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-300">
                                                <i class="fa-solid fa-capsules"></i>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Dosis --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">
                                            Aturan Pakai <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="text" name="dosis" required placeholder="Contoh: 3x1 Sesudah Makan"
                                                class="w-full bg-slate-50 border border-slate-200 text-slate-700 font-semibold rounded-xl py-4 pl-12 pr-4 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all placeholder:text-slate-300 shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-300">
                                                <i class="fa-solid fa-clock"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Catatan Dokter --}}
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">
                                        Catatan Dokter (Opsional)
                                    </label>
                                    <textarea name="catatan_dokter" rows="4"
                                        class="w-full bg-slate-50 border border-slate-200 text-slate-600 font-medium rounded-xl p-5 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all placeholder:text-slate-400 resize-none shadow-sm"
                                        placeholder="Tambahkan instruksi khusus, diagnosa singkat, atau saran kesehatan..."></textarea>
                                </div>
                            </div>

                            {{-- BUTTON ACTIONS --}}
                            <div class="mt-10 pt-6 border-t border-slate-100 flex items-center justify-end gap-4">
                                <a href="{{ route('dokter.index') }}" class="px-6 py-3 rounded-xl text-slate-500 font-bold text-sm hover:bg-slate-100 transition-colors">
                                    Batal
                                </a>
                                <button type="submit" class="group bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold text-sm uppercase tracking-widest py-3 px-8 rounded-xl shadow-lg shadow-emerald-500/30 hover:shadow-emerald-600/40 hover:-translate-y-1 transition-all duration-300 flex items-center gap-2">
                                    <span>Kirim Resep</span>
                                    <i class="fa-solid fa-paper-plane group-hover:translate-x-1 transition-transform"></i>
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- SCRIPT: Logic untuk Pencarian Pasien --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('patientSearch', (patientsData) => ({
                search: '',
                open: false,
                selectedPatient: null, // Menyimpan objek pasien yang dipilih
                patients: patientsData, // Data dari backend Laravel

                // Getter untuk memfilter daftar pasien
                get filteredPatients() {
                    if (this.search === '') return [];
                    return this.patients.filter(p => {
                        // Sesuaikan 'nama_pasien' dengan nama kolom di database Anda
                        return p.nama_pasien.toLowerCase().includes(this.search.toLowerCase());
                    });
                },

                // Fungsi saat user klik salah satu nama
                selectPatient(patient) {
                    this.selectedPatient = patient;
                    this.search = ''; // Reset input text
                    this.open = false; // Tutup dropdown
                },

                // Fungsi untuk mereset pilihan
                resetSelection() {
                    this.selectedPatient = null;
                    this.search = '';
                }
            }))
        })
    </script>
</x-app-dokter-layout>