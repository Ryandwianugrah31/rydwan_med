<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 font-sans animate-fade-in-up">
        
        <div class="bg-white w-full max-w-6xl rounded-[2.5rem] shadow-2xl shadow-blue-900/10 overflow-hidden flex flex-col lg:flex-row h-auto lg:h-[850px] relative z-10 border border-white/50">
            
            {{-- SIDEBAR KIRI (LOGIKA & DESAIN TETAP) --}}
            <div class="hidden lg:flex w-5/12 bg-gradient-to-br from-teal-700 via-teal-500 to-green-400 relative overflow-hidden flex-col justify-between p-12 text-white">
                <div class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-white opacity-10 rounded-full blur-[100px] animate-pulse-slow"></div>
                <div class="absolute bottom-[-10%] left-[-10%] w-80 h-80 bg-green-300 opacity-20 rounded-full blur-[100px]"></div>
                
                <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/medical-icons.png')] mix-blend-overlay"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-10">
                        <div class="bg-white/20 p-2.5 rounded-2xl backdrop-blur-md border border-white/20 shadow-lg">
                            <i class="fa-solid fa-stethoscope text-3xl"></i> </div>
                        <span class="font-bold text-3xl tracking-wide font-poppins">MediDocPro</span>
                    </div>
                    
                    <h2 class="text-5xl font-bold leading-tight mb-6 tracking-tight">
                        Bergabunglah <br>
                        dengan Tim <span class="text-green-300">Dokter Kami.</span>
                    </h2>
                    <p class="text-teal-100 text-lg font-light leading-relaxed max-w-sm">
                        Daftarkan diri Anda dan perluas jangkauan layanan kesehatan Anda. Akses pasien lebih mudah dan cepat.
                    </p>
                </div>

                <div class="relative z-10 mt-auto">
                    <div class="bg-white/10 backdrop-blur-xl border border-white/20 p-6 rounded-3xl shadow-xl transform transition hover:scale-[1.02] duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center gap-1 text-yellow-400 text-sm">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
                            </div>
                            <i class="fa-solid fa-quote-right text-white/30 text-2xl"></i>
                        </div>
                        <p class="text-sm italic text-teal-50/90 mb-6 leading-relaxed">
                            "Platform ini membantu saya mengatur jadwal dan konsultasi pasien secara efisien. Administrasi jadi lebih terstruktur!"
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <img src="https://ui-avatars.com/api/?name=Dr+Budi&background=random&color=fff&size=50" class="w-12 h-12 rounded-full border-2 border-white/30 shadow-md">
                                <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 border-2 border-teal-900 rounded-full"></div>
                            </div>
                            <div>
                                <p class="font-bold text-sm">Dr. Budi Santoso</p>
                                <p class="text-xs text-green-200 uppercase tracking-wider font-semibold">Dokter Spesialis Anak</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FORM KANAN --}}
            <div class="w-full lg:w-7/12 bg-white p-8 md:p-14 relative flex flex-col justify-center overflow-y-auto custom-scrollbar">
                
                <div class="lg:hidden flex items-center gap-2 mb-8 text-teal-600">
                    <i class="fa-solid fa-stethoscope text-3xl"></i>
                    <span class="font-bold text-2xl">MediDocPro</span>
                </div>

                <div class="mb-10">
                    <h3 class="text-3xl font-bold text-slate-800 mb-2">Pendaftaran Dokter</h3>
                    <p class="text-slate-500">Lengkapi data profesional & unggah SIP Anda untuk verifikasi.</p>
                </div>

                {{-- FORM START: DITAMBAHKAN ENCTYPE UNTUK UPLOAD --}}
                <form method="POST" action="{{ route('register.dokter.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- NAMA --}}
                        <div class="relative group">
                            <input type="text" id="nama" name="nama" required 
                                class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 focus:bg-white transition-all duration-300 peer placeholder-transparent" 
                                placeholder="Nama Lengkap" value="{{ old('nama') }}" />
                            <label for="nama" class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-teal-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                                <i class="fa-regular fa-user-doctor mr-2"></i>Nama Lengkap
                            </label>
                            <x-input-error :messages="$errors->get('nama')" class="mt-1" />
                        </div>

                        {{-- NO TELP --}}
                        <div class="relative group">
                            <input type="tel" id="no_telp" name="no_telp" required 
                                class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 focus:bg-white transition-all duration-300 peer placeholder-transparent" 
                                placeholder="Nomor Telepon" value="{{ old('no_telp') }}" />
                            <label for="no_telp" class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-teal-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                                <i class="fa-solid fa-phone mr-2"></i>Nomor Telepon
                            </label>
                            <x-input-error :messages="$errors->get('no_telp')" class="mt-1" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- EMAIL --}}
                        <div class="relative group">
                            <input type="email" id="email" name="email" required 
                                class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 focus:bg-white transition-all duration-300 peer placeholder-transparent" 
                                placeholder="Email" value="{{ old('email') }}" />
                            <label for="email" class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-teal-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                                <i class="fa-regular fa-envelope mr-2"></i>Alamat Email
                            </label>
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>

                        {{-- SPESIALIS --}}
                        <div class="relative group">
                            <select id="spesialis" name="spesialis" required
                                class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 focus:bg-white transition-all duration-300 peer cursor-pointer">
                                <option value="" disabled selected>Pilih Spesialisasi</option>
                                @foreach(['Umum', 'Anak', 'Gigi', 'Jantung', 'Kandungan', 'Mata'] as $spec)
                                    <option value="{{ $spec }}" {{ old('spesialis') == $spec ? 'selected' : '' }}>{{ $spec == 'Umum' ? 'Dokter Umum' : 'Spesialis ' . $spec }}</option>
                                @endforeach
                            </select>
                            <label for="spesialis" class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-teal-600 peer-focus:font-semibold peer-focus:scale-75 peer-focus:-translate-y-3">
                                <i class="fa-solid fa-briefcase-medical mr-2"></i>Spesialisasi
                            </label>
                            <x-input-error :messages="$errors->get('spesialis')" class="mt-1" />
                        </div>
                    </div>

                    {{-- BAGIAN BARU: NOMOR SIP & UPLOAD FILE SIP --}}
                    <div class="bg-teal-50/30 p-6 rounded-[2rem] border border-teal-100 space-y-6">
                        <div class="relative group">
                            <input type="text" id="nomor_sip" name="nomor_sip" required 
                                class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-white border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all duration-300 peer placeholder-transparent font-mono" 
                                placeholder="Nomor SIP" value="{{ old('nomor_sip') }}" />
                            <label for="nomor_sip" class="absolute text-sm text-teal-600 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:font-bold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                                <i class="fa-solid fa-id-card mr-2"></i>Nomor SIP / STR
                            </label>
                            <x-input-error :messages="$errors->get('nomor_sip')" class="mt-1" />
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold text-teal-600 uppercase tracking-widest ml-1">Unggah Scan SIP (PDF/JPG/PNG)</label>
                            <input type="file" name="file_sip" required 
                                class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-600 file:text-white hover:file:bg-teal-700 cursor-pointer bg-white border border-teal-100 rounded-2xl p-1 shadow-sm" />
                            <x-input-error :messages="$errors->get('file_sip')" class="mt-1" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- PASSWORD --}}
                        <div class="relative group" x-data="{ show: false }">
                            <input :type="show ? 'text' : 'password'" id="password" name="password" required 
                                class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 focus:bg-white transition-all duration-300 peer placeholder-transparent pr-12" 
                                placeholder="Kata Sandi" />
                            <label for="password" class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-teal-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                                <i class="fa-solid fa-lock mr-2"></i>Kata Sandi
                            </label>
                            <button type="button" @click="show = !show" class="absolute top-4 right-4 text-slate-400 hover:text-teal-600 transition p-1 rounded-full hover:bg-slate-100">
                                <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                            <x-input-error :messages="$errors->get('password')" class="mt-1" />
                        </div>

                        {{-- KONFIRMASI PASSWORD --}}
                        <div class="relative group" x-data="{ show: false }">
                            <input :type="show ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" required 
                                class="block px-4 pb-3 pt-6 w-full text-sm text-slate-900 bg-slate-50/50 border border-slate-200 rounded-2xl appearance-none focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 focus:bg-white transition-all duration-300 peer placeholder-transparent pr-12" 
                                placeholder="Konfirmasi Sandi" />
                            <label for="password_confirmation" class="absolute text-sm text-slate-400 duration-300 transform -translate-y-3 scale-75 top-4 z-10 origin-[0] left-4 peer-focus:text-teal-600 peer-focus:font-semibold peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-3">
                                <i class="fa-solid fa-shield-halved mr-2"></i>Konfirmasi Sandi
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 space-y-4">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="terms" type="checkbox" class="w-4 h-4 border border-slate-300 rounded bg-slate-50 focus:ring-3 focus:ring-teal-300 cursor-pointer" required>
                            </div>
                            <label for="terms" class="ml-2 text-xs font-medium text-slate-500 cursor-pointer select-none">
                                Saya menyatakan bahwa data yang diisi adalah benar dan menyetujui <a href="#" class="text-teal-600 hover:underline font-bold">Syarat & Ketentuan</a>.
                            </label>
                        </div>

                        <button type="submit" class="w-full relative overflow-hidden group bg-gradient-to-r from-teal-600 to-green-500 hover:from-teal-700 hover:to-green-600 text-white font-bold rounded-2xl text-base px-5 py-4 text-center shadow-xl shadow-teal-500/30 transition-all duration-300 transform hover:-translate-y-1">
                            <span class="relative z-10 flex items-center justify-center gap-2">
                                Daftar Sebagai Dokter <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </button>
                    </div>
                </form>
                
                <div class="mt-8 text-center pb-4">
                    <p class="text-sm text-slate-500">
                        Sudah terdaftar? 
                        <a href="{{ route('login') }}" class="font-bold text-teal-600 hover:text-teal-800 hover:underline transition">Masuk ke Akun Anda</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; }
        @keyframes pulseSlow { 0%, 100% { opacity: 0.1; transform: scale(1); } 50% { opacity: 0.2; transform: scale(1.1); } }
        .animate-pulse-slow { animation: pulseSlow 6s ease-in-out infinite; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
</x-guest-layout>