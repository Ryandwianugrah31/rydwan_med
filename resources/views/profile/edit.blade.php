<x-app-layout>
    {{-- 
        1. LATAR BELAKANG PREMIUM (MESH GRADIENT + PATTERN)
        Menciptakan kedalaman visual yang kaya.
    --}}
    <div class="fixed inset-0 -z-10 pointer-events-none overflow-hidden bg-[#F0F4F8]">
        {{-- Subtle Grid Pattern --}}
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.03]"></div>
        
        {{-- Colorful Mesh Blobs --}}
        <div class="absolute top-[-20%] left-[-10%] w-[700px] h-[700px] bg-blue-200/40 rounded-full blur-[120px] mix-blend-multiply animate-blob"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-[600px] h-[600px] bg-teal-200/40 rounded-full blur-[120px] mix-blend-multiply animate-blob animation-delay-2000"></div>
        <div class="absolute top-[30%] right-[20%] w-[400px] h-[400px] bg-purple-200/30 rounded-full blur-[100px] mix-blend-multiply animate-blob animation-delay-4000"></div>
    </div>

    <x-slot name="header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 py-2">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-white shadow-lg shadow-blue-500/20">
                    <i class="fa-solid fa-sliders text-xl"></i>
                </div>
                <div>
                    <h2 class="font-extrabold text-2xl text-slate-900 leading-tight tracking-tight">Pengaturan Profil</h2>
                    <p class="text-slate-500 text-sm font-medium">Kelola identitas & data kesehatan Anda.</p>
                </div>
            </div>
        </div>
    </x-slot>

    {{-- ALPINE.JS WRAPPER (LOGIKA BMI) --}}
    <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-[85rem] mx-auto"
         x-data="{ 
            berat: {{ auth()->user()->pasien?->berat_badan ?? 0 }}, 
            tinggi: {{ auth()->user()->pasien?->tinggi_badan ?? 0 }},
            get bmi() {
                return (this.berat > 0 && this.tinggi > 0) ? (this.berat / ((this.tinggi / 100) * (this.tinggi / 100))).toFixed(1) : 0;
            },
            get status() {
                let b = this.bmi;
                if (b == 0) return { label: 'Belum Ada Data', textColor: 'text-slate-400', bgColor: 'bg-slate-100', icon: 'fa-circle-question' };
                if (b < 18.5) return { label: 'Kurus (Underweight)', textColor: 'text-amber-600', bgColor: 'bg-amber-100', icon: 'fa-weight-hanging' };
                if (b >= 18.5 && b < 24.9) return { label: 'Ideal (Normal)', textColor: 'text-emerald-600', bgColor: 'bg-emerald-100', icon: 'fa-circle-check' };
                if (b >= 25 && b < 29.9) return { label: 'Gemuk (Overweight)', textColor: 'text-orange-600', bgColor: 'bg-orange-100', icon: 'fa-weight-scale' };
                return { label: 'Obesitas', textColor: 'text-red-600', bgColor: 'bg-red-100', icon: 'fa-triangle-exclamation' };
            },
            get advice() {
                let b = this.bmi;
                if (b == 0) return 'Lengkapi data berat & tinggi badan di formulir kanan.';
                if (b < 18.5) return 'Fokus pada surplus kalori sehat dan latihan beban.';
                if (b >= 18.5 && b < 24.9) return 'Pertahankan gaya hidup sehat, pola makan, dan olahraga rutin.';
                if (b >= 25 && b < 29.9) return 'Kurangi gula & karbohidrat olahan, tingkatkan aktivitas kardio.';
                return 'Sangat disarankan untuk berkonsultasi dengan dokter gizi.';
            }
         }">

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-10 items-start">

            {{-- ================================================= --}}
            {{-- KOLOM KIRI (SIDEBAR VISUAL - GLASSMORPHISM)       --}}
            {{-- ================================================= --}}
            <div class="xl:col-span-4 space-y-8 xl:sticky xl:top-24">
                
                {{-- KARTU PROFIL "AURORA" --}}
                <div class="relative rounded-[3rem] overflow-hidden shadow-[0_20px_50px_rgba(8,_112,_184,_0.2)] group">
                    {{-- Aurora Background --}}
                    <div class="absolute inset-0 bg-gradient-to-bl from-blue-600 via-cyan-500 to-teal-400 opacity-90 transition-all duration-500 group-hover:scale-110"></div>
                    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/medical-icons.png')] opacity-10 mix-blend-overlay"></div>
                    <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-black/20 to-transparent"></div>
                    
                    <div class="relative z-10 p-10 text-center text-white">
                        {{-- Avatar dengan Glow --}}
                        <div class="relative inline-block mb-6">
                            <div class="absolute inset-0 bg-white/30 rounded-full blur-2xl transform scale-110 animate-pulse-slow"></div>
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ffffff&color=0ea5e9&size=160&bold=true" 
                                 class="w-36 h-36 rounded-full border-[6px] border-white/20 shadow-2xl relative z-10 object-cover">
                            <div class="absolute bottom-2 right-2 z-20 w-8 h-8 bg-emerald-400 border-[4px] border-white/30 rounded-full shadow-sm" title="Online"></div>
                        </div>
                        
                        <h3 class="text-3xl font-extrabold tracking-tight">{{ auth()->user()->name }}</h3>
                        <p class="text-blue-100 font-medium mt-1">{{ auth()->user()->email }}</p>

                        <div class="mt-8 flex justify-center gap-4">
                            <div class="px-5 py-2.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 shadow-sm">
                                <p class="text-[10px] uppercase tracking-widest opacity-70">Role</p>
                                <p class="font-bold text-sm mt-0.5">Pasien</p>
                            </div>
                            <div class="px-5 py-2.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 shadow-sm">
                                <p class="text-[10px] uppercase tracking-widest opacity-70">Member Since</p>
                                <p class="font-bold text-sm mt-0.5">{{ auth()->user()->created_at->format('M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KARTU STATUS KESEHATAN (Glassmorphism Light) --}}
                <div class="bg-white/60 backdrop-blur-xl rounded-[2.5rem] p-8 border border-white/40 shadow-[0_8px_32px_rgba(0,_0,_0,_0.05)] relative overflow-hidden transition-all duration-500 group hover:bg-white/80">
                    
                    {{-- Background Accent Dynamic --}}
                    <div class="absolute inset-0 opacity-20 transition-colors duration-500" :class="status.bgColor"></div>
                    
                    <div class="relative z-10 flex justify-between items-start mb-6">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
                                <i class="fa-solid fa-chart-simple"></i> Analisis BMI
                            </p>
                            {{-- Skor BMI Besar --}}
                            <h4 class="text-5xl font-black text-slate-800 mt-2 tracking-tighter" x-text="bmi">0.0</h4>
                        </div>
                        {{-- Ikon Denyut Jantung --}}
                        <div class="w-16 h-16 rounded-2xl flex items-center justify-center shadow-sm text-2xl transition-colors duration-500 relative" :class="status.bgColor + ' ' + status.textColor">
                             <div class="absolute inset-0 rounded-2xl animate-ping opacity-30" :class="status.bgColor"></div>
                            <i class="fa-solid fa-heart-pulse relative z-10"></i>
                        </div>
                    </div>

                    {{-- Label Status --}}
                    <div class="relative z-10 inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold uppercase tracking-wide shadow-sm bg-white transition-colors duration-500 border"
                         :class="status.textColor + ' border-' + status.textColor.split('-')[1] + '-100'">
                        <i class="fa-solid" :class="status.icon"></i>
                        <span x-text="status.label"></span>
                    </div>

                    {{-- Saran --}}
                    <div class="relative z-10 mt-8 pt-6 border-t border-slate-200/50">
                        <h5 class="font-bold text-slate-700 mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-user-doctor text-blue-500"></i> Rekomendasi
                        </h5>
                        <p class="text-sm font-medium text-slate-600 leading-relaxed" x-text="advice"></p>
                    </div>
                </div>

            </div>

            {{-- ================================================= --}}
            {{-- KOLOM KANAN (FORMULIR "FLOATING CARDS")           --}}
            {{-- ================================================= --}}
            <div class="xl:col-span-8 space-y-10">

                {{-- 1. KARTU INFORMASI AKUN --}}
                <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(8,_112,_184,_0.07)] border border-slate-100/50 overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                    <div class="p-10 relative">
                        {{-- Aksen Warna Kiri --}}
                        <div class="absolute left-0 top-0 bottom-0 w-2 bg-blue-500 group-hover:w-3 transition-all"></div>
                        
                        <div class="flex items-center gap-5 mb-10 ml-4">
                            <div class="w-16 h-16 rounded-3xl bg-blue-50 text-blue-600 flex items-center justify-center text-3xl shadow-sm shadow-blue-500/10 transform -rotate-6 group-hover:rotate-0 transition-all">
                                <i class="fa-regular fa-address-card"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-slate-800">Informasi Akun</h3>
                                <p class="text-slate-400 text-sm font-medium mt-1">Data identitas utama Anda.</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('profile.update') }}" class="space-y-8 ml-4">
                            @csrf @method('PATCH')
                            <input type="hidden" name="berat_badan" :value="berat">
                            <input type="hidden" name="tinggi_badan" :value="tinggi">
                            <input type="hidden" name="tanggal_lahir" value="{{ auth()->user()->pasien?->tanggal_lahir }}">


                            {{-- Grid Nama & Email --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-3">
                                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Nama Lengkap</label>
                                    <div class="relative">
                                         <i class="fa-regular fa-user absolute left-5 top-4 text-slate-400"></i>
                                        <input type="text" name="name" value="{{ auth()->user()->name }}" required
                                            class="w-full bg-slate-50/50 border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl pl-12 pr-4 py-4 text-base font-semibold text-slate-700 transition-all">
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Email</label>
                                    <div class="relative">
                                        <i class="fa-regular fa-envelope absolute left-5 top-4 text-slate-400"></i>
                                        <input type="email" name="email" value="{{ auth()->user()->email }}" required
                                            class="w-full bg-slate-50/50 border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl pl-12 pr-4 py-4 text-base font-semibold text-slate-700 transition-all">
                                    </div>
                                </div>
                            </div>

                            {{-- INPUT TANGGAL LAHIR (UPDATED: name="tanggal_lahir") --}}
                            <div class="space-y-3">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Tanggal Lahir</label>
                                <div class="relative">
                                    <i class="fa-regular fa-calendar-days absolute left-5 top-4 text-slate-400"></i>
                                    {{-- Mengambil data tanggal lahir dari relasi pasien --}}
                                    <input type="date" name="tanggal_lahir" value="{{ auth()->user()->pasien?->tanggal_lahir }}"
                                        class="w-full bg-slate-50/50 border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl pl-12 pr-4 py-4 text-base font-semibold text-slate-700 transition-all cursor-pointer">
                                </div>
                            </div>

                            <div class="flex justify-end pt-4">
                                <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl shadow-blue-600/30 transition-all hover:scale-[1.02] active:scale-95 flex items-center gap-3 text-sm">
                                    <span>Simpan Profil</span>
                                    <i class="fa-solid fa-arrow-right-long"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- 2. KARTU DATA FISIK --}}
                <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(16,_185,_129,_0.07)] border border-slate-100/50 overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                    <div class="p-10 relative">
                         <div class="absolute left-0 top-0 bottom-0 w-2 bg-emerald-500 group-hover:w-3 transition-all"></div>

                        <div class="flex items-center justify-between mb-10 ml-4">
                            <div class="flex items-center gap-5">
                                <div class="w-16 h-16 rounded-3xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-3xl shadow-sm shadow-emerald-500/10 transform -rotate-6 group-hover:rotate-0 transition-all">
                                    <i class="fa-solid fa-weight-scale"></i>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-slate-800">Data Fisik</h3>
                                    <p class="text-slate-400 text-sm font-medium mt-1">Diperlukan untuk analisis kesehatan.</p>
                                </div>
                            </div>
                            <div class="hidden sm:flex items-center gap-2 bg-emerald-50 text-emerald-700 px-4 py-2 rounded-2xl font-bold text-xs uppercase tracking-wider">
                                <i class="fa-solid fa-bolt"></i> Auto BMI Calc
                            </div>
                        </div>

                        <form method="POST" action="{{ route('profile.update') }}" class="space-y-8 ml-4">
                            @csrf @method('PATCH')
                            <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                            <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                            

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-3">
                                     <label class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Tinggi Badan</label>
                                    <div class="relative">
                                         <i class="fa-solid fa-ruler-vertical absolute left-5 top-4 text-slate-400"></i>
                                        <input type="number" name="tinggi_badan" x-model="tinggi" required min="1"
                                            class="w-full bg-slate-50/50 border-slate-200 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 rounded-2xl pl-12 pr-16 py-4 text-base font-semibold text-slate-700 transition-all">
                                        <span class="absolute right-5 top-4 text-sm font-extrabold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">KG</span>
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Berat Badan</label>
                                    <div class="relative">
                                        <i class="fa-solid fa-weight-hanging absolute left-5 top-4 text-slate-400"></i>
                                        <input type="number" name="berat_badan" x-model="berat" required min="1"
                                            class="w-full bg-slate-50/50 border-slate-200 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 rounded-2xl pl-12 pr-16 py-4 text-base font-semibold text-slate-700 transition-all">
                                        <span class="absolute right-5 top-4 text-sm font-extrabold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">CM</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end pt-4">
                                <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl shadow-emerald-600/30 transition-all hover:scale-[1.02] active:scale-95 flex items-center gap-3 text-sm">
                                    <span>Update Fisik</span>
                                    <i class="fa-solid fa-calculator"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- 3. KARTU KEAMANAN --}}
                <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(249,_115,_22,_0.07)] border border-slate-100/50 overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                    <div class="p-10 relative">
                        <div class="absolute left-0 top-0 bottom-0 w-2 bg-orange-500 group-hover:w-3 transition-all"></div>

                        <div class="flex items-center gap-5 mb-10 ml-4">
                            <div class="w-16 h-16 rounded-3xl bg-orange-50 text-orange-500 flex items-center justify-center text-3xl shadow-sm shadow-orange-500/10 transform -rotate-6 group-hover:rotate-0 transition-all">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-slate-800">Keamanan Akun</h3>
                                <p class="text-slate-400 text-sm font-medium mt-1">Kelola password untuk melindungi akun.</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('password.update') }}" class="space-y-8 ml-4">
                            @csrf @method('PUT')

                            <div class="space-y-3">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Password Saat Ini</label>
                                <div class="relative">
                                    <i class="fa-solid fa-key absolute left-5 top-4 text-slate-400"></i>
                                    <input type="password" name="current_password" required
                                           class="w-full bg-slate-50/50 border-slate-200 focus:bg-white focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-12 pr-4 py-4 text-base font-semibold text-slate-700 transition-all">
                                </div>
                                @error('current_password') <p class="text-red-500 text-xs font-bold mt-2 ml-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-3">
                                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Password Baru</label>
                                    <div class="relative">
                                        <i class="fa-solid fa-lock absolute left-5 top-4 text-slate-400"></i>
                                        <input type="password" name="password" required
                                            class="w-full bg-slate-50/50 border-slate-200 focus:bg-white focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-12 pr-4 py-4 text-base font-semibold text-slate-700 transition-all">
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Konfirmasi Password</label>
                                    <div class="relative">
                                         <i class="fa-solid fa-check-double absolute left-5 top-4 text-slate-400"></i>
                                        <input type="password" name="password_confirmation" required
                                            class="w-full bg-slate-50/50 border-slate-200 focus:bg-white focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-12 pr-4 py-4 text-base font-semibold text-slate-700 transition-all">
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end pt-4">
                                <button class="bg-slate-900 hover:bg-black text-white font-bold py-4 px-8 rounded-2xl shadow-xl shadow-slate-900/20 transition-all hover:scale-[1.02] active:scale-95 flex items-center gap-3 text-sm">
                                    <span>Ganti Password</span>
                                    <i class="fa-solid fa-lock-open"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>