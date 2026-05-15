@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold mb-6">Tambah Usaha untuk Member</h2>

    @if(session('status'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('koordinator.usaha.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-medium">Pilih Member</label>
            <select name="member_id" required class="w-full border-gray-300 rounded-lg">
                <option value="">-- Pilih Member --</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Nama Usaha</label>
            <input type="text" name="name" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Jenis Usaha</label>
            <select name="type" class="w-full border-gray-300 rounded-lg" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="Konsumsi">Konsumsi</option>
                <option value="Pembibitan">Pembibitan</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Kabupaten/Kota</label>
            <input type="text" name="regency" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Alamat Lengkap</label>
            <textarea name="address" class="w-full border-gray-300 rounded-lg" required></textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium">No. Telepon</label>
            <input type="text" name="phone" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Kategori</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($species as $item)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="categories[]" value="{{ $item->id }}">
                        <span>{{ $item->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Simpan Usaha
        </button>
    </form>
</div>
@endsection
