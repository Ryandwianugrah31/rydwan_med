<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm relative z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                {{-- LOGO BRANDING (Updated) --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        {{-- Icon Gradient --}}
                        <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-gradient-to-br from-blue-600 to-cyan-500 text-white shadow-md shadow-blue-500/20">
                            <i class="fa-solid fa-heart-pulse text-sm"></i>
                        </div>
                        {{-- Text Logo --}}
                        <span class="font-extrabold text-xl text-slate-800 tracking-tight hidden md:block">
                            RydwanMed<span class="text-blue-500">+</span>
                        </span>
                    </a>
                </div>

                {{-- DESKTOP MENU --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(Auth::user()->role === 'dokter')
                        <x-nav-link :href="route('pasien.index')" :active="request()->routeIs('pasien.*')">
                            {{ __('Data Pasien') }}
                        </x-nav-link>
                        <x-nav-link :href="route('rekam-medis.index')" :active="request()->routeIs('rekam-medis.*')">
                            {{ __('Rekam Medis') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->role === 'pasien')
                        <x-nav-link :href="route('resep.inbox')" :active="request()->routeIs('resep.inbox')" class="relative">
                            {{ __('Inbox Obat') }}
                            
                            {{-- Badge Notifikasi --}}
                            @php
                                $unread = \App\Models\ResepObat::where('id_pasien', Auth::id())->where('sudah_dibaca', false)->count();
                            @endphp
                            @if($unread > 0)
                                <span class="absolute top-3 -right-2 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[9px] font-bold text-white shadow-sm ring-1 ring-white animate-pulse">
                                    {{ $unread }}
                                </span>
                            @endif
                        </x-nav-link>

                        <x-nav-link :href="route('pasien.rekam-medis')" :active="request()->routeIs('pasien.rekam-medis')">
                            {{ __('Riwayat Medis') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            {{-- USER DROPDOWN --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="mr-3 text-right hidden lg:block">
                    <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ Auth::user()->role }}</span>
                </div>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-bold rounded-full text-slate-600 bg-slate-50 hover:text-blue-600 hover:bg-blue-50 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-rose-500 font-bold">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- HAMBURGER MOBILE --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-gray-100">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if(Auth::user()->role === 'dokter')
                <x-responsive-nav-link :href="route('pasien.index')" :active="request()->routeIs('pasien.*')">
                    {{ __('Data Pasien') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('rekam-medis.index')" :active="request()->routeIs('rekam-medis.*')">
                    {{ __('Rekam Medis') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->role === 'pasien')
                <x-responsive-nav-link :href="route('resep.inbox')" :active="request()->routeIs('resep.inbox')">
                    {{ __('Inbox Obat') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pasien.rekam-medis')" :active="request()->routeIs('pasien.rekam-medis')">
                    {{ __('Riwayat Medis') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200 bg-gray-50">
            <div class="px-4 text-[10px] text-blue-600 font-black uppercase tracking-widest">{{ Auth::user()->role }}</div>
            <div class="px-4 mt-1">
                <div class="font-bold text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-rose-500">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>