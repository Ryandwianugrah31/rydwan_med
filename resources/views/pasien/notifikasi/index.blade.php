<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Premium | MediCare+</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fdfeff;
        }

        /* Background Gradasi Mewah */
        .premium-bg {
            background: radial-gradient(circle at 0% 0%, #eff6ff 0%, transparent 50%),
                        radial-gradient(circle at 100% 100%, #eef2ff 0%, transparent 50%);
        }

        /* Efek Kartu Kaca (Glassmorphism) */
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.04);
        }

        .glass-card:hover {
            background: rgba(255, 255, 255, 1);
            box-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.12);
            border-color: rgba(59, 130, 246, 0.3);
        }

        /* Animasi Muncul Sesuai Urutan */
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .animate-reveal {
            opacity: 0;
            animation: slideInUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Badge Glow */
        .glow-unread {
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.4);
        }
    </style>
</head>
<body class="premium-bg min-h-screen text-slate-700">

    <div class="max-w-7xl mx-auto px-6 py-12">

        {{-- Header Premium --}}
        <div class="relative flex flex-col md:flex-row items-start md:items-center justify-between gap-6 mb-16">
            <div class="relative z-10">
                <a href="{{ route('dashboard') }}" class="group inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-blue-500 hover:text-blue-700 transition-all mb-4">
                    <span class="w-8 h-[2px] bg-blue-500 group-hover:w-12 transition-all"></span>
                    Dashboard
                </a>
                <h1 class="text-5xl font-extrabold text-slate-900 tracking-tight mb-3">
                    Inbox <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">Pemberitahuan</span>
                </h1>
                <p class="text-slate-500 font-medium text-lg">Kelola pembaruan kesehatan Anda dalam satu panel eksklusif.</p>
            </div>

            @if($semuaNotifikasi->count() > 0)
            <form action="{{ route('notif.bacaSemua') }}" method="POST" class="relative z-10">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-8 py-4 bg-slate-900 text-white rounded-2xl font-bold hover:bg-blue-600 transition-all shadow-2xl shadow-slate-900/20 active:scale-95">
                    <i class="fa-solid fa-bolt-lightning text-yellow-400"></i>
                    Tandai Semua Dibaca
                </button>
            </form>
            @endif

            {{-- Dekorasi Abstrak Belakang Header --}}
            <div class="absolute -top-10 -left-10 w-40 h-40 bg-blue-200/30 rounded-full blur-3xl"></div>
        </div>

        {{-- Grid Notifikasi --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            @forelse($semuaNotifikasi as $notif)
                <a href="{{ route('notif.buka', $notif->id) }}" 
   class="animate-reveal group glass-card relative flex flex-col rounded-[2.5rem] p-8 transition-all duration-500 overflow-hidden"
   style="--delay: {{ $loop->index * 70 }}ms; animation-delay: var(--delay);">
                    
                    {{-- Efek Hover Cahaya di Sudut --}}
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-blue-500/5 group-hover:bg-blue-500/10 rounded-full transition-all duration-500 blur-2xl"></div>

                    {{-- Icon Section --}}
                    <div class="flex justify-between items-start mb-8">
                        <div class="relative">
                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-2xl
                                @if($notif->tipe == 'obat') bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-lg shadow-emerald-200
                                @elseif($notif->tipe == 'chat') bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg shadow-blue-200
                                @else bg-gradient-to-br from-slate-400 to-slate-600 text-white shadow-lg shadow-slate-200 @endif">
                                
                                @if($notif->tipe == 'obat') <i class="fa-solid fa-pills"></i>
                                @elseif($notif->tipe == 'chat') <i class="fa-solid fa-comment-medical"></i>
                                @else <i class="fa-solid fa-bell"></i> @endif
                            </div>
                            
                            @if(!$notif->is_read)
                                <span class="absolute -top-2 -right-2 flex h-5 w-5">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-5 w-5 bg-red-500 border-4 border-white"></span>
                                </span>
                            @endif
                        </div>

                        <span class="text-[11px] font-black uppercase tracking-tighter text-slate-300 group-hover:text-blue-400 transition-colors">
                            {{ $notif->created_at->diffForHumans() }}
                        </span>
                    </div>
                    
                    {{-- Body --}}
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors leading-tight">
                            {{ $notif->judul }}
                        </h3>
                        <p class="text-slate-500 leading-relaxed font-medium line-clamp-3">
                            {{ $notif->pesan }}
                        </p>
                    </div>

                    {{-- Action Footer --}}
                    <div class="mt-auto flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full @if(!$notif->is_read) bg-blue-500 animate-pulse @else bg-slate-300 @endif"></span>
                            <span class="text-xs font-bold @if(!$notif->is_read) text-blue-600 @else text-slate-400 @endif">
                                @if(!$notif->is_read) NEW UPDATE @else ARCHIVED @endif
                            </span>
                        </div>

                        <div class="w-10 h-10 rounded-full border border-slate-100 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white group-hover:border-transparent transition-all duration-300">
                            <i class="fa-solid fa-arrow-right-long transition-transform group-hover:translate-x-1"></i>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-32 text-center animate-reveal">
                    <div class="relative mb-8">
                        <div class="absolute inset-0 bg-blue-500 blur-[80px] opacity-20"></div>
                        <img src="https://illustrations.popsy.co/blue/abstract-art-4.svg" class="w-72 relative z-10" alt="empty">
                    </div>
                    <h3 class="text-3xl font-black text-slate-900 mb-2">Semuanya Beres!</h3>
                    <p class="text-slate-500 font-medium max-w-sm mb-10 text-lg">Kotak masuk Anda sedang beristirahat. Kami akan memberitahu Anda jika ada kabar medis baru.</p>
                    <a href="{{ route('dashboard') }}" class="px-10 py-4 bg-white border-2 border-slate-900 text-slate-900 font-bold rounded-2xl hover:bg-slate-900 hover:text-white transition-all shadow-xl shadow-slate-200">
                        Go Home
                    </a>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($semuaNotifikasi->hasPages())
        <div class="mt-20 flex justify-center">
            <div class="glass-card p-2 rounded-2xl inline-flex items-center shadow-xl">
                {{ $semuaNotifikasi->links() }}
            </div>
        </div>
        @endif
    </div>

</body>
</html>