@extends('layouts.app')

@section('title', 'Tentang Kami - MAI Jawa Barat')

@section('content')
    <div class="bg-gray-800 text-white py-16">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl font-bold">Tentang Kami</h1>
            <p class="text-lg text-gray-300 mt-2">Mengenal Masyarakat Akuakultur Indonesia (MAI) Jawa Barat</p>
        </div>
    </div>

    <div class="py-16 bg-white">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="prose max-w-none text-lg text-gray-700">
                
                <p class="lead">
                    Masyarakat Akuakultur Indonesia (MAI) Koordinator Daerah Jawa Barat merupakan organisasi yang menjadi wadah bagi seluruh pemangku kepentingan di sektor akuakultur. Kami menghubungkan pembudidaya, pengolah, akademisi, peneliti, hingga pemerintah untuk berkolaborasi, berinovasi, dan bertumbuh bersama demi kemajuan industri perikanan di Jawa Barat.
                </p>

                <h2 class="font-bold text-2xl mt-12">Visi</h2>
                <blockquote class="border-l-4 border-blue-600 pl-4 italic">
                    "Menjadi solusi ekosistem masyarakat akuakultur terbaik dan terdepan di Jawa Barat."
                </blockquote>

                <h2 class="font-bold text-2xl mt-8">Misi</h2>
                <ol class="list-decimal list-inside space-y-2">
                    <li>Menyediakan layanan pemasaran, informasi teknologi akuakultur, serta inovasi dan pendampingan.</li>
                    <li>Meningkatkan kerjasama antar lembaga baik dengan swasta maupun dengan pemerintah.</li>
                </ol>

                <div class="mt-16 border-t pt-12">
                    <h2 class="font-bold text-2xl text-center mb-6">Surat Keputusan (SK) Dewan Pimpinan Daerah (DPD) Jawa Barat</h2>
                    <div class="w-full h-[80vh] border rounded-lg overflow-hidden">
                        <iframe 
                            src="{{ asset('documents/SK_DPD_JABAR.pdf') }}" 
                            width="100%" 
                            height="100%"
                            style="border:none;"
                        >
                            Browser Anda tidak mendukung PDF. Silakan unduh dokumen <a href="{{ asset('documents/SK DPD JABAR.pdf') }}">di sini</a>.
                        </iframe>
                    </div>
                </div>

                <div class="mt-16 text-center">
                    <a href="{{ route('register') }}" class="bg-[#346DB5] text-white font-bold py-3 px-8 rounded-md hover:bg-blue-700 no-underline">
                        Bergabung dengan Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection