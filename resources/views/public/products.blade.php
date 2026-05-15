@extends('layouts.app')

@section('title', 'Jelajahi Produk Kami')

@section('content')

{{-- =================================================================================== --}}
{{-- [1] WRAPPER UTAMA DENGAN x-data UNTUK MENGELOLA STATE MODAL                     --}}
{{-- Logika di sini sudah disamakan dengan yang kamu berikan dari index.blade.php.     --}}
{{-- =================================================================================== --}}
<div
    class="bg-gray-50 min-h-screen"
    x-data="{
        productModalOpen: false,
        selectedProduct: null,
        whatsappNumber: '{{ $whatsappNumber ?? '6281234567890' }}', // Mengambil dari controller jika ada, fallback ke hardcoded
        recommendedMembers: [],
        isLoadingLocations: false,
        selectedRegency: '',
        selectedSeller: null,

        findMembers(regency) {
            this.selectedRegency = regency;
            this.selectedSeller = null; // Reset pilihan penjual saat ganti lokasi
            if (!regency || !this.selectedProduct) { // Tambahkan cek selectedProduct agar tidak error jika belum ada produk
                this.recommendedMembers = [];
                return;
            }
            this.isLoadingLocations = true;
            this.recommendedMembers = []; // Reset daftar sebelumnya

            // [PERUBAHAN UTAMA]: Menggunakan URL API yang sama dengan logika dari index.blade.php
            fetch(`/recommended-businesses?regency=${regency}&product_id=${this.selectedProduct.id}`)
                .then(response => {
                    if (!response.ok) { // Basic error checking for HTTP status
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    this.recommendedMembers = data;
                    this.isLoadingLocations = false;
                })
                .catch(error => { // Tangani error dengan lebih baik
                    console.error('Error fetching sellers:', error);
                    this.isLoadingLocations = false;
                    // Opsional: tampilkan pesan ke user jika terjadi error
                    // alert('Gagal memuat daftar penjual. Coba lagi nanti.');
                });
        }
    }"
>

    {{-- HEADER HALAMAN (Tidak berubah) --}}
    <div class="bg-white border-b border-gray-200">
        <div class="container mx-auto px-6 py-12 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-[#203F5C] leading-tight">
                Jelajahi Produk Unggulan
            </h1>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Temukan berbagai produk akuakultur segar dan olahan berkualitas tinggi langsung dari para anggota kami di seluruh Jawa Barat.
            </p>
        </div>
    </div>

    <div class="container mx-auto px-6 py-10">

        {{-- PANEL FILTER & PENCARIAN (Tidak berubah) --}}
        <div class="bg-white rounded-xl shadow-md p-4 mb-8 sticky top-24 z-40">
            <div class="flex flex-col md:flex-row gap-4">
                {{-- Form Pencarian --}}
               <form action="{{ route('products.index') }}" method="GET" class="flex flex-col md:flex-row items-center gap-4 w-full">

                {{-- 1. Search Bar (yang dari kode lo) --}}
                <div class="relative flex-grow w-full">
                    {{-- Input 'category' yang hidden udah gak perlu di sini --}}
                    <input
                        type="search"
                        name="search"
                        placeholder="Cari produk (contoh: Nila Merah, Lele...)"
                        value="{{ request('search') }}"
                        class="w-full pl-5 pr-12 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-[#346DB5] focus:border-transparent transition"
                    >
                    <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-500 hover:text-[#346DB5]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </div>

                {{-- 2. Filter Kategori (Versi Dropdown) --}}
                <div class="flex-shrink-0 w-full md:w-auto">
                    <label for="category" class="sr-only">Filter Kategori</label>
                    <select
                        name="category"
                        id="category"
                        {{-- Ini JS simpel buat auto-submit form-nya pas dropdown diganti --}}
                        onchange="this.form.submit()"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-[#346DB5] focus:border-transparent transition"
                    >
                        {{-- Opsi "Semua" --}}
                        <option value="">Semua Kategori</option>
                        
                        {{-- Looping kategori dari database --}}
                        @foreach($categories as $category)
                            <option 
                                value="{{ $category->id }}"
                                {{-- Ini buat nandain kategori yang lagi aktif --}}
                                @selected(request('category') == $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
            </form>
            </div>
        </div>

        {{-- GRID DAFTAR PRODUK --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($products as $product)
                <div @click="productModalOpen = true; selectedProduct = {{ json_encode($product) }}; selectedSeller = null; recommendedMembers = []; selectedRegency = '';"
                     class="group bg-white rounded-xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all duration-300 cursor-pointer flex flex-col">

                    <div class="relative overflow-hidden aspect-video">
                        <img src="{{ $product->image_path ? Storage::url($product->image_path) : 'https://placehold.co/1280x720/E2E8F0/334155?text=MAI+Jabar' }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute top-3 right-3 bg-[#346DB5]/80 text-white text-xs font-bold px-2 py-1 rounded-full backdrop-blur-sm">
                            {{ $product->category->name }}
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-grow">
                        <h3 class="font-bold text-lg text-gray-800 group-hover:text-[#346DB5] transition-colors">
                            {{ $product->name }}
                        </h3>
                        <p class="text-xl font-semibold text-[#203F5C] mt-2 mb-4">
                            {{ Illuminate\Support\Number::currency($product->price, 'IDR', 'id') }}/ Ekor
                        </p>
                        <div class="mt-auto pt-4 border-t border-gray-100">
                            <span class="w-full text-center block bg-[#346DB5] text-white text-sm font-bold px-4 py-2.5 rounded-lg group-hover:bg-[#203F5C] transition-colors">
                                Lihat Detail
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-lg p-12 text-center text-gray-500 flex flex-col items-center">
                    <svg class="w-16 h-16 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <h3 class="text-xl font-semibold text-gray-700">Oops! Produk Tidak Ditemukan</h3>
                    <p class="mt-2 max-w-md">Coba ubah filter kategori atau gunakan kata kunci pencarian yang lain untuk menemukan produk yang Anda cari.</p>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        <div class="mt-16">
            {{ $products->links() }}
        </div>
    </div>

    {{-- ================================================================== --}}
    {{-- MODAL DETAIL PRODUK (VERSI LEBAR DENGAN LAYOUT GRID)          --}}
    {{-- ================================================================== --}}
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
                                x-text="new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(selectedProduct.price) + ' / Ekor'"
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

</div> {{-- Penutup div x-data --}}
@endsection