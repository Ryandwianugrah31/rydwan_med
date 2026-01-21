<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 font-sans animate-fade-in-up">
        
        <div class="bg-white w-full max-w-5xl rounded-[2.5rem] shadow-2xl shadow-blue-900/10 overflow-hidden flex flex-col lg:flex-row h-auto relative z-10 border border-white/50">
            
            {{-- BAGIAN KIRI (BANNER VISUAL) --}}
            <div class="hidden lg:flex w-5/12 bg-gradient-to-br from-blue-800 via-blue-600 to-cyan-500 relative overflow-hidden flex-col justify-between p-12 text-white">
                {{-- Background Effects --}}
                <div class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-white opacity-10 rounded-full blur-[100px] animate-pulse-slow"></div>
                <div class="absolute bottom-[-10%] left-[-10%] w-80 h-80 bg-cyan-300 opacity-20 rounded-full blur-[100px]"></div>
                <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/medical-icons.png')] mix-blend-overlay"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="bg-white/20 p-2.5 rounded-2xl backdrop-blur-md border border-white/20 shadow-lg">
                            <i class="fa-solid fa-heart-pulse text-3xl"></i>
                        </div>
                        <span class="font-bold text-2xl tracking-wide font-poppins">MediCare+</span>
                    </div>
                    
                    <h2 class="text-4xl font-bold leading-tight mb-4 tracking-tight">
                        Pemulihan <br>
                        <span class="text-cyan-300">Akun Anda.</span>
                    </h2>
                    <p class="text-blue-100 text-base font-light leading-relaxed">
                        Keamanan data medis Anda adalah prioritas kami. Ikuti langkah mudah ini untuk mendapatkan kembali akses Anda.
                    </p>
                </div>

                {{-- Security Badge --}}
                <div class="relative z-10 mt-12">
                    <div class="bg-white/10 backdrop-blur-xl border border-white/20 p-5 rounded-3xl shadow-xl flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-500/20 rounded-full flex items-center justify-center border border-white/20">
                            <i class="fa-solid fa-shield-check text-xl text-green-300"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Aman & Terenkripsi</p>
                            <p class="text-xs text-blue-200">Link reset dikirim melalui jalur aman.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BAGIAN KANAN (FORM) --}}
            <div class="w-full lg:w-7/12 bg-white p-8 md:p-14 relative flex flex-col justify-center">
                
                {{-- Mobile Logo --}}
                <div class="lg:hidden flex items-center gap-2 mb-8 text-blue-600">
                    <i class="fa-solid fa-heart-pulse text-3xl"></i>
                    <span class="font-bold text-2xl">MediCare+</span>
                </div>

                <div class="mb-8">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-2xl mb-4 shadow-sm">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-2">Lupa Kata Sandi?</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Jangan khawatir. Masukkan alamat email yang terdaftar, dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3 text-sm">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf

                    <div class="relative group">
                        <input type="email" id="email" name="email" :value="old('email')" required autofocus 
                            class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all duration-300 peer placeholder-transparent" 
                            placeholder="Email" />
                        <label for="email" 
                            class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-blue-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                            <i class="fa-regular fa-envelope mr-2"></i>Alamat Email
                        </label>
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full relative overflow-hidden group bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 text-white font-bold rounded-2xl text-base px-5 py-4 text-center shadow-xl shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1">
                            <span class="relative z-10 flex items-center justify-center gap-2">
                                Kirim Link Reset <i class="fa-solid fa-paper-plane group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </button>
                    </div>

                    <div class="text-center pt-4">
                        <a href="{{ route('login') }}" class="text-sm font-bold text-slate-400 hover:text-blue-600 transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-arrow-left"></i> Kembali ke Login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- CSS Khusus --}}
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
    </style>
</x-guest-layout>