<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 font-sans animate-fade-in-up">
        
        <div class="bg-white w-full max-w-6xl rounded-[2.5rem] shadow-2xl shadow-blue-900/10 overflow-hidden flex flex-col lg:flex-row h-auto lg:h-[800px] relative z-10 border border-white/50">
            
            {{-- LEFT SIDE: VISUAL & TESTIMONIAL --}}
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
                        Mulai Perjalanan <br>
                        <span class="text-cyan-300">Sehat Anda.</span>
                    </h2>
                    <p class="text-blue-100 text-lg font-light leading-relaxed max-w-sm">
                        Bergabunglah dengan ekosistem kesehatan digital terbesar. Akses dokter spesialis kapan saja, di mana saja.
                    </p>
                </div>

                <div class="relative z-10 mt-auto">
                    <div class="bg-white/10 backdrop-blur-xl border border-white/20 p-6 rounded-3xl shadow-xl transform transition hover:scale-[1.02] duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center gap-1 text-yellow-400 text-sm">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            </div>
                            <i class="fa-solid fa-quote-right text-white/30 text-2xl"></i>
                        </div>
                        <p class="text-sm italic text-blue-50/90 mb-6 leading-relaxed">
                            "Fitur konsultasi 24 jam sangat menyelamatkan saat kondisi darurat. Respon dokter sangat cepat dan ramah!"
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <img src="https://ui-avatars.com/api/?name=Sarah+J&background=random&color=fff" class="w-12 h-12 rounded-full border-2 border-white/30 shadow-md" alt="Avatar">
                                <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 border-2 border-blue-900 rounded-full"></div>
                            </div>
                            <div>
                                <p class="font-bold text-sm">Sarah Jenkins</p>
                                <p class="text-xs text-cyan-200 uppercase tracking-wider font-semibold">Verified Patient</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT SIDE: REGISTER FORM --}}
            <div class="w-full lg:w-7/12 bg-white p-8 md:p-14 relative flex flex-col justify-center overflow-y-auto custom-scrollbar">
                
                <div class="lg:hidden flex items-center gap-2 mb-8 text-blue-600">
                    <i class="fa-solid fa-heart-pulse text-3xl"></i>
                    <span class="font-bold text-2xl">MediCare+</span>
                </div>

                <div class="mb-10">
                    <h3 class="text-3xl font-bold text-slate-800 mb-2">Buat Akun Baru</h3>
                    <p class="text-slate-500">Isi data diri Anda untuk akses penuh layanan kami.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf
                    

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {{-- NAMA --}}
                        <div class="md:col-span-2 relative group">
                            <input type="text" id="name" name="name" required 
                                class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all duration-300 peer placeholder-transparent" 
                                placeholder="Nama Lengkap" value="{{ old('name') }}" />
                            <label for="name" 
                                class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-blue-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                                <i class="fa-regular fa-user mr-2"></i>Nama Lengkap
                            </label>
                            <x-input-error :messages="$errors->get('name')" class="mt-1" />
                        </div>

                        {{-- TANGGAL LAHIR --}}
                        <div class="relative group">
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" required
                                class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all duration-300 peer text-slate-900"
                                value="{{ old('tanggal_lahir') }}">
                            <label for="tanggal_lahir"
                                class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 left-4 z-10 origin-[0] peer-focus:text-blue-600 peer-focus:scale-75 peer-focus:-translate-y-3">
                                <i class="fa-solid fa-calendar mr-2"></i>Tanggal Lahir
                            </label>
                            <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-1" />
                        </div>
                    </div>

                    {{-- EMAIL --}}
                    <div class="relative group">
                        <input type="email" id="email" name="email" required 
                            class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all duration-300 peer placeholder-transparent" 
                            placeholder="Email" value="{{ old('email') }}" />
                        <label for="email" 
                            class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-blue-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                            <i class="fa-regular fa-envelope mr-2"></i>Alamat Email
                        </label>
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    {{-- PASSWORD --}}
                    <div class="relative group" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" id="password" name="password" required 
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

                    {{-- PASSWORD CONFIRMATION --}}
                    <div class="relative group" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" required 
                            class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all duration-300 peer placeholder-transparent pr-12" 
                            placeholder="Konfirmasi Sandi" />
                        <label for="password_confirmation" 
                            class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-blue-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                            <i class="fa-solid fa-shield-halved mr-2"></i>Konfirmasi Sandi
                        </label>
                        <button type="button" @click="show = !show" class="absolute top-4 right-4 text-slate-400 hover:text-blue-600 transition p-1 rounded-full hover:bg-slate-100">
                            <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>

                    <div class="pt-4 space-y-4">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="terms" type="checkbox" class="w-4 h-4 border border-slate-300 rounded bg-slate-50 focus:ring-3 focus:ring-blue-300 cursor-pointer" required>
                            </div>
                            <label for="terms" class="ml-2 text-xs font-medium text-slate-500 cursor-pointer select-none">
                                Saya menyetujui <a href="#" class="text-blue-600 hover:underline font-bold">Syarat & Ketentuan</a> serta <a href="#" class="text-blue-600 hover:underline font-bold">Kebijakan Privasi</a>.
                            </label>
                        </div>

                        <button type="submit" class="w-full relative overflow-hidden group bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 text-white font-bold rounded-2xl text-base px-5 py-4 text-center shadow-xl shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1">
                            <span class="relative z-10 flex items-center justify-center gap-2">
                                Daftar Sekarang <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </button>
                    </div>
                </form>
                
                <div class="mt-8 text-center pb-4">
                    <p class="text-sm text-slate-500">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-800 hover:underline transition">Masuk disini</a>
                    </p>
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