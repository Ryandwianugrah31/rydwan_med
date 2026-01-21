<x-app-layout>
    @push('scripts')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        
        /* Typography */
        .prose p { margin-bottom: 1.75rem; line-height: 1.9; color: #334155; font-size: 1.15rem; }
        .prose h2, .prose h3 { color: #0f172a; font-weight: 800; margin-top: 2.5rem; margin-bottom: 1rem; }
        
        /* Drop Cap */
        .drop-cap::first-letter {
            float: left; font-size: 3.5rem; line-height: 1; font-weight: 800; color: #2563EB;
            padding-right: 0.75rem; padding-top: 0.25rem;
        }

        /* Animasi & Efek */
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }

        .gallery-item img { transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1); }
        .gallery-item:hover img { transform: scale(1.1); }
        
        /* Kartu Rekomendasi (Bawah) */
        .rec-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px -5px rgba(37, 99, 235, 0.15); }
        .rec-card:hover img { transform: scale(1.08); }
    </style>
    @endpush

    {{-- Background Decoration --}}
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-100 rounded-full blur-[100px] opacity-40 -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-50 rounded-full blur-[100px] opacity-60 translate-y-1/2 -translate-x-1/2"></div>
    </div>

    <div class="pt-32 pb-24 max-w-6xl mx-auto px-6 fade-in-up">
        
        {{-- Navigation --}}
        <a href="{{ route('pasien.index') }}" class="inline-flex items-center gap-3 text-sm font-bold text-slate-500 hover:text-blue-600 transition-colors mb-10 group">
            <div class="w-10 h-10 rounded-full bg-white shadow-sm border border-slate-200 flex items-center justify-center group-hover:bg-blue-600 group-hover:border-blue-600 transition-all">
                <i class="fa-solid fa-arrow-left group-hover:text-white transition-colors"></i>
            </div>
            <span class="tracking-wide">KEMBALI KE DASHBOARD</span>
        </a>

        <article>
            {{-- HEADER: JUDUL & INFO --}}
            <div class="text-center max-w-4xl mx-auto mb-16">
                <span class="px-5 py-2 bg-blue-50 text-blue-600 border border-blue-100 text-[11px] font-black rounded-full uppercase tracking-widest mb-6 inline-block">
                    {{ $artikel->kategori }}
                </span>
                
                <h1 class="text-4xl md:text-6xl font-black text-slate-900 tracking-tight leading-tight mb-8">
                    {{ $artikel->judul }}
                </h1>

                <div class="inline-flex items-center gap-4 bg-white/80 backdrop-blur-md px-6 py-3 rounded-2xl shadow-sm border border-slate-100">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white shadow-lg">
                         <i class="fa-solid fa-user-md"></i>
                    </div>
                    <div class="text-left leading-tight">
                        <p class="text-xs font-bold text-slate-900 uppercase tracking-wide">Ditulis oleh</p>
                        <p class="text-sm font-bold text-blue-600">{{ $artikel->admin->name ?? 'Tim Medis' }}</p>
                    </div>
                    <div class="h-8 w-[1px] bg-slate-200 mx-2"></div>
                    <div class="text-left leading-tight">
                        <p class="text-xs font-bold text-slate-900 uppercase tracking-wide">Tanggal</p>
                        <p class="text-sm text-slate-500">{{ $artikel->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            {{-- GALERI GAMBAR (Bento Grid) --}}
            @if($artikel->gambar || $artikel->gambar_dua || $artikel->gambar_tiga)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-16 h-[500px] lg:h-[600px]">
                {{-- Gambar Utama --}}
                @if($artikel->gambar)
                <div class="lg:col-span-2 gallery-item rounded-[2.5rem] bg-slate-100 shadow-xl border border-white h-full relative group overflow-hidden">
                    <img src="{{ asset('storage/' . $artikel->gambar) }}" class="w-full h-full object-cover">
                </div>
                @endif

                {{-- Gambar Tambahan --}}
                <div class="flex flex-col gap-4 h-full">
                    @if($artikel->gambar_dua)
                    <div class="flex-1 gallery-item rounded-[2rem] bg-slate-100 shadow-lg border border-white relative group overflow-hidden">
                        <img src="{{ asset('storage/' . $artikel->gambar_dua) }}" class="w-full h-full object-cover">
                    </div>
                    @endif
                    @if($artikel->gambar_tiga)
                    <div class="flex-1 gallery-item rounded-[2rem] bg-slate-100 shadow-lg border border-white relative group overflow-hidden">
                        <img src="{{ asset('storage/' . $artikel->gambar_tiga) }}" class="w-full h-full object-cover">
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- KONTEN TEKS --}}
            <div class="max-w-3xl mx-auto mb-24">
                <div class="prose max-w-none drop-cap text-justify text-slate-600 leading-relaxed">
                    {!! nl2br(e($artikel->konten)) !!}
                </div>
            </div>

        </article>

        {{-- BAGIAN REKOMENDASI (YANG TADI ERROR) --}}
        @if($artikels->count() > 0)
        <div class="border-t border-slate-200 pt-16">
            <div class="flex items-center justify-between mb-10">
                <h3 class="text-3xl font-black text-slate-900">Baca Juga</h3>
                <a href="{{ route('pasien.index') }}" class="text-blue-600 font-bold text-sm hover:underline">Lihat Semua</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($artikels as $art)
                    <a href="{{ route('artikel.show', $art->id) }}" class="rec-card group bg-white rounded-[2rem] overflow-hidden border border-slate-100 flex flex-col h-full transition-all duration-300">
                        <div class="relative h-48 overflow-hidden m-2 rounded-[1.5rem]">
                            @if($art->gambar)
                                <img src="{{ asset('storage/' . $art->gambar) }}" class="w-full h-full object-cover transition-transform duration-700 ease-out">
                            @else
                                <div class="w-full h-full bg-slate-50 flex items-center justify-center text-slate-300">
                                    <i class="fa-regular fa-image text-4xl"></i>
                                </div>
                            @endif
                            <div class="absolute top-3 left-3 bg-white/90 backdrop-blur px-3 py-1 rounded-lg text-[9px] font-bold uppercase text-blue-600 shadow-sm">
                                {{ $art->kategori }}
                            </div>
                        </div>
                        <div class="p-6 pt-2 flex flex-col flex-1">
                            <h4 class="text-lg font-bold text-slate-800 mb-2 leading-snug group-hover:text-blue-600 transition-colors line-clamp-2">
                                {{ $art->judul }}
                            </h4>
                            <div class="flex items-center justify-between mt-auto pt-4 border-t border-slate-50">
                                <span class="text-xs text-slate-400 font-bold">{{ $art->created_at->format('d M Y') }}</span>
                                <i class="fa-solid fa-arrow-right text-blue-500 -rotate-45 group-hover:rotate-0 transition-transform"></i>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Footer CTA --}}
        <div class="mt-20 relative overflow-hidden bg-[#0F172A] rounded-[3rem] p-12 text-center shadow-2xl">
            <div class="relative z-10">
                <h3 class="text-2xl font-black text-white mb-4">Butuh konsultasi lebih lanjut?</h3>
                <p class="text-blue-200 mb-8 max-w-lg mx-auto text-sm">Jangan ragu untuk berdiskusi dengan dokter spesialis kami mengenai topik ini.</p>
                <a href="{{ route('pasien.cari-dokter') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-500 transition-all hover:-translate-y-1 shadow-lg">
                    <span>Hubungi Dokter Sekarang</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Config Tailwind --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: { midnight: '#0F172A' }
                }
            }
        }
    </script>
</x-app-layout>