<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Partnership;
use App\Models\Post;
use App\Models\Product;
use App\Models\Production;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 0. Bersihkan data lama & folder gambar untuk menghindari duplikasi
        $this->command->info('Membersihkan data lama...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        UserProfile::truncate();
        Category::truncate();
        Product::truncate();
        Post::truncate();
        Partnership::truncate();
        Production::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        Storage::disk('public')->deleteDirectory('products');
        Storage::disk('public')->deleteDirectory('posts');
        Storage::disk('public')->deleteDirectory('partnerships');
        $this->command->info('Data lama berhasil dibersihkan.');

        // 1. Buat Kategori yang Lebih Bervariatif
        $this->command->info('Membuat kategori...');
        $species = collect(['Ikan Nila Merah', 'Ikan Lele Sangkuriang', 'Ikan Patin', 'Udang Vaname', 'Ikan Gurame', 'Ikan Mas'])->map(fn($name) => Category::create(['name' => $name, 'type' => 'Spesies Budidaya']));
        $olahans = collect(['Abon Ikan Tuna', 'Nugget Ikan Patin', 'Bakso Ikan Nila', 'Kerupuk Kulit Ikan', 'Sate Bandeng'])->map(fn($name) => Category::create(['name' => $name, 'type' => 'Jenis Olahan']));
        $this->command->info('Kategori berhasil dibuat.');

        // 2. Buat Akun untuk Setiap Profesi
        $this->command->info('Membuat akun pengguna...');
        User::create(['name' => 'Admin Utama', 'email' => 'admin@akuakultur.com', 'password' => Hash::make('password'), 'role' => 'admin', 'status' => 'active']);
        User::factory()->hasProfile(['profession' => 'Pembudidaya', 'species' => $species->random()->name, 'business_name' => 'Mina Jaya Farm'])->create(['email' => 'pembudidaya@test.com', 'status' => 'active']);
        User::factory()->hasProfile(['profession' => 'Pengolah', 'species' => $olahans->random()->name, 'business_name' => 'Olahan Ibu Sehat'])->create(['email' => 'pengolah@test.com', 'status' => 'active']);
        User::factory()->hasProfile(['profession' => 'Dosen', 'institution_name' => 'Universitas Perikanan Nusantara'])->create(['email' => 'dosen@test.com', 'status' => 'active']);
        User::factory()->hasProfile(['profession' => 'Mahasiswa', 'institution_name' => 'Universitas Perikanan Nusantara'])->create(['email' => 'mahasiswa@test.com', 'status' => 'active']);
        User::factory()->hasProfile(['profession' => 'Guru', 'institution_name' => 'SMK Perikanan'])->create(['email' => 'guru@test.com', 'status' => 'active']);
        User::factory()->hasProfile(['profession' => 'Peneliti', 'institution_name' => 'Badan Riset Kelautan & Perikanan'])->create(['email' => 'peneliti@test.com', 'status' => 'active']);
        $this->command->info('Akun pengguna berhasil dibuat.');

        // 3. Buat Konten (12 item per kategori)
        $this->command->info('Membuat produk, postingan, dan mitra...');
        Product::factory(12)->create();
        Post::factory(12)->create(['category' => 'Berita']);
        Post::factory(12)->create(['category' => 'Agenda']);
        Post::factory(12)->create(['category' => 'Inovasi']);
        Partnership::factory(9)->create();
        $this->command->info('Konten berhasil dibuat.');

        // 4. Buat Laporan Produksi yang Bervariasi untuk Grafik
        $this->command->info('Membuat laporan produksi yang variatif...');
        $pembudidaya = User::whereHas('profile', fn($q) => $q->where('profession', 'Pembudidaya'))->first();
        $pengolah = User::whereHas('profile', fn($q) => $q->where('profession', 'Pengolah'))->first();

        // Laporan dari Pembudidaya dengan spesies berbeda
        if($pembudidaya) {
            foreach ($species as $spec) {
                Production::create(['user_id' => $pembudidaya->id, 'species' => $spec->name, 'quantity_in_kg' => rand(500, 2000)]);
            }
        }

        // Laporan dari Pengolah dengan olahan berbeda
        if($pengolah) {
            foreach ($olahans as $olah) {
                Production::create(['user_id' => $pengolah->id, 'species' => $olah->name, 'quantity_in_kg' => rand(100, 800)]);
            }
        }
        $this->command->info('Laporan produksi berhasil dibuat.');
        $this->command->info('Seeder selesai dijalankan!');
    }
}
