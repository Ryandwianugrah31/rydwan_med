<div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border border-slate-100">
    <div class="p-2 divide-y divide-slate-50">
        @forelse($chats as $chat)
            @php
                // Logika Penentuan Lawan Bicara
                $lawanBicara = ($role === 'dokter') ? $chat->pasien : $chat->dokter;
            @endphp
            
            <a href="{{ route('chat.detail', $chat->id) }}" class="flex items-center gap-4 p-4 hover:bg-slate-50 transition-all rounded-2xl group">
                <div class="relative flex-shrink-0">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($lawanBicara->name) }}&background={{ $role === 'dokter' ? '0d9488' : '4338ca' }}&color=fff&bold=true" 
                         class="w-14 h-14 rounded-full object-cover border-2 border-white shadow-sm">
                </div>
                
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-baseline">
                        <h4 class="font-bold text-slate-800 truncate group-hover:text-teal-600">
                            {{ $lawanBicara->name }}
                        </h4>
                        <span class="text-[10px] text-slate-400">
                            {{ $chat->updated_at->diffForHumans() }}
                        </span>
                    </div>
                    
                    <p class="text-sm text-slate-500 truncate mt-0.5">
                        @if($chat->pesan->last() && $chat->pesan->last()->user_id === auth()->id())
                            <span class="text-slate-400 italic text-xs">Anda: </span>
                        @endif
                        {{ $chat->pesan->last()->konten ?? 'Mulai percakapan...' }}
                    </p>
                </div>

                @if($role === 'dokter')
                    <span class="hidden md:block text-[10px] bg-emerald-50 text-emerald-600 px-2 py-1 rounded-lg font-bold">PASIEN</span>
                @endif
            </a>
        @empty
            <div class="text-center py-20 bg-slate-50/50 rounded-3xl">
                <p class="text-slate-400 font-medium italic">Belum ada daftar percakapan aktif.</p>
            </div>
        @endforelse
    </div>
</div>