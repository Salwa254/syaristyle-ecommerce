<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk menambahkan data dummy ke tabel "products".
     */
    public function run(): void
    {
        // Produk pertama (yang kamu buat sebelumnya)
        Product::create([
            'nama' => 'Gamis Modern Syari',
            'deskripsi' => 'Gamis elegan bahan premium dengan potongan longgar dan nyaman digunakan untuk acara formal maupun kasual.',
            'harga' => 250000,
            'kategori' => 'Gamis',
            'stok' => 20,
            'gambar' => 'gamis1.jpg',
        ]);

        // Produk tambahan untuk data awal (dummy)
        Product::create([
            'nama' => 'Hijab Instan Bella Square',
            'deskripsi' => 'Hijab instan bahan voal premium, mudah dibentuk dan tidak licin.',
            'harga' => 75000,
            'kategori' => 'Hijab',
            'stok' => 40,
            'gambar' => 'hijab1.jpg',
        ]);

        Product::create([
            'nama' => 'Koko Lengan Panjang Pria Al-Hadi',
            'deskripsi' => 'Koko pria bahan katun nyaman, cocok untuk shalat dan acara islami.',
            'harga' => 180000,
            'kategori' => 'Koko',
            'stok' => 15,
            'gambar' => 'koko1.jpg',
        ]);

        Product::create([
            'nama' => 'Ciput Rajut Premium',
            'deskripsi' => 'Ciput rajut dengan bahan lembut dan elastis, menjaga rambut tetap rapi di bawah hijab.',
            'harga' => 25000,
            'kategori' => 'Aksesori',
            'stok' => 60,
            'gambar' => 'ciput1.jpg',
        ]);

        Product::create([
            'nama' => 'Gamis Brokat Exclusive',
            'deskripsi' => 'Gamis brokat dengan lapisan dalam lembut, cocok untuk acara pesta atau pengajian.',
            'harga' => 375000,
            'kategori' => 'Gamis',
            'stok' => 10,
            'gambar' => 'gamis2.jpg',
        ]);
    }
}
