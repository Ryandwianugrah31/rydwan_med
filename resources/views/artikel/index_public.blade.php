<x-app-layout>
    @push('scripts')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        midnight: '#0F172A', 
                        accent: '#2563EB',
                        lightBlue: '#EFF6FF',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #F8FAFC; }
        
        .article-card-modern {
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .article-card-modern:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -5px rgba(37, 99, 235, 0.15);
        }
        .article-card-modern:hover img {
            transform: scale(1.08);
        }
    </style>
    @endpush

    {{-- Background Decoration --}}
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-blue-100/50 rounded-full blur-[120px] opacity-60"></div>
    </div>

    <div class="pt-32 pb-24 min-h-screen">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            
            {{-- HERO SECTION --}}
            <div class="text-center mb-20 relative">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm border border-blue-100 mb-6 animate-float">
                    <span class="w-2 h-2 bg-accent rounded-full animate-pulse"></span>
                    <span class="text-xs font-bold text-slate-600 tracking-widest uppercase">Medical Knowledge Base</span>
                </div>
                
                <h1 class="text-5xl md:text-6xl font-black text-slate-900 mb-6 tracking-tight leading-tight">
                    Jurnal <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-cyan-500">Kesehatan</span>
                </h1>
                
                <p class="text-slate-500 text-lg max-w-2xl mx-auto leading-relaxed mb-10">
                    Temukan wawasan medis terbaru, tips kesehatan terpercaya, dan panduan hidup sehat yang dikurasi langsung oleh tim dokter spesialis kami.
                </p>

                {{-- Search Bar (Visual Only - Backend Logic Optional) --}}
                
            </div>

            {{-- GRID ARTIKEL --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                @foreach($artikels as $art)
                    <a href="{{ route('artikel.show', $art->id) }}" class="article-card-modern group bg-white rounded-[2.5rem] overflow-hidden border border-slate-100 flex flex-col h-full relative">
                        
                        {{-- Image Wrapper --}}
                        <div class="relative h-64 overflow-hidden m-2 rounded-[2rem]">
                            @if($art->gambar)
                                <img src="{{ asset('storage/' . $art->gambar) }}" class="w-full h-full object-cover transition-transform duration-700 ease-out">
                            @else
                                <div class="w-full h-full bg-slate-50 flex items-center justify-center text-slate-300">
                                    <i class="fa-regular fa-image text-5xl"></i>
                                </div>
                            @endif
                            
                            {{-- Overlay Gradient --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60"></div>

                            {{-- Category Badge --}}
                            <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-md px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest text-blue-600 shadow-lg">
                                {{ $art->kategori }}
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="p-6 pt-2 flex flex-col flex-1">
                            <div class="flex items-center gap-3 text-xs font-bold text-slate-400 mb-3">
                                <span class="flex items-center gap-1">
                                    <i class="fa-regular fa-calendar"></i> {{ $art->created_at->format('d M Y') }}
                                </span>
                                <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                                <span class="flex items-center gap-1 text-blue-500">
                                    <i class="fa-solid fa-check-circle"></i> Verified
                                </span>
                            </div>

                            <h4 class="text-xl font-bold text-slate-800 mb-3 leading-snug group-hover:text-blue-600 transition-colors line-clamp-2">
                                {{ $art->judul }}
                            </h4>
                            
                            <p class="text-slate-500 text-sm line-clamp-3 mb-6 leading-relaxed flex-1">
                                {{ Str::limit(strip_tags($art->konten), 120) }}
                            </p>

                            {{-- Footer Card --}}
                            <div class="flex items-center justify-between border-t border-slate-50 pt-4 mt-auto">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white text-xs shadow-md">
                                        <i class="fa-solid fa-user-doctor"></i>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[9px] font-bold text-slate-400 uppercase">Penulis</span>
                                        <span class="text-xs font-bold text-slate-700">{{ Str::limit($art->admin->name ?? 'Tim Medis', 15) }}</span>
                                    </div>
                                </div>
                                
                                <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                                    <i class="fa-solid fa-arrow-right -rotate-45 group-hover:rotate-0 transition-transform duration-300"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- PAGINATION --}}
            <div class="mt-16 flex justify-center">
                {{-- Custom Pagination Style (Jika menggunakan Tailwind Pagination Default Laravel) --}}
                <div class="bg-white p-2 rounded-2xl shadow-xl shadow-blue-100/50 border border-blue-50 inline-block">
                    {{ $artikels->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>