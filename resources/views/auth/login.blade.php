@extends('layouts.app')

@section('title', 'Login Anggota')

@section('content')
{{-- [PENAMBAHAN] x-data untuk mengelola state showPassword --}}
<div class="min-h-screen flex bg-white" x-data="{ showPassword: false }">

    {{-- =================================================== --}}
    {{-- [KOLOM KIRI] SISI VISUAL & BRANDING                --}}
    {{-- =================================================== --}}
    <div class="hidden lg:block relative w-1/2">
        {{-- Ganti 'src' dengan path gambar background Anda --}}
        <img class="absolute inset-0 w-full h-full object-cover" src="{{ asset('storage/kegiatan.png') }}" alt="Akuakultur Jawa Barat">
        <div class="absolute inset-0 bg-gradient-to-t from-[#203F5C]/80 to-[#346DB5]/50"></div>
        
        <div class="relative flex flex-col items-center justify-center h-full text-white text-center p-12">
            <a href="{{ route('home') }}">
                {{-- Ganti 'src' dengan path logo versi putih Anda --}}
                <img src="{{ asset('storage/images/logo.png') }}" alt="MAI Jabar Logo" class="h-48 mb-2">
            </a>
            <h1 class="text-3xl font-bold leading-tight drop-shadow-md">
                Bergabunglah dengan Ribuan Pelaku Akuakultur di Jawa Barat.
            </h1>
            <p class="mt-4 text-lg opacity-90 max-w-md drop-shadow-sm">
                Akses data, temukan pasar, dan kembangkan usaha Anda bersama ekosistem yang saling mendukung.
            </p>
        </div>
    </div>

    {{-- =================================================== --}}
    {{-- [KOLOM KANAN] FORM LOGIN                           --}}
    {{-- =================================================== --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12">
        <div class="w-full max-w-md">
            {{-- Header Form --}}
            <div class="text-center lg:text-left mb-10">
                <h2 class="text-3xl font-extrabold text-[#203F5C]">
                    Selamat Datang Kembali
                </h2>
                <p class="mt-2 text-gray-600">
                    Silakan masuk ke akun Anda untuk melanjutkan.
                </p>
            </div>

            {{-- Error & Status Messages --}}
            @if (session('status'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p>{!! session('status') !!}</p>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p class="font-bold">Oops! Terjadi kesalahan:</p>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                {{-- Input Email --}}
                <div>
                    <label for="email" class="text-sm font-bold text-gray-700">Alamat Email</label>
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                               class="w-full pl-10 pr-3 py-3 bg-gray-50 border border-gray-200 rounded-lg shadow-sm focus:ring-2 focus:ring-[#346DB5] focus:border-transparent transition">
                    </div>
                </div>
                
                {{-- Input Password --}}
                <div>
                    <label for="password" class="text-sm font-bold text-gray-700">Password</label>
                    <div class="relative mt-1">
                         <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <input 
                            {{-- [PERUBAHAN] Tipe input sekarang dinamis berdasarkan state 'showPassword' --}}
                            :type="showPassword ? 'text' : 'password'" 
                            name="password" 
                            id="password" 
                            required 
                            autocomplete="current-password"
                            {{-- [PERUBAHAN] Padding kanan ditambah agar tidak tertutup ikon mata --}}
                            class="w-full pl-10 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-lg shadow-sm focus:ring-2 focus:ring-[#346DB5] focus:border-transparent transition"
                        >
                        {{-- [PENAMBAHAN] Tombol untuk toggle lihat/sembunyikan password --}}
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <button type="button" @click="showPassword = !showPassword" class="text-gray-400 hover:text-gray-600">
                                {{-- Ikon mata terbuka (saat password tersembunyi) --}}
                                <svg x-show="!showPassword" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.432 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{-- Ikon mata tertutup (saat password terlihat) --}}
                                <svg x-show="showPassword" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="display: none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Opsi Tambahan --}}
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-[#346DB5] focus:ring-[#346DB5] border-gray-300 rounded">
                        <label for="remember_me" class="ml-2 block text-gray-900">Ingat Saya</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-semibold text-[#346DB5] hover:underline">
                            Lupa Password?
                        </a>
                    @endif
                </div>
                
                {{-- Tombol Submit --}}
                <div>
                    <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-lg text-md font-bold text-white bg-[#346DB5] hover:bg-[#2c5b96] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#346DB5] transition-transform hover:scale-105">
                        Login
                    </button>
                </div>
            </form>

            {{-- Link ke Halaman Registrasi --}}
            <div class="mt-8 text-center text-sm text-gray-600">
                <p>Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-bold text-[#346DB5] hover:underline">
                        Daftar sekarang
                    </a>
                </p>
                 <a href="{{ route('home') }}" class="mt-4 inline-block hover:underline">
                    &larr; Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>
</div>
@endsection