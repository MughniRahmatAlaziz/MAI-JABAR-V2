@extends('layouts.dashboard')

@section('title', 'Dashboard Anggota')

@section('content')

{{-- Latar belakang gradasi untuk header --}}
<div class="bg-gradient-to-br from-[#203F5C] to-[#346DB5] pt-12 pb-24 text-white">
    <div class="container mx-auto px-6">
        <h1 class="text-3xl md:text-4xl font-bold drop-shadow-sm">Selamat Datang, {{ strtok(Auth::user()->name, ' ') }}!</h1>
        <p class="mt-2 text-lg text-white/80">Kelola informasi keanggotaan dan laporan produksi Anda di sini.</p>
    </div>
</div>

<div class="container mx-auto px-6 -mt-16">

    {{-- Alert & Error Messages --}}
    @if(session('status'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-r-lg shadow-md" role="alert">
            <p class="font-semibold">{{ session('status') }}</p>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg shadow-md" role="alert">
            <p class="font-bold">Oops! Terjadi Kesalahan:</p>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- [PERUBAHAN UTAMA] Menggunakan Alpine.js untuk mengelola state modal di level atas --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8" x-data="{ businessModalOpen: false }">

        {{-- [KOLOM KIRI] Informasi & Daftar Usaha --}}
        <div class="lg:col-span-1 space-y-8">
            
            {{-- Kartu Informasi Keanggotaan --}}
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-[#346DB5]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    Profil Anggota
                </h2>
                <div class="space-y-4 text-sm text-gray-700">
                    <div class="flex justify-between items-center"><span class="font-semibold text-gray-500">Nama:</span><span class="font-bold text-right">{{ Auth::user()->name }}</span></div>
                    <div class="flex justify-between items-center"><span class="font-semibold text-gray-500">Email:</span><span class="text-right">{{ Auth::user()->email }}</span></div>
                    <div class="flex justify-between items-center"><span class="font-semibold text-gray-500">No. Anggota:</span><span class="font-bold text-right">{{ Auth::user()->profile?->member_id ?? 'Belum Ada' }}</span></div>
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-gray-500">Status:</span>
                        @if(Auth::user()->status == 'active')
                            <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">Aktif</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full">Pending</span>
                        @endif
                    </div>
                    <div><span class="font-semibold text-gray-500">Alamat:</span><p class="text-gray-900 mt-1">{{ Auth::user()->profile?->address ?? '-' }}, {{ Auth::user()->profile?->regency ?? '' }}</p></div>
                </div>
            </div>

            {{-- Kartu Daftar Usaha --}}
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800">Usaha Terdaftar</h2>
                    <button @click="businessModalOpen = true" class="bg-[#346DB5] text-white text-sm font-bold py-2 px-4 rounded-lg hover:bg-[#2c5b96] transition transform hover:scale-105">+ Tambah Usaha</button>
                </div>
                <div class="space-y-4 max-h-64 overflow-y-auto pr-2">
                    @forelse (Auth::user()->businesses as $business)
                        <div class="border rounded-lg p-3 hover:bg-gray-50 transition-colors">
                            <div class="flex justify-between items-start">
                                <h3 class="font-bold text-gray-900">{{ $business->name }}</h3>
                                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full {{ $business->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ ucfirst($business->status) }}</span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $business->type }} - {{ $business->regency }}</p>
                        </div>
                    @empty
                        <div class="text-center text-sm text-gray-500 py-8">Anda belum mendaftarkan usaha.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- [KOLOM KANAN] Laporan Produksi & Aktivitas Lainnya --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Kartu Laporan Produksi --}}
            <div class="bg-white p-6 rounded-xl shadow-lg @if(Auth::user()->status !== 'active') relative @endif">
                {{-- Overlay jika status tidak aktif --}}
                @if(Auth::user()->status !== 'active')
                    <div class="absolute inset-0 bg-white/70 backdrop-blur-sm flex flex-col items-center justify-center text-center rounded-xl z-10 p-4">
                        <svg class="w-12 h-12 text-yellow-500 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                        <h3 class="font-bold text-lg text-yellow-900">Fitur Terkunci</h3>
                        <p class="text-sm text-yellow-800 mt-1">Laporan produksi hanya dapat diisi oleh anggota dengan status **Aktif**.</p>
                        
                        {{-- 🔥 TAMBAHAN DIMULAI --}}
                        @php
                            // Ambil nomor WA dari config yang udah lo setel di Filament
                            $adminWhatsapp = config('settings.whatsapp_number');
                            
                            // Siapkan pesan otomatis
                            $memberName = Auth::user()->name;
                            $message = "Halo Admin, saya {$memberName}, mau bertanya tentang proses aktivasi akun saya.";
                            
                            // Buat URL WhatsApp
                            $whatsappUrl = 'https://wa.me/' . $adminWhatsapp . '?text=' . urlencode($message);
                        @endphp

                        <a href="{{ $whatsappUrl }}" 
                        target="_blank" 
                        class="mt-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg shadow-md hover:bg-green-600 transition-colors flex items-center space-x-2">
                            {{-- Icon WhatsApp --}}
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.61 15.36 3.48 16.81L2.06 21.94L7.35 20.55C8.75 21.36 10.36 21.82 12.04 21.82C17.5 21.82 21.95 17.37 21.95 11.91C21.95 6.45 17.5 2 12.04 2ZM17.13 15.28C16.93 15.78 15.99 16.32 15.33 16.4C14.77 16.47 14.07 16.5 13.19 16.14C12.18 15.74 10.91 15.08 9.35 13.6C7.62 11.92 6.56 10.23 6.3 9.82C6.04 9.41 5.76 9.07 5.76 8.61C5.76 8.15 6 7.82 6.24 7.58C6.48 7.34 6.78 7.27 7.14 7.27C7.3 7.27 7.45 7.29 7.59 7.32C7.8 7.37 7.97 7.73 8.12 7.93C8.27 8.14 8.42 8.4 8.5 8.54C8.58 8.68 8.63 8.8 8.53 8.97C8.43 9.14 8.14 9.48 7.92 9.72C7.7 9.96 7.5 10.14 7.7 10.45C7.9 10.76 8.41 11.58 9.19 12.33C10.16 13.25 10.87 13.66 11.18 13.84C11.49 14.02 11.72 13.99 11.93 13.77C12.14 13.55 12.49 13.1 12.78 12.77C13.07 12.44 13.38 12.38 13.69 12.48C14 12.58 15.04 13.09 15.34 13.24C15.64 13.39 15.84 13.49 15.91 13.6C15.99 13.71 15.99 14.01 15.86 14.31C15.73 14.61 15.33 15.08 15.13 15.28L17.13 15.28Z"></path></svg>
                            <span>Chat Admin untuk Aktivasi</span>
                        </a>
                        {{-- 🔥 TAMBAHAN SELESAI --}}

                    </div>
                @endif
                
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-[#346DB5]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                    Laporan Produksi Bulanan
                </h2>
                
                {{-- FIX 1: Nama rute diubah jadi 'member.dashboard.production.store' --}}
                <form action="{{ route('member.dashboard.production.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="species" class="block text-sm font-semibold text-gray-700">Pilih Spesies / Jenis Olahan</label>
                        <select id="species" name="species" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#346DB5] focus:ring focus:ring-[#346DB5] focus:ring-opacity-50">
                            @forelse($memberCategories as $categoryName)
                                <option value="{{ $categoryName }}">{{ $categoryName }}</option>
                            @empty
                                <option value="" disabled selected>Belum ada spesies/olahan terdaftar</option>
                            @endforelse
                        </select>
                    </div>
                    <div>
                        <label for="quantity_in_kg" class="block text-sm font-semibold text-gray-700">Total Produksi (dalam Kg)</label>
                        <input type="number" name="quantity_in_kg" id="quantity_in_kg" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#346DB5] focus:ring focus:ring-[#346DB5] focus:ring-opacity-50" placeholder="Contoh: 500" required>
                    </div>
                    <div>
                        <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-green-700 transition transform hover:scale-105 shadow-lg">
                            Simpan Laporan
                        </button>
                    </div>
                </form>
            </div>
            
            {{-- Tambahkan kartu/widget lain di sini jika perlu, misal: Riwayat Laporan --}}

        </div>

        {{-- =================================================== --}}
        {{-- MODAL TAMBAH USAHA BARU                               --}}
        {{-- =================================================== --}}
        <div x-show="businessModalOpen" @keydown.escape.window="businessModalOpen = false" x-transition class="modal-overlay" style="display: none;" x-cloak>
            <div @click.away="businessModalOpen = false" class="modal-container"
                 x-data="{ 
                     form: { name: '{{ Auth::user()->businesses->first()?->name ?? '' }}', type: '', regency: '', address: '', phone: '', categories: [] },
                     isFormValid() {
                         return this.form.name && this.form.type && this.form.regency && this.form.address && this.form.phone && this.form.categories.length > 0;
                     }
                 }">
                
                <div class="modal-header">
                    <h3 class="modal-title">Daftarkan Usaha Baru</h3>
                    <p class="modal-subtitle">Isi detail usaha Anda di bawah ini.</p>
                </div>

                {{-- 🔥 FIX 2: Nama rute diubah jadi 'member.dashboard.business.store' --}}
                <form id="businessForm" action="{{ route('member.dashboard.business.store') }}" method="POST" class="modal-body">
                    @csrf
                    <div>
                        <label for="name_modal" class="form-label">Nama Usaha</label>
                        <input type="text" name="name" id="name_modal" x-model="form.name" required class="form-input">
                    </div>
                    <div>
                        <label for="type_modal" class="form-label">Tipe Usaha</label>
                        <select name="type" id="type_modal" x-model="form.type" required class="form-input">
                            <option value="">-- Pilih Tipe --</option>
                            <option value="Konsumsi">Ikan Konsumsi</option>
                            <option value="Pembibitan">Pembenihan Ikan/option>
                        </select>
                    </div>
                    <div>
                        <label for="regency_modal" class="form-label">Kota / Kabupaten</label>
                        <select name="regency" id="regency_modal" x-model="form.regency" required class="form-input">
                            <option value="">-- Pilih Lokasi --</option>
                            <option value="Kab. Bandung">Kab. Bandung</option><option value="Kab. Bandung Barat">Kab. Bandung Barat</option><option value="Kab. Bekasi">Kab. Bekasi</option><option value="Kab. Bogor">Kab. Bogor</option><option value="Kab. Ciamis">Kab. Ciamis</option><option value="Kab. Cianjur">Kab. Cianjur</option><option value="Kab. Cirebon">Kab. Cirebon</option><option value="Kab. Garut">Kab. Garut</option><option value="Kab. Indramayu">Kab. Indramayu</option><option value="Kab. Karawang">Kab. Karawang</option><option value="Kab. Kuningan">Kab. Kuningan</option><option value="Kab. Majalengka">Kab. Majalengka</option><option value="Kab. Pangandaran">Kab. Pangandaran</option><option value="Kab. Purwakarta">Kab. Purwakarta</option><option value="Kab. Subang">Kab. Subang</option><option value="Kab. Sukabumi">Kab. Sukabumi</option><option value="Kab. Sumedang">Kab. Sumedang</option><option value="Kab. Tasikmalaya">Kab. Tasikmalaya</option><option value="Kota Bandung">Kota Bandung</option><option value="Kota Banjar">Kota Banjar</option><option value="Kota Bekasi">Kota Bekasi</option><option value="Kota Bogor">Kota Bogor</option><option value="Kota Cimahi">Kota Cimahi</option><option value="Kota Cirebon">Kota Cirebon</option><option value="Kota Depok">Kota Depok</option><option value="Kota Sukabumi">Kota Sukabumi</option><option value="Kota Tasikmalaya">Kota Tasikmalaya</option>
                        </select>
                    </div>
                    <div>
                        <label for="address_modal" class="form-label">Alamat Lengkap Usaha</label>
                        <textarea name="address" id="address_modal" rows="3" x-model="form.address" required class="form-input"></textarea>
                    </div>
                    <div>
                        <label for="phone_modal" class="form-label">Telepon Usaha</label>
                        <input type="tel" name="phone" id="phone_modal" x-model="form.phone" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Spesies/Olahan (Bisa pilih lebih dari satu)</label>
                        <select name="categories[]" multiple x-model="form.categories" class="form-input form-input-multiple">
                            <template x-if="form.type === 'Konsumsi' || form.type === ''">
                                <optgroup label="Spesies Budidaya">
                                    @foreach($species as $spec)
                                        <option value="{{ $spec->id }}">{{ $spec->name }}</option>
                                    @endforeach
                                </optgroup>
                            </template>
                            <template x-if="form.type === 'Pembibitan' || form.type === ''">
                                <optgroup label="Jenis Olahan">
                                    @foreach($olahans as $olahan)
                                        <option value="{{ $olahan->id }}">{{ $olahan->name }}</option>
                                    @endforeach
                                </optgroup>
                            </template>
                        </select>
                    </div>
                </form>

                <div class="modal-footer">
                    <button type="button" @click="businessModalOpen = false" class="btn btn-secondary">Batal</button>
                    <button type="submit" form="businessForm" :disabled="!isFormValid()" class="btn btn-primary">Ajukan Usaha</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
     :root {
         --primary-color: #346DB5;
         --primary-hover-color: #2c5b96;
         --gray-100: #f3f4f6;
         --gray-200: #e5e7eb;
         --gray-300: #d1d5db;
         --gray-400: #9ca3af;
         --gray-500: #6b7280;
         --gray-700: #374151;
         --gray-800: #1f2937;
     }
     .modal-overlay {
         position: fixed;
         inset: 0;
         z-index: 50;
         display: flex;
         align-items: center;
         justify-content: center;
         background-color: rgba(0, 0, 0, 0.8);
         padding: 1rem;
         -webkit-backdrop-filter: blur(4px);
         backdrop-filter: blur(4px);
     }
     .modal-container {
         background-color: white;
         border-radius: 0.75rem;
         box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
         width: 100%;
         max-width: 42rem; /* max-w-2xl */
         max-height: 90vh;
         display: flex;
         flex-direction: column;
     }
     .modal-header {
         padding: 1.5rem;
         border-bottom: 1px solid var(--gray-200);
     }
     .modal-title {
         font-size: 1.5rem; /* text-2xl */
         font-weight: 700;
         color: var(--gray-800);
     }
     .modal-subtitle {
         font-size: 0.875rem; /* text-sm */
         color: var(--gray-500);
         margin-top: 0.25rem;
     }
     .modal-body {
         flex: 1 1 0%;
         overflow-y: auto;
         padding: 1.5rem;
         display: flex;
         flex-direction: column;
         gap: 1rem; /* space-y-4 */
     }
     .form-label {
         display: block;
         font-size: 0.875rem; /* text-sm */
         font-weight: 600; /* font-semibold */
         color: var(--gray-700);
         margin-bottom: 0.25rem;
     }
     .form-input {
         margin-top: 0.25rem;
         display: block;
         width: 100%;
         border-radius: 0.5rem; /* rounded-lg */
         border: 1px solid var(--gray-300);
         padding: 0.75rem 1rem;
         transition: border-color 0.2s, box-shadow 0.2s;
     }
     .form-input:focus {
         outline: none;
         border-color: var(--primary-color);
         box-shadow: 0 0 0 3px rgba(52, 109, 181, 0.3);
     }
     .form-input-multiple {
         height: 10rem; /* h-40 */
     }
     .modal-footer {
         padding: 1.5rem;
         background-color: var(--gray-100);
         border-top: 1px solid var(--gray-200);
         display: flex;
         justify-content: flex-end;
         gap: 1rem; /* space-x-4 */
     }
     .btn {
         font-weight: 700;
         padding: 0.5rem 1rem;
         border-radius: 0.5rem;
         border: none;
         cursor: pointer;
         transition: background-color 0.2s;
     }
     .btn-primary {
         background-color: var(--primary-color);
         color: white;
     }
     .btn-primary:hover {
         background-color: var(--primary-hover-color);
     }
     .btn-primary:disabled {
         background-color: var(--gray-400);
         cursor: not-allowed;
     }
     .btn-secondary {
         background-color: var(--gray-200);
         color: var(--gray-700);
     }
     .btn-secondary:hover {
         background-color: var(--gray-300);
     }
     /* Atribut x-cloak untuk menyembunyikan elemen sampai Alpine.js siap */
     [x-cloak] { display: none !important; }
</style>
@endsection