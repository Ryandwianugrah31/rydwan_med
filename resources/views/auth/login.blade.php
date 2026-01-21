<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 font-sans animate-fade-in-up">
        
        <div class="bg-white w-full max-w-6xl rounded-[2.5rem] shadow-2xl shadow-blue-900/10 overflow-hidden flex flex-col lg:flex-row h-auto lg:h-[800px] relative z-10 border border-white/50">
            
            {{-- BAGIAN KIRI (BANNER) --}}
            <div class="hidden lg:flex w-5/12 bg-gradient-to-br from-blue-800 via-blue-600 to-cyan-500 relative overflow-hidden flex-col justify-between p-12 text-white">
                <div class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-white opacity-10 rounded-full blur-[100px] animate-pulse-slow"></div>
                <div class="absolute bottom-[-10%] left-[-10%] w-80 h-80 bg-cyan-300 opacity-20 rounded-full blur-[100px]"></div>
                
                <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/medical-icons.png')] mix-blend-overlay"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-10">
                        <div class="bg-white/20 p-2.5 rounded-2xl backdrop-blur-md border border-white/20 shadow-lg">
                            <i class="fa-solid fa-heart-pulse text-3xl"></i>
                        </div>
                        <span class="font-bold text-3xl tracking-wide font-poppins">MediCare+</span>
                    </div>
                    
                    <h2 class="text-5xl font-bold leading-tight mb-6 tracking-tight">
                        Selamat Datang <br>
                        <span class="text-cyan-300">Kembali.</span>
                    </h2>
                    <p class="text-blue-100 text-lg font-light leading-relaxed max-w-sm">
                        Masuk untuk mengakses riwayat medis, janji temu dokter, dan layanan kesehatan personal Anda.
                    </p>
                </div>

                <div class="relative z-10 mt-auto">
                    <div class="bg-white/10 backdrop-blur-xl border border-white/20 p-6 rounded-3xl shadow-xl transform transition hover:scale-[1.02] duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center gap-1 text-yellow-400 text-sm">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            </div>
                            <div class="text-white/80 text-xs font-bold bg-white/20 px-3 py-1 rounded-full">Member Sejak 2023</div>
                        </div>
                        <p class="text-sm italic text-blue-50/90 mb-6 leading-relaxed">
                            "Aplikasi kesehatan terlengkap. Saya bisa memantau kondisi orang tua saya dari jarak jauh dengan mudah."
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=random&color=fff" class="w-12 h-12 rounded-full border-2 border-white/30 shadow-md">
                                <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 border-2 border-blue-900 rounded-full"></div>
                            </div>
                            <div>
                                <p class="font-bold text-sm">Budi Santoso</p>
                                <p class="text-xs text-cyan-200 uppercase tracking-wider font-semibold">Premium Member</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BAGIAN KANAN (FORM LOGIN) --}}
            <div class="w-full lg:w-7/12 bg-white p-8 md:p-14 relative flex flex-col justify-center overflow-y-auto custom-scrollbar">
                
                {{-- Mobile Logo --}}
                <div class="lg:hidden flex items-center gap-2 mb-8 text-blue-600">
                    <i class="fa-solid fa-heart-pulse text-3xl"></i>
                    <span class="font-bold text-2xl">MediCare+</span>
                </div>

                <div class="mb-10">
                    <h3 class="text-3xl font-bold text-slate-800 mb-2">Masuk ke Akun</h3>
                    <p class="text-slate-500">Silakan masukkan kredensial Anda untuk melanjutkan.</p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    {{-- Email Input --}}
                    <div class="relative group">
                        <input type="email" id="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                            class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all duration-300 peer placeholder-transparent" 
                            placeholder="Email" />
                        <label for="email" 
                            class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-blue-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                            <i class="fa-regular fa-envelope mr-2"></i>Alamat Email
                        </label>
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    {{-- Password Input --}}
                    <div class="relative group" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" id="password" name="password" required autocomplete="current-password"
                            class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all duration-300 peer placeholder-transparent pr-12" 
                            placeholder="Kata Sandi" />
                        <label for="password" 
                            class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-blue-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                            <i class="fa-solid fa-lock mr-2"></i>Kata Sandi
                        </label>
                        <button type="button" @click="show = !show" class="absolute top-4 right-4 text-slate-400 hover:text-blue-600 transition p-1 rounded-full hover:bg-slate-100">
                            <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    {{-- Remember Me & Forgot Password --}}
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" class="w-4 h-4 border border-slate-300 rounded bg-slate-50 focus:ring-3 focus:ring-blue-300 cursor-pointer" name="remember">
                            <label for="remember_me" class="ml-2 text-sm text-slate-500 cursor-pointer select-none">Ingat Saya</label>
                        </div>
                        
                        @if (Route::has('password.request'))
                            <a class="text-sm font-bold text-blue-600 hover:text-blue-800 hover:underline transition" href="{{ route('password.request') }}">
                                Lupa Kata Sandi?
                            </a>
                        @endif
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="w-full relative overflow-hidden group bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 text-white font-bold rounded-2xl text-base px-5 py-4 text-center shadow-xl shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1">
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Masuk Sekarang <i class="fa-solid fa-arrow-right-to-bracket group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </button>
                </form>
                
                {{-- Footer Link --}}
                <div class="mt-8 text-center pb-4">
                    <p class="text-sm text-slate-500">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-800 hover:underline transition">Daftar disini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Styles --}}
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
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
</x-guest-layout>