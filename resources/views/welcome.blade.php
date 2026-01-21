<x-app-layout>

    {{-- 1. KONFIGURASI TAILWIND & WARNA --}}
    @push('scripts')
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary: {
                            50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 
                            500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 
                            800: '#1e40af', 900: '#1e3a8a',
                        },
                        medical: {
                            light: '#e0f2fe', accent: '#0ea5e9', success: '#10b981', 
                            warning: '#f59e0b', danger: '#ef4444',
                        }
                    },
                    animation: {
                        'blob': 'blob 7s infinite',
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                        'float': 'float 3s ease-in-out infinite',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                }
            }
        }
    </script>
    @endpush

    {{-- 2. STYLE KHUSUS HALAMAN INI --}}
    <style>
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
    </style>

    {{-- 3. HERO SECTION --}}
    <div class="relative bg-slate-50 overflow-hidden pt-10 pb-20 lg:pt-24 lg:pb-32">
        {{-- Background Blobs --}}
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-[600px] h-[600px] bg-gradient-to-br from-primary-200 to-medical-accent rounded-full mix-blend-multiply filter blur-[80px] opacity-20 animate-blob"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-[500px] h-[500px] bg-gradient-to-tr from-purple-200 to-primary-200 rounded-full mix-blend-multiply filter blur-[80px] opacity-20 animate-blob animation-delay-2000"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                {{-- Text Content --}}
                <div class="lg:col-span-6 space-y-8 animate-fade-in-up">
                    <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-primary-100 rounded-full px-4 py-1.5 shadow-sm hover:shadow-md transition cursor-default">
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-medical-success opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-medical-success"></span>
                        </span>
                        <span class="text-xs font-bold text-primary-800 tracking-wide uppercase">Layanan Aktif 24 Jam</span>
                    </div>

                    <h1 class="text-5xl lg:text-7xl font-extrabold text-slate-900 leading-[1.1] tracking-tight">
                        Sehat Lebih Mudah<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-medical-accent">Tanpa Antre.</span>
                    </h1>
                    
                    <p class="text-lg text-slate-600 max-w-lg leading-relaxed">
                        Platform kesehatan modern untuk keluarga Indonesia. Konsultasi dokter, tebus obat, dan janji temu RS dalam satu genggaman.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 pt-2">
                        <a href="{{ route('register') }}" class="group relative flex items-center justify-center gap-3 bg-gradient-to-r from-primary-600 to-primary-500 text-white px-8 py-4 rounded-full font-bold text-lg shadow-xl shadow-primary-500/30 hover:shadow-primary-500/50 hover:-translate-y-1 transition-all duration-300">
                            <span>Mulai Sekarang</span>
                            <div class="bg-white/20 rounded-full p-1 group-hover:translate-x-1 transition">
                                <i class="fa-solid fa-arrow-right text-sm"></i>
                            </div>
                        </a>
                        
                        <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 bg-white text-slate-700 border border-slate-200 px-8 py-4 rounded-full font-bold text-lg hover:border-primary-500 hover:text-primary-600 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                            <i class="fa-regular fa-user"></i> Masuk Akun
                        </a>
                    </div>

                    <div class="flex items-center gap-4 pt-6 border-t border-slate-200/60">
                        <div class="flex -space-x-3">
                            <img class="w-10 h-10 rounded-full border-[3px] border-white shadow-sm" src="https://ui-avatars.com/api/?name=Ali&background=random" alt="">
                            <img class="w-10 h-10 rounded-full border-[3px] border-white shadow-sm" src="https://ui-avatars.com/api/?name=Budi&background=random" alt="">
                            <img class="w-10 h-10 rounded-full border-[3px] border-white shadow-sm" src="https://ui-avatars.com/api/?name=Citra&background=random" alt="">
                            <div class="w-10 h-10 rounded-full border-[3px] border-white bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-600 shadow-sm">+10k</div>
                        </div>
                        <div>
                            <div class="flex text-yellow-400 text-xs mb-1">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            </div>
                            <p class="text-sm font-medium text-slate-600">Dipercaya <span class="text-slate-900 font-bold">10.000+</span> Pasien</p>
                        </div>
                    </div>
                </div>

                {{-- Image/Visual Content --}}
                <div class="lg:col-span-6 relative lg:h-[650px] flex items-center justify-center animate-fade-in-up delay-200">
                    <div class="absolute top-20 left-4 bg-white/90 backdrop-blur-md p-4 rounded-2xl shadow-xl shadow-slate-200/50 z-20 animate-float border border-white">
                        <div class="flex items-center gap-3">
                            <div class="bg-red-50 p-2.5 rounded-full text-red-500"><i class="fa-solid fa-heart-pulse text-lg"></i></div>
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase tracking-wide font-bold">Detak Jantung</p>
                                <p class="font-bold text-slate-800 text-lg">86 <span class="text-sm font-normal text-slate-500">bpm</span></p>
                            </div>
                        </div>
                    </div>

                    <div class="absolute bottom-32 right-0 bg-white/90 backdrop-blur-md p-4 rounded-2xl shadow-xl shadow-slate-200/50 z-20 animate-float border border-white" style="animation-delay: 1.5s;">
                        <div class="flex items-center gap-3">
                            <div class="bg-green-50 p-2.5 rounded-full text-green-500"><i class="fa-solid fa-shield-halved text-lg"></i></div>
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase tracking-wide font-bold">Status</p>
                                <p class="font-bold text-slate-800 text-sm">Terlindungi Asuransi</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative w-full h-[500px] lg:h-[600px] overflow-hidden rounded-[3rem] shadow-2xl shadow-primary-900/20 transform rotate-2 hover:rotate-0 transition duration-700 ease-out">
                         <div class="absolute inset-0 bg-primary-600/10 mix-blend-overlay z-10"></div>
                         <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                              alt="Dokter Profesional" 
                              class="object-cover w-full h-full scale-105 hover:scale-100 transition duration-700">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. SERVICES SECTION --}}
    <section class="py-20 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 max-w-2xl mx-auto animate-fade-in-up">
                <h2 class="text-base text-primary-600 font-bold tracking-wide uppercase mb-2">Solusi Lengkap</h2>
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Layanan Kesehatan Terpadu</h2>
                <p class="text-slate-500 text-lg">Semua kebutuhan medis Anda, dari konsultasi hingga obat, tersedia dalam satu aplikasi.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                @php
                    $services = [
                        ['icon' => 'fa-user-doctor', 'color' => 'text-blue-600', 'bg' => 'bg-blue-50', 'hover' => 'group-hover:bg-blue-600', 'title' => 'Chat Dokter', 'desc' => 'Umum & Spesialis'],
                        ['icon' => 'fa-store', 'color' => 'text-red-500', 'bg' => 'bg-red-50', 'hover' => 'group-hover:bg-red-500', 'title' => 'Toko Obat', 'desc' => 'Beli & Antar'],
                        ['icon' => 'fa-hospital', 'color' => 'text-purple-600', 'bg' => 'bg-purple-50', 'hover' => 'group-hover:bg-purple-600', 'title' => 'Buat Janji', 'desc' => 'RS & Klinik'],
                        ['icon' => 'fa-vial', 'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50', 'hover' => 'group-hover:bg-emerald-600', 'title' => 'Lab Test', 'desc' => 'Cek Darah'],
                        ['icon' => 'fa-shield-heart', 'color' => 'text-pink-600', 'bg' => 'bg-pink-50', 'hover' => 'group-hover:bg-pink-600', 'title' => 'Asuransi', 'desc' => 'Proteksi'],
                        ['icon' => 'fa-brain', 'color' => 'text-orange-600', 'bg' => 'bg-orange-50', 'hover' => 'group-hover:bg-orange-600', 'title' => 'Kesehatan Mental', 'desc' => 'Psikolog'],
                    ];
                @endphp

                @foreach($services as $service)
                <a href="{{ route('login') }}" class="group relative bg-white border border-slate-100 rounded-3xl p-6 hover:shadow-2xl hover:shadow-primary-900/5 hover:-translate-y-2 transition-all duration-300 text-center">
                    <div class="w-16 h-16 mx-auto {{ $service['bg'] }} {{ $service['color'] }} rounded-2xl flex items-center justify-center text-2xl mb-4 {{ $service['hover'] }} group-hover:text-white transition-all duration-300 shadow-sm">
                        <i class="fa-solid {{ $service['icon'] }}"></i>
                    </div>
                    
                    <h3 class="font-bold text-slate-800 text-base mb-1">{{ $service['title'] }}</h3>
                    <p class="text-xs text-slate-400 font-medium">{{ $service['desc'] }}</p>
                    
                    <div class="absolute top-4 right-4 text-slate-200 group-hover:text-slate-400 transition-colors">
                        <i class="fa-solid fa-lock text-xs"></i>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. STEPS SECTION --}}
    <section class="py-16 bg-slate-50 border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="relative p-6">
                    <div class="w-16 h-16 bg-white text-primary-600 rounded-full flex items-center justify-center text-2xl font-bold shadow-md mx-auto mb-4 border-4 border-primary-50">1</div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Buat Akun</h3>
                    <p class="text-slate-500 text-sm">Daftar dalam hitungan detik. Data Anda aman dan terenkripsi.</p>
                    <div class="hidden md:block absolute top-14 left-[60%] w-[80%] h-1 bg-slate-200 -z-10"></div>
                </div>
                <div class="relative p-6">
                    <div class="w-16 h-16 bg-white text-primary-600 rounded-full flex items-center justify-center text-2xl font-bold shadow-md mx-auto mb-4 border-4 border-primary-50">2</div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Pilih Layanan</h3>
                    <p class="text-slate-500 text-sm">Cari dokter spesialis atau beli obat sesuai kebutuhan Anda.</p>
                    <div class="hidden md:block absolute top-14 left-[60%] w-[80%] h-1 bg-slate-200 -z-10"></div>
                </div>
                <div class="relative p-6">
                    <div class="w-16 h-16 bg-white text-primary-600 rounded-full flex items-center justify-center text-2xl font-bold shadow-md mx-auto mb-4 border-4 border-primary-50">3</div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Hidup Sehat</h3>
                    <p class="text-slate-500 text-sm">Dapatkan perawatan terbaik tanpa perlu keluar rumah.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. DOCTORS SECTION --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4">
                <div>
                    <span class="text-medical-accent font-bold tracking-wider uppercase text-xs">Pilihan Terbaik</span>
                    <h2 class="text-3xl font-bold text-slate-900 mt-1">Dokter Siaga Online</h2>
                </div>
                <a href="{{ route('login') }}" class="group flex items-center gap-2 text-primary-600 font-bold hover:text-primary-800 transition">
                    Lihat Semua Dokter <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                    $doctors = [
                        ['name' => 'Dr. Andi P.', 'spec' => 'Spesialis Jantung', 'rate' => '4.9', 'price' => 'Rp 50.000', 'exp' => '8 Tahun'],
                        ['name' => 'Dr. Sarah M.', 'spec' => 'Dokter Anak', 'rate' => '5.0', 'price' => 'Rp 45.000', 'exp' => '5 Tahun'],
                        ['name' => 'Dr. Budi S.', 'spec' => 'Penyakit Dalam', 'rate' => '4.8', 'price' => 'Rp 60.000', 'exp' => '12 Tahun'],
                        ['name' => 'Dr. Citra L.', 'spec' => 'Kulit & Kelamin', 'rate' => '4.9', 'price' => 'Rp 55.000', 'exp' => '6 Tahun'],
                    ];
                @endphp

                @foreach($doctors as $index => $doc)
                <div class="group bg-white border border-slate-100 rounded-3xl p-4 shadow-sm hover:shadow-xl hover:border-primary-100 transition duration-300">
                    <div class="flex items-start justify-between mb-4">
                        <div class="relative">
                            <img src="https://ui-avatars.com/api/?name={{ $doc['name'] }}&background=e0f2fe&color=0ea5e9&size=128" class="w-16 h-16 rounded-2xl object-cover shadow-sm group-hover:scale-105 transition">
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-green-500 border-2 border-white"></span>
                            </span>
                        </div>
                        <div class="flex items-center gap-1 text-xs font-bold text-slate-700 bg-slate-50 px-2.5 py-1 rounded-full border border-slate-100">
                            <i class="fa-solid fa-star text-yellow-400"></i> {{ $doc['rate'] }}
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h4 class="font-bold text-lg text-slate-800 group-hover:text-primary-600 transition">{{ $doc['name'] }}</h4>
                        <p class="text-sm text-slate-500 font-medium">{{ $doc['spec'] }}</p>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-5">
                        <span class="text-[10px] text-slate-500 bg-slate-100 px-2 py-1 rounded-md"><i class="fa-solid fa-briefcase mr-1"></i> {{ $doc['exp'] }}</span>
                        <span class="text-[10px] text-slate-500 bg-slate-100 px-2 py-1 rounded-md"><i class="fa-solid fa-thumbs-up mr-1"></i> 98%</span>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-slate-400 uppercase font-bold">Biaya</span>
                            <span class="font-bold text-slate-800">{{ $doc['price'] }}</span>
                        </div>
                        <a href="{{ route('login') }}" class="bg-primary-50 text-primary-600 hover:bg-primary-600 hover:text-white px-5 py-2 rounded-xl text-sm font-bold transition-colors duration-300 flex items-center gap-2">
                            Chat <i class="fa-solid fa-lock text-[10px]"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. CTA SECTION --}}
    <section class="relative py-20 bg-primary-900 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute right-0 bottom-0 bg-[url('https://www.transparenttextures.com/patterns/medical-icons.png')] w-full h-full"></div>
        </div>
        
        <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-b from-primary-900 via-primary-800 to-primary-900 opacity-90"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Kesehatan Prioritas Utama, <br>Jangan Ditunda.</h2>
                <p class="text-blue-200 text-lg mb-8">Bergabunglah dengan ribuan pengguna lainnya yang telah merasakan kemudahan layanan kesehatan digital kami.</p>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-medical-accent hover:bg-sky-400 text-white font-bold text-lg px-8 py-4 rounded-full shadow-lg shadow-sky-500/30 transition transform hover:-translate-y-1">
                    Buat Akun Gratis
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition duration-300">
                    <div class="w-12 h-12 bg-white/10 rounded-lg flex items-center justify-center text-medical-accent text-2xl mb-4">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Dokter Terverifikasi</h3>
                    <p class="text-blue-200 text-sm">Setiap dokter melalui proses verifikasi ketat dan memiliki ijin praktik resmi.</p>
                </div>
                
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition duration-300">
                    <div class="w-12 h-12 bg-white/10 rounded-lg flex items-center justify-center text-medical-accent text-2xl mb-4">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Respon Cepat</h3>
                    <p class="text-blue-200 text-sm">Sistem kami menghubungkan Anda dengan dokter yang tersedia dalam hitungan detik.</p>
                </div>

                <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition duration-300">
                    <div class="w-12 h-12 bg-white/10 rounded-lg flex items-center justify-center text-medical-accent text-2xl mb-4">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Data Aman</h3>
                    <p class="text-blue-200 text-sm">Privasi medis adalah hak Anda. Kami menggunakan enkripsi end-to-end standar medis.</p>
                </div>
            </div>
        </div>
    </section>

</x-app-layout>