<div class="min-h-screen bg-gray-50 pb-20">
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Header --}}
    <div class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
        <div class="max-w-3xl mx-auto px-4 py-4 flex items-center gap-3">
            <a href="{{ url('/konsultasi/cari-dokter') }}" class="p-2 rounded-full hover:bg-gray-100 transition">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <h1 class="text-xl font-bold text-gray-800">Riwayat Konsultasi</h1>
        </div>
    </div>

    {{-- List Chat --}}
    <div class="max-w-3xl mx-auto px-4 mt-6 space-y-4">
        
        @forelse($riwayat as $chat)
            @php
                // Logika menentukan siapa lawan bicaranya
                $sayaPasien = $chat->pasien_id == auth()->id();
                $lawanBicara = $sayaPasien ? $chat->dokter : $chat->pasien;
                // Ambil pesan terakhir (manual query biar aman)
                $lastMessage = \App\Models\Pesan::where('percakapan_id', $chat->id)->latest()->first();
            @endphp

            <a href="{{ url('/chat/' . $chat->id) }}" class="block bg-white p-4 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all group">
                <div class="flex items-center gap-4">
                    
                    {{-- Avatar Lawan Bicara --}}
                    <div class="relative">
                        <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xl">
                            {{ substr($lawanBicara->name ?? 'User', 0, 1) }}
                        </div>
                        {{-- Online indicator (Hiasan) --}}
                        <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-white rounded-full"></div>
                    </div>

                    {{-- Info Chat --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-bold text-gray-900 truncate group-hover:text-blue-600 transition">
                                {{ $lawanBicara->name ?? 'Tanpa Nama' }}
                            </h3>
                            <span class="text-xs text-gray-400 whitespace-nowrap">
                                {{ $lastMessage ? $lastMessage->created_at->diffForHumans() : 'Baru' }}
                            </span>
                        </div>
                        
                        <p class="text-sm text-gray-500 truncate">
                            @if($lastMessage)
                                <span class="{{ $lastMessage->user_id == auth()->id() ? 'text-blue-500' : '' }}">
                                    {{ $lastMessage->user_id == auth()->id() ? 'Anda: ' : '' }}
                                </span>
                                {{ $lastMessage->isi }}
                            @else
                                <span class="italic text-gray-400">Belum ada pesan...</span>
                            @endif
                        </p>
                    </div>

                    {{-- Chevron Arrow --}}
                    <div class="text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
            </a>
        @empty
            {{-- Tampilan Kosong --}}
            <div class="text-center py-20">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800">Belum ada konsultasi</h3>
                <p class="text-gray-500 mb-6">Mulai konsultasi dengan dokter kami sekarang.</p>
                <a href="{{ url('/konsultasi/cari-dokter') }}" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-500/30">
                    Cari Dokter
                </a>
            </div>
        @endforelse
    </div>
</div>