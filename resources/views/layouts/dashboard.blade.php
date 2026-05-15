<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'MAI Jabar') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">


    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    {{-- [PERUBAHAN] Menghapus @vite dan menggantinya dengan link manual --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        /* Custom scrollbar for webkit browsers */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #9ca3af; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #6b7280; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-100">
    <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gray-100">
    

        <div class="flex-1 flex flex-col">
            
            {{-- ============================================= --}}
            {{-- HEADER KONTEN (KANAN)                         --}}
            {{-- ============================================= --}}
            <header class="bg-white shadow-sm sticky top-0 z-20">
                <div class="px-6 h-16 flex justify-between items-center">
                    {{-- Kiri: Logo + Tombol Hamburger --}}
                    <div class="flex items-center space-x-3">
                        {{-- Tombol Hamburger (Mobile) --}}
                        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-gray-600 hover:text-gray-800">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                    d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>

                        {{-- LOGO --}}
                        <a href="{{ url('/') }}" class="flex items-center space-x-2">
                            <img src="{{ asset('/storage/images/logo.png') }}" alt="Logo" class="h-16 w-auto">
                        </a>
                    </div>

                    {{-- Tengah (kosong, bisa isi search bar) --}}
                    <div class="hidden md:block">
                        {{-- Bisa diisi search bar atau elemen lain --}}
                    </div>

                    {{-- Kanan: Dropdown User --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 text-sm font-semibold text-gray-700 hover:text-[#346DB5]">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div 
                            x-show="open" 
                            @click.away="open = false" 
                            x-transition 
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-1 z-50"
                            style="display: none;"
                        >
                            <hr class="my-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>

            </header>

            {{-- ============================================= --}}
            {{-- KONTEN UTAMA HALAMAN                          --}}
            {{-- ============================================= --}}
            <main class="flex-1 overflow-y-auto custom-scrollbar">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>