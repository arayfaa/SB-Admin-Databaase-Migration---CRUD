<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua categories
        $categories = Category::all();
        $tags = Tag::all();

        $products = [
            [
                'name' => 'Laptop Gaming',
                'slug' => 'laptop-gaming',
                'description' => 'Laptop untuk gaming dengan spesifikasi tinggi',
                'price' => 15000000,
                'stock' => 10,
                'image' => 'laptop.jpg',
                'category_id' => $categories[0]->id // Elektronik
            ],
            [
                'name' => 'Kaos Polos',
                'slug' => 'kaos-polos',
                'description' => 'Kaos cotton nyaman dipakai',
                'price' => 50000,
                'stock' => 100,
                'image' => 'kaos.jpg',
                'category_id' => $categories[1]->id // Pakaian
            ],
            [
                'name' => 'Keripik Kentang',
                'slug' => 'keripik-kentang',
                'description' => 'Keripik renyah rasa original',
                'price' => 15000,
                'stock' => 50,
                'image' => 'keripik.jpg',
                'category_id' => $categories[2]->id // Makanan
            ],
            [
                'name' => 'Bola Basket',
                'slug' => 'bola-basket',
                'description' => 'Bola basket ukuran standar',
                'price' => 200000,
                'stock' => 25,
                'image' => 'bola.jpg',
                'category_id' => $categories[3]->id // Olahraga
            ],
            [
                'name' => 'Novel Fiksi',
                'slug' => 'novel-fiksi',
                'description' => 'Novel best-seller terbaru',
                'price' => 75000,
                'stock' => 30,
                'image' => 'novel.jpg',
                'category_id' => $categories[4]->id // Buku
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create($productData);
            
            // Assign tags random ke setiap product
            if ($product->id == 1) {
                $product->tags()->attach([$tags[0]->id, $tags[1]->id]); // baru, promo
            } elseif ($product->id == 2) {
                $product->tags()->attach([$tags[2]->id]); // best-seller
            } elseif ($product->id == 3) {
                $product->tags()->attach([$tags[1]->id, $tags[3]->id]); // promo, diskon
            } elseif ($product->id == 4) {
                $product->tags()->attach([$tags[4]->id]); // limited
            } elseif ($product->id == 5) {
                $product->tags()->attach([$tags[0]->id, $tags[2]->id]); // baru, best-seller
            }
        }
    }
}