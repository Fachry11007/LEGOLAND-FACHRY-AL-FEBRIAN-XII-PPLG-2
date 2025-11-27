<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailPenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('detail_penjualans')->insert([
            'detail_id' => 1,
            'penjualan_id' => 1,
            'produk_id' => 1,
            'jumlah' => 2,
            'harga' => 50000,
            'subtotal' => 100000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
