<x-filament-panels::page>
    {{-- Kita akan menggunakan sistem grid untuk membagi layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- KOLOM KIRI: Untuk Teks Penjelasan --}}
        <div class="lg:col-span-1">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Atur informasi penting yang akan ditampilkan di halaman depan website Anda, seperti nomor kontak untuk pemesanan atau informasi lainnya.
            </p>
        </div>

        {{-- KOLOM KANAN: Untuk Form Isian --}}
        <div class="lg:col-span-2">
            {{-- Kita bungkus form dalam 'card' kustom untuk menghilangkan gaya default Filament --}}
            <form wire:submit="save">
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl">
                    
                    {{-- Bagian isi form --}}
                    <div class="p-6">
                        {{-- Render form dari class PHP --}}
                        {{ $this->form }}
                    </div>

                    {{-- Bagian footer dengan tombol simpan --}}
                    <div class="bg-gray-50 dark:bg-gray-800/50 px-6 py-4 rounded-b-xl flex items-center justify-end gap-x-4">
                        
                        {{-- Notifikasi "Tersimpan!" yang muncul sesaat --}}
                        <div x-data="{ show: false }" 
                             x-show="show" 
                             x-transition:leave.duration.500ms
                             x-init="@this.on('saved', () => { show = true; setTimeout(() => show = false, 2000) })"
                             class="text-sm font-medium text-green-600 dark:text-green-400"
                        >
                            Tersimpan!
                        </div>

                        {{-- Tombol Simpan --}}
                        <x-filament::button type="submit" wire:loading.attr="disabled">
                            Simpan Perubahan
                        </x-filament::button>
                    </div>
                </div>
            </form>
        </div>

    </div>
</x-filament-panels::page>