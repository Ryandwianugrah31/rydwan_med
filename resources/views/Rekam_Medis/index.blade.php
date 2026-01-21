<x-app-dokter-layout>
    {{-- 1. QUANTUM-GLASS DESIGN ENGINE --}}
    @push('scripts')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #fcfdfe; 
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(6, 182, 212, 0.05) 0px, transparent 50%);
            background-attachment: fixed;
        }

        .nav-hub {
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 2px solid #ffffff;
            box-shadow: 0 10px 20px -5px rgba(0,0,0,0.05);
        }
        .nav-hub:hover {
            transform: scale(1.1) rotate(-5deg);
            background: #4f46e5;
            color: #fff !important;
            box-shadow: 0 20px 40px -10px rgba(79, 70, 229, 0.4);
        }

        .medical-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 1);
            transition: all 0.4s ease;
            position: relative;
        }
        .medical-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px -15px rgba(15, 23, 42, 0.1);
            border-color: #6366f1;
        }

        /* Lapisan khusus untuk memotong hiasan agar tidak bocor keluar kotak */
        .card-clipper {
            position: absolute;
            inset: 0;
            overflow: hidden;
            border-radius: 3rem;
            pointer-events: none;
            z-index: 0;
        }

        .search-console {
            background: #ffffff;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }

        .status-badge {
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 99px;
        }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
    @endpush

    <div class="pt-24 pb-32 px-6 lg:px-16 max-w-[1700px] mx-auto">
        
        {{-- HEADER: PUSAT KONTROL --}}
        <div class="flex flex-col xl:flex-row justify-between items-start xl:items-end gap-10 mb-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dokter.index') }}" class="nav-hub w-16 h-16 flex items-center justify-center rounded-[2rem] bg-white text-slate-400 group shadow-sm">
                    <i class="fa-solid fa-house-chimney-medical text-xl group-hover:scale-110 transition-transform"></i>
                </a>
                
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-indigo-100">Database Pusat v4.5</span>
                        <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                    </div>
                    <h1 class="text-6xl font-black text-slate-900 tracking-tighter leading-none">
                        Arsip <span class="bg-gradient-to-r from-indigo-600 to-cyan-500 bg-clip-text text-transparent">Digital Medis</span>
                    </h1>
                    <p class="text-slate-500 mt-4 font-semibold text-lg">Kelola Riwayat Klinis Pasien Rydwan Med</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <div class="bg-white px-6 py-4 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-6">
                    <div class="text-center">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Laporan</p>
                        <p class="text-2xl font-black text-slate-900">{{ $rekamMedis->total() }}</p>
                    </div>
                    <div class="h-8 w-px bg-slate-100"></div>
                    <a href="{{ route('rekam-medis.create') }}" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-xs hover:bg-indigo-600 transition-all shadow-lg active:scale-95">
                        <i class="fa-solid fa-plus-circle mr-2"></i> INPUT DATA BARU
                    </a>
                </div>
            </div>
        </div>

        {{-- BAR PENCARIAN & FILTER --}}
        <div class="mb-12">
            <form action="{{ route('rekam-medis.index') }}" method="GET" class="search-console p-3 rounded-[2.5rem] flex flex-col xl:flex-row items-center gap-4">
                <div class="relative w-full">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari Nama Pasien..." 
                           class="w-full pl-16 pr-8 py-5 bg-slate-50 border-none rounded-[2rem] text-slate-700 font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-indigo-500/20 transition-all">
                    <div class="absolute left-6 top-1/2 -translate-y-1/2 text-indigo-500">
                        <i class="fa-solid fa-magnifying-glass text-xl"></i>
                    </div>
                </div>
                
                <div class="flex items-center gap-3 w-full xl:w-auto">
                    <select name="sort" class="bg-slate-50 border-none rounded-[1.5rem] py-5 px-8 text-xs font-black text-slate-500 focus:ring-2 focus:ring-indigo-500/20 cursor-pointer">
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                        <option value="a-z" {{ request('sort') == 'a-z' ? 'selected' : '' }}>Nama A-Z</option>
                    </select>
                    <button type="submit" class="bg-indigo-600 text-white px-10 py-5 rounded-[1.8rem] font-black text-xs uppercase tracking-widest shadow-lg shadow-indigo-100 hover:bg-slate-900 transition-all whitespace-nowrap">
                        TERAPKAN FILTER
                    </button>
                </div>
            </form>
        </div>

        {{-- FEED LAPARAN --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-8">
            @forelse($rekamMedis as $rm)
                <div class="medical-card p-8 rounded-[3rem] group">
                    {{-- LAYER DEKORASI (DI-CLIP AGAR TIDAK BOCOR) --}}
                    <div class="card-clipper">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50/50 rounded-bl-[5rem] -mr-10 -mt-10 group-hover:bg-indigo-600/20 transition-all duration-500"></div>
                    </div>

                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-8">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-100 flex flex-col items-center justify-center">
                                    <span class="text-[9px] font-black text-slate-400 uppercase leading-none">{{ date('M', strtotime($rm->tgl_periksa)) }}</span>
                                    <span class="text-lg font-black text-slate-800">{{ date('d', strtotime($rm->tgl_periksa)) }}</span>
                                </div>
                                <span class="status-badge bg-emerald-50 text-emerald-600 border border-emerald-100">Tersimpan</span>
                            </div>
                            <span class="text-[9px] font-black text-slate-300">ID: #{{ $rm->id }}</span>
                        </div>

                        <div class="mb-8">
                            <p class="text-[9px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-2">Nama Pasien</p>
                            <h3 class="text-xl font-black text-slate-900 leading-tight group-hover:text-indigo-600 transition-colors uppercase truncate">
                                {{ $rm->pasien->nama_pasien ?? 'Tanpa Nama' }}
                            </h3>
                        </div>

                        <div class="space-y-4 mb-8">
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <p class="text-[9px] font-black text-slate-400 uppercase mb-1">Diagnosa</p>
                                <p class="text-xs font-bold text-slate-700 capitalize line-clamp-1">{{ $rm->diagnosa }}</p>
                            </div>
                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="flex items-center gap-2 pt-6 border-t border-slate-100">
                            <a href="{{ route('rekam-medis.show', $rm->id) }}" class="flex-1 bg-slate-900 text-white py-3.5 rounded-xl text-center text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-all shadow-md active:scale-95">
                                <i class="fa-solid fa-eye mr-2"></i> DETAIL
                            </a>
                            
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" @click.away="open = false" 
                                        class="w-12 h-12 flex items-center justify-center bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-indigo-600 hover:border-indigo-600 transition-all active:scale-90">
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>
                                
                                {{-- Dropdown ini sekarang bebas keluar kotak tanpa bocor desain hiasannya --}}
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 translate-y-2"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     style="display: none;"
                                     class="absolute right-0 bottom-full mb-4 w-56 bg-white border border-slate-100 rounded-2xl shadow-2xl z-50 overflow-hidden py-2">
                                    
                                    <a href="{{ route('rekam-medis.edit', $rm->id) }}" class="flex items-center gap-3 px-6 py-3 text-[10px] font-black text-slate-600 hover:bg-slate-50 transition-colors">
                                        <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                                            <i class="fa-solid fa-pen text-amber-500"></i>
                                        </div>
                                        EDIT DATA
                                    </a>

                                    <a href="{{ route('rekam-medis.print', $rm->id) }}" target="_blank" class="flex items-center gap-3 px-6 py-3 text-[10px] font-black text-slate-600 hover:bg-slate-50 transition-colors">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center">
                                            <i class="fa-solid fa-print text-indigo-500"></i>
                                        </div>
                                        CETAK RESUME
                                    </a>

                                    <div class="h-px bg-slate-50 my-2 mx-4"></div>

                                    <form id="delete-form-{{ $rm->id }}" action="{{ route('rekam-medis.destroy', $rm->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="button" 
                                                onclick="confirmDelete(`{{ $rm->id }}`, `{{ $rm->pasien->nama_pasien ?? 'Pasien ini' }}`)"
                                                class="w-full flex items-center gap-3 px-6 py-3 text-[10px] font-black text-rose-500 hover:bg-rose-50 text-left transition-colors">
                                            <div class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center">
                                                <i class="fa-solid fa-trash-can text-rose-500"></i>
                                            </div>
                                            HAPUS PERMANEN
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                {{-- Pesan Data Kosong --}}
                <div class="col-span-full py-40 text-center">
                    <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-folder-open text-3xl text-indigo-200"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 tracking-tighter">Data Tidak Ditemukan</h3>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        <div class="mt-20 flex flex-col md:flex-row justify-between items-center gap-8 border-t border-slate-200 pt-12">
            <div x-data="{ showJump: false, jumpPage: '' }" class="relative">
                <button @click="showJump = !showJump" class="group flex items-center gap-3 px-5 py-3 rounded-2xl hover:bg-slate-50 transition-all">
                    <div class="flex flex-col text-left">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest group-hover:text-indigo-600 transition-colors">
                            Halaman {{ $rekamMedis->currentPage() }} dari {{ $rekamMedis->lastPage() }}
                        </p>
                        <p class="text-[9px] font-bold text-slate-300 group-hover:text-indigo-300">Klik untuk lompat cepat</p>
                    </div>
                    <i class="fa-solid fa-rocket text-slate-200 group-hover:text-indigo-400 group-hover:animate-bounce"></i>
                </button>
                <div x-show="showJump" @click.away="showJump = false" x-transition class="absolute bottom-full mb-2 p-3 bg-white border border-slate-100 shadow-2xl rounded-2xl flex items-center gap-2 z-50">
                    <input type="number" x-model="jumpPage" placeholder="Hal..." class="w-20 py-2 px-3 bg-slate-50 border-none rounded-xl text-xs font-black text-indigo-600 focus:ring-2 focus:ring-indigo-500/20">
                    <button @click="window.location.href = '?page=' + jumpPage" class="bg-indigo-600 text-white p-2 rounded-xl hover:bg-slate-900 transition-all">
                        <i class="fa-solid fa-paper-plane text-[10px]"></i>
                    </button>
                </div>
            </div>
            
            {{-- Navigasi Manual --}}
            <div class="flex items-center gap-2">
                @if(!$rekamMedis->onFirstPage())
                    <a href="{{ $rekamMedis->previousPageUrl() }}" class="w-10 h-10 rounded-xl border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-white hover:text-indigo-600 transition-all"><i class="fa-solid fa-chevron-left text-xs"></i></a>
                @endif
                <button class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-xs font-black shadow-lg">{{ $rekamMedis->currentPage() }}</button>
                @if($rekamMedis->hasMorePages())
                    <a href="{{ $rekamMedis->nextPageUrl() }}" class="w-10 h-10 rounded-xl border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-white hover:text-indigo-600 transition-all"><i class="fa-solid fa-chevron-right text-xs"></i></a>
                @endif
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Hapus Rekam Medis?',
                text: "Data pasien " + name + " akan dihapus permanen dari Server Mojokerto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#f43f5e',
                confirmButtonText: 'YA, HAPUS!',
                cancelButtonText: 'BATAL',
                customClass: {
                    popup: 'rounded-[2rem] border-none shadow-2xl',
                    confirmButton: 'rounded-xl font-black text-xs uppercase px-8 py-4',
                    cancelButton: 'rounded-xl font-black text-xs uppercase px-8 py-4'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
</x-app-dokter-layout>