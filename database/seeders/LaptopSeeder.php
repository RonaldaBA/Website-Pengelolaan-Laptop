<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Laptop;

class LaptopSeeder extends Seeder
{
    public function run(): void
    {
        Laptop::create([
            'nama' => 'Lenovo IdeaPad Slim 3',
            'spesifikasi' => 'Ryzen 5, RAM 8GB, SSD 512GB, 14 inch FHD',
            'stok' => 10,
            'harga' => 7500000,
        ]);

        Laptop::create([
            'nama' => 'Acer Aspire 5',
            'spesifikasi' => 'Intel i5 Gen 11, RAM 8GB, SSD 512GB',
            'stok' => 8,
            'harga' => 8200000,
        ]);

        Laptop::create([
            'nama' => 'ASUS VivoBook 14',
            'spesifikasi' => 'Intel i3 Gen 12, RAM 8GB, SSD 256GB',
            'stok' => 1,
            'kondisi' => 'Bekas',
            'harga' => 3000000,
        ]);

        Laptop::create([
            'nama' => 'HP Pavilion 14',
            'spesifikasi' => 'Intel i5 Gen 12, RAM 16GB, SSD 512GB',
            'stok' => 5,
            'harga' => 10500000,
        ]);

        Laptop::create([
            'nama' => 'Dell Inspiron 15',
            'spesifikasi' => 'Intel i5 Gen 11, HDD 1TB, RAM 8GB',
            'stok' => 2,
            'kondisi' => 'Bekas',
            'harga' => 2000000,
        ]);

        Laptop::create([
            'nama' => 'Lenovo Legion 5',
            'spesifikasi' => 'Ryzen 7, RTX 3060, RAM 16GB, SSD 1TB',
            'stok' => 4,
            'harga' => 18500000,
        ]);

        Laptop::create([
            'nama' => 'ASUS TUF Gaming F15',
            'spesifikasi' => 'Intel i7, RTX 3050, RAM 16GB, SSD 512GB',
            'stok' => 7,
            'harga' => 16000000,
        ]);

        Laptop::create([
            'nama' => 'MSI Modern 14',
            'spesifikasi' => 'Intel i5, RAM 8GB, SSD 512GB',
            'stok' => 9,
            'harga' => 8700000,
        ]);

        Laptop::create([
            'nama' => 'MacBook Air M1',
            'spesifikasi' => 'Apple M1, RAM 8GB, SSD 256GB',
            'stok' => 2,
            'kondisi' => 'Bekas',
            'harga' => 10000000,
        ]);

        Laptop::create([
            'nama' => 'MacBook Pro M2',
            'spesifikasi' => 'Apple M2, RAM 16GB, SSD 512GB',
            'stok' => 2,
            'harga' => 25000000,
        ]);
    }
}