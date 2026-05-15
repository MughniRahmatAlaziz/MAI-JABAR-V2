@extends('layouts.app')

@section('title', 'Daftar ' . $category)

@section('content')
<div class="bg-gray-50 min-h-screen">

    {{-- HEADER HALAMAN --}}
    <div class="bg-white shadow-sm">
        <div class="container mx-auto px-6 py-12 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-[#203F5C] leading-tight">
                {{ $category }}
            </h1>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Temukan informasi, wawasan, dan artikel terbaru seputar {{ strtolower($category) }} di Masyarakat Akuakultur Indonesia.
            </p>
        </div>
    </div>

    <div class="container mx-auto px-6 py-12">
        
        {{-- FITUR PENCARIAN --}}
        <div class="mb-12">
            <form action="{{ url()->current() }}" method="GET" class="max-w-xl mx-auto">
                <div class="relative">
                    <input 
                        type="search" 
                        name="search" 
                        placeholder="Cari artikel di kategori {{ $category }}..." 
                        value="{{ request('search') }}"
                        class="w-full pl-4 pr-12 py-3 border border-gray-300 rounded-full shadow-sm focus:ring-2 focus:ring-[#346DB5] focus:border-transparent transition"
                    >
                    <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-500 hover:text-[#346DB5]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </div>
            </form>
        </div>

        {{-- GRID KONTEN --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($posts as $post)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300 flex flex-col">
                    <a href="{{ route('posts.show', $post) }}" class="block">
                        <div class="aspect-video">
                            @php
                                $thumbnailUrl = 'https://placehold.co/1280x720/E2E8F0/334155?text=MAI+Jabar'; // Placeholder default

                                if ($post->media_type === 'image' && $post->image_path) {
                                    // Jika media_type adalah 'image' dan ada image_path
                                    $thumbnailUrl = Storage::url($post->image_path);
                                } elseif ($post->media_type === 'video' && $post->video_link) {
                                    // Jika media_type adalah 'video' dan ada video_link
                                    $youtubeVideoId = null;

                                    // Coba ambil ID dari URL format watch?v=
                                    if (preg_match('/[?&]v=([^&]+)/', $post->video_link, $matches)) {
                                        $youtubeVideoId = $matches[1];
                                    } 
                                    // Coba ambil ID dari URL format youtu.be/
                                    elseif (preg_match('/youtu\.be\/([^?&]+)/', $post->video_link, $matches)) {
                                        $youtubeVideoId = $matches[1];
                                    }

                                    if ($youtubeVideoId) {
                                        $thumbnailUrl = "https://img.youtube.com/vi/{$youtubeVideoId}/hqdefault.jpg"; // Menggunakan hqdefault.jpg
                                    }
                                }
                            @endphp
                            <img src="{{ $thumbnailUrl }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                        </div>
                    </a>
                    <div class="p-6 flex flex-col flex-grow">
                        <p class="text-sm text-gray-500 mb-2">{{ $post->created_at->translatedFormat('d F Y') }}</p>
                        <h3 class="font-bold text-xl text-gray-800 mb-3 flex-grow">
                            <a href="{{ route('posts.show', $post) }}" class="hover:text-[#346DB5] transition-colors">
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm mb-6">
                            {{ Str::limit(strip_tags($post->content), 120) }}
                        </p>
                        <div class="mt-auto">
                            <a href="{{ route('posts.show', $post) }}" class="font-semibold text-[#346DB5] hover:underline">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-lg p-12 text-center text-gray-500 flex flex-col items-center">
                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <h3 class="text-xl font-semibold text-gray-700">Oops! Belum Ada Konten</h3>
                    @if(request('search'))
                        <p class="mt-2">Kami tidak dapat menemukan hasil untuk "{{ request('search') }}". Coba kata kunci lain.</p>
                    @else
                        <p class="mt-2">Belum ada postingan yang dipublikasi di kategori ini.</p>
                    @endif
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        <div class="mt-16">
            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection