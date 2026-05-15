@extends('layouts.app')

@section('title', 'Dashboard Anggota')

@section('content')
    <div class="container mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang, {{ Auth::user()->name }}!</h1>
        <p class="text-gray-600 mb-8">Ini adalah halaman informasi keanggotaan Anda.</p>

        @if(Auth::user()->status == 'pending')
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-6 mb-8 rounded-lg shadow-md">
            <h3 class="font-bold text-xl mb-2">Pendaftaran Anda Sedang Ditinjau</h3>
            <p class="mb-4">Untuk menyelesaikan proses, silakan lakukan pembayaran iuran anggota dan kirimkan bukti pembayaran ke Admin.</p>
            <a href="https://wa.me/{{ config('settings.whatsapp_number', '6281234567890') }}?text=Halo%20Admin,%20bukti%20pembayaran%20iuran%20atas%20nama%20{{ urlencode(Auth::user()->name) }}."
               target="_blank" class="inline-block bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Kirim Bukti Pembayaran (WA)
            </a>
        </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow-lg max-w-md">
            <h2 class="text-xl font-bold mb-4 border-b pb-2">Informasi Keanggotaan</h2>
            <div class="space-y-4 text-sm">
                <div><span class="font-semibold text-gray-600">Nama Lengkap:</span><p>{{ Auth::user()->name }}</p></div>
                <div><span class="font-semibold text-gray-600">Email:</span><p>{{ Auth::user()->email }}</p></div>
                <div>
                    <span class="font-semibold text-gray-600">Status:</span>
                    <p>@if(Auth::user()->status == 'active')<span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Aktif</span>@else<span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Pending</span>@endif</p>
                </div>
                <div><span class="font-semibold text-gray-600">Nomor Anggota:</span><p>{{ Auth::user()->profile?->member_id ?? 'Belum Tersedia' }}</p></div>
                <div><span class="font-semibold text-gray-600">Kartu Berlaku Sampai:</span><p>{{ Auth::user()->profile?->card_expires_at ? \Carbon\Carbon::parse(Auth::user()->profile?->card_expires_at)->format('d F Y') : 'Belum Tersedia' }}</p></div>
            </div>
        </div>
    </div>
@endsection