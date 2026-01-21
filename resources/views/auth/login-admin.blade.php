<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 font-sans animate-fade-in-up bg-slate-50">
        
        <div class="bg-white w-full max-w-6xl rounded-[2.5rem] shadow-2xl shadow-slate-900/20 overflow-hidden flex flex-col lg:flex-row h-auto lg:h-[800px] relative z-10 border border-white/50">
            
            {{-- BAGIAN KIRI (BANNER KHUSUS ADMIN) --}}
            <div class="hidden lg:flex w-5/12 bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-900 relative overflow-hidden flex-col justify-between p-12 text-white">
                <div class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-indigo-500 opacity-10 rounded-full blur-[100px] animate-pulse-slow"></div>
                <div class="absolute bottom-[-10%] left-[-10%] w-80 h-80 bg-blue-500 opacity-20 rounded-full blur-[100px]"></div>
                
                {{-- Pattern Background --}}
                <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] mix-blend-overlay"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-10">
                        <div class="bg-white/20 p-2.5 rounded-2xl backdrop-blur-md border border-white/20 shadow-lg">
                            <i class="fa-solid fa-shield-halved text-3xl text-indigo-300"></i>
                        </div>
                        <span class="font-bold text-3xl tracking-wide font-poppins">MediCare <span class="text-indigo-400 font-light text-xl">Core</span></span>
                    </div>
                    
                    <h2 class="text-5xl font-bold leading-tight mb-6 tracking-tight">
                        Sistem Kendali <br>
                        <span class="text-indigo-400">Pusat.</span>
                    </h2>
                    <p class="text-slate-300 text-lg font-light leading-relaxed max-w-sm">
                        Kelola data tenaga medis, verifikasi dokumen SIP, dan pantau seluruh aktivitas sistem dalam satu panel kendali keamanan tinggi.
                    </p>
                </div>

                {{-- Status Keamanan Floating --}}
                <div class="relative z-10 mt-auto">
                    <div class="bg-slate-800/50 backdrop-blur-xl border border-white/10 p-6 rounded-3xl shadow-xl">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex h-2 w-2 relative">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </div>
                            <span class="text-xs font-bold text-slate-300 uppercase tracking-widest">Sistem Operasional Optimal</span>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between text-xs">
                                <span class="text-slate-400">Enkripsi Data</span>
                                <span class="text-indigo-400">AES-256 Aktif</span>
                            </div>
                            <div class="w-full bg-slate-700 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-indigo-500 h-full w-[100%]"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BAGIAN KANAN (FORM LOGIN ADMIN) --}}
            <div class="w-full lg:w-7/12 bg-white p-8 md:p-14 relative flex flex-col justify-center overflow-y-auto custom-scrollbar">
                
                <div class="mb-10">
                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 text-xs font-bold mb-4 border border-indigo-100 uppercase tracking-widest">
                        Admin Access Only
                    </div>
                    <h3 class="text-4xl font-extrabold text-slate-900 mb-2">Login Administrator</h3>
                    <p class="text-slate-500">Gunakan akun otoritas Anda untuk masuk ke sistem inti.</p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login.admin.store') }}" class="space-y-6">
                    @csrf

                    {{-- Email Input --}}
                    <div class="relative group">
                        <input type="email" id="email" name="email" :value="old('email')" required autofocus
                            class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all duration-300 peer placeholder-transparent" 
                            placeholder="Email" />
                        <label for="email" 
                            class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-indigo-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                            <i class="fa-solid fa-user-shield mr-2"></i>Email Administrator
                        </label>
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    {{-- Password Input --}}
                    <div class="relative group" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" id="password" name="password" required
                            class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all duration-300 peer placeholder-transparent pr-12" 
                            placeholder="Kata Sandi" />
                        <label for="password" 
                            class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-indigo-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                            <i class="fa-solid fa-key mr-2"></i>Kata Sandi Keamanan
                        </label>
                        <button type="button" @click="show = !show" class="absolute top-4 right-4 text-slate-400 hover:text-indigo-600 transition p-1 rounded-full">
                            <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" class="w-4 h-4 border border-slate-300 rounded bg-slate-50 focus:ring-3 focus:ring-indigo-300 cursor-pointer text-indigo-600" name="remember">
                        <label for="remember_me" class="ml-2 text-sm text-slate-500 cursor-pointer select-none font-medium">Otorisasi sesi perangkat ini</label>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="w-full relative overflow-hidden group bg-slate-900 text-white font-bold rounded-2xl text-base px-5 py-4 text-center shadow-xl shadow-slate-900/20 transition-all duration-300 transform hover:-translate-y-1 active:scale-95">
                        <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-indigo-600 to-blue-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Akses Dashboard Admin <i class="fa-solid fa-arrow-right-to-bracket group-hover:translate-x-1 transition-transform duration-300"></i>
                        </span>
                    </button>
                </form>
                
                <div class="mt-12 pt-6 border-t border-slate-100 text-center">
                    <a href="{{ route('home') }}" class="text-sm font-semibold text-slate-400 hover:text-indigo-600 transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-house"></i> Kembali ke Beranda Utama
                    </a>
                </div>
            </div>
        </div>
    </div>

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
            50% { opacity: 0.15; transform: scale(1.05); }
        }
        .animate-pulse-slow {
            animation: pulseSlow 6s ease-in-out infinite;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</x-guest-layout>