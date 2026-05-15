@extends('layouts.app')

@section('title', 'Tentang Kami - MAI Jawa Barat')

@section('content')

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

    <div class="bg-gray-800 text-white py-16">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold">Daftar Harga</h1>
            <p class="text-lg text-gray-300 mt-2">Daftar Harga Produk dari Masyarakat Akuakultur Indonesia (MAI) Jawa Barat</p>
        </div>
    </div>

    <div class="py-16 bg-white">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="prose max-w-none text-lg text-gray-700">
                
                <h2 class="font-bold text-2xl mt-12">Berikut Adalah Daftar Harga</h2>
                <blockquote class="border-l-4 border-blue-600 pl-4 italic">
                    "Harga sewaktu waktu dapat berubah, untuk ketersediaan stok dan harga dapat menghubungi admin."
                </blockquote>

                <div class="mt-6">
                                 <a 
                                    :href="`https://wa.me/${whatsappNumber}?text=Halo%20Admin,%20saya%20tertarik%20dengan%20produk%20'${encodeURIComponent(selectedProduct.name)}'%20dari%20penjual%20'${encodeURIComponent(selectedSeller.name)}'%20di%20'${encodeURIComponent(selectedSeller.address)}'.` : '#'"
                                    target="_blank"
                                    class="w-full flex items-center justify-center font-bold py-3 px-4 rounded-lg transition-all duration-300 transform shadow-md"
                                >
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.894 11.892-1.99 0-3.903-.52-5.586-1.457l-6.354 1.654zm.789-21.218c1.763-1.426 3.875-2.197 6.029-2.198 5.424 0 9.817 4.393 9.818 9.817-.001 2.146-.774 4.258-2.199 6.031-1.426 1.764-3.44 2.738-5.568 2.738-1.805 0-3.528-.569-4.996-1.569l-.362-.218-3.712 1.002 1.03-3.614-.235-.373c-1.031-1.579-1.59-3.445-1.591-5.358.001-5.424 4.394-9.817 9.818-9.817zm-4.903 15.205c.177.308.431.576.728.818.423.324.965.518 1.54.518.253.001.506-.029.753-.085.312-.071.612-.189.896-.341.275-.146.533-.328.771-.539.31-.28.59-.619.829-1.002.22-.358.406-.74.555-1.141.139-.371.237-.761.293-1.159.052-.382.053-.77.002-1.158-.054-.415-.157-.82-.311-1.209-.161-.407-.375-.793-.635-1.15-.253-.349-.552-.663-.89-.926-.332-.256-.705-.465-1.103-.615-.38-.145-.78-.231-1.19-.249-.413-.021-.828.019-1.232.12-.396.096-.776.241-1.129.426-.352.189-.675.422-.958.694-.275.265-.512.568-.698.898-.191.339-.33.708-.415 1.091-.082.371-.109.754-.079 1.139.029.373.113.742.245 1.091.139.362.327.702.559 1.01.224.299.49.569.789.799z"></path></svg>
                                    Hubungi Via WhatsApp
                                </a>
                            </div>

                <div class="mt-16 border-t pt-12">
                    <h2 class="font-bold text-2xl text-center mb-6">DAFTAR HARGA 2025</h2>
                    <div class="w-full h-[80vh] border rounded-lg overflow-hidden">
                        <iframe 
                            src="{{ asset('documents/PriceList.pdf') }}" 
                            width="100%" 
                            height="100%"
                            style="border:none;"
                        >
                            Browser Anda tidak mendukung PDF. Silakan unduh dokumen <a href="{{ asset('documents/SK DPD JABAR.pdf') }}">di sini</a>.
                        </iframe>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
@endsection