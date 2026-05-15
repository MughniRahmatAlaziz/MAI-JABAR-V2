@extends('layouts.app')

@section('title', 'Dashboard Riset')

@section('content')
    <div class="container mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang, {{ Auth::user()->name }}!</h1>
        <p class="text-gray-600 mb-8">Berikut adalah ringkasan data yang tersedia untuk keperluan riset Anda.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-1">
                <div class="bg-white p-6 rounded-lg shadow-lg h-full">
                    <h2 class="text-xl font-bold mb-4 border-b pb-2">Informasi Keanggotaan</h2>
                    <div class="space-y-4 text-sm">
                        <div><span class="font-semibold text-gray-600">Nama Lengkap:</span><p class="text-gray-900">{{ Auth::user()->name }}</p></div>
                        <div><span class="font-semibold text-gray-600">Email:</span><p class="text-gray-900">{{ Auth::user()->email }}</p></div>
                        <div><span class="font-semibold text-gray-600">Status:</span><p><span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Aktif</span></p></div>
                        <div><span class="font-semibold text-gray-600">Profesi:</span><p class="text-gray-900">{{ Auth::user()->profile?->profession ?? '-' }}</p></div>
                        <div><span class="font-semibold text-gray-600">Instansi:</span><p class="text-gray-900">{{ Auth::user()->profile?->institution_name ?? '-' }}</p></div>
                        <div><span class="font-semibold text-gray-600">Alamat:</span><p class="text-gray-900">{{ Auth::user()->profile?->address ?? '-' }}, {{ Auth::user()->profile?->regency ?? '' }}</p></div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2">
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <h2 class="text-xl font-bold mb-4">Ringkasan Total Produksi per Spesies/Olahan</h2>
                    @if($dataProduksi->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Spesies / Jenis Olahan</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Produksi (Kg)</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($dataProduksi as $data)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $data->species }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($data->total_quantity, 0, ',', '.') }} Kg</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-center text-gray-500 py-10">Belum ada data produksi yang dilaporkan oleh anggota.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection