@extends('layouts.app')

@section('title', 'Dashboard Koordinator')

@section('content')
<div class="container mx-auto px-6 py-12" x-data="{ memberModalOpen: false, reportModalOpen: false }">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard Koordinator</h1>
    
    {{-- 🔥 FIX 1: Panggil 'regency' dari relasi 'profile' --}}
    <p class="text-lg text-gray-600">Wilayah: <span class="font-semibold">{{ $koordinator->profile?->regency ?? 'Belum Ditentukan' }}</span></p>

    @if(session('status'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 my-6 rounded-lg shadow-md" role="alert">
            <p>{{ session('status') }}</p>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 my-6 rounded-lg" role="alert">
            <p class="font-bold">Terjadi Kesalahan Saat Upload</p>
            <ul class="list-disc list-inside mt-2">
            @foreach ($errors->all() as $error)
                @if(is_array($error))
                    @foreach($error as $subError)
                        <li>{{ $subError }}</li>
                    @endforeach
                @else
                    <li>{{ $error }}</li>
                @endif
            @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Kolom Kiri: Info & Aksi --}}
        <div class="lg:col-span-1 space-y-8">
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h2 class="text-xl font-bold mb-4 border-b pb-2">Informasi Anda</h2>
                <div class="space-y-4 text-sm">
                    <div><span class="font-semibold text-gray-600">Nama:</span><p>{{ $koordinator->name }}</p></div>
                    <div><span class="font-semibold text-gray-600">Nomor Anggota:</span><p>{{ $koordinator->profile?->member_id ?? 'Belum Tersedia' }}</p></div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h2 class="text-xl font-bold mb-4">Aksi Cepat</h2>
                <div class="space-y-3">
                    <button @click="memberModalOpen = true" class="w-full text-center bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">Daftarkan Anggota Baru</button>
                    
                    {{-- 🔥 FIX 2: Nama rute 'report.template', bukan 'reports.download-template' --}}
                    {{-- <a href="{{ route('koordinator.report.template') }}" class="block w-full text-center bg-green-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">Download Template Laporan</a> --}}
                    
                    {{-- <button @
                    click="reportModalOpen = true" class="w-full text-center bg-gray-700 text-white font-bold py-2 px-4 rounded-lg hover:bg-gray-800 transition-colors">Upload Laporan Excel</button> --}}
                </div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-8">
                 <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                    <h3 class="text-lg font-semibold text-gray-500">Total Anggota di Wilayah</h3>
                    <p class="text-5xl font-bold mt-2 text-blue-600">{{ $regionalMembersCount }}</p>
                </div>
                 <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                    <h3 class="text-lg font-semibold text-gray-500">Total Produksi di Wilayah</h3>
                    <p class="text-5xl font-bold mt-2 text-green-600">{{ number_format($regionalProductionData->sum(), 0, ',', '.') }} <span class="text-2xl font-medium text-gray-500">Kg</span></p>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Data & Grafik --}}
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h3 class="text-xl font-bold mb-4 text-center">Grafik Produksi Wilayah Anda</h3>
                @if($regionalProductionData->isNotEmpty())
                    <canvas id="regionalProductionChart" class="max-h-96"></canvas>
                @else
                    <div class="flex items-center justify-center h-80"><p class="text-center text-gray-500">Belum ada data laporan di wilayah ini.</p></div>
                @endif
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h3 class="text-xl font-bold mb-4">Daftar Anggota di Wilayah Anda</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Profesi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($regionalMembers as $member)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $member->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap"><span class="text-xs font-medium px-2.5 py-0.5 rounded-full {{ $member->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ ucfirst($member->status) }}</span></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $member->profile?->profession ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada anggota di wilayah ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                 <div class="mt-4">{{ $regionalMembers->links() }}</div>
            </div>
        </div>
    </div>

    {{-- Modal Daftar Anggota --}}
    <div 
        x-show="memberModalOpen" 
        @keydown.escape.window="memberModalOpen = false" 
        x-transition 
        style="
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background-color: rgba(0, 0, 0, 0.75);
            padding: 1rem;
        "
    >
        <div 
            @click.away="memberModalOpen = false" 
            style="
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background-color: #ffffff;
                border-radius: 0.75rem;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
                width: 100%;
                max-width: 32rem;
                max-height: 90vh;
                overflow-y: auto;
            "
        >
            <form 
                action="{{ route('koordinator.member.store') }}" 
                method="POST" 
                style="padding: 2rem;"
            >
                @csrf
                <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem;">
                    Daftarkan Anggota Baru
                </h3>

                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div>
                        <label for="name" style="display: block; font-size: 0.875rem; font-weight: 500;">
                            Nama Lengkap
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            required 
                            style="
                                margin-top: 0.25rem;
                                display: block;
                                width: 100%;
                                border-radius: 0.375rem;
                                border: 1px solid #d1d5db;
                                padding: 0.5rem;
                            "
                        >
                    </div>

                    <div>
                        <label for="email" style="display: block; font-size: 0.875rem; font-weight: 500;">
                            Email
                        </label>
                        <input 
                            type="email" 
                            name="email" 
                            required 
                            style="
                                margin-top: 0.25rem;
                                display: block;
                                width: 100%;
                                border-radius: 0.375rem;
                                border: 1px solid #d1d5db;
                                padding: 0.5rem;
                            "
                        >
                    </div>

                    <div>
                        <label for="phone" style="display: block; font-size: 0.875rem; font-weight: 500;">
                            Nomor Telepon
                        </label>
                        <input 
                            type="tel" 
                            name="phone" 
                            required 
                            style="
                                margin-top: 0.25rem;
                                display: block;
                                width: 100%;
                                border-radius: 0.375rem;
                                border: 1px solid #d1d5db;
                                padding: 0.5rem;
                            "
                        >
                    </div>

                    <div>
                        <label for="address" style="display: block; font-size: 0.875rem; font-weight: 500;">
                            Alamat
                        </label>
                        <textarea 
                            name="address" 
                            rows="3" 
                            required 
                            style="
                                margin-top: 0.25rem;
                                display: block;
                                width: 100%;
                                border-radius: 0.375rem;
                                border: 1px solid #d1d5db;
                                padding: 0.5rem;
                                resize: vertical;
                            "
                        ></textarea>
                    </div>

                    <div>
                        <label for="password" style="display: block; font-size: 0.875rem; font-weight: 500;">
                            Password
                        </label>
                        <input 
                            type="password" 
                            name="password" 
                            required 
                            style="
                                margin-top: 0.25rem;
                                display: block;
                                width: 100%;
                                border-radius: 0.375rem;
                                border: 1px solid #d1d5db;
                                padding: 0.5rem;
                            "
                        >
                    </div>

                    <div>
                        <label for="password_confirmation" style="display: block; font-size: 0.875rem; font-weight: 500;">
                            Konfirmasi Password
                        </label>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            required 
                            style="
                                margin-top: 0.25rem;
                                display: block;
                                width: 100%;
                                border-radius: 0.375rem;
                                border: 1px solid #d1d5db;
                                padding: 0.5rem;
                            "
                        >
                    </div>
                </div>

                <div style="margin-top: 1.5rem; display: flex; justify-content: flex-end; gap: 1rem;">
                    <button 
                        type="button" 
                        @click="memberModalOpen = false" 
                        style="
                            background-color: #e5e7eb;
                            color: #374151;
                            font-weight: 700;
                            padding: 0.5rem 1rem;
                            border-radius: 0.5rem;
                            border: none;
                            cursor: pointer;
                        "
                    >
                        Batal
                    </button>

                    <button 
                        type="submit" 
                        style="
                            background-color: #2563eb;
                            color: white;
                            font-weight: 700;
                            padding: 0.5rem 1rem;
                            border-radius: 0.5rem;
                            border: none;
                            cursor: pointer;
                        "
                    >
                        Daftarkan Anggota
                    </button>
                </div>
            </form>
        </div>
    </div>

    
    {{-- Modal Upload Laporan --}}
    <div x-show="reportModalOpen" @keydown.escape.window="reportModalOpen = false" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75 p-4" style="display: none;">
        <div @click.away="reportModalOpen = false" class="bg-white rounded-lg shadow-xl w-full max-w-lg">
            
            {{-- 🔥 FIX 4: Nama rute 'report.upload', bukan 'reports.upload' --}}
            <form action="{{ route('koordinator.report.upload') }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                <h3 class="text-2xl font-bold mb-6">Upload Laporan Produksi</h3>
                <div class="space-y-4">
                    <div>
                        <label for="report_file" class="block text-sm font-medium text-gray-700">Pilih File Excel (.xlsx)</label>
                        <input type="file" name="report_file" id="report_file" required accept=".xlsx" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-4">
                    <button type="button" @click="reportModalOpen = false" class="bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded-lg hover:bg-gray-300">Batal</button>
                    <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700">Upload & Proses</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const productionData = @json($regionalProductionData);
        if (document.getElementById('regionalProductionChart') && Object.keys(productionData).length > 0) {
            new Chart(document.getElementById('regionalProductionChart'), {
                type: 'doughnut',
                data: {
                    labels: Object.keys(productionData),
                    datasets: [{
                        label: 'Produksi (Kg)',
                        data: Object.values(productionData),
                        backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899'],
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                }
            });
        }
    });
</script>
@endpush