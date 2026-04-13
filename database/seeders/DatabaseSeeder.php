<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $admin = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        // Kategori
        $elektronik = Category::firstOrCreate(['name' => 'Elektronik']);
        $fashion = Category::firstOrCreate(['name' => 'Fashion']);
        $makanan = Category::firstOrCreate(['name' => 'Makanan']);

        // Produk 1
        $product1 = Product::firstOrCreate(
            ['name' => 'Laptop Gaming'],
            [
                'user_id'     => $admin->id,
                'description' => 'Laptop gaming dengan performa tinggi, cocok untuk gaming dan produktivitas.',
                'price'       => 15000000,
                'image'       => 'products/laptop.jpg',
            ]
        );
        $product1->categories()->syncWithoutDetaching([$elektronik->id]);

        // Produk 2
        $product2 = Product::firstOrCreate(
            ['name' => 'Sepatu Sneakers'],
            [
                'user_id'     => $admin->id,
                'description' => 'Sepatu sneakers keren dan nyaman untuk aktivitas sehari-hari.',
                'price'       => 750000,
                'image'       => 'products/sepatu.jpg',
            ]
        );
        $product2->categories()->syncWithoutDetaching([$fashion->id]);

        // Produk 3
        $product3 = Product::firstOrCreate(
            ['name' => 'Cokelat Premium'],
            [
                'user_id'     => $admin->id,
                'description' => 'Cokelat premium dengan bahan berkualitas tinggi, lezat dan cocok untuk hadiah.',
                'price'       => 120000,
                'image'       => 'products/cokelat.jpg',
            ]
        );
        $product3->categories()->syncWithoutDetaching([$makanan->id]);
    }
}
