<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;



class ProductSeeder extends Seeder
{

    public function run(): void
    {
        //Ini untuk membuat sebuah Data kategori
        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronik',
        ]);

        //Ini untuk membuat sebuah Data produk
        Product::create([
            'category_id' => $category->id,
            'name' => 'Laptop Gaming',
            'slug' => Str::slug('Laptop Gaming'),
            'description' => 'Laptop gaming dengan performa tinggi untuk pengalaman bermain yang luar biasa.',
            'price' => 15000000,
            'stock' => 10,
            'image' => 'laptop-nitro-v-15.jpg',
        ]);


        Product::create([
            'category_id' => $category->id,
            'name' => 'Keyboard Mechanical',
            'slug' => Str::slug('Keyboard Mechanical'),
            'description' => 'Keyboard mekanikal dengan respons cepat dan nyaman untuk penggunaan sehari-hari.',
            'price' => 230000,
            'stock' => 30,
            'image' => 'keyboard-mechanical.jpg',
        ]);


        Product::create([
            'category_id' => $category->id,
            'name' => 'Mouse Gaming',
            'slug' => Str::slug('Mouse Gaming'),
            'description' => 'Mouse gaming dengan performa tinggi untuk pengalaman bermain yang luar biasa.',
            'price' => 180000,
            'stock' => 20,
            'image' => 'mouse-gaming.jpg',
        ]);

            }
}
