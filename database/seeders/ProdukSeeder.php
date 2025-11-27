<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Produk::create([
            'nama_produk' => 'Lego City Police Station',
            'harga' => 500000,
            'stok' => 10,
            'gambar' => 'image.png',
        ]);

        Produk::create([
            'nama_produk' => 'Lego Star Wars X-Wing Fighter',
            'harga' => 750000,
            'stok' => 5,
            'gambar' => 'image.png',
        ]);

        Produk::create([
            'nama_produk' => 'Lego Creator 3-in-1 Deep Sea Creatures',
            'harga' => 300000,
            'stok' => 8,
            'gambar' => 'image.png',
        ]);
    }
}
