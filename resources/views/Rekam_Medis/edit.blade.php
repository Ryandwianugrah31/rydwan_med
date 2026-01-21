<x-app-dokter-layout>
    @push('scripts')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        .glass-container {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.04);
        }
        .orb {
            position: fixed; border-radius: 50%; filter: blur(100px); z-index: -1; opacity: 0.4;
        }
        .input-focus:focus {
            ring: 4px;
            ring-color: rgba(99, 102, 241, 0.1);
            border-color: #6366f1;
        }
    </style>
    @endpush

    {{-- DECORATIVE ORBS --}}
    <div class="orb w-[600px] h-[600px] bg-indigo-100 -top-20 -left-20"></div>
    <div class="orb w-[500px] h-[500px] bg-rose-50 -bottom-20 -right-20"></div>

    <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
        
        {{-- HEADER --}}
        <div class="mb-10 flex items-center justify-between">
            <div>
                <a href="{{ route('rekam-medis.index') }}" class="group flex items-center text-slate-400 hover:text-indigo-600 font-bold text-xs uppercase tracking-widest transition-all mb-4">
                    <i class="fa-solid fa-arrow-left-long mr-2 group-hover:-translate-x-1 transition-transform"></i>
                    Kembali ke Database
                </a>
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">
                    Edit <span class="text-indigo-600">Rekam Medis</span>
                </h1>
                <p class="text-slate-500 mt-2 font-medium">Memperbarui data klinis pasien #{{ str_pad($rm->pasien->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="hidden md:block">
                <div class="w-16 h-16 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center text-indigo-600 text-2xl">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
            </div>
        </div>

        {{-- FORM SECTION --}}
        <form action="{{ route('rekam-medis.update', $rm->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="glass-container rounded-[2.5rem] p-8 md:p-12 space-y-8">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- PASIEN (READ ONLY) --}}
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-3 ml-1">Nama Pasien</label>
                        <div class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-500 font-bold flex items-center gap-3">
                            <i class="fa-solid fa-user-lock text-slate-300"></i>
                            {{ $rm->pasien->nama_pasien }}
                        </div>
                        <p class="text-[9px] text-slate-400 mt-2 ml-1">*Identitas pasien tidak dapat diubah untuk menjaga integritas data.</p>
                    </div>

                    {{-- TANGGAL PERIKSA --}}
                    <div>
                        <label for="tgl_periksa" class="block text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-3 ml-1">Tanggal Pemeriksaan</label>
                        <div class="relative">
                            <input type="date" name="tgl_periksa" id="tgl_periksa" 
                                   value="{{ $rm->tgl_periksa }}"
                                   class="w-full px-5 py-4 bg-white/50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-700">
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                {{-- KELUHAN --}}
                <div>
                    <label for="keluhan" class="block text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-3 ml-1">Keluhan Pasien (Subjective)</label>
                    <textarea name="keluhan" id="keluhan" rows="3" 
                              class="w-full px-5 py-4 bg-white/50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-medium text-slate-700 placeholder:text-slate-300"
                              placeholder="Tuliskan keluhan utama pasien...">{{ $rm->keluhan }}</textarea>
                </div>

                {{-- DIAGNOSA --}}
                <div>
                    <label for="diagnosa" class="block text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-3 ml-1">Diagnosa Medis (Assessment)</label>
                    <div class="relative">
                        <input type="text" name="diagnosa" id="diagnosa" 
                               value="{{ $rm->diagnosa }}"
                               class="w-full pl-12 pr-5 py-4 bg-white/50 border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-800"
                               placeholder="Contoh: Dyspepsia, Hipertensi, dll.">
                        <div class="absolute left-5 top-1/2 -translate-y-1/2 text-indigo-500">
                            <i class="fa-solid fa-stethoscope"></i>
                        </div>
                    </div>
                </div>

                {{-- RESEP OBAT --}}
                <div class="relative">
                    <label for="resep" class="block text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-3 ml-1">Resep & Instruksi Farmasi</label>
                    <div class="relative rounded-2xl overflow-hidden border-2 border-slate-900">
                        <div class="absolute top-0 left-0 bg-slate-900 text-white px-3 py-1 font-black italic text-sm">R/</div>
                        <textarea name="resep" id="resep" rows="5" 
                                  class="w-full px-5 pt-10 pb-4 bg-white font-mono text-sm leading-loose focus:outline-none"
                                  placeholder="Masukkan daftar obat dan dosis...">{{ $rm->resep }}</textarea>
                    </div>
                </div>

                {{-- BUTTONS --}}
                <div class="flex flex-col md:flex-row items-center justify-end gap-4 pt-4">
                    <button type="reset" class="w-full md:w-auto px-8 py-4 rounded-2xl text-slate-400 font-bold hover:bg-slate-50 transition-all">
                        Reset Perubahan
                    </button>
                    <button type="submit" class="w-full md:w-auto bg-indigo-600 px-10 py-4 rounded-2xl text-white font-black text-sm shadow-xl shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-1 active:scale-95 transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        Simpan Pembaruan
                    </button>
                </div>

            </div>
        </form>

        {{-- FOOTER INFO --}}
        <div class="mt-8 text-center">
            <p class="text-[10px] font-bold text-slate-300 uppercase tracking-[0.5em]">Tanda Tangan Elektronik Aktif</p>
        </div>
    </div>
</x-app-dokter-layout>