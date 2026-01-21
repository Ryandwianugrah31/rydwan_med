@props(['dokter'])

<div class="group bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col h-full relative overflow-hidden">
    
    {{-- Hiasan Hover (Glow effect saat mouse lewat) --}}
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-blue-500 to-transparent scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>

    {{-- Bagian Atas: Avatar & Info --}}
    <div class="flex items-start gap-5 mb-6">
        
        {{-- Avatar Box --}}
        <div class="flex-shrink-0">
            <div class="h-20 w-20 rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 flex items-center justify-center text-blue-600 text-2xl font-black shadow-inner">
                {{-- Ambil huruf pertama nama --}}
                {{ substr($dokter->name, 0, 1) }}
            </div>

            {{-- ================= LOGIKA STATUS ONLINE/OFFLINE ================= --}}
            <div class="flex items-center justify-center gap-1 mt-2">
                @if($dokter->isOnline())
                    {{-- TAMPILAN JIKA ONLINE (Hijau & Kedip) --}}
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse shadow-[0_0_8px_rgba(34,197,94,0.6)]"></span>
                    <span class="text-[10px] font-bold text-green-600 uppercase tracking-wide">Online</span>
                @else
                    {{-- TAMPILAN JIKA OFFLINE (Abu-abu) --}}
                    <span class="w-2 h-2 rounded-full bg-gray-300"></span>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wide">Offline</span>
                @endif
            </div>
            {{-- ============================================================== --}}
        </div>

        {{-- Nama & Spesialis --}}
        <div>
            <div class="mb-1">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-600 text-[11px] font-bold tracking-wider uppercase border border-blue-100">
                    {{ $dokter->dokter?->spesialis ?? 'Dokter Umum' }}
                </span>
            </div>
            <h3 class="text-xl font-bold text-gray-900 leading-tight group-hover:text-blue-600 transition-colors">
                {{ $dokter->name }}
            </h3>
            <p class="text-sm text-gray-400 mt-1 flex items-center gap-1">
                <span>🏥</span> Rydwan Med
            </p>
        </div>
    </div>

    {{-- Divider --}}
    <div class="w-full h-px bg-gray-100 mb-6"></div>

    {{-- Bagian Statistik --}}
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="text-center p-2 rounded-xl bg-gray-50">
            <div class="text-sm text-gray-400">Pengalaman</div>
            <div class="font-bold text-gray-800">5 Tahun</div>
        </div>
        <div class="text-center p-2 rounded-xl bg-gray-50">
            <div class="text-sm text-gray-400">Rating</div>
            <div class="font-bold text-yellow-500 flex items-center justify-center gap-1">
                ⭐ 4.9
            </div>
        </div>
    </div>

    {{-- TOMBOL ACTION --}}
    <div class="mt-auto">
        <button 
            wire:click="mulaiChat({{ $dokter->id }})" 
            wire:loading.attr="disabled"
            class="w-full relative overflow-hidden bg-gray-900 hover:bg-blue-600 text-white font-bold py-3.5 rounded-xl transition-all duration-300 shadow-lg group-hover:shadow-blue-500/40"
        >
            <div wire:loading.remove wire:target="mulaiChat({{ $dokter->id }})">
                Chat Sekarang
            </div>
            
            <div wire:loading wire:target="mulaiChat({{ $dokter->id }})" class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span>Memproses...</span>
            </div>
        </button>
    </div>
</div>