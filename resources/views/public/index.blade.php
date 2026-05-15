@extends('layouts.app')

@section('title', 'Membangun Akuakultur Berkelanjutan di Jawa Barat')

@section('content')
<div x-data="{
    productModalOpen: false,
    selectedProduct: null,
    whatsappNumber: '{{ $whatsappNumber ?? '6281234567890' }}',
    recommendedMembers: [],
    isLoadingLocations: false,
    selectedRegency: '',
    selectedSeller: null,

    // === fungsi baru tambahan ===
    openProductModal(product) {
        this.selectedProduct = product;
        this.productModalOpen = true;
        this.recommendedMembers = [];
        this.selectedRegency = '';
        this.selectedSeller = null;
    },

    closeProductModal() {
        this.productModalOpen = false;
        this.selectedProduct = null;
    },

    selectSeller(seller) {
        this.selectedSeller = seller;
    },

    contactSeller() {
        if (!this.selectedSeller) return;
        const message = encodeURIComponent(`Halo, saya tertarik dengan produk ${this.selectedProduct.name}. Apakah masih tersedia?`);
        const phone = this.selectedSeller.whatsapp_number ?? this.whatsappNumber;
        window.open(`https://wa.me/${phone}?text=${message}`, '_blank');
    },

    // === fungsi lama tetap dipertahankan ===
    findMembers(regency) {
        this.selectedRegency = regency;
        this.selectedSeller = null;
        if (!regency || !this.selectedProduct) {
            this.recommendedMembers = [];
            return;
        }
        this.isLoadingLocations = true;
        fetch(`/recommended-businesses?regency=${regency}&product_id=${this.selectedProduct.id}`)
            .then(response => response.json())
            .then(data => {
                this.recommendedMembers = data;
                this.isLoadingLocations = false;
            })
            .catch(() => {
                this.isLoadingLocations = false;
            });
    }
}">

    {{-- HERO SECTION BARU --}}
    <section class="bg-gray-100 py-5 md:py-8">
        <div class="container mx-auto px-6">

            {{-- Bagian Atas: Judul & Deskripsi --}}
            <div class="flex flex-col md:flex-row justify-between items-start mb-8">
                
                {{-- Kolom Kiri: Judul Utama --}}
                <div class="w-full md:w-1/2">
                    {{-- Tips: Untuk font seperti di gambar, gunakan font-family "serif" atau custom font seperti 'Playfair Display' --}}
                    <h1 class="text-2xl md:text-3xl font-bold text-neutral-800 leading-tight md:leading-snug font-serif">
                        Membangun <span class="text-[#346DB5]">Akuakultur</span><br>
                        Berkelanjutan di Jawa Barat
                    </h1>
                </div>

                {{-- Kolom Kanan: Deskripsi --}}
                <div class="w-full md:w-2/5 mt-8 md:mt-0">
                    <div class="flex justify-between items-center border-b border-gray-300 pb-2 mb-4">
                        <h2 class="text-xs font-semibold tracking-widest text-gray-600 uppercase">
                            Masyarakat Akuakultur Indonesia
                        </h2>
                        <span class="text-xs font-semibold text-gray-500">EST 2025</span>
                    </div>
                    <p class="text-gray-700 leading-relaxed text-xs">
                        MAI Jawa Barat hadir sebagai wadah kolaborasi bagi pelaku akuakultur mulai dari
                        konsumsi, pelaku usaha, akademisi, hingga pemerintah untuk bersama menciptakan
                        ekosistem perikanan yang inovatif, transparan, dan saling menguatkan.
                    </p>
                </div>
            </div>

            {{-- Bagian Bawah: Gambar Utama --}}
            <div class="rounded-2xl shadow-xl overflow-hidden">
                {{-- Ganti 'src' dengan path gambar yang sesuai --}}
                <img src="{{ asset('storage/hero.png') }}" alt="Pemandangan danau untuk akuakultur di Jawa Barat" class="w-full h-full object-cover">
            </div>

        </div>
    </section>

    <div class="bg-[#346DB5] text-white py-2 overflow-hidden">
        <style>
            .animate-marquee { display: inline-block; animation: marquee 30s linear infinite; }
            @keyframes marquee { from { transform: translateX(50%); } to { transform: translateX(-50%); } }
        </style>
        <div class="animate-marquee whitespace-nowrap">
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
        </div>
    </div>

    @php
        // --- Data untuk Deskripsi konsumsi ---
        $konsumsiTotal = collect($konsumsiData)->values()->sum();
        $konsumsiRincian = collect($konsumsiData)->keys()->implode(', ');
        $konsumsiTopCommodityValue = 0;
        $konsumsiTopCommodityName = '-';
        if ($konsumsiTotal > 0) {
            $konsumsiTopCommodityName = collect($konsumsiData)->sortDesc()->keys()->first();
            $konsumsiTopCommodityValue = $konsumsiData[$konsumsiTopCommodityName];
        }

        // --- Data untuk Deskripsi benih ---
        $benihTotal = collect($benihData)->values()->sum();
        $benihRincian = collect($benihData)->keys()->implode(', ');
        $benihTopCommodityValue = 0;
        $benihTopCommodityName = '-';
        if ($benihTotal > 0) {
            $benihTopCommodityName = collect($benihData)->sortDesc()->keys()->first();
            $benihTopCommodityValue = $benihData[$benihTopCommodityName];
        }
        
        // --- Data untuk Deskripsi Perbandingan ---
        $combinedData = collect($konsumsiData)->merge($benihData, function ($one, $two) {
            return $one + $two;
        });
        $overallTopCommodity = '-';
        if ($konsumsiTotal > 0 || $benihTotal > 0) { // <-- Cek salah satu
            $overallTopCommodity = $combinedData->sortDesc()->keys()->first();
        }
    @endphp

    {{-- =================================================== --}}
    {{-- GRAFIK PRODUKSI v4 (2 PIE + 1 BAR CHART)         --}}
    {{-- =================================================== --}}
    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-extrabold text-[#203F5C] mb-4">Data Produksi Terkini</h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Visualisasi data produksi yang dilaporkan oleh para konsumsi dan benih produk akuakultur di Jawa Barat.
                </p>
            </div>

            {{-- [BAGIAN 1] DUA GRAFIK PIE BERDAMPINGAN --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                {{-- [GRAFIK KIRI] konsumsi --}}
                <div class="bg-white rounded-xl shadow-xl p-6">
                    <h3 class="text-xl font-bold text-gray-800 text-center mb-4">Produksi Konsumsi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                        <div class="relative h-64">
                            <canvas id="konsumsiChart"></canvas>
                        </div>
                        <div id="konsumsiLegend" class="text-sm space-y-2">
                            {{-- Legenda akan di-generate oleh JavaScript --}}
                        </div>
                    </div>
                    <div id="konsumsiEmpty" class="hidden items-center justify-center h-64">
                        <p class="text-center text-gray-500">Belum ada Data Produksi.</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-xl p-6 flex flex-col">
                    <h3 class="text-xl font-bold text-gray-800 text-center mb-4">Rincian Produksi Konsumsi</h3>
                    <div class="text-sm text-gray-600 text-center mb-4 min-h-[6rem] flex items-center justify-center">
                        <p>
                            Total Produksi konsumsi adalah <b>{{ number_format($konsumsiTotal, 0, ',', '.') }} kg</b>.
                            Jumlah tersebut merupakan hasil dari rincian {{ $konsumsiRincian }}. 
                            Dengan komoditas teratas pada produksi konsumsi adalah <b>{{ $konsumsiTopCommodityName }}</b> mencapai <b>{{ number_format($konsumsiTopCommodityValue, 0, ',', '.') }} kg</b>.
                        </p>
                    </div>

                </div>

                {{-- [GRAFIK KANAN] benih --}}
                <div class="bg-white rounded-xl shadow-xl p-6">
                    <h3 class="text-xl font-bold text-gray-800 text-center mb-4">Produksi Benih</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                        <div class="relative h-64">
                            <canvas id="benihChart"></canvas>
                        </div>
                        <div id="benihLegend" class="text-sm space-y-2">
                            {{-- Legenda akan di-generate oleh JavaScript --}}
                        </div>
                    </div>
                    <div id="benihEmpty" class="hidden items-center justify-center h-64">
                        <p class="text-center text-gray-500">Belum ada Data Produksi.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-xl p-6 flex flex-col">
                    <h3 class="text-xl font-bold text-gray-800 text-center mb-4">Rincian Produksi Benih</h3>
                    <div class="text-sm text-gray-600 text-center mb-4 min-h-[6rem] flex items-center justify-center">
                       <p>
                            Total Produksi benih adalah <b>{{ number_format($benihTotal, 0, ',', '.') }} ekor</b>.
                            Jumlah tersebut merupakan hasil dari rincian {{ $benihRincian }}.
                            Dengan komoditas teratas pada produksi benih adalah <b>{{ $benihTopCommodityName }}</b> mencapai <b>{{ number_format($benihTopCommodityValue, 0, ',', '.') }} ekor</b>.
                        </p>
                    </div>

                </div>
            </div>

            {{-- [BAGIAN 2] GRAFIK BAR PERBANDINGAN --}}
            <div class="mt-12 bg-white rounded-xl shadow-xl p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2 text-center">Perbandingan Total Produksi</h3>
                <div class="text-sm text-gray-600 text-center mb-4">
                    <p>
                        {{-- Total keseluruhan tidak ditampilkan karena menjumlahkan kg dan ekor --}}
                        Grafik ini membandingkan total produksi konsumsi <b>{{ number_format($konsumsiTotal, 0, ',', '.') }} kg</b>
                        dan total produksi benih <b>{{ number_format($benihTotal, 0, ',', '.') }} ekor</b>.
                        Untuk saat ini komoditas teratas (gabungan) yaitu <b>{{ $overallTopCommodity }}</b>.
                    </p>
                </div>
                <div class="relative h-80">
                    <canvas id="comparisonChart"></canvas>
                    <div id="comparisonEmpty" class="hidden absolute inset-0 flex items-center justify-center">
                        <p class="text-center text-gray-500">Belum ada data untuk dibandingkan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="bg-[#346DB5] text-white py-2 overflow-hidden">
        <style>
            .animate-marquee { display: inline-block; animation: marquee 30s linear infinite; }
            @keyframes marquee { from { transform: translateX(50%); } to { transform: translateX(-50%); } }
        </style>
        <div class="animate-marquee whitespace-nowrap">
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
        </div>
    </div>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-6 flex flex-col md:flex-row items-center gap-10">
            
            <!-- Kiri (Teks) -->
            <div class="w-full md:w-1/2">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 leading-snug">
                Bagaimana <span class="text-blue-600">MAI Jabar</span> Membangun Ekosistem Akuakultur yang Kuat?
            </h2>
            <p class="text-gray-600 mb-6">
                MAI Jawa Barat hadir bukan hanya sebagai organisasi, tapi sebagai penghubung antara konsumsi, pelaku usaha, pemerintah, dan pasar.
                <br><br>
                Kami membantu para anggota mendapatkan akses:
            </p>
            <ul class="list-disc list-inside text-gray-700 space-y-2">
                <li>Pendataan & pemetaan wilayah untuk mengetahui potensi tiap daerah.</li>
                <li>Edukasi dan pelatihan teknologi budidaya agar produksi lebih efisien.</li>
                <li>Promosi dan publikasi produk melalui platform digital dan jaringan kemitraan.</li>
                <li>Kolaborasi lintas sektor agar usaha tidak berjalan sendiri.</li>
            </ul>
            <p class="text-gray-600 mt-6">
                Dengan pendekatan berbasis komunitas dan teknologi.
            </p>
            </div>

            <!-- Kanan (Gambar) -->
            <div class="w-full md:w-1/2 flex justify-center">
            <div class="p-2 bg-gradient-to-r from-[#346DB5] via-blue-500 to-[#5DC4CB] rounded-xl shadow-md">
                <img src="{{ asset('storage/kegiatan.png') }}" alt="Kegiatan MAI Jabar" class="rounded-lg shadow-lg">
            </div>
            </div>
        </div>
    </section>

    <div class="bg-[#346DB5] text-white py-2 overflow-hidden">
        <style>
            .animate-marquee { display: inline-block; animation: marquee 30s linear infinite; }
            @keyframes marquee { from { transform: translateX(50%); } to { transform: translateX(-50%); } }
        </style>
        <div class="animate-marquee whitespace-nowrap">
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
        </div>
    </div>
    
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-[#2777BC] mb-4">Mau Belanja Produk Perikanan Berkualitas?</h2>
            <p class="text-center text-[#1A1A1A] mb-12 max-w-2xl mx-auto">Cek koleksi pilihan kami di bawah ini! Semua produk berasal dari pelaku akuakultur lokal yang sudah terverifikasi.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($products as $product)
                    {{-- Kartu Produk --}}
                    <div 
                        @click="productModalOpen = true; selectedProduct = {{ json_encode($product) }}; selectedSeller = null; recommendedMembers = []; selectedRegency = '';" 
                        class="cursor-pointer rounded-lg shadow-lg overflow-hidden flex flex-col transform hover:-translate-y-2 transition-transform duration-300 bg-white"
                    >
                        {{-- Gambar Produk --}}
                        <div class="relative">
                            <img 
                                src="{{ $product->image_path ? Storage::url($product->image_path) : 'https://placehold.co/400x300/E2E8F0/334155?text=No+Image' }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-48 object-cover"
                            >
                        </div>
                        
                        {{-- Konten Biru di Bawah --}}
                        <div class="bg-[#346DB5] text-white p-4 flex-grow flex flex-col">
                            {{-- Kategori/Label --}}
                            <p class="text-sm opacity-90">Ikan Segar</p>
                            
                            {{-- Nama Produk --}}
                            <h3 class="text-1xl font-bold my-1 flex-grow">{{ $product->name }}</h3>
                            
                            {{-- Harga Produk --}}
                            <p class="text-sm font-semibold mt-2">Mulai dari
                                {{ Illuminate\Support\Number::currency($product->price, 'IDR', 'id') }}
                            </p>
                            <p>
                                Selengkapnya <u>klik deskripsi</u>
                            </p>
                        </div>
                    </div>
                @empty
                    {{-- Pesan jika tidak ada produk --}}
                    <p class="text-center text-[#2777BC] col-span-1 md:col-span-2 lg:col-span-4 py-16">
                        Belum ada produk yang tersedia saat ini.
                    </p>
                @endforelse
            </div>
            <div class="text-center mt-12"><a href="{{ route('products.index') }}" class="inline-block bg-white text-[#346DB5] font-semibold py-3 px-8 rounded-md border-2 border-[#346DB5] hover:bg-transparent hover:text-[#68aafc] hover:border-[#68aafc] transition-colors">Lihat Produk Lainnya</a></div>
        </div>
    </section>

    <div class="bg-[#346DB5] text-white py-2 overflow-hidden">
        <style>
            .animate-marquee { display: inline-block; animation: marquee 30s linear infinite; }
            @keyframes marquee { from { transform: translateX(50%); } to { transform: translateX(-50%); } }
        </style>
        <div class="animate-marquee whitespace-nowrap">
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
        </div>
    </div>

    {{-- Berita & Informasi Terbaru --}}


    <section class="py-16 bg-white">
        <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Berita & Informasi Terbaru</h2>
                <p class="text-gray-600 mb-12 max-w-2xl mx-auto">
                    Dapatkan update terkini seputar kegiatan, program, dan perkembangan dunia akuakultur di Jawa Barat. Kami
                    hadirkan berbagai liputan langsung dari lapangan untuk menginspirasi dan memperluas wawasan.
                </p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($posts as $post)
                   <a href="{{ route('posts.show', $post) }}" class="block bg-gradient-to-b from-blue-400 to-[#ffffff] rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">

                        @php
                            $thumbnailUrl = 'https://placehold.co/400x300/E2E8F0/334155?text=No+Image';
                            if ($post->media_type === 'image' && $post->image_path) {
                                $thumbnailUrl = Storage::url($post->image_path);
                            } elseif ($post->media_type === 'video' && $post->video_link) {
                                parse_str( parse_url( $post->video_link, PHP_URL_QUERY ), $youtubeVars );
                                $youtubeVideoId = $youtubeVars['v'] ?? null;
                                if (!$youtubeVideoId && str_contains($post->video_link, 'youtu.be/')) {
                                    $youtubeVideoId = Str::afterLast($post->video_link, 'youtu.be/');
                                    $youtubeVideoId = Str::before($youtubeVideoId, '?');
                                }
                                if ($youtubeVideoId) { $thumbnailUrl = "https://img.youtube.com/vi/{$youtubeVideoId}/hqdefault.jpg"; }
                            }
                        @endphp
                        <img src="{{ $thumbnailUrl }}" alt="{{ $post->title }}" class="w-full h-40 object-cover">
                        <div class="p-6 text-left">
                            <h3 class="text-lg font-semibold mb-2 line-clamp-2">
                                {{ $post->title }}
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $post->created_at->format('H:i') }} WIB
                            </p>
                        </div>
                    </a>
                @empty
                    <p class="text-center text-[#2777BC] col-span-4">Belum ada berita yang dipublikasi.</p>
                @endforelse
            </div>
            <div class="text-center mt-12"><a href="{{ route('posts.berita') }}" class="bg-[#2777BC] text-white py-3 px-8 rounded-md hover:bg-cyan-700">Lihat Semua Berita</a></div>
        </div>
    </section>

    <div class="bg-[#346DB5] text-white py-2 overflow-hidden">
        <style>
            .animate-marquee { display: inline-block; animation: marquee 30s linear infinite; }
            @keyframes marquee { from { transform: translateX(50%); } to { transform: translateX(-50%); } }
        </style>
        <div class="animate-marquee whitespace-nowrap">
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
        </div>
    </div>

    {{-- A G E N D A --}}
    <section class="py-16 bg-white"> {{-- Latar belakang halaman putih/terang --}}
        <div class="container mx-auto px-6">
            
            {{-- WADAH UTAMA DENGAN BACKGROUND GAMBAR --}}
            <div class="relative rounded-2xl shadow-2xl overflow-hidden text-white p-8 md:p-12" 
                style="background-image: url('/storage/bg-agenda.png'); background-size: cover; background-position: center;">
                
                {{-- LAPISAN GELAP (OVERLAY) --}}
                <div class="absolute inset-0 bg-neutral-900/70 z-0"></div>

                {{-- KONTEN (TULISAN & KARTU) --}}
                {{-- Diberi z-10 agar berada di atas overlay --}}
                <div class="relative z-10">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        
                        {{-- Bagian Kiri: Judul, Deskripsi, Tombol --}}
                        <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8 text-center md:text-left">
                            <h2 class="text-4xl font-extrabold mb-4">Agenda & Kegiatan Terbaru</h2>
                            <p class="text-lg opacity-90 leading-relaxed">
                                Ikuti berbagai kegiatan, pelatihan, dan pertemuan yang diselenggarakan oleh MAI Jabar maupun
                                para mitra di berbagai wilayah. Jangan lewatkan kesempatan untuk terlibat langsung.
                            </p>
                            <div class="mt-8">
                                <a href="{{ route('posts.agenda') }}" {{-- Ganti dengan route yang sesuai --}}
                                class="inline-flex items-center bg-[#346DB5] text-white py-3 px-8 rounded-md hover:bg-[#2c5b96] transition-colors">
                                    Lihat Semua Agenda
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                        {{-- Bagian Kanan: Horizontal Scrolling Cards --}}
                        <div class="md:w-1/2 flex overflow-x-auto space-x-6 pb-4 -mr-8 md:-mr-12 scrollbar-hide">
                            @forelse($agendas as $agenda)
                                <a href="{{ route('posts.show', $agenda) }}" class="flex-shrink-0 w-[280px] rounded-xl shadow-xl overflow-hidden transform hover:-translate-y-2 transition-transform duration-300 bg-white">
                                    @php
                                        // ... Logika PHP untuk thumbnail URL tetap sama ...
                                        $thumbnailUrl = 'https://placehold.co/400x300/E2E8F0/334155?text=No+Image';
                                        if ($agenda->media_type === 'image' && $agenda->image_path) {
                                            $thumbnailUrl = Storage::url($agenda->image_path);
                                        } elseif ($agenda->media_type === 'video' && $agenda->video_link) {
                                            parse_str( parse_url( $agenda->video_link, PHP_URL_QUERY ), $youtubeVars );
                                            $youtubeVideoId = $youtubeVars['v'] ?? null;
                                            if (!$youtubeVideoId && str_contains($agenda->video_link, 'youtu.be/')) {
                                                $youtubeVideoId = Str::afterLast($agenda->video_link, 'youtu.be/');
                                                $youtubeVideoId = Str::before($youtubeVideoId, '?');
                                            }
                                            if ($youtubeVideoId) { $thumbnailUrl = "https://img.youtube.com/vi/{$youtubeVideoId}/hqdefault.jpg"; }
                                        }
                                    @endphp

                                    <div class="relative aspect-[4/3] overflow-hidden">
                                        <img src="{{ $thumbnailUrl }}" alt="{{ $agenda->title }}" class="absolute inset-0 w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-black/40 flex flex-col justify-end p-4 text-white">
                                            <h3 class="font-bold text-lg leading-tight mb-2">{{ $agenda->title }}</h3>
                                            <div class="flex items-center text-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                {{ $post->created_at->format('H:i') }} WIB
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="flex items-center justify-center w-full h-48 bg-gray-800/50 rounded-xl">
                                    <p class="text-center text-gray-300">Belum ada agenda kegiatan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sisipkan style ini di file CSS utama Anda atau di bawah kode ini --}}
    <style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
    </style>
    

    <div class="bg-[#346DB5] text-white py-2 overflow-hidden">
        <style>
            .animate-marquee { display: inline-block; animation: marquee 30s linear infinite; }
            @keyframes marquee { from { transform: translateX(50%); } to { transform: translateX(-50%); } }
        </style>
        <div class="animate-marquee whitespace-nowrap">
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
            <span class="mx-8 text-sm">&bull;</span>
            <span class="mx-8 font-semibold text-sm">MASYARAKAT AKUAKULTUR INDONESIA</span>
        </div>
    </div>

    {{-- I N O V A S I --}}
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            
            {{-- WADAH UTAMA INOVASI DENGAN BACKGROUND GELAP --}}
            <div 
                class="relative bg-[#203F5C] rounded-xl shadow-2xl overflow-hidden text-white p-8 lg:p-12"
                x-data="{
                    isTransitioning: false, // ✅ ditambah biar Alpine gak error

                    main: {
                        id: {{ $innovations->first()?->id ?? 'null' }},
                        title: '{{ $innovations->first()?->title ?? '' }}',
                        media_type: '{{ $innovations->first()?->media_type ?? '' }}',
                        image_path: '{{ $innovations->first()?->image_path ?? '' }}',
                        video_link: '{{ $innovations->first()?->video_link ?? '' }}'
                    },
                    sideList: {{ Js::from(
                        $innovations->skip(1)->take(5)->map(fn($i) => [
                            'id' => $i->id,
                            'title' => $i->title,
                            'media_type' => $i->media_type,
                            'image_path' => $i->image_path,
                            'video_link' => $i->video_link,
                            'created_at' => $i->created_at->translatedFormat('d M Y'),
                            'thumbnail' => ($i->media_type === 'image' && $i->image_path)
                                ? Storage::url($i->image_path)
                                : (($i->media_type === 'video' && $i->video_link)
                                    ? (function($link) {
                                        parse_str(parse_url($link, PHP_URL_QUERY), $vars);
                                        $vid = $vars['v'] ?? null;
                                        if (!$vid && str_contains($link, 'youtu.be/')) {
                                            $vid = Str::afterLast($link, 'youtu.be/');
                                            $vid = Str::before($vid, '?');
                                        }
                                        return $vid 
                                            ? "https://img.youtube.com/vi/{$vid}/mqdefault.jpg" 
                                            : 'https://placehold.co/120x90';
                                    })($i->video_link)
                                    : 'https://placehold.co/120x90')
                        ])->values()->all()
                    ) }},

                    swapWith(index) {
                        if (this.isTransitioning) return;
                        this.isTransitioning = true;

                        const clicked = this.sideList[index];
                        const oldMain = this.main;

                        // 🧩 Pastikan oldMain punya thumbnail sebelum dimasukkan kembali ke sideList
                        if (oldMain.media_type === 'video' && oldMain.video_link) {
                            let vid = '';
                            const link = oldMain.video_link;
                            if (link.includes('youtube.com')) {
                                const params = new URLSearchParams(link.split('?')[1]);
                                vid = params.get('v');
                            } else if (link.includes('youtu.be/')) {
                                vid = link.split('youtu.be/')[1].split('?')[0];
                            }
                            oldMain.thumbnail = vid
                                ? `https://img.youtube.com/vi/${vid}/mqdefault.jpg`
                                : 'https://placehold.co/120x90';
                        } else if (oldMain.media_type === 'image' && oldMain.image_path) {
                            oldMain.thumbnail = `/storage/${oldMain.image_path}`;
                        } else {
                            oldMain.thumbnail = 'https://placehold.co/120x90';
                        }

                        // Tukar posisi
                        this.main = clicked;
                        this.sideList.splice(index, 1, oldMain);

                        setTimeout(() => { this.isTransitioning = false; }, 400);
                    }

                }"
            >
                {{-- Judul dan Deskripsi --}}
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-extrabold mb-4">Inovasi MAI Jabar</h2>
                    <p class="text-lg opacity-90 max-w-3xl mx-auto leading-relaxed">
                        Kumpulan ide, teknologi dan terobosan baru dari para pelaku akuakultur Jawa Barat. 
                        Mulai dari sistem budidaya modern hingga pengelolaan hasil panen yang lebih efisien.
                    </p>
                </div>

                {{-- Grid Konten Utama & Daftar --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    {{-- Kolom Kiri: Konten Utama --}}
                    <div class="lg:col-span-2 relative">
                        <div 
                            class="relative aspect-video rounded-lg overflow-hidden shadow-lg mb-4 bg-black/20 transition-opacity duration-500"
                            x-transition.opacity
                            x-bind:class="{ 'opacity-0': isTransitioning, 'opacity-100': !isTransitioning }"
                            x-init="$nextTick(() => isTransitioning = false)"
                        >
                            {{-- VIDEO --}}
                            <template x-if="main.media_type === 'video' && main.video_link">
                                <div x-html="(function() {
                                    let id = '';
                                    const url = main.video_link;
                                    const q = {};
                                    if (url.includes('youtube.com')) {
                                        const query = url.split('?')[1];
                                        query?.split('&').forEach(i => { const [k,v] = i.split('='); q[k] = v; });
                                        id = q['v'];
                                    } else if (url.includes('youtu.be/')) {
                                        id = url.split('youtu.be/')[1].split('?')[0];
                                    }
                                    return `<iframe class='absolute inset-0 w-full h-full' 
                                        src='https://www.youtube.com/embed/${id}' 
                                        frameborder='0' allow='accelerometer; autoplay; clipboard-write; 
                                        encrypted-media; gyroscope; picture-in-picture' allowfullscreen></iframe>`;
                                })()"></div>
                            </template>

                            {{-- GAMBAR --}}
                            <template x-if="main.media_type === 'image' && main.image_path">
                                <img :src="`/storage/${main.image_path}`" :alt="main.title" 
                                    class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500">
                            </template>
                        </div>
                        <h3 class="font-bold text-2xl leading-tight" x-text="main.title"></h3>
                    </div>

                    {{-- Kolom Kanan: Daftar Samping --}}
                    <div class="lg:col-span-1 space-y-4 max-h-[450px] overflow-y-auto pr-2">
                        <template x-for="(item, index) in sideList" :key="item.id">
                            <div 
                                @click="swapWith(index)"
                                class="flex items-start p-3 bg-white/10 rounded-lg hover:bg-white/20 transition-all cursor-pointer"
                                x-transition
                            >
                                <div class="flex-shrink-0 w-24 h-16 rounded-md overflow-hidden mr-3 relative bg-black/20">
                                    <img :src="item.thumbnail" :alt="item.title" class="w-full h-full object-cover">
                                    <template x-if="item.media_type === 'video'">
                                        <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                                            {{-- ✅ viewBox sudah diperbaiki dari "0 0 20" ke "0 0 24 24" --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" 
                                                viewBox="0 0 24 24" fill="currentColor">
                                                <path fill-rule="evenodd" 
                                                    d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 
                                                    10-4.477 10-10S17.523 2 12 2zm-1.445 5.168A1 1 0 009 8v8a1 1 0 001.555.832l5-4a1 1 
                                                    0 000-1.664l-5-4z" 
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </template>
                                </div>
                                <div class="flex-grow">
                                    <p class="text-sm font-semibold leading-snug" x-text="item.title"></p>
                                    <p class="text-xs opacity-75 mt-1" x-text="item.created_at"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Tombol Lihat Selengkapnya --}}
                <div class="text-center mt-12">
                    <a href="{{ route('posts.inovasi') }}" 
                        class="inline-block bg-white text-[#203F5C] py-3 px-8 rounded-md hover:bg-gray-200 transition-colors">
                        Lihat Inovasi Selengkapnya
                    </a>
                </div>
            </div>
        </div>
    </section>


    <section class="py-16 bg-white">
        <div class="container mx-auto px-6"><h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Mitra & Kolaborator Kami</h2><div class="flex flex-wrap justify-center items-center gap-8 md:gap-16">@forelse($partnerships as $partner)<div class="flex-shrink-0"><img src="{{ $partner->logo_path ? Storage::url($partner->logo_path) : 'https://placehold.co/150x80/E2E8F0/334155?text=' . urlencode($partner->name) }}" alt="{{ $partner->name }}" class="h-16 md:h-20 max-w-[150px]  transition duration-300"></div>@empty<p class="text-center text-gray-500">Data mitra belum tersedia.</p>@endforelse</div></div>
    </section>

    <section class="py-4 bg-gray-50 border-t border-b border-gray-200">
        <div class="container mx-auto px-6 text-center">
            <p class="text-sm text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1 text-[#346DB5]" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
                Pengunjung: <span class="font-bold text-gray-800">{{ number_format($visitorCount, 0, ',', '.') }}</span>
            </p>
        </div>
    </section>

    <div 
        x-show="productModalOpen" 
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @keydown.escape.window="productModalOpen = false" 
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#00424D]/80 backdrop-blur-sm p-4"
        style="display: none;"
        x-cloak
    >
        <div 
            @click.away="productModalOpen = false" 
            x-show="productModalOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden" {{-- Lebar diubah ke max-w-2xl --}}
        >
            <template x-if="selectedProduct">
                {{-- Menggunakan grid untuk layout 2 kolom di layar medium ke atas --}}
                <div class="md:grid md:grid-cols-2 flex-1 min-h-0">
                    
                    {{-- [KOLOM KIRI] GAMBAR PRODUK --}}
                    <div class="w-full relative">
                        {{-- Pastikan gambar mengisi tinggi kolomnya --}}
                        <div class="md:absolute md:inset-0">
                            <img 
                                :src="selectedProduct.image_path ? '/storage/' + selectedProduct.image_path : 'https://placehold.co/600x600/E2E8F0/334155?text=MAI+Jabar'" 
                                :alt="selectedProduct.name" 
                                class="w-full h-full object-cover rounded-t-xl md:rounded-l-xl md:rounded-tr-none" {{-- Penyesuaian border-radius --}}
                            >
                        </div>
                    </div>

                    {{-- [KOLOM KANAN] INFORMASI & AKSI --}}
                    <div class="flex flex-col overflow-y-auto bg-gray-50 flex-1">
                        
                        {{-- Detail Informasi Produk --}}
                        <div class="p-6">
                            <h2 class="text-2xl font-extrabold text-[#203F5C] leading-tight" x-text="selectedProduct.name"></h2>
                            <p 
                                class="text-xl font-bold text-[#346DB5] mt-1 mb-4" 
                                x-text="new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(selectedProduct.price) + ' / Kg'"
                            ></p>
                            <div class="text-sm text-gray-700 leading-normal prose max-w-none" x-html="selectedProduct.description"></div>
                        </div>
                        
                        {{-- Area Aksi Pemesanan --}}
                        <div class="p-6 bg-[#005B6F] text-white mt-auto">
                            <h3 class="font-bold mb-3 text-lg">Pilih Lokasi Penjual</h3>
                            
                            <select @change="findMembers($event.target.value); selectedSeller = null;" 
                                    class="w-full bg-white text-gray-800 border-none rounded-lg shadow-sm py-3 px-4 focus:ring-2 focus:ring-[#007B8F] focus:outline-none transition-colors"
                            >
                                <option value="" disabled selected>-- Pilih Kabupaten/Kota --</option>
                                <option value="Kab. Bandung">Kab. Bandung</option>
                                <option value="Kab. Bandung Barat">Kab. Bandung Barat</option>
                                <option value="Kab. Bekasi">Kab. Bekasi</option>
                                <option value="Kab. Bogor">Kab. Bogor</option>
                                <option value="Kab. Ciamis">Kab. Ciamis</option>
                                <option value="Kab. Cianjur">Kab. Cianjur</option>
                                <option value="Kab. Cirebon">Kab. Cirebon</option>
                                <option value="Kab. Garut">Kab. Garut</option>
                                <option value="Kab. Indramayu">Kab. Indramayu</option>
                                <option value="Kab. Karawang">Kab. Karawang</option>
                                <option value="Kab. Kuningan">Kab. Kuningan</option>
                                <option value="Kab. Majalengka">Kab. Majalengka</option>
                                <option value="Kab. Pangandaran">Kab. Pangandaran</option>
                                <option value="Kab. Purwakarta">Kab. Purwakarta</option>
                                <option value="Kab. Subang">Kab. Subang</option>
                                <option value="Kab. Sukabumi">Kab. Sukabumi</option>
                                <option value="Kab. Sumedang">Kab. Sumedang</option>
                                <option value="Kab. Tasikmalaya">Kab. Tasikmalaya</option>
                                <option value="Kota Bandung">Kota Bandung</option>
                                <option value="Kota Banjar">Kota Banjar</option>
                                <option value="Kota Bekasi">Kota Bekasi</option>
                                <option value="Kota Bogor">Kota Bogor</option>
                                <option value="Kota Cimahi">Kota Cimahi</option>
                                <option value="Kota Cirebon">Kota Cirebon</option>
                                <option value="Kota Depok">Kota Depok</option>
                                <option value="Kota Sukabumi">Kota Sukabumi</option>
                                <option value="Kota Tasikmalaya">Kota Tasikmalaya</option>
                            </select>
                            
                            {{-- Daftar Penjual --}}
                            <div class="mt-4 max-h-36 overflow-y-auto pr-2">
                                <div x-show="isLoadingLocations" class="text-center text-gray-200 py-4">Mencari penjual...</div>
                                <div x-show="!isLoadingLocations && recommendedMembers.length > 0" class="space-y-2">
                                    <template x-for="member in recommendedMembers" :key="member.id">
                                        <div 
                                            class="bg-[#007B8F] rounded-lg p-3 cursor-pointer transition-all duration-200 flex justify-between items-center border border-[#007B8F]"
                                            :class="{ 
                                                'bg-white text-[#005B6F] shadow-lg': selectedSeller && selectedSeller.id === member.id,
                                                'hover:bg-[#006A7B]': !selectedSeller || selectedSeller.id !== member.id
                                            }" 
                                            @click="selectedSeller = member"
                                        >
                                            <div>
                                                <h4 class="font-bold text-sm" x-text="member.name"></h4>
                                                <p class="text-xs opacity-90" :class="selectedSeller && selectedSeller.id === member.id ? 'text-[#005B6F]' : 'text-white'" x-text="member.address"></p>
                                            </div>
                                            <div x-show="selectedSeller && selectedSeller.id === member.id" class="flex-shrink-0 ml-4 text-green-500">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                <div x-show="!isLoadingLocations && recommendedMembers.length === 0 && selectedRegency" class="text-center text-gray-200 text-sm py-4">
                                    <p>Belum ada penjual di area <b x-text="selectedRegency"></b> untuk produk ini.</p>
                                </div>
                            </div>
                            
                            {{-- Tombol WhatsApp --}}
                            <div class="mt-6">
                                <a 
                                    :href="selectedSeller ? `https://wa.me/${whatsappNumber}?text=Halo%20Admin,%20saya%20tertarik%20dengan%20produk%20'${encodeURIComponent(selectedProduct.name)}'%20dari%20penjual%20'${encodeURIComponent(selectedSeller.name)}'%20di%20'${encodeURIComponent(selectedSeller.address)}'.` : '#'"
                                    target="_blank"
                                    class="w-full flex items-center justify-center font-bold py-3 px-4 rounded-lg transition-all duration-300 transform shadow-md"
                                    :class="{
                                        'bg-green-500 text-white hover:bg-green-600': selectedSeller,
                                        'bg-gray-400 text-gray-700 cursor-not-allowed': !selectedSeller
                                    }"
                                >
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.894 11.892-1.99 0-3.903-.52-5.586-1.457l-6.354 1.654zm.789-21.218c1.763-1.426 3.875-2.197 6.029-2.198 5.424 0 9.817 4.393 9.818 9.817-.001 2.146-.774 4.258-2.199 6.031-1.426 1.764-3.44 2.738-5.568 2.738-1.805 0-3.528-.569-4.996-1.569l-.362-.218-3.712 1.002 1.03-3.614-.235-.373c-1.031-1.579-1.59-3.445-1.591-5.358.001-5.424 4.394-9.817 9.818-9.817zm-4.903 15.205c.177.308.431.576.728.818.423.324.965.518 1.54.518.253.001.506-.029.753-.085.312-.071.612-.189.896-.341.275-.146.533-.328.771-.539.31-.28.59-.619.829-1.002.22-.358.406-.74.555-1.141.139-.371.237-.761.293-1.159.052-.382.053-.77.002-1.158-.054-.415-.157-.82-.311-1.209-.161-.407-.375-.793-.635-1.15-.253-.349-.552-.663-.89-.926-.332-.256-.705-.465-1.103-.615-.38-.145-.78-.231-1.19-.249-.413-.021-.828.019-1.232.12-.396.096-.776.241-1.129.426-.352.189-.675.422-.958.694-.275.265-.512.568-.698.898-.191.339-.33.708-.415 1.091-.082.371-.109.754-.079 1.139.029.373.113.742.245 1.091.139.362.327.702.559 1.01.224.299.49.569.789.799z"></path></svg>
                                    Hubungi Via WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </template>
            
            <button @click="productModalOpen = false" class="absolute top-4 right-4 z-20 text-white bg-black/30 rounded-full p-1 hover:bg-black/50 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Data dari PHP
    const konsumsiData = @json($konsumsiData);
    const benihData = @json($benihData);
    const lineChartData = @json($lineChartData);

    const konsumsiColors = ['#3B82F6', '#60A5FA', '#93C5FD', '#BFDBFE', '#E0F2FE'];
    const benihColors = ['#10B981', '#34D399', '#6EE7B7', '#A7F3D0', '#D1FAE5'];

    // --- FUNGSI UNTUK PIE CHART INTERAKTIF ---
    // TAMBAHKAN 'unit' sebagai parameter baru
    const createInteractivePieChart = (canvasId, legendId, emptyId, data, colors, unit) => {
        const ctx = document.getElementById(canvasId);
        const legendContainer = document.getElementById(legendId);
        const emptyContainer = document.getElementById(emptyId);

        if (!ctx || Object.keys(data).length === 0) {
            if (emptyContainer) emptyContainer.classList.remove('hidden');
            return;
        }
        
        const chart = new Chart(ctx, {
            type: 'doughnut', 
            data: {
                labels: Object.keys(data),
                datasets: [{
                    data: Object.values(data),
                    backgroundColor: colors,
                    borderWidth: 3,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                cutout: '50%',
                plugins: { // <-- DIPERBAIKI: tadinya '_plugins'
                    legend: { display: false }, 
                    tooltip: {
                        callbacks: {
                            // GANTI 'kg' DENGAN ${unit}
                            label: (c) => ` ${c.label}: ${c.parsed.toLocaleString('id-ID')} ${unit}`
                        }
                    }
                }
            }
        });

        // Generate legenda custom
        const legendItems = chart.data.labels.map((label, index) => {
            const color = colors[index % colors.length];
            const value = chart.data.datasets[0].data[index];
            // DI SINI TADINYA ADA TYPO 'T'
            return `
                <div class="flex items-center justify-between cursor-pointer p-2 rounded-lg hover:bg-gray-50" 
                     onclick="togglePieSlice(this, ${index})">
                    <div class="flex items-center">
                        <div class="w-4 h-4 rounded-full mr-3" style="background-color: ${color}"></div>
                        <span class="font-semibold text-gray-700">${label}</span>
                    </div>
                    <span class="text-gray-500">${value.toLocaleString('id-ID')} ${unit}</span>
                </div>
            `;
        }).join('');
        legendContainer.innerHTML = legendItems;

        // Simpan chart instance di window agar bisa diakses oleh fungsi global
        window[canvasId] = chart;
    };
    
    // Fungsi global untuk toggle slice pie chart
    window.togglePieSlice = (el, index) => {
        const chartId = el.closest('.grid').querySelector('canvas').id;
        const chart = window[chartId];
        if (chart) {
            chart.toggleDataVisibility(index);
            chart.update();
            el.classList.toggle('opacity-50');
        }
    };

    // --- FUNGSI UNTUK LINE CHART ---
    const createLineChart = (canvasId, data, emptyId) => {
        const ctx = document.getElementById(canvasId);
        const emptyContainer = document.getElementById(emptyId);

        if (!ctx || data.labels.length === 0) {
            if (emptyContainer) emptyContainer.classList.remove('hidden');
            return;
        }

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: 'konsumsi',
                        data: data.konsumsi,
                        borderColor: '#3B82F6',
                        backgroundColor: '#3B82F630',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: '#3B82F6',
                    },
                    {
                        label: 'benih',
                        data: data.benih,
                        borderColor: '#10B981',
                        backgroundColor: '#10B98130',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: '#10B981', // <-- TYPO '_' DIHILANGKAN
                    }
                ]
            }, // <-- TYPO '_' DIHILANGKAN
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', align: 'end' },
                    tooltip: { mode: 'index', intersect: false, callbacks: {
                        // TAMBAHKAN LOGIKA UNTUK CEK UNIT
                        label: (c) => {
                            // TYPO 't' DIHILANGKAN
                            const unit = c.dataset.label === 'benih' ? 'ekor' : 'kg';
                            return ` ${c.dataset.label}: ${c.parsed.y.toLocaleString('id-ID')} ${unit}`;
                        }
                    }} // <-- TYPO '_' DIHILANGKAN
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#E5E7EB' } },
                    x: { grid: { display: false } }
                }
            }
        });
    };

    // --- EKSEKUSI PEMBUATAN GRAFIK ---
    // Tambahkan 'kg' dan 'ekor' di sini
    createInteractivePieChart('konsumsiChart', 'konsumsiLegend', 'konsumsiEmpty', konsumsiData, konsumsiColors, 'kg');
    createInteractivePieChart('benihChart', 'benihLegend', 'benihEmpty', benihData, benihColors, 'ekor');
    createLineChart('comparisonChart', lineChartData, 'comparisonEmpty');
});
</script>
@endpush