<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'baru', 'slug' => 'baru'],
            ['name' => 'promo', 'slug' => 'promo'],
            ['name' => 'best-seller', 'slug' => 'best-seller'],
            ['name' => 'diskon', 'slug' => 'diskon'],
            ['name' => 'limited', 'slug' => 'limited'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}