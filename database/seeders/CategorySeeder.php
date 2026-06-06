<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Produk elektronik modern'],
            ['name' => 'Pakaian', 'slug' => 'pakaian', 'description' => 'Pakaian pria dan wanita'],
            ['name' => 'Makanan', 'slug' => 'makanan', 'description' => 'Makanan ringan dan minuman'],
            ['name' => 'Olahraga', 'slug' => 'olahraga', 'description' => 'Perlengkapan olahraga'],
            ['name' => 'Buku', 'slug' => 'buku', 'description' => 'Buku berbagai genre'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}