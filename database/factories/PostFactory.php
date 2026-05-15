<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $imageUrl = 'https://picsum.photos/800/600';
        $imageContents = Http::get($imageUrl)->body();
        $imageName = 'posts/' . Str::random(40) . '.jpg';
        Storage::disk('public')->put($imageName, $imageContents);

        $title = fake()->sentence(6);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => '<p>' . implode('</p><p>', fake()->paragraphs(10)) . '</p>',
            'category' => fake()->randomElement(['Berita', 'Agenda', 'Inovasi']),
            'image_path' => $imageName,
            'is_published' => true,
        ];
    }
}