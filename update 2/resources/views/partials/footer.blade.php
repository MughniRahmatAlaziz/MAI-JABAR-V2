<footer class="bg-[#346DB5]">
    <div class="container mx-auto px-6 py-12">
        <div class="relative bg-[#F5F5F5] rounded-xl shadow-2xl overflow-hidden text-[#000000] p-8 lg:p-12">

            {{-- WADAH KONTEN UTAMA --}}
            {{-- 'relative' dibutuhkan untuk elemen grafis di background --}}
            <div class="relative">

                {{-- Elemen Grafis Gelombang (Wavy Background) --}}
                {{-- Ganti 'src' dengan path gambar gelombang Anda. Ini diletakkan di belakang konten. --}}
                <div class="absolute inset-0 z-0 flex items-center justify-center opacity-10 pointer-events-none">
                    <img src="{{ asset('/storage/images/logo.png') }}" alt="wavy background" class="w-60 h-auto">
                </div>

                {{-- Grid untuk semua kolom konten --}}
                {{-- 'relative z-10' agar konten ini berada di depan background gelombang --}}
                <div class="relative z-10 grid grid-cols-1 md:grid-cols-6 lg:grid-cols-12 gap-8">
                    
                    {{-- Kolom 1: Logo & Tagline (Lebih besar) --}}
                    <div class="col-span-12 lg:col-span-4">
                        <img src="{{ asset('/storage/images/logo.png') }}" alt="MAI Jabar Logo" class="h-48 mb-4">
                        <p class="text-[#346DB5] font-bold leading-relaxed pr-4">
                            Tempat Berkumpulnya Pelaku Akuakultur untuk Tumbuh Bersama.
                        </p>
                    </div>

                    {{-- Kolom 2: Navigasi Cepat --}}
                    <div class="col-span-6 sm:col-span-3 lg:col-span-2">
                        <h4 class="font-bold text-lg mb-4">Navigasi Cepat</h4>
                        <ul class="space-y-2 text-black/80">
                            <li><a href="{{ route('home') }}" class="hover:text-blue-700">Beranda</a></li>
                            <li><a href="{{ route('about') }}" class="hover:text-blue-700">Tentang Kami</a></li>
                            <li><a href="{{ route('products.index') }}" class="hover:text-blue-700">Produk</a></li>
                            <li><a href="{{ route('posts.berita') }}" class="hover:text-blue-700">Berita</a></li>
                            <li><a href="{{ route('posts.agenda') }}" class="hover:text-blue-700">Agenda</a></li>
                            <li><a href="{{ route('posts.inovasi') }}" class="hover:text-blue-700">Inovasi</a></li>
                        </ul>
                    </div>


                    {{-- Kolom 3: Ikuti Kami (Sosial Media) --}}
                    <div class="col-span-6 sm:col-span-3 lg:col-span-2">
                        <h4 class="font-bold text-lg mb-4">Ikuti Kami</h4>
                        <ul class="space-y-3 text-black/80">
                            <li class="flex items-center">
                                <i class="fab fa-instagram w-5 h-3 text-pink-600"></i>
                                <a href="https://www.instagram.com/mai.jabar_" target="_blank" class="hover:text-blue-700">
                                    mai.jabar_
                                </a>
                            </li>
                            <li class="flex items-center">
                                <i class="fab fa-youtube w-5 h-3 text-red-600"></i>
                                <a href="https://www.youtube.com/@MAIJABARTV" target="_blank" class="hover:text-blue-700">
                                    @MAIJABARTV
                                </a>
                            </li>
                            <li class="flex items-center">
                                <i class="fab fa-tiktok w-5 h-3 text-gray-800"></i>
                                <a href="https://www.tiktok.com/@mai.jabar_" target="_blank" class="hover:text-blue-700">
                                    @mai.jabar_
                                </a>
                            </li>
                        </ul>
                    </div>


                    {{-- Kolom 4: Kontak & Informasi --}}
                    <div class="col-span-12 sm:col-span-6 lg:col-span-4">
                        <h4 class="font-bold text-lg mb-4">Kontak & Informasi Resmi</h4>
                        <div class="text-black/80 space-y-2">
                            <p><strong>Alamat:</strong> Jl. Cibaraja No.11 Nagrak Kec. Cisaat Kab. Sukabumi (43132)</p>
                            @if(config('settings.whatsapp_number'))
                                <p>
                                    <strong>Telepon / WA:</strong> 
                                    <a 
                                        href="https://wa.me/{{ config('settings.whatsapp_number') }}" 
                                        target="_blank" 
                                        class="font-medium text-[#1a1a1a] hover:underline"
                                        title="Klik untuk chat via WhatsApp"
                                    >
                                        +{{ config('settings.whatsapp_number') }}
                                    </a>
                                </p>
                            @else
                                <p><strong>Telepon / WA:</strong> Nomor belum diatur.</p>
                            @endif                            <p><strong>Email:</strong> masyarakatakuakulturjawabarat@gmail.com</p>
                            <p><strong>Jam Operasional:</strong> Senin-Jumat, 08.00–16.00 WIB</p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- BAGIAN BAWAH: COPYRIGHT --}}
            <div class="mt-12 pt-8 border-t border-[#346DB5] text-center text-sm text-[#346DB5]">
                @php
                    $currentYear = date('Y');
                @endphp
                <p>&copy; {{ $currentYear }} MAI Jawa Barat. All Rights Reserved.</p>
                <p class="mt-1">Developed by <strong class="font-semibold hover:text-blue-500">PRASHA GLOBAL</strong></p>
            </div>
        </div>
    </div>
</footer>