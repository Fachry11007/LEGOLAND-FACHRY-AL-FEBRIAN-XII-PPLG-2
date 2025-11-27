<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('pelanggans')->insert([
            'pelanggan_id' => 1,
            'nama_pelanggan' => 'Pelanggan Dummy',
            'alamat' => 'Alamat Dummy',
            'nomor_telepon' => '08123456789',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    }
}
