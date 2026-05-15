<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\Product;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate the sitemap.';

    public function handle()
    {
        $sitemap = Sitemap::create();

        // Tambahkan URL statis seperti homepage
        $sitemap->add(Url::create('/')->setPriority(1.0));

        // Tambahkan semua URL Posts yang sudah dipublikasi
        Post::where('is_published', true)->get()->each(function (Post $post) use ($sitemap) {
            // Asumsi URL detail post adalah /posts/{slug}
            $sitemap->add(Url::create("/posts/{$post->slug}")->setLastModificationDate($post->updated_at));
        });

        // Tambahkan semua URL Products yang aktif
        Product::where('is_active', true)->get()->each(function (Product $product) use ($sitemap) {
            // Asumsi URL detail produk adalah /products/{id}
            $sitemap->add(Url::create("/products/{$product->id}")->setLastModificationDate($product->updated_at));
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap generated successfully!');
    }
}