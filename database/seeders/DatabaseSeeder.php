<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User Admin (Untuk login di Vue nanti)
        User::create([
            'name' => 'Luthfi Admin',
            'email' => 'luthfi@gmail.com',
            'password' => Hash::make('password123'), // Passwordnya: password123
        ]);

        // 2. Buat Kategori
        $smartphone = Category::create([
            'name' => 'Smartphone',
            'slug' => 'smartphone'
        ]);

        $laptop = Category::create([
            'name' => 'Laptop',
            'slug' => 'laptop'
        ]);

        // 3. Buat Produk Smartphone
        Product::create([
            'category_id' => $smartphone->id,
            'name'        => 'iPhone 15 Pro',
            'slug'        => Str::slug('iPhone 15 Pro'),
            'description' => 'Smartphone flagship terbaru dari Apple dengan chip A17 Pro.',
            'price'       => 20000000,
            'stock'       => 10,
            'image'       => 'iphone15.jpg'
        ]);

        // 4. Buat Produk Laptop
        Product::create([
            'category_id' => $laptop->id,
            'name'        => 'MacBook Air M2',
            'slug'        => Str::slug('MacBook Air M2'),
            'description' => 'Laptop super tipis dan kencang dengan baterai tahan lama.',
            'price'       => 17000000,
            'stock'       => 5,
            'image'       => 'macbookm2.jpg'
        ]);

        Product::create([
            'category_id' => $laptop->id,
            'name'        => 'Asus ROG Zephyrus',
            'slug'        => Str::slug('Asus ROG Zephyrus'),
            'description' => 'Laptop gaming kelas atas dengan performa monster.',
            'price'       => 25000000,
            'stock'       => 3,
            'image'       => 'rog.jpg'
        ]);
    }
}
