<div class="min-h-screen bg-slate-50 flex flex-col font-sans">

    {{-- ================= KONFIGURASI TEMA ================= --}}
    @php
        // Logika Warna: Pasien = Biru, Dokter = Emerald (Hijau)
        $theme = ($role === 'pasien') ? 'blue' : 'emerald';
    @endphp
    
    {{-- ================= HEADER FULL WIDTH ================= --}}
    <div class="sticky top-0 z-40 w-full backdrop-blur-xl bg-white/80 border-b border-slate-200/60 shadow-sm transition-all duration-300">
        
        {{-- Container Header: Lebar Penuh --}}
        <div class="w-full px-6 sm:px-10 pt-5 pb-4">
            
            {{-- Baris 1: Navigasi & Judul --}}
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-5">
                    
                    {{-- TOMBOL KEMBALI (SUDAH DIPERBAIKI) --}}
                    {{-- Mengarah ke 'dashboard' agar tidak error --}}
                    <a href="{{ route('dashboard') }}" 
                       class="group relative flex items-center justify-center w-11 h-11 rounded-full bg-white border border-slate-200 shadow-sm hover:shadow-md hover:border-{{ $theme }}-200 hover:text-{{ $theme }}-600 text-slate-500 transition-all duration-300">
                        <i class="fa-solid fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                        {{-- Tooltip visual arrow --}}
                        <svg class="w-5 h-5 absolute group-hover:opacity-0 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <svg class="w-5 h-5 absolute opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    </a>
                    
                    {{-- Judul Halaman --}}
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 tracking-tight flex items-center gap-3">
                            {{ $role === 'dokter' ? 'Inbox Pasien' : 'Pesan Masuk' }}
                            
                            {{-- Badge Jumlah Pesan --}}
                            @if(count($chats) > 0)
                                <span class="px-2.5 py-1 bg-{{ $theme }}-100 text-{{ $theme }}-700 rounded-full text-xs font-extrabold border border-{{ $theme }}-200 align-middle">
                                    {{ count($chats) }}
                                </span>
                            @endif
                        </h1>
                        <p class="text-sm text-slate-400 font-medium mt-0.5">Riwayat percakapan Anda</p>
                    </div>
                </div>

                {{-- Indikator Mode (Kanan) --}}
                <div class="hidden sm:block">
                     <span class="text-xs font-semibold text-slate-300 uppercase tracking-wider">
                        {{ $role === 'dokter' ? 'Mode Dokter' : 'Mode Pasien' }}
                     </span>
                </div>
            </div>

            {{-- Baris 2: Search Bar --}}
            <div class="relative group max-w-full">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400 group-focus-within:text-{{ $theme }}-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input 
                    wire:model.live="search" 
                    type="text" 
                    class="block w-full pl-12 pr-4 py-3.5 border-none rounded-2xl bg-slate-100/80 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-{{ $theme }}-500/20 focus:bg-white shadow-inner transition-all duration-300 sm:text-sm font-medium" 
                    placeholder="Cari nama atau isi pesan..."
                >
            </div>
        </div>
    </div>

    {{-- ================= LIST CHAT AREA ================= --}}
    <div class="flex-1 overflow-y-auto w-full max-w-6xl mx-auto p-4 sm:p-8">
        
        @if(count($chats) > 0)
            <div class="grid grid-cols-1 gap-3"> 
                @foreach($chats as $chat)
                    @php
                        $lawanBicara = ($role === 'dokter') ? $chat->pasien : $chat->dokter;
                        $nama = $lawanBicara->name ?? 'User';
                        $inisial = substr($nama, 0, 1);
                        
                        // Format Waktu
                        $waktu = $chat->updated_at;
                        if ($waktu->isToday()) {
                            $labelWaktu = $waktu->format('H:i');
                            $styleWaktu = "text-{$theme}-600 font-bold bg-{$theme}-50 px-2 py-0.5 rounded-full"; 
                        } elseif ($waktu->isYesterday()) {
                            $labelWaktu = 'Kemarin';
                            $styleWaktu = 'text-slate-500 font-medium';
                        } else {
                            $labelWaktu = $waktu->format('d M');
                            $styleWaktu = 'text-slate-400';
                        }
                    @endphp

                    {{-- Card Chat Item --}}
                    <a href="{{ route('chat.detail', $chat->id) }}" 
                       class="block group relative bg-white hover:bg-white rounded-2xl p-5 transition-all duration-300 border border-slate-100 hover:border-{{ $theme }}-100 hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-[2px]">
                        
                        <div class="flex items-center gap-5">
                            
                            {{-- Avatar --}}
                            <div class="relative flex-shrink-0">
                                <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-{{ $theme }}-50 to-{{ $theme }}-100 border border-white shadow-sm flex items-center justify-center text-{{ $theme }}-600 text-2xl font-bold group-hover:scale-105 transition-transform duration-300">
                                    {{ $inisial }}
                                </div>
                                @if($lawanBicara->isOnline())
                                    <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-4 w-4 bg-green-500 border-2 border-white"></span>
                                    </span>
                                @else
                                    <span class="absolute -bottom-1 -right-1 block h-3.5 w-3.5 rounded-full bg-slate-300 border-2 border-white"></span>
                                @endif
                            </div>

                            {{-- Konten Text --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-start mb-1.5">
                                    <h3 class="text-lg font-bold text-slate-800 truncate group-hover:text-{{ $theme }}-600 transition-colors">
                                        {{ $nama }}
                                    </h3>
                                    <span class="text-xs {{ $styleWaktu }}">
                                        {{ $labelWaktu }}
                                    </span>
                                </div>

                                <div class="flex items-center text-sm text-slate-500 group-hover:text-slate-600 transition-colors">
                                    @if($role === 'pasien')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-600 mr-2 border border-slate-200">
                                            {{ $chat->dokter->spesialis ?? 'Dokter' }}
                                        </span>
                                    @endif
                                    <p class="truncate leading-relaxed opacity-90">
                                        Ketuk untuk membaca pesan...
                                    </p>
                                </div>
                            </div>
                            
                            {{-- Icon Panah Kanan (Chevron) --}}
                            <div class="hidden sm:block text-slate-300 group-hover:text-{{ $theme }}-400 transition-colors pl-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            {{-- State Kosong (Empty State) --}}
            <div class="flex flex-col items-center justify-center h-[60vh] text-center px-6 animate-fade-in-up">
                <div class="w-32 h-32 bg-{{ $theme }}-50 rounded-full flex items-center justify-center mb-6 relative">
                    <div class="absolute inset-0 bg-{{ $theme }}-100 rounded-full animate-ping opacity-20"></div>
                    <svg class="w-14 h-14 text-{{ $theme }}-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Belum ada percakapan</h3>
                <p class="text-slate-500 max-w-xs mx-auto leading-relaxed">
                    Mulai konsultasi atau percakapan baru untuk melihat riwayat pesan Anda di sini.
                </p>
            </div>
        @endif
        
        <div class="h-10"></div>
    </div>
</div>