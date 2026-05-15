{{-- x-data untuk state menu mobile (menggunakan Alpine.js) --}}
<header x-data="{ open: false }" class="sticky top-0 z-50">
    {{-- Top Border --}}
    <div class="">
        <div class="bg-gray-50/95 backdrop-blur-sm shadow-sm">
            <nav class="container mx-auto px-6 flex justify-between items-center h-20">
                
                {{-- Logo --}}
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}">
                        {{-- Ganti src dengan path logo Anda --}}
                        <img src="{{ asset('/storage/images/logo.png') }}" alt="MAI Jabar Logo" class="h-20 w-auto">
                    </a>
                </div>

                {{-- Link Navigasi (Desktop) --}}
                <div class="hidden md:flex items-center space-x-8">
                    @php
                        $navLinks = [
                            'home' => 'Beranda',
                            'about' => 'Tentang Kami',
                            'products.index' => 'Produk',
                            'posts.berita' => 'Berita',
                            'posts.agenda' => 'Agenda',
                            'posts.inovasi' => 'Inovasi',
                            
                        ];
                    @endphp

                    @foreach ($navLinks as $route => $label)
                        <a href="{{ route($route) }}" 
                           class="font-semibold transition-colors pb-2 
                                {{ request()->routeIs($route . '*')  // Tambahkan wildcard * biar sub-rute tetap aktif
                                   ? 'text-[#346DB5] border-[#346DB5] border-b-2' 
                                   : 'text-neutral-600 hover:text-[#346DB5] border-transparent' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                {{-- Tombol Autentikasi (Desktop) --}}
                <div class="hidden md:flex items-center space-x-4">
                    @guest
                        <a href="{{ route('login') }}" class="text-neutral-600 font-semibold hover:text-[#346DB5] transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="bg-[#346DB5] text-white font-semibold px-5 py-2 rounded-lg shadow-sm hover:bg-[#2c5b96] transition-colors">
                            Register
                        </a>
                    @endguest
                    
                    {{-- 🔥 INI BAGIAN YANG DIPERBAIKI (DESKTOP) --}}
                    @auth
                        @php
                            // Tentukan rute dashboard berdasarkan role
                            $dashboardRoute = '';
                            if (auth()->user()->role === 'admin') {
                                $dashboardRoute = url('/admin'); // Arahin ke panel Filament
                            } elseif (auth()->user()->role === 'koordinator') {
                                $dashboardRoute = route('koordinator.dashboard');
                            } elseif (auth()->user()->role === 'member') {
                                $dashboardRoute = route('member.dashboard');
                            }
                        @endphp

                        @if ($dashboardRoute)
                            <a href="{{ $dashboardRoute }}" class="text-neutral-600 font-semibold hover:text-[#346DB5] transition-colors">Dashboard</a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-gray-500 hover:text-red-600 transition-colors ml-2">Logout</button>
                        </form>
                    @endauth
                    {{-- 🔥 SELESAI PERBAIKAN (DESKTOP) --}}

                </div>

                {{-- Tombol Hamburger (Mobile) --}}
                <div class="md:hidden">
                    <button @click="open = !open" class="text-gray-600 hover:text-gray-800 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!open" d="M4 6h16M4 12h16m-7 6h7"></path>
                            <path x-show="open" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </nav>
        </div>
    </div>

    {{-- Menu Dropdown (Mobile) --}}
    <div x-show="open" @click.away="open = false" class="md:hidden bg-white shadow-lg">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
             @foreach ($navLinks as $route => $label)
                 <a href="{{ route($route) }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs($route . '*') ? 'text-white bg-[#346DB5]' : 'text-gray-700 hover:text-white hover:bg-[#346DB5]' }}">{{ $label }}</a>
             @endforeach
            <hr class="my-2">
            @guest
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-white hover:bg-[#346DB5]">Login</a>
                <a href="{{ route('register') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-white hover:bg-[#346DB5]">Register</a>
            @endguest
            
            {{-- 🔥 INI BAGIAN YANG DIPERBAIKI (MOBILE) --}}
            @auth
                 @php
                    // Logika yang sama kita terapkan di sini
                    $mobileDashboardRoute = '';
                    if (auth()->user()->role === 'admin') {
                        $mobileDashboardRoute = url('/admin'); 
                    } elseif (auth()->user()->role === 'koordinator') {
                        $mobileDashboardRoute = route('koordinator.dashboard');
                    } elseif (auth()->user()->role === 'member') {
                        $mobileDashboardRoute = route('member.dashboard');
                    }
                @endphp

                @if ($mobileDashboardRoute)
                    <a href="{{ $mobileDashboardRoute }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-white hover:bg-[#346DB5]">Dashboard</a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-white hover:bg-red-500">Logout</button>
                </form>
            @endauth
            {{-- 🔥 SELESAI PERBAIKAN (MOBILE) --}}

        </div>
    </div>
</header>