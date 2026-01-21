<div class="flex flex-col h-screen bg-[#eff6ff] font-sans overflow-hidden">
    
    {{-- ========================================== --}}
    {{-- 1. HEADER (Glassmorphism Effect) --}}
    {{-- ========================================== --}}
    <div wire:poll.10s
         class="px-4 py-3 border-b border-slate-200/60 flex justify-between items-center sticky top-0 z-30 backdrop-blur-md bg-white/80 shadow-sm transition-all duration-300">
        
        <div class="flex items-center gap-3">
            {{-- Tombol Back --}}
            <a href="{{ route('chat.index') }}" class="group p-2 rounded-full hover:bg-slate-100/80 transition text-slate-500 hover:text-blue-600">
                <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
            </a>

            {{-- Info Profil --}}
            @php
                $isDokter   = Auth::user()->role === 'dokter';
                $lawan      = $isDokter ? $percakapan->pasien : $percakapan->dokter;
                $roleLabel  = $isDokter ? 'Pasien' : 'Dokter';
            @endphp

            <div class="flex items-center gap-3">
                <div class="relative">
                    {{-- Avatar --}}
                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-100 to-indigo-100 flex items-center justify-center text-blue-700 font-bold border border-white shadow-sm">
                        {{ substr($lawan->name ?? 'U', 0, 1) }}
                    </div>
                    
                    {{-- Status Dot --}}
                    @if($lawan && $lawan->isOnline())
                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full animate-pulse"></div>
                    @else
                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-slate-400 border-2 border-white rounded-full"></div>
                    @endif
                </div>

                <div>
                    <h2 class="font-bold text-slate-800 text-sm leading-tight">
                        {{ $lawan->name ?? 'User' }}
                    </h2>
                    <p class="text-[11px] font-medium flex items-center gap-1 mt-0.5">
                        <span class="text-blue-500">{{ $roleLabel }}</span> 
                        <span class="text-slate-300">•</span>
                        @if($lawan && $lawan->isOnline())
                            <span class="text-green-600 font-bold transition-all duration-500">Online</span>
                        @else
                            <span class="text-slate-400 transition-all duration-500">Offline</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
        
        {{-- Menu Dropdown --}}
        <div x-data="{ open: false }" 
             x-init="$watch('open', value => { if (!value) $wire.set('filterDate', null) })"
             class="relative">
            
            <button @click="open = !open" class="p-2 text-slate-400 hover:text-slate-600 transition">
                <i class="fa-solid fa-ellipsis-vertical text-lg"></i>
            </button>

            <div x-show="open" @click.away="open = false" 
                 x-transition.origin.top.right
                 class="absolute right-0 mt-2 w-64 bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl py-2 border border-slate-100 z-50 text-sm hidden" 
                 :class="{'block': open, 'hidden': !open}">
                
                <button wire:click="$toggle('showSearch')" @click="open = false" class="block w-full text-left px-5 py-2.5 hover:bg-slate-50 text-slate-600 font-medium transition">
                    <i class="fa-solid fa-search mr-2 text-slate-400"></i> Cari Pesan
                </button>

                <div class="border-t border-slate-100 my-1"></div>
                
                <div class="px-5 py-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                        Cari Berdasarkan Tanggal
                    </label>
                    <input type="date" 
                           wire:model.live="filterDate" 
                           max="{{ date('Y-m-d') }}"
                           class="w-full text-xs border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-slate-600 bg-slate-50 cursor-pointer">
                </div>

                <div class="border-t border-slate-100 my-1"></div>
                
                <button wire:confirm="Hapus semua chat?" wire:click="bersihkanChat" @click="open = false" class="block w-full text-left px-5 py-2.5 text-red-500 hover:bg-red-50 font-medium transition">
                    <i class="fa-regular fa-trash-can mr-2"></i> Bersihkan Chat
                </button>
            </div>
        </div>
    </div>

    {{-- Search Bar Floating --}}
    @if($showSearch)
    <div class="absolute top-20 left-4 right-4 z-20 animate-fade-in-down">
        <div class="bg-white/90 backdrop-blur shadow-lg rounded-xl p-2 flex gap-2 border border-slate-100">
            <input wire:model.live="searchKeyword" type="text" placeholder="Cari kata kunci..." class="w-full text-sm border-none bg-transparent focus:ring-0 text-slate-700 placeholder:text-slate-400">
            <button wire:click="$toggle('showSearch')" class="text-slate-400 hover:text-slate-600 px-3"><i class="fa-solid fa-xmark"></i></button>
        </div>
    </div>
    @endif

    {{-- ========================================== --}}
    {{-- 2. AREA PESAN (Modern Background) --}}
    {{-- ========================================== --}}
    <div id="chat-container" class="flex-1 overflow-y-auto p-4 space-y-4 sm:px-6" 
         style="background-image: radial-gradient(#cbd5e1 1.5px, transparent 1.5px); background-size: 24px 24px; background-color: #f8fafc;">
        
        {{-- Inisialisasi variabel untuk cek tanggal --}}
        @php $lastDate = null; @endphp

        @forelse($pesans as $pesan)
            @php 
                $isMe = $pesan->pengirim_id == Auth::id(); 
                
                // === LOGIKA TANGGAL ===
                // Ubah waktu pesan ke zona Asia/Jakarta
                $msgDate = $pesan->created_at->setTimezone('Asia/Jakarta');
                $currentDateStr = $msgDate->format('Y-m-d');
                
                // Tentukan Label
                $labelTanggal = '';
                if ($msgDate->isToday()) {
                    $labelTanggal = 'Hari Ini';
                } elseif ($msgDate->isYesterday()) {
                    $labelTanggal = 'Kemarin';
                } else {
                    $labelTanggal = $msgDate->format('d F Y'); 
                }
            @endphp

            {{-- === TAMPILKAN BADGE TANGGAL JIKA HARI BERGANTI === --}}
            @if($lastDate !== $currentDateStr)
                <div class="flex justify-center my-6">
                    <span class="bg-slate-200/70 backdrop-blur-sm text-slate-500 text-[11px] font-bold px-3 py-1 rounded-full shadow-sm uppercase tracking-wide border border-white/50">
                        {{ $labelTanggal }}
                    </span>
                </div>
                {{-- Update tanggal terakhir --}}
                @php $lastDate = $currentDateStr; @endphp
            @endif


            {{-- === Bubble Chat === --}}
            <div @class(['flex w-full group transition-all duration-300 ease-out', 'justify-end' => $isMe, 'justify-start' => !$isMe])>
                <div @class([
                    'max-w-[85%] md:max-w-[70%] lg:max-w-[60%] flex flex-col', 
                    'items-end' => $isMe, 
                    'items-start' => !$isMe
                ])>
                    
                    <div @class([
                        'relative px-4 py-2.5 text-sm shadow-sm transition-all hover:shadow-md',
                        'bg-gradient-to-br from-blue-500 to-indigo-600 text-white rounded-[20px] rounded-tr-sm' => $isMe,
                        'bg-white text-slate-800 rounded-[20px] rounded-tl-sm border border-slate-100' => !$isMe
                    ])>
                        
                        {{-- Media --}}
                        @if($pesan->tipe_pesan == 'image')
                            <div class="mb-2 overflow-hidden rounded-lg">
                                <img src="{{ asset('storage/' . $pesan->file_path) }}" class="max-h-64 w-full object-cover transform hover:scale-105 transition duration-500 cursor-pointer" onclick="window.open(this.src)">
                            </div>
                        @endif

                        @if($pesan->tipe_pesan == 'video')
                            <video controls class="rounded-lg mb-2 max-h-64 w-full bg-black/10">
                                <source src="{{ asset('storage/' . $pesan->file_path) }}">
                            </video>
                        @endif

                        {{-- Teks --}}
                        @if($pesan->isi_pesan)
                            <p class="leading-relaxed whitespace-pre-wrap break-words text-[14.5px] font-normal tracking-wide">{{ $pesan->isi_pesan }}</p>
                        @endif

                        {{-- Metadata --}}
                        <div class="mt-1 flex items-center justify-end gap-1.5 select-none">
                            <span class="text-[10px] font-medium {{ $isMe ? 'text-blue-100/90' : 'text-slate-400' }}">
                                {{-- PERUBAHAN DI SINI: Gunakan $msgDate (WIB) bukan $pesan->created_at (UTC) --}}
                                {{ $msgDate->format('H:i') }}
                            </span>
                            @if($isMe)
                                <i @class(['fa-solid fa-check-double text-[10px]', 'text-white' => $pesan->dibaca_at, 'text-blue-300' => !$pesan->dibaca_at])></i>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center h-full">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-3 animate-pulse">
                    <i class="fa-regular fa-comment-dots text-slate-300 text-2xl"></i>
                </div>
                <p class="text-slate-400 text-sm font-medium">Belum ada percakapan.</p>
            </div>
        @endforelse
        <div class="h-4"></div>
    </div>

    {{-- ========================================== --}}
    {{-- 3. INPUT FOOTER --}}
    {{-- ========================================== --}}
    <div class="bg-white/90 backdrop-blur-md border-t border-slate-100 pb-2 pt-2 sticky bottom-0 z-30 px-3" x-data="{ openMenu: false }">
        
        {{-- Menu Attachment --}}
        <div x-show="openMenu" 
             @click.away="openMenu = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 scale-95"
             class="absolute bottom-20 left-4 z-50 mb-1 w-48 bg-white rounded-2xl shadow-2xl border border-slate-100 p-1.5 flex flex-col gap-1">
            
            <button type="button" @click="$refs.inputFoto.click(); openMenu = false" class="flex items-center gap-3 px-3 py-2.5 hover:bg-slate-50 rounded-xl transition group text-left w-full">
                <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition shadow-sm">
                    <i class="fa-solid fa-image text-xs"></i>
                </div>
                <span class="text-slate-700 font-medium text-xs">Galeri Foto</span>
            </button>

            <button type="button" @click="$refs.inputVideo.click(); openMenu = false" class="flex items-center gap-3 px-3 py-2.5 hover:bg-slate-50 rounded-xl transition group text-left w-full">
                <div class="w-8 h-8 rounded-full bg-pink-50 text-pink-600 flex items-center justify-center group-hover:bg-pink-600 group-hover:text-white transition shadow-sm">
                    <i class="fa-solid fa-video text-xs"></i>
                </div>
                <span class="text-slate-700 font-medium text-xs">Galeri Video</span>
            </button>
        </div>

        {{-- Hidden Inputs --}}
        <input x-ref="inputFoto" wire:model="attachment" type="file" class="hidden" accept="image/png, image/jpeg, image/jpg">
        <input x-ref="inputVideo" wire:model="attachment" type="file" class="hidden" accept="video/mp4, video/quicktime, video/webm">

        {{-- Preview File --}}
        @if($attachment)
        <div class="mb-2 mx-1 bg-slate-50 border border-slate-200 rounded-xl p-2 flex justify-between items-center shadow-sm animate-fade-in-up">
            <div class="flex items-center gap-3 overflow-hidden">
                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 shrink-0">
                    <i class="fa-solid fa-paperclip"></i>
                </div>
                <div class="flex flex-col overflow-hidden">
                    <span class="text-xs font-bold text-slate-700 truncate block">{{ $attachment->getClientOriginalName() }}</span>
                    <span class="text-[10px] text-slate-500">Siap dikirim</span>
                </div>
            </div>
            <button wire:click="$set('attachment', null)" class="w-8 h-8 rounded-full hover:bg-red-50 text-slate-400 hover:text-red-500 transition flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        @endif

        {{-- FORM UTAMA --}}
        <form wire:submit.prevent="kirimPesan" class="flex items-end gap-2 max-w-5xl mx-auto bg-slate-100/50 p-1.5 rounded-[26px] border border-slate-200 transition-all focus-within:ring-2 focus-within:ring-indigo-100 focus-within:border-indigo-300 focus-within:bg-white">
            
            <button type="button" 
                @click="openMenu = !openMenu"
                class="w-10 h-10 flex items-center justify-center rounded-full text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition-all shrink-0">
                <i class="text-xl transition-transform duration-300" :class="openMenu ? 'fa-solid fa-xmark rotate-90' : 'fa-solid fa-circle-plus'"></i>
            </button>

            <textarea wire:model="isi" rows="1"
                class="flex-1 bg-transparent border-none focus:ring-0 text-slate-700 text-[15px] px-2 py-2.5 resize-none max-h-32 placeholder:text-slate-400 font-normal leading-relaxed"
                placeholder="Tulis pesan..."
                style="min-height: 44px;"></textarea>
            
            <button type="submit" 
                class="w-10 h-10 flex items-center justify-center group shrink-0 transition-all disabled:opacity-50 disabled:cursor-not-allowed mr-1"
                wire:loading.attr="disabled">
                
                <span wire:loading.remove class="text-indigo-600 group-hover:text-indigo-700 group-hover:scale-110 group-active:scale-95 transition-all duration-200">
                    <i class="fa-solid fa-paper-plane text-xl translate-x-[1px] translate-y-[-1px]"></i>
                </span>
                
                <span wire:loading>
                    <i class="fa-solid fa-circle-notch fa-spin text-indigo-500 text-lg"></i>
                </span>
            </button>
        </form>
    </div>

    <style>
        #chat-container::-webkit-scrollbar { width: 5px; }
        #chat-container::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
        #chat-container::-webkit-scrollbar-track { background-color: transparent; }
        .animate-fade-in-down { animation: fadeInDown 0.3s ease-out; }
        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>

    <script>
        document.addEventListener('livewire:initialized', () => {
            const container = document.getElementById('chat-container');
            const scroll = () => { if(container) container.scrollTo({ top: container.scrollHeight, behavior: 'smooth' }); };
            if(container) container.scrollTop = container.scrollHeight;
            Livewire.on('pesanTerkirim', () => setTimeout(scroll, 100));
        });
    </script>
</div>