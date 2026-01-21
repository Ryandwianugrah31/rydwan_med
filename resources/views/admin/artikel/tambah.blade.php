<x-app-admin-layout>
    <div class="max-w-5xl mx-auto space-y-8 animate-fade-in pb-10">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.artikel') }}" class="text-xs font-bold text-indigo-600 uppercase tracking-widest hover:text-indigo-700 transition-all flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
                </a>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Tulis Artikel Baru</h1>
                <p class="text-slate-500 text-sm mt-1">Gunakan minimal 3 foto untuk hasil layout yang lebih profesional.</p>
            </div>
        </div>

        {{-- Form Utama --}}
        <form action="{{ route('admin.artikel.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div class="bg-white rounded-[2.5rem] border border-slate-200/60 shadow-xl shadow-slate-200/20 p-8 md:p-10 space-y-8">
                
                {{-- Baris Judul & Kategori --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-[11px] uppercase font-black text-slate-500 tracking-widest ml-1">Judul Artikel</label>
                        <input type="text" name="judul" required placeholder="Contoh: Pentingnya Menjaga Pola Makan" 
                               class="w-full px-6 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all text-lg font-bold text-slate-800 placeholder:text-slate-300">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[11px] uppercase font-black text-slate-500 tracking-widest ml-1">Kategori</label>
                        <select name="kategori" required class="w-full px-6 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all text-sm font-bold text-slate-700 appearance-none bg-white">
                            <option value="Tips Kesehatan">Tips Kesehatan</option>
                            <option value="Edukasi Pasien">Edukasi Pasien</option>
                            <option value="Info Rumah Sakit">Info Rumah Sakit</option>
                        </select>
                    </div>
                </div>

                {{-- Area Upload 3 Gambar (Grid Layout) --}}
                <div class="space-y-4">
                    <label class="text-[11px] uppercase font-black text-slate-500 tracking-widest ml-1 text-center block">Visual Artikel (Wajib 3 Gambar untuk Layout Maksimal)</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        {{-- Gambar 1 --}}
                        <div class="relative group border-2 border-dashed border-slate-200 p-4 rounded-3xl hover:border-indigo-400 transition-all">
                            <span class="block text-center text-[9px] font-black text-slate-400 uppercase mb-2">Gambar Utama</span>
                            <input type="file" name="gambar" required class="text-xs text-slate-400 file:hidden w-full cursor-pointer">
                        </div>
                        {{-- Gambar 2 --}}
                        <div class="relative group border-2 border-dashed border-slate-200 p-4 rounded-3xl hover:border-indigo-400 transition-all">
                            <span class="block text-center text-[9px] font-black text-slate-400 uppercase mb-2">Gambar Pendukung 1</span>
                            <input type="file" name="gambar_dua" required class="text-xs text-slate-400 file:hidden w-full cursor-pointer">
                        </div>
                        {{-- Gambar 3 --}}
                        <div class="relative group border-2 border-dashed border-slate-200 p-4 rounded-3xl hover:border-indigo-400 transition-all">
                            <span class="block text-center text-[9px] font-black text-slate-400 uppercase mb-2">Gambar Pendukung 2</span>
                            <input type="file" name="gambar_tiga" required class="text-xs text-slate-400 file:hidden w-full cursor-pointer">
                        </div>
                    </div>
                </div>

                {{-- Konten Artikel --}}
                <div class="space-y-2">
                    <label class="text-[11px] uppercase font-black text-slate-500 tracking-widest ml-1">Isi Konten</label>
                    <textarea name="konten" rows="15" required placeholder="Tulis edukasi lengkap Anda di sini..."
                              class="w-full px-8 py-6 rounded-[2rem] border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition-all text-base leading-relaxed text-slate-700 placeholder:text-slate-300"></textarea>
                </div>

                {{-- Submit --}}
                <div class="flex justify-end pt-4">
                    <button type="submit" class="w-full md:w-auto bg-indigo-600 text-white px-12 py-5 rounded-2xl text-sm font-black hover:bg-slate-900 hover:-translate-y-1 transition-all shadow-xl shadow-indigo-200 flex items-center justify-center gap-3">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        TERBITKAN SEKARANG
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-admin-layout>