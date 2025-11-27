<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('penjualan')->insert([
            'penjualan_id' => 1,
            'pelanggan_id' => 1,
            'tanggal' => now(),
            'total' => 100000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
