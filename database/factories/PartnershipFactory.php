<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartnershipFactory extends Factory
{
    public function definition(): array
    {
        $imageUrl = 'https://picsum.photos/200/100';
        $imageContents = Http::get($imageUrl)->body();
        $imageName = 'partnerships/' . Str::random(40) . '.png';
        Storage::disk('public')->put($imageName, $imageContents);

        return [
            'name' => fake()->company(),
            'logo_path' => $imageName,
            'is_visible' => true,
        ];
    }
}