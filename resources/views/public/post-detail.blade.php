@extends('layouts.app')
@section('title', $post->meta_title ?? $post->title)
@section('meta_description', $post->meta_description ?? Str::limit(strip_tags($post->content), 160))

@section('content')
<div class="py-12">
    {{-- 🔥 UBAH 1: Ganti max-w-4xl jadi max-w-7xl biar lebih lebar --}}
    <div class="container mx-auto px-6 max-w-7xl">
        
        {{-- 🔥 UBAH 2: Buat grid 2 kolom (kiri 2/3, kanan 1/3) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- [KOLOM KIRI] Konten Artikel Utama --}}
            <div class="lg:col-span-2">
                <article class="bg-white rounded-lg shadow-xl p-6 md:p-10">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">{{ $post->title }}</h1>
                    <div class="text-sm text-gray-500 mb-6">
                        <span>Dipublikasikan pada {{ $post->created_at->format('d F Y') }}</span> &bull;
                        <span class="font-semibold">{{ $post->category }}</span>
                    </div>

                    @if($post->media_type === 'image' && $post->image_path)
                        <img src="{{ Storage::url($post->image_path) }}" alt="{{ $post->title }}" class="w-full rounded-lg mb-8">
                    @elseif($post->media_type === 'video' && $post->video_link)
                        @php
                            $embedUrl = preg_replace(
                                '/(?:https?:\/\/)?(?:www\.)?youtu\.be\/([a-zA-Z0-9_-]+)|(?:https?:\/\/)?(?:www\.)?youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/',
                                'https://www.youtube.com/embed/$1$2',
                                $post->video_link
                            );
                        @endphp
                        <div class="relative aspect-video mb-8">
                            <iframe class="w-full h-full rounded-lg" src="{{ $embedUrl }}" frameborder="0" allowfullscreen></iframe>
                        </div>
                    @endif

                    <div class="prose max-w-none">
                        {!! $post->content !!}
                    </div>

                    <div class="mt-10 border-t pt-6" x-data="{ shareOpen: false, linkCopied: false }">
                        <button @click="shareOpen = !shareOpen" class="bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded-lg inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12s-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path></svg>
                            Bagikan
                        </button>
                        <div x-show="shareOpen" x-transition class="mt-4 flex items-center space-x-4">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="text-blue-600 hover:text-blue-800">Facebook</a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" target="_blank" class="text-sky-500 hover:text-sky-700">Twitter</a>
                            <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . url()->current()) }}" target="_blank" class="text-green-500 hover:text-green-700">WhatsApp</a>
                            <button @click="navigator.clipboard.writeText('{{ url()->current() }}'); linkCopied = true; setTimeout(() => linkCopied = false, 2000)" class="text-gray-600 hover:text-black" :class="{ 'text-green-600': linkCopied }">
                                <span x-show="!linkCopied">Copy Link</span>
                                <span x-show="linkCopied">Tersalin!</span>
                            </button>
                        </div>
                    </div>
                </article>
            </div>

            {{-- 🔥 UBAH 3: TAMBAHKAN KOLOM KANAN (SIDEBAR) INI --}}
            <div class="lg:col-span-1">
                {{-- sticky top-8 biar sidebar-nya 'nempel' pas di-scroll --}}
                <aside class="sticky top-8 bg-white rounded-lg shadow-xl p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 pb-4 border-b">Berita Lainnya</h2>
                    <div class="space-y-4">
                        
                        {{-- Looping data $otherPosts dari controller --}}
                        @forelse($otherPosts as $otherPost)
                            <div class="flex space-x-4">
                                @if($otherPost->media_type === 'image' && $otherPost->image_path)
                                    <a href="{{ route('posts.show', $otherPost->slug) }}">
                                        <img src="{{ Storage::url($otherPost->image_path) }}" alt="{{ $otherPost->title }}" class="w-20 h-20 object-cover rounded-lg flex-shrink-0">
                                    </a>
                                @endif
                                <div>
                                    <span class="text-xs font-semibold text-gray-500">{{ $otherPost->category }}</span>
                                    <a href="{{ route('posts.show', $otherPost->slug) }}" class="block">
                                        <h3 class="font-semibold text-gray-900 hover:text-[#346DB5] transition-colors line-clamp-3">{{ $otherPost->title }}</h3>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">Tidak ada berita lain untuk ditampilkan.</p>
                        @endforelse

                    </div>
                </aside>
            </div>

        </div>
    </div>
</div>
@endsection