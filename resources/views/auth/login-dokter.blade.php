<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 font-sans animate-fade-in-up">
        
        <div class="bg-white w-full max-w-6xl rounded-[2.5rem] shadow-2xl shadow-teal-900/10 overflow-hidden flex flex-col lg:flex-row h-auto lg:h-[800px] relative z-10 border border-white/50">
            
            {{-- BAGIAN KIRI (BANNER KHUSUS DOKTER) --}}
            {{-- Menggunakan warna Teal/Emerald untuk nuansa "Medical Staff" --}}
            <div class="hidden lg:flex w-5/12 bg-gradient-to-br from-teal-900 via-teal-700 to-emerald-600 relative overflow-hidden flex-col justify-between p-12 text-white">
                <div class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-white opacity-10 rounded-full blur-[100px] animate-pulse-slow"></div>
                <div class="absolute bottom-[-10%] left-[-10%] w-80 h-80 bg-emerald-300 opacity-20 rounded-full blur-[100px]"></div>
                
                {{-- Pattern Background berbeda sedikit --}}
                <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] mix-blend-overlay"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-10">
                        <div class="bg-white/20 p-2.5 rounded-2xl backdrop-blur-md border border-white/20 shadow-lg">
                            {{-- Ikon Dokter --}}
                            <i class="fa-solid fa-user-doctor text-3xl"></i>
                        </div>
                        <span class="font-bold text-3xl tracking-wide font-poppins">MediCare+ <span class="text-emerald-300 font-light text-xl">Pro</span></span>
                    </div>
                    
                    <h2 class="text-5xl font-bold leading-tight mb-6 tracking-tight">
                        Selamat Bertugas, <br>
                        <span class="text-emerald-300">Dokter.</span>
                    </h2>
                    <p class="text-teal-100 text-lg font-light leading-relaxed max-w-sm">
                        Akses Rekam Medis Elektronik (EMR), kelola jadwal konsultasi, dan pantau perkembangan pasien dalam satu dashboard terintegrasi.
                    </p>
                </div>

                {{-- Kartu Profil Dokter Floating --}}
                <div class="relative z-10 mt-auto">
                    <div class="bg-white/10 backdrop-blur-xl border border-white/20 p-6 rounded-3xl shadow-xl transform transition hover:scale-[1.02] duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center gap-2 text-white/90 text-sm font-semibold">
                                <i class="fa-solid fa-certificate text-yellow-400"></i> Terverifikasi
                            </div>
                            <div class="text-white/80 text-xs font-bold bg-emerald-500/30 border border-emerald-400/30 px-3 py-1 rounded-full">SIP: 445/123/SIP-D/2023</div>
                        </div>
                        <p class="text-sm italic text-teal-50/90 mb-6 leading-relaxed">
                            "Sistem yang sangat membantu efisiensi diagnosis. Saya dapat melihat riwayat alergi pasien dalam hitungan detik."
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                {{-- Avatar Dokter --}}
                                <img src="https://ui-avatars.com/api/?name=Dr+Sarah&background=047857&color=fff" class="w-12 h-12 rounded-full border-2 border-white/30 shadow-md">
                                <div class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-400 border-2 border-teal-900 rounded-full"></div>
                            </div>
                            <div>
                                <p class="font-bold text-sm">dr. Sarah Wijaya, Sp.JP</p>
                                <p class="text-xs text-emerald-200 uppercase tracking-wider font-semibold">Spesialis Jantung</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BAGIAN KANAN (FORM LOGIN DOKTER) --}}
            <div class="w-full lg:w-7/12 bg-white p-8 md:p-14 relative flex flex-col justify-center overflow-y-auto custom-scrollbar">
                
                {{-- Mobile Logo --}}
                <div class="lg:hidden flex items-center gap-2 mb-8 text-teal-700">
                    <i class="fa-solid fa-user-doctor text-3xl"></i>
                    <span class="font-bold text-2xl">MediCare+ Pro</span>
                </div>

                <div class="mb-10">
                    <h3 class="text-3xl font-bold text-slate-800 mb-2">Portal Spesialis</h3>
                    <p class="text-slate-500">Silakan masukkan kredensial medis Anda untuk mengakses dashboard.</p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status class="mb-4" :status="session('status')" />

                {{-- Perhatikan route action disini, sesuaikan dengan route login dokter Anda, misal 'doctor.login' --}}
                <form method="POST" action="{{ route('login.dokter.store') }}" class="space-y-6">
                    @csrf

                    {{-- Email / NIP Input --}}
                    <div class="relative group">
                        <input type="email" id="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                            class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:bg-white transition-all duration-300 peer placeholder-transparent" 
                            placeholder="Email" />
                        <label for="email" 
                            class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-emerald-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                            <i class="fa-solid fa-id-card-clip mr-2"></i>Email Institusi / ID Dokter
                        </label>
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    {{-- Password Input --}}
                    <div class="relative group" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" id="password" name="password" required autocomplete="current-password"
                            class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:bg-white transition-all duration-300 peer placeholder-transparent pr-12" 
                            placeholder="Kata Sandi" />
                        <label for="password" 
                            class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-emerald-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                            <i class="fa-solid fa-lock mr-2"></i>Kata Sandi
                        </label>
                        <button type="button" @click="show = !show" class="absolute top-4 right-4 text-slate-400 hover:text-emerald-600 transition p-1 rounded-full hover:bg-slate-100">
                            <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    {{-- Remember Me & Forgot Password --}}
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" class="w-4 h-4 border border-slate-300 rounded bg-slate-50 focus:ring-3 focus:ring-emerald-300 cursor-pointer text-emerald-600" name="remember">
                            <label for="remember_me" class="ml-2 text-sm text-slate-500 cursor-pointer select-none">Ingat Sesi Saya</label>
                        </div>
                        
                        @if (Route::has('password.request'))
                            <a class="text-sm font-bold text-emerald-600 hover:text-emerald-800 hover:underline transition" href="{{ route('password.request') }}">
                                Reset Kata Sandi?
                            </a>
                        @endif
                    </div>

                    {{-- Submit Button (Warna Teal/Emerald) --}}
                    <button type="submit" class="w-full relative overflow-hidden group bg-gradient-to-r from-teal-600 to-emerald-500 hover:from-teal-700 hover:to-emerald-600 text-white font-bold rounded-2xl text-base px-5 py-4 text-center shadow-xl shadow-emerald-500/30 transition-all duration-300 transform hover:-translate-y-1">
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Masuk ke Dashboard <i class="fa-solid fa-stethoscope group-hover:rotate-12 transition-transform duration-300"></i>
                        </span>
                    </button>
                </form>
                
                {{-- Footer Link (Diubah untuk konteks Dokter/Staff) --}}
                <div class="mt-8 text-center pb-4">
                    <p class="text-sm text-slate-500">
                        <i class="fa-solid fa-circle-info text-emerald-500 mr-1"></i>
                        Belum memiliki akses atau lupa NIP? <br>
                        <a href="#" class="font-bold text-teal-700 hover:text-teal-900 hover:underline transition">Hubungi IT Support Rumah Sakit</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Styles (Sama dengan sebelumnya) --}}
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        @keyframes pulseSlow {
            0%, 100% { opacity: 0.1; transform: scale(1); }
            50% { opacity: 0.2; transform: scale(1.1); }
        }
        .animate-pulse-slow {
            animation: pulseSlow 6s ease-in-out infinite;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</x-guest-layout>