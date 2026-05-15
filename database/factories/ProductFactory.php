<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        // Ambil gambar acak dari placeholder dan simpan secara lokal
        $imageUrl = 'https://picsum.photos/400/300';
        $imageContents = Http::get($imageUrl)->body();
        $imageName = 'products/' . Str::random(40) . '.jpg';
        Storage::disk('public')->put($imageName, $imageContents);

        return [
            'name' => 'Produk ' . fake()->unique()->words(2, true),
            'description' => fake()->paragraph(5),
            'price' => fake()->numberBetween(25000, 250000),
            'image_path' => $imageName,
            'is_active' => true,
        ];
    }
}