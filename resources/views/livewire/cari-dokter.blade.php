<div>
    <script src="https://cdn.tailwindcss.com"></script>

    <div class="min-h-screen bg-gray-50 pb-20 font-sans">
        
        {{-- ================= HEADER CANTIK ================= --}}
        <div class="relative bg-gradient-to-br from-blue-600 via-blue-500 to-cyan-400 pt-16 pb-32 px-6 rounded-b-[3rem] shadow-lg overflow-hidden">
            {{-- Background Pattern --}}
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none opacity-10">
                <div class="absolute -top-24 -left-24 w-96 h-96 bg-white rounded-full mix-blend-overlay blur-3xl"></div>
                <div class="absolute top-1/2 right-0 w-64 h-64 bg-white rounded-full mix-blend-overlay blur-2xl"></div>
            </div>

            <div class="relative max-w-7xl mx-auto text-center text-white">
                <span class="inline-block py-1 px-3 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-sm font-medium mb-4">
                    👋 Halo, Pasien!
                </span>
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4 drop-shadow-sm">
                    Cari Dokter & Konsultasi
                </h1>
                <p class="text-blue-100 text-lg max-w-2xl mx-auto font-light leading-relaxed">
                    Temukan dokter spesialis yang tepat dan mulai konsultasi kesehatan Anda sekarang.
                </p>
            </div>
        </div>

        {{-- ================= SEARCH BAR ================= --}}
        <div class="px-6 relative z-10 -mt-24">
            <div class="max-w-5xl mx-auto bg-white rounded-[2rem] shadow-2xl shadow-blue-900/10 p-4 flex flex-col md:flex-row gap-4 border border-gray-100">
                
                {{-- Input Nama --}}
                <div class="flex-1 relative group">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <svg class="w-6 h-6 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input 
                        wire:model.live.debounce.300ms="search" 
                        type="text" 
                        class="w-full pl-14 pr-4 py-4 bg-gray-50 border-transparent focus:bg-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none font-medium text-gray-700 placeholder-gray-400"
                        placeholder="Cari nama dokter..."
                    >
                </div>

                {{-- Dropdown Spesialis --}}
                <div class="relative md:w-1/3 group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-6 h-6 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <select 
                        wire:model.live="spesialisasi" 
                        class="w-full pl-12 pr-10 py-4 bg-gray-50 border-transparent focus:bg-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none font-medium text-gray-700 cursor-pointer appearance-none"
                    >
                        <option value="">Semua Spesialis</option>
                        <option value="Dokter Gigi">Dokter Gigi</option>
                        <option value="Dokter Umum">Dokter Umum</option>
                        <option value="Dokter Anak">Dokter Anak</option>
                        <option value="Kandungan">Kandungan</option>
                        <option value="Bedah">Bedah</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

            </div>
            
            {{-- Loading State --}}
            <div wire:loading class="absolute left-0 right-0 text-center mt-3">
                <span class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold animate-pulse">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Sedang memperbarui data...
                </span>
            </div>
        </div>

        {{-- ================= LIST DOKTER (DENGAN AUTO REFRESH) ================= --}}
        <div class="max-w-7xl mx-auto px-6 mt-16">
            
            {{-- PENTING: wire:poll.5s artinya refresh otomatis tiap 5 detik --}}
            <div wire:poll.5s class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                @forelse($dokters as $dokter)
                    {{-- wire:key penting agar Livewire tahu mana elemen yang berubah --}}
                    <div wire:key="dokter-{{ $dokter->id }}">
                        <x-doctor-card :dokter="$dokter" />
                    </div>
                @empty
                    <div class="col-span-full flex flex-col items-center justify-center py-20 text-center opacity-60">
                        <div class="w-32 h-32 bg-gray-200 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Tidak ditemukan</h3>
                        <p class="text-gray-500 mt-2 max-w-md">Tidak ada dokter yang sesuai kriteria pencarian.</p>
                        <button wire:click="$set('search', ''); $set('spesialisasi', '')" class="mt-6 px-6 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">Reset Pencarian</button>
                    </div>
                @endforelse

            </div>
        </div>
    </div>
</div>